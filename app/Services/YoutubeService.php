<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YoutubeService
{
    private $apiKey;
    private $baseUrl = 'https://www.googleapis.com/youtube/v3';

    public function __construct()
    {
        $this->apiKey = config('services.youtube.api_key', env('YOUTUBE_API_KEY'));

        if (empty($this->apiKey)) {
            throw new \Exception('YouTube API key is not configured. Please set YOUTUBE_API_KEY in your .env file.');
        }
    }

    /**
     * Fetch all video URLs from a YouTube playlist
     *
     * @param string $playlistId The YouTube playlist ID
     * @return array Array of video data with video_id and video_url
     * @throws \Exception
     */
    public function fetchPlaylistVideos(string $playlistId): array
    {
        $videos = [];
        $nextPageToken = null;

        do {
            try {
                $response = Http::timeout(60)->get($this->baseUrl . '/playlistItems', [
                    'part' => 'contentDetails,snippet',
                    'playlistId' => $playlistId,
                    'maxResults' => 50,
                    'pageToken' => $nextPageToken,
                    'key' => $this->apiKey,
                ]);

                if (!$response->successful()) {
                    $error = $response->json();
                    Log::error('YouTube API Error', [
                        'playlist_id' => $playlistId,
                        'error' => $error,
                        'status' => $response->status(),
                    ]);
                    throw new \Exception('Failed to fetch playlist videos: ' . ($error['error']['message'] ?? 'Unknown error'));
                }

                $data = $response->json();

                if (!isset($data['items']) || empty($data['items'])) {
                    break;
                }

                // Extract video IDs and create URLs
                foreach ($data['items'] as $item) {
                    if (isset($item['contentDetails']['videoId'])) {
                        $videoId = $item['contentDetails']['videoId'];
                        $videos[] = [
                            'video_id' => $videoId,
                            'video_url' => "https://www.youtube.com/watch?v={$videoId}",
                            'title' => $item['snippet']['title'],
                            'description' => $item['snippet']['description'],
                            'thumbnail_url' => $item['snippet']['thumbnails']['default']['url'] ?? null,
                        ];
                    }
                }

                $nextPageToken = $data['nextPageToken'] ?? null;

            } catch (\Exception $e) {
                Log::error('Error fetching playlist videos', [
                    'playlist_id' => $playlistId,
                    'error' => $e->getMessage(),
                ]);
                throw $e;
            }
        } while ($nextPageToken);

        return $videos;
    }

    /**
     * Validate YouTube playlist ID format
     *
     * @param string $playlistId
     * @return bool
     */
    public function isValidPlaylistId(string $playlistId): bool
    {
        // YouTube playlist IDs are typically 34 characters and start with PL
        return !empty($playlistId) && strlen($playlistId) >= 13;
    }
}
