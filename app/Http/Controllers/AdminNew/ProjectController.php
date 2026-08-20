<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Donation;
use App\Models\DonationUtilization;
use App\Exceptions\ApiStatusZeroException;
use App\Models\Impact;

class ProjectController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->page ?? 1;
            $perPage = $request->per_page ?? 25;
            $offset = ($page - 1) * $perPage;
            $search = $request->search;
            $status = $request->status;

            $query = Project::with('projectcategory')->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('title', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                    $query->orWhere('sub_title', 'like', '%' . $search . '%');
                    $query->orWhere('entity_name', 'like', '%' . $search . '%');
                    $query->orWhere('entity_pan_no', 'like', '%' . $search . '%');
                    $query->orWhere('entity_registration_number', 'like', '%' . $search . '%');
                    $query->orWhere('bank_name', 'like', '%' . $search . '%');
                    $query->orWhere('branch_name', 'like', '%' . $search . '%');
                    $query->orWhere('ifsc_code', 'like', '%' . $search . '%');
                    $query->orWhere('location', 'like', '%' . $search . '%');
                });
            }

            if ($request->filled('status')) {
                $query->where('status', $status);
            }

            if ($request->filled('initiative_id')) {
                $query->where('initiative_id', $request->initiative_id);
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $projects = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $projects,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $project = Project::with('projectcategory')->find($id);
            if (!$project) {
                throw new ApiStatusZeroException('Project not found');
            }

            $data = $project->toArray();
            $data['impact'] = Impact::where('donation_id', $project->id)
                ->where('donation_type_id', 3)
                ->first();

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required|max:255',
                'budget' => 'nullable|numeric',
                'location' => 'nullable|max:255',
                'status' => 'required|in:0,1',
            ]);

            $id = $request->id;
            if ($id) {
                $project = Project::find($id);
                if (!$project) {
                    throw new ApiStatusZeroException('Project not found');
                }
            } else {
                $project = new Project();
            }

            if ($request->has('thumbnail_images')) {
                $thumbnail_images = $request->thumbnail_images ?? [];
                if (is_array($thumbnail_images) && count($thumbnail_images) > 0) {
                    $imageNames = [];
                    foreach ($thumbnail_images as $image) {
                        $moveRes = moveImage('uploads/temp', 'uploads/projects', $image);
                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }
                        $imageNames[] = $image;
                    }
                    $project->thumbnail_images = $imageNames;
                } else {
                    $project->thumbnail_images = [];
                }
            }

            if ($request->has('before_project_images')) {
                $before_project_images = $request->before_project_images ?? [];
                if (is_array($before_project_images) && count($before_project_images) > 0) {
                    $imageNames = [];
                    foreach ($before_project_images as $image) {
                        $moveRes = moveImage('uploads/temp', 'uploads/projects', $image);
                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }
                        $imageNames[] = $image;
                    }
                    $project->before_project_images = $imageNames;
                } else {
                    $project->before_project_images = [];
                }
            }

            if ($request->has('after_project_images')) {
                $after_project_images = $request->after_project_images ?? [];
                if (is_array($after_project_images) && count($after_project_images) > 0) {
                    $imageNames = [];
                    foreach ($after_project_images as $image) {
                        $moveRes = moveImage('uploads/temp', 'uploads/projects', $image);
                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }
                        $imageNames[] = $image;
                    }
                    $project->after_project_images = $imageNames;
                } else {
                    $project->after_project_images = [];
                }
            }

            $primary_image = $request->primary_image;
            if ($primary_image) {
                $moveRes = moveImage('uploads/temp', 'uploads/projects', $primary_image);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $project->primary_image = $primary_image;
            }

            if ($request->has('thambnail_image')) {
                $thambnail_image = $request->thambnail_image;
                if ($thambnail_image) {
                    $moveRes = moveImage('uploads/temp', 'uploads/projects', $thambnail_image);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $project->thambnail_image = $thambnail_image;
                } else {
                    $project->thambnail_image = null;
                }
            }

            $project->fill([
                'initiative_id' => $request->input('initiative_id') ?: null,
                'title' => $request->title,
                'sub_title' => $request->sub_title,
                'slug' => createSlug('projects', $request->title, $id),
                'location' => $request->location,
                'description' => $request->description,
                'project_category_id' => $request->project_category_id ?: null,
                'budget' => $request->budget,
                'status' => (int) $request->status,
                'start_date' => $request->start_date ?: null,
            ]);
            $project->save();

            $this->response['msg'] = 'Project saved successfully';
            return response()->json($this->response);
        });
    }

    function completionDetails(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'after_project_images' => 'nullable|array',
                'primary_image' => 'nullable|string',
            ]);

            $id = $request->id;
            $project = Project::find($id);
            if (!$project) {
                throw new ApiStatusZeroException('Project not found');
            }

            $after_project_images = $request->after_project_images;
            if ($after_project_images && is_array($after_project_images)) {
                $imageNames = [];
                foreach ($after_project_images as $image) {
                    $moveRes = moveImage('uploads/temp', 'uploads/projects', $image);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $imageNames[] = $image;
                }
                $project->after_project_images = $imageNames;
            }

            $thankyou_video = $request->thankyou_video;
            if ($thankyou_video) {
                $moveRes = moveImage('uploads/temp', 'uploads/projects/videos', $thankyou_video);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $project->thankyou_video = $thankyou_video;
            }

            $feedback_video = $request->feedback_video;
            if ($feedback_video) {
                $moveRes = moveImage('uploads/temp', 'uploads/projects/videos', $feedback_video);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $project->feedback_video = $feedback_video;
            }

            $primary_image = $request->primary_image;
            if ($primary_image) {
                $moveRes = moveImage('uploads/temp', 'uploads/projects', $primary_image);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $project->primary_image = $primary_image;
            }

            $project->save();
            storeProjectInImpact($project);

            $this->response['msg'] = 'Project saved successfully';
            return response()->json($this->response);
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $project = Project::find($id);
            if (!$project) {
                throw new ApiStatusZeroException('Project not found');
            }
            $project->delete();
            $this->response['msg'] = 'Project deleted successfully';
            return response()->json($this->response);
        });
    }

    function projectOverview(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $totalAmount = DonationUtilization::where('donation_type_id', 3)->where('donation_id', $id)->sum('amount');
            $recentDonationUtilizations = DonationUtilization::with('paymentType')->where('donation_type_id', 3)->where('donation_id', $id)->orderBy('created_at', 'desc')->limit(5)->get();

            $this->response['data'] = [
                'recent_donation_utilizations' => $recentDonationUtilizations,
                'total_amount' => $totalAmount,
            ];
            return response()->json($this->response);
        });
    }

    public function updatePublishStatus(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->id;

            $project = Project::find($id);
            if (!$project) {
                throw new ApiStatusZeroException('Project not found');
            }
            $project->published_to_impact = $project->published_to_impact ? 0 : 1;
            $project->save();

            $impact = Impact::where('donation_id', $project->id)->where('donation_type_id', 3)->first();

            if ($impact) {
                $impact->is_published = $impact->is_published ? 0 : 1;
                $impact->save();
            }

            $this->response['msg'] = 'Project publish status updated';
            return response()->json($this->response);
        });
    }
}
