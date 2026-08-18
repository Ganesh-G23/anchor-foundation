<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\DonationUtilization;
use App\Exceptions\ApiStatusZeroException;

class WebProjectController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;

            $currentProjects = Project::whereDate('start_date', '>', now())->where('status', 1)->orderBy('created_at', 'desc');

            $pastProjects = Project::whereDate('start_date', '<=', now())->where('status', 1)->orderBy('created_at', 'desc');
            $pastProjects = $pastProjects->offset($offset)->limit($perPage)->get();
            $currentProjects = $currentProjects->offset($offset)->limit($perPage)->get();
            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $currentProjects->count() + $pastProjects->count(),
                'total_pages' => ceil(($currentProjects->count() + $pastProjects->count()) / $perPage),
                'currentProjects' => $currentProjects,
                'pastProjects' => $pastProjects,
            ];
            return response()->json($this->response);
        });
    }

    public function get(Request $request, $slug)
    {
        return handleApiRequest(function () use ($request, $slug) {
            $project = Project::with('projectcategory')->where('status', 1)->where('slug', $slug)->first();
            if (!$project) {
                throw new ApiStatusZeroException('Project not found');
            }

            $this->response['data'] = [
                'project' => $project,
            ];
            return response()->json($this->response);
        });
    }
}
