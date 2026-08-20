<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class BannerController extends Controller
{
    function bannerList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = Banner::with(['bannerType'])->orderBy('sequence', 'asc')->orderBy('id', 'asc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function bannerSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {

            $request->validate([
                'banner_type_id' => 'required|exists:banner_types,id',
                'file'        => 'required|string',
                'youtube_url' => 'nullable',
                'status'      => 'required'
            ]);

            $id         = $request->post('id');
            $bannerTypeId = $request->post('banner_type_id');
            $file       = $request->post('file');
            $youtubeUrl = $request->post('youtube_url');
            $status     = $request->post('status');
            $altText    = $request->post('alt_text');
            $banner = $id ? Banner::find($id) : new Banner();

            if ($id && !$banner) {
                throw new ApiStatusZeroException('Banner not found');
            }

            if ($file) {
                $moveRes = resizeAndMoveImage($file, 'uploads/banner', $bannerTypeId == 2 ? 'banner-mobile' : 'banner');
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        "file" => [$moveRes['error']],
                    ]);
                }

                $banner->file = $file;

                // $tempPath = 'uploads/temp/' . $file;

                // if (Storage::disk('public')->exists($tempPath)) {
                //     $filePath = storage_path('app/public/' . $tempPath);
                //     $mimeType = mime_content_type($filePath);

                //     $imageMimes = ['image/jpeg', 'image/png', 'image/jpg'];
                //     $videoMimes = ['video/mp4'];

                //     if (!in_array($mimeType, array_merge($imageMimes, $videoMimes))) {
                //         throw new ApiStatusZeroException('Only image or mp4 video allowed');
                //     }

                //     [$width, $height] = getimagesize($filePath);
                //     $fileSize = filesize($filePath);
                //     $ratio = $width / $height;

                //     // 1. Get banner image config
                //     $bannerImageConfig = config('global.image_config')['banner'];
                //     $ratioRequired = $bannerImageConfig['ratio'];
                //     $minWidth = $bannerImageConfig['min_width'];
                //     $heightRequired = $width / $ratioRequired;
                //     $thumbnailRequired = $bannerImageConfig['thumbnail_required'];
                //     $thumbnailDivider = $bannerImageConfig['thumbnail_divider'];
                //     $thumbnailWidth = $thumbnailRequired ? $minWidth / $thumbnailDivider : 0;
                //     $thumbnailHeight = $thumbnailWidth / $ratioRequired : 0;

                //     // 2. Check min width & ratio using imageConfig if image
                //     if (in_array($mimeType, $imageMimes)) {
                //         if ($width < $minWidth || $ratio != $ratioRequired) {
                //             throw new ApiStatusZeroException("The file should be of minimum {$minWidth}px x {$heightRequired}px");
                //         }
                //     }

                //     // 3. resize & move
                //     $moveRes = moveImage('uploads/temp', 'uploads/banner', $file, false, $thumbnailRequired, $thumbnailWidth, $thumbnailHeight);
                //     if (!$moveRes['success']) {
                //         throw new ApiStatusZeroException($moveRes['error']);
                //     }

                //     $banner->file = $file;
                // }
            }

            $banner->banner_type_id = $bannerTypeId;
            $banner->youtube_url = $youtubeUrl;
            $banner->alt_text    = $altText;
            $banner->url         = $url ?? '';
            $banner->status      = $status;

            if (!$id) {
                $banner->sequence = (Banner::max('sequence') ?? 0) + 1;
            }

            $banner->save();

            $this->response['msg'] = $id ? 'Banner Updated!' : 'Banner Added!';
            return response()->json($this->response);
        });
    }

    function getBanner(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $pages = Banner::where('id', $id)->first();

            if (!$pages) {
                throw new ApiStatusZeroException("Banner not found!");
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = Banner::find($id);
            if (!$news) throw new ApiStatusZeroException('Banner not found');
            $news->delete();
            $this->response['msg'] = 'Banner deleted successfully';
            return response()->json($this->response);
        });
    }

    public function organizeBanner(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $sequenceData = $request->input('order');

            if (!is_array($sequenceData)) {
                throw new ApiStatusZeroException('Invalid order data');
            }

            foreach ($sequenceData as $index => $bannerId) {
                DB::table('banners')
                    ->where('id', $bannerId)
                    ->update([
                        'sequence' => $index + 1,
                    ]);
            }

            $this->response['msg'] = 'Banner reordered successfully';
            return response()->json($this->response);
        });
    }
}
