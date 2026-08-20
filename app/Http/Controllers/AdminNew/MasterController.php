<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseCategory;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    function causeCategoriesList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $causeCategories = CauseCategory::get();

            $data = [
                'list' => $causeCategories,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function causeCategoriesSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required|max:255',
                'show_on_home' => 'nullable',
                'icon' => 'required',
                'description' => ['required', function ($attribute, $value, $fail) {
                    if (strlen(trim(strip_tags($value ?? ''))) > 100) {
                        $fail('The description may not be greater than 100 characters.');
                    }
                }],
                'seo_title' => 'nullable|max:255',
                'seo_description' => 'nullable|max:500',
                'seo_keywords' => 'nullable|max:255',
                'status' => 'required|boolean',
            ]);

            $id = $request->id;
            if ($id) {
                $causeCategory = CauseCategory::find($id);
                if (!$causeCategory) throw new ApiStatusZeroException('Cause category not found');
            } else {
                $causeCategory = new CauseCategory();
            }

            $icon = $request->icon;
            if ($icon) {
                $moveRes = moveImage('uploads/temp', 'uploads/cause_categories', $icon);
                if (!$moveRes['success']) throw new ApiStatusZeroException($moveRes['error']);
                $causeCategory->icon = $icon;
            }

            $causeCategory->name = $request->name;
            $causeCategory->show_on_home = $request->show_on_home ?? 0;
            $causeCategory->slug = createSlug('cause_categories', $request->name, $id);
            $causeCategory->icon = $request->icon;
            $causeCategory->description = $request->description;
            $causeCategory->seo_title = $request->seo_title;
            $causeCategory->seo_description = $request->seo_description;
            $causeCategory->seo_keywords = $request->seo_keywords;
            $causeCategory->status = $request->status;
            $causeCategory->save();

            $this->response['msg'] = 'Record saved successfully';
            return response()->json($this->response);
        });
    }

    function causeCategoriesDelete(Request $request, $id)
    {
        return handleApiRequest(function () use ($id) {
            $causeCategory = CauseCategory::find($id);
            if (!$causeCategory) throw new ApiStatusZeroException('Record not found');

            $causeCategory->delete();

            $this->response['msg'] = 'Record deleted successfully';
            return response()->json($this->response);
        });
    }

    function causeCategoriesShow(Request $request, $id)
    {
        return handleApiRequest(function () use ($id) {
            $causeCategory = CauseCategory::find($id);
            if (!$causeCategory) throw new ApiStatusZeroException('Record not found');

            $this->response['data'] = $causeCategory;
            return response()->json($this->response);
        });
    }
}
