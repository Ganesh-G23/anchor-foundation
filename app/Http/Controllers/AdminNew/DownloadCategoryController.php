<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\DownloadCategory;
use App\Models\Download;
use Illuminate\Validation\ValidationException;

class DownloadCategoryController extends Controller
{
    function downloadCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = (int) ($request->page ?? 1);
            $perPage = (int) ($request->per_page ?? 25);
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = DownloadCategory::orderBy('id', 'desc');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('slug', 'like', '%' . $search . '%');
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $list = $query->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => (int) ceil($numRows / $perPage),
                'list' => $list,
            ];

            return response()->json($this->response);
        });
    }

    function downloadCategorySave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
            ]);
            $id = $request->post('id');
            $name = $request->post('name');
            $status = $request->post('status');

            if ($id) {
                $downloadCategory = DownloadCategory::find($id);
                if (!$downloadCategory) {
                    throw new ApiStatusZeroException('Download Catgeory not found');
                }
            } else {
                $downloadCategory = new DownloadCategory();
            }

            $downloadCategory->name = $name;
            $downloadCategory->slug = createSlug('download_categories', $request->name, $id);
            $downloadCategory->status = $status ?? 1;
            $downloadCategory->save();

            $this->response['msg'] = 'Download Catgeory Data saved successfully!';
            return response()->json($this->response);
        });
    }

    function getdownloadCategory(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $downloadCategory = DownloadCategory::where('id', $id)->first();

            if (!$downloadCategory) {
                throw new ApiStatusZeroException('Download Catgeory not found!');
            }

            $this->response['data'] = $downloadCategory;
            return response()->json($this->response);
        });
    }

    function downloadCategorydelete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $downloadCategory = DownloadCategory::find($id);
            if (!$downloadCategory) {
                throw new ApiStatusZeroException('Download Catgeory not found');
            }
            $downloadCategory->delete();
            $this->response['msg'] = 'Download Catgeory deleted successfully';
            return response()->json($this->response);
        });
    }

    function downloadList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = (int) ($request->page ?? 1);
            $perPage = (int) ($request->per_page ?? 25);
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = Download::with('downloadCategory')->orderBy('id', 'desc');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhereHas('downloadCategory', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', '%' . $search . '%');
                        });
                });
            }

            if ($status !== null && $status !== '') {
                $query->where('status', $status);
            }

            $numRows = (clone $query)->count();
            $list = $query->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => (int) ceil($numRows / $perPage),
                'list' => $list,
            ];

            return response()->json($this->response);
        });
    }

    function downloadSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->id;

            $rules = [
                'title' => 'required|max:255',
                'download_category_id' => 'required|exists:download_categories,id',
                'status' => 'required|in:0,1',
            ];

            if (!$id) {
                $rules['image'] = 'required|string';
                $rules['file'] = 'required|string';
            } else {
                $rules['image'] = 'nullable|string';
                $rules['file'] = 'nullable|string';
            }

            $request->validate($rules);

            if ($id) {
                $download = Download::find($id);
                if (!$download) {
                    throw new ApiStatusZeroException('Download not found');
                }
            } else {
                $download = new Download();
            }

            if (!$request->image && !$download->image) {
                throw ValidationException::withMessages(['image' => ['Image is required.']]);
            }

            if (!$request->file && !$download->file) {
                throw ValidationException::withMessages(['file' => ['File is required.']]);
            }

            $image = $request->image;
            if ($image) {
                $moveRes = resizeAndMoveImage($image, 'uploads/downloads', 'download');
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        'image' => [$moveRes['error']],
                    ]);
                }
                $download->image = $image;
            }

            $pdfFile = $request->file;
            if ($pdfFile) {
                $moveRes = moveImage('uploads/temp', 'uploads/downloads', $pdfFile);
                if (!$moveRes['success']) {
                    throw ValidationException::withMessages([
                        'file' => [$moveRes['error']],
                    ]);
                }
                $download->file = $pdfFile;
            }

            $download->title = $request->title;
            $download->download_category_id = $request->download_category_id;
            $download->status = $request->status;
            $download->save();

            $this->response['msg'] = 'Download saved successfully';
            return response()->json($this->response);
        });
    }

    function getdownload(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->get('id');
            $downloadCategory = Download::with('downloadCategory')->where('id', $id)->first();

            if (!$downloadCategory) {
                throw new ApiStatusZeroException('Download Catgeory not found!');
            }

            $this->response['data'] = $downloadCategory;
            return response()->json($this->response);
        });
    }

    function downloaddelete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $downloadCategory = Download::find($id);
            if (!$downloadCategory) {
                throw new ApiStatusZeroException('Download Catgeory not found');
            }
            $downloadCategory->delete();
            $this->response['msg'] = 'Download Catgeory deleted successfully';
            return response()->json($this->response);
        });
    }
}
