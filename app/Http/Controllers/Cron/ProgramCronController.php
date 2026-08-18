<?php

namespace App\Http\Controllers\Cron;

use App\Http\Controllers\Controller;
use App\Models\ProgramPlaylist;
use App\Models\ProgramPlaylistVideo;
use App\Models\ProgramVideoCronProcess;
use App\Services\YoutubeService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProgramCronController extends Controller
{
    protected $youtubeService;

    public function __construct(YoutubeService $youtubeService)
    {
        $this->youtubeService = $youtubeService;
    }

    /**
     * Fetch videos from YouTube playlists and store them in the database
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function fetchProgramVideos()
    {
        return handleApiRequest(function () {
            try {
                // Get all active playlists
                $playlists = ProgramPlaylist::where('status', 1)->get();

                if ($playlists->isEmpty()) {
                    return response()->json([
                        'success' => true,
                        'message' => 'No active playlists found',
                        'data' => [
                            'processed' => 0,
                            'videos_added' => 0,
                            'videos_updated' => 0,
                            'errors' => 0,
                        ]
                    ]);
                }

                $totalProcessed = 0;
                $totalVideosAdded = 0;
                $totalVideosUpdated = 0;
                $totalErrors = 0;
                $playlistResults = [];

                foreach ($playlists as $playlist) {
                    try {
                        // Check last fetch time - only fetch if more than 2 days ago
                        $lastFetch = ProgramVideoCronProcess::where('program_playlist_id', $playlist->id)
                            ->where('status', 1) // Only check successful fetches
                            ->whereNotNull('last_fetched_at')
                            ->orderBy('last_fetched_at', 'desc')
                            ->first();

                        if ($lastFetch) {
                            $daysSinceLastFetch = Carbon::parse($lastFetch->last_fetched_at)->diffInDays(Carbon::now());

                            if ($daysSinceLastFetch < 2) {
                                Log::info('Skipping playlist - fetched recently', [
                                    'playlist_id' => $playlist->id,
                                    'last_fetched_at' => $lastFetch->last_fetched_at,
                                    'days_ago' => $daysSinceLastFetch,
                                ]);
                                $playlistResults[] = [
                                    'playlist_id' => $playlist->id,
                                    'playlist_name' => $playlist->name,
                                    'status' => 'skipped',
                                    'reason' => "Fetched {$daysSinceLastFetch} day(s) ago (minimum 2 days required)",
                                    'last_fetched_at' => $lastFetch->last_fetched_at->format('Y-m-d H:i:s'),
                                ];
                                continue;
                            }
                        }

                        // Create a pending cron process record
                        $cronProcess = ProgramVideoCronProcess::create([
                            'program_playlist_id' => $playlist->id,
                            'status' => 0, // pending
                        ]);

                        // Validate playlist ID
                        if (empty($playlist->playlist_id)) {
                            Log::warning('Playlist has no playlist_id', [
                                'playlist_id' => $playlist->id,
                                'name' => $playlist->name,
                            ]);
                            // Update cron process as failed
                            $cronProcess->update([
                                'status' => 2, // failed
                            ]);

                            $playlistResults[] = [
                                'playlist_id' => $playlist->id,
                                'playlist_name' => $playlist->name,
                                'status' => 'skipped',
                                'reason' => 'No YouTube playlist ID configured',
                            ];
                            $totalErrors++;
                            continue;
                        }

                        if (!$this->youtubeService->isValidPlaylistId($playlist->playlist_id)) {
                            Log::warning('Invalid playlist ID format', [
                                'playlist_id' => $playlist->id,
                                'youtube_playlist_id' => $playlist->playlist_id,
                            ]);
                            // Update cron process as failed
                            $cronProcess->update([
                                'status' => 2, // failed
                            ]);

                            $playlistResults[] = [
                                'playlist_id' => $playlist->id,
                                'playlist_name' => $playlist->name,
                                'status' => 'skipped',
                                'reason' => 'Invalid YouTube playlist ID format',
                            ];
                            $totalErrors++;
                            continue;
                        }

                        // Fetch videos from YouTube
                        Log::info('Fetching videos for playlist', [
                            'playlist_id' => $playlist->id,
                            'youtube_playlist_id' => $playlist->playlist_id,
                            'name' => $playlist->name,
                        ]);

                        $youtubeVideos = $this->youtubeService->fetchPlaylistVideos($playlist->playlist_id);

                        if (empty($youtubeVideos)) {
                            // Update cron process as completed even if no videos found
                            $cronProcess->update([
                                'status' => 1, // completed
                                'last_fetched_at' => Carbon::now(),
                            ]);

                            Log::info('No videos found for playlist', [
                                'playlist_id' => $playlist->id,
                                'youtube_playlist_id' => $playlist->playlist_id,
                            ]);
                            $playlistResults[] = [
                                'playlist_id' => $playlist->id,
                                'playlist_name' => $playlist->name,
                                'status' => 'success',
                                'videos_found' => 0,
                                'videos_added' => 0,
                                'videos_updated' => 0,
                                'last_fetched_at' => Carbon::now()->format('Y-m-d H:i:s'),
                            ];
                            continue;
                        }

                        // Store or update videos in database
                        $videosAdded = 0;
                        $videosUpdated = 0;

                        DB::beginTransaction();
                        try {
                            foreach ($youtubeVideos as $videoData) {
                                $video = ProgramPlaylistVideo::where('video_id', $videoData['video_id'])
                                    ->where('program_playlist_id', $playlist->id)
                                    ->first();

                                if ($video) {
                                    // Update existing video - only update video_url
                                    $video->update([
                                        'video_url' => $videoData['video_url'],
                                        'title' => $videoData['title'],
                                        'description' => $videoData['description'],
                                        'thumbnail_url' => $videoData['thumbnail_url'],
                                        'status' => 1, // Ensure it's active
                                    ]);
                                    $videosUpdated++;
                                } else {
                                    // Create new video with minimal data
                                    ProgramPlaylistVideo::create([
                                        'program_playlist_id' => $playlist->id,
                                        'video_id' => $videoData['video_id'],
                                        'title' => $videoData['title'], // Empty, can be filled later if needed
                                        'description' => $videoData['description'],
                                        'thumbnail_url' => $videoData['thumbnail_url'],
                                        'video_url' => $videoData['video_url'],
                                        'duration' => null,
                                        'view_count' => 0,
                                        'published_at' => null,
                                        'status' => 1,
                                    ]);
                                    $videosAdded++;
                                }
                            }
                            DB::commit();

                            // Update cron process as completed
                            $cronProcess->update([
                                'status' => 1, // completed
                                'last_fetched_at' => Carbon::now(),
                            ]);

                            Log::info('Successfully processed playlist videos', [
                                'playlist_id' => $playlist->id,
                                'videos_found' => count($youtubeVideos),
                                'videos_added' => $videosAdded,
                                'videos_updated' => $videosUpdated,
                            ]);

                            $playlistResults[] = [
                                'playlist_id' => $playlist->id,
                                'playlist_name' => $playlist->name,
                                'status' => 'success',
                                'videos_found' => count($youtubeVideos),
                                'videos_added' => $videosAdded,
                                'videos_updated' => $videosUpdated,
                                'last_fetched_at' => Carbon::now()->format('Y-m-d H:i:s'),
                            ];

                            $totalVideosAdded += $videosAdded;
                            $totalVideosUpdated += $videosUpdated;
                            $totalProcessed++;

                        } catch (\Exception $e) {
                            DB::rollBack();

                            // Update cron process as failed
                            $cronProcess->update([
                                'status' => 2, // failed
                            ]);

                            Log::error('Database error while storing videos', [
                                'playlist_id' => $playlist->id,
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString(),
                            ]);
                            throw $e;
                        }

                    } catch (\Exception $e) {
                        // Update cron process as failed if it exists
                        if (isset($cronProcess)) {
                            $cronProcess->update([
                                'status' => 2, // failed
                            ]);
                        }

                        Log::error('Error processing playlist', [
                            'playlist_id' => $playlist->id,
                            'playlist_name' => $playlist->name,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString(),
                        ]);

                        $playlistResults[] = [
                            'playlist_id' => $playlist->id,
                            'playlist_name' => $playlist->name,
                            'status' => 'error',
                            'error' => $e->getMessage(),
                        ];

                        $totalErrors++;
                        // Continue processing other playlists even if one fails
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Playlist videos fetch completed',
                    'data' => [
                        'processed' => $totalProcessed,
                        'videos_added' => $totalVideosAdded,
                        'videos_updated' => $totalVideosUpdated,
                        'errors' => $totalErrors,
                        'playlists' => $playlistResults,
                    ]
                ]);

            } catch (\Exception $e) {
                Log::error('Fatal error in fetchProgramVideos', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
                throw $e;
            }
        });
    }
}
