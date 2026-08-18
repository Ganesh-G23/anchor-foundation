<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pages;
use App\Exceptions\ApiStatusZeroException;

class PagesController extends Controller
{
    function pageList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = Pages::orderBy('title', 'asc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function pageSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'description' => 'required',
                'video' => 'nullable|string'

            ]);
            $id = $request->post('id');
            $title = $request->post('title');
            $description = $request->post('description');
            $image = $request->post('image');
            $video = $request->post('video');
            $seo_title = $request->post('seo_title');
            $seo_keywords = $request->post('seo_keywords');
            $seo_description = $request->post('seo_description');
            $youtube_video_url = $request->post('youtube_video_url');

            $pages = Pages::find($id);

            if (!$pages) {
                throw new ApiStatusZeroException("Pages not found!");
            }

            $image = $request->image;
            if ($image) {
                $moveRes = moveImage('uploads/temp', 'uploads/page', $image);
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $pages->image = $image;
            }
            if ($request->filled('video')) {
                $video = $request->video;

                $moveRes = moveImage('uploads/temp', 'uploads/video', $video);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }

                $pages->video = $video;
            }

            $pages->title = $title;
            $pages->description = $description ?? '';
            $pages->seo_title = $seo_title;
            $pages->seo_keywords = $seo_keywords;
            $pages->seo_description = $seo_description;
            if ($request->has('youtube_video_url')) {
                $pages->youtube_video_url = $youtube_video_url;
            }
            $pages->save();

            $this->response['msg'] = "Pages Data Edit!";
            return response()->json($this->response);
        });
    }


    function getPage(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $pages = Pages::where('id', $id)->first();

            if (!$pages) {
                throw new ApiStatusZeroException("Page not found!");
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }
}
