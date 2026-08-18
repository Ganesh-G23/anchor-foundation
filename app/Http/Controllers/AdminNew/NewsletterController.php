<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;

            $query = Newsletter::select('id', 'email', 'created_at')->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('email', 'like', '%' . $search . '%');
                });
            }

            $numRows = (clone $query)->count();
            $totalPages = ceil($numRows / $perPage);
            $newsletters = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $newsletters,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    public function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $newsletter = Newsletter::find($id);
            if (!$newsletter) throw new ApiStatusZeroException('Newsletter not found');
            $newsletter->delete();
            $this->response['data'] = $newsletter;
            return response()->json($this->response);
        });
    }
}
