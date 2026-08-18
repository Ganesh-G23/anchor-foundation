<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\SpecialCategory;

class SpecialCategoryController extends Controller
{
    function specialCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = SpecialCategory::orderBy('id', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function specialCategorySave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
            ]);
            $id = $request->post('id');
            $name = $request->post('name');
            $status = $request->post('status');

            if ($id) {
                $banner = SpecialCategory::find($id);
                if (!$banner) throw new ApiStatusZeroException('Special Catgeory not found');
            } else {
                $banner = new SpecialCategory();
            }

            $banner->name = $name;
            $banner->slug = createSlug('special_category', $request->name, $id);
            $banner->status = $status;
            $banner->save();

            $this->response['msg'] = "Special Catgeory Data Edit!";
            return response()->json($this->response);
        });
    }


    function getspecialCategory(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $pages = SpecialCategory::where('id', $id)->first();

            if (!$pages) {
                throw new ApiStatusZeroException("Special Catgeory not found!");
            }

            $this->response['data'] = $pages;
            return response()->json($this->response);
        });
    }

    function specialCategorydelete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = SpecialCategory::find($id);
            if (!$news) throw new ApiStatusZeroException('Special Catgeory not found');
            $news->delete();
            $this->response['msg'] = 'Special Catgeory deleted successfully';
            return response()->json($this->response);
        });
    }
}
