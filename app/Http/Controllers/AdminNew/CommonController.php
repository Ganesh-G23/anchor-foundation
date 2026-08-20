<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\BannerType;
use App\Models\BlogsTag;
use App\Models\CauseApplicationStatus;
use App\Models\CauseCategory;
use App\Models\EmergencyCategory;
use App\Models\EntityRegistrationStatus;
use App\Models\EntityType;
use App\Models\CauseUtilizationPaymentType;
use App\Models\Module;
use App\Models\OrganizationType;
use App\Models\Role;
use App\Models\SpecialCategory;
use App\Models\CauseApplication;
use App\Models\NewsAuthor;
use App\Models\NewsCategory;
use App\Models\BookCategory;
use App\Models\AdditionalDonation;
use App\Models\BookTag;
use App\Models\BookAuthor;
use App\Models\NewsTag;
use App\Models\BlogCatgeory;
use App\Models\EventCategory;
use App\Models\EventTag;
use App\Models\Project;
use App\Models\DonationType;
use App\Models\OurInitiative;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CommonController extends Controller
{
    function uploadFiles(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'mp4', 'webm', 'ogg', 'mov'];

            // Validate the files
            $request->validate(
                [
                    'files' => 'required|array',
                    'files.*' => ['required', 'file', 'mimes:' . implode(',', $allowedExtensions)],
                ],
                [
                    'files.*.required' => 'Please upload at least one file.',
                    'files.*.file' => 'The uploaded item must be a valid file.',
                    'files.*.mimes' => 'Only files with the following extensions are allowed: ' . implode(', ', $allowedExtensions),
                ],
            );

            $data = [];
            $destinationPath = 'uploads/temp';

            if ($request->file('files')) {
                foreach ($request->file('files') as $key => $file) {
                    $path = $file->store($destinationPath, 'public');
                    $fileName = $file->hashName();
                    $data[] = ['filename' => $fileName, 'path' => Storage::disk('public')->url($path)];
                }
            }

            $this->response['data'] = ['list' => $data];
            return response()->json($this->response);
        });
    }

    function modules(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $modules = Module::select('id', 'name', 'slug', 'can_create', 'can_read', 'can_update', 'can_delete', 'can_import', 'can_export')->where('status', 1)->get();

            $this->response['data'] = $modules;
            return response()->json($this->response);
        });
    }

    function roles(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $roles = Role::select('id', 'name', 'slug')->where('status', 1)->get();

            $this->response['data'] = $roles;
            return response()->json($this->response);
        });
    }

    function entityTypes(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $entityTypes = EntityType::select('id', 'name', 'slug')->where('status', 1)->get();

            $this->response['data'] = $entityTypes;
            return response()->json($this->response);
        });
    }

    function entityRegistrationStatuses(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $entityRegistrationStatuses = EntityRegistrationStatus::select('id', 'name', 'code', 'color', 'color_class')->where('status', 1)->get();

            $this->response['data'] = $entityRegistrationStatuses;
            return response()->json($this->response);
        });
    }

    function causeApplicationStatuses(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $causeApplicationStatuses = CauseApplicationStatus::select('id', 'name', 'code', 'color', 'color_class')->where('status', 1)->get();

            $this->response['data'] = $causeApplicationStatuses;
            return response()->json($this->response);
        });
    }

    function emergencyCategories(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $emergencyCategories = EmergencyCategory::select('id', 'name')->where('status', 1)->get();

            $this->response['data'] = $emergencyCategories;
            return response()->json($this->response);
        });
    }

    function organizationTypes(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $organizationTypes = OrganizationType::select('id', 'name')->where('status', 1)->get();

            $this->response['data'] = $organizationTypes;
            return response()->json($this->response);
        });
    }

    function causeApplicationList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $approved = $request->input('approved', 1);
            $isCompleted = $request->input('is_completed', 0);
            $listQuery = CauseApplication::select('id', 'name', 'short_description', 'raised_amount', 'amount')->where('status', 1);
            $list = $listQuery->take(10)->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function initiativeList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = trim((string) $request->get('search', ''));
            $listQuery = OurInitiative::select('id', 'title', 'slug')->where('status', 1)->orderBy('title', 'asc');
            if ($search !== '') {
                $listQuery->where('title', 'like', '%' . $search . '%');
            }
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function specialCategories(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = SpecialCategory::orderBy('created_at', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function newsCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = NewsCategory::orderBy('created_at', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function newsTagList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = NewsTag::orderBy('created_at', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function newsAuthorList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = NewsAuthor::orderBy('created_at', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function blogCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = BlogCatgeory::where('status', 1)->orderBy('created_at', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function blogTagList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = BlogsTag::orderBy('created_at', 'desc');
            $list = $listQuery->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }
    function bookCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $listQuery = BookCategory::orderBy('created_at', 'desc');
            if ($search) {
                $listQuery->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                });
            }
            $list = $listQuery->take(10)->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function bookTagList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $listQuery = BookTag::orderBy('created_at', 'desc');
            if ($search) {
                $listQuery->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                });
            }
            $list = $listQuery->take(10)->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function bookAuthorList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $listQuery = BookAuthor::orderBy('created_at', 'desc');
            if ($search) {
                $listQuery->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                });
            }
            $list = $listQuery->take(10)->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function projectList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $initiativeId = $request->input('initiative_id', '');
            $listQuery = Project::orderBy('created_at', 'desc');
            if ($search) {
                $listQuery
                    ->where(function ($query) use ($search) {
                        $query->where('title', 'like', '%' . $search . '%');
                        $query->orWhere('sub_title', 'like', '%' . $search . '%');
                        $query->orWhere('description', 'like', '%' . $search . '%');
                        $query->orWhere('location', 'like', '%' . $search . '%');
                    })
                    ->take(10);
            }

            if ($initiativeId) {
                $listQuery = Project::where('initiative_id', $initiativeId);
            }
            $list = $listQuery->take(10)->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function eventCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $listQuery = EventCategory::orderBy('created_at', 'desc');
            if ($search) {
                $listQuery->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                });
            }
            $list = $listQuery->take(10)->get();
            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function eventTagList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $search = $request->input('search', '');
            $listQuery = EventTag::orderBy('created_at', 'desc');
            if ($search) {
                $listQuery->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                });
            }
            $list = $listQuery->take(10)->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function CauseCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = CauseCategory::orderBy('name', 'desc');
            $list = $listQuery->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function projectCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = ProjectCategory::orderBy('name', 'desc');
            $list = $listQuery->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function bannerTypes()
    {
        return handleApiRequest(function () {
            $bannerTypes = BannerType::where('status', 1)->get();
            $this->response['data'] = $bannerTypes;
            return response()->json($this->response);
        });
    }

    function donationTypeList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = DonationType::where('deleted_at', null)->orderBy('created_at', 'asc');
            $list = $listQuery->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function paymentTypeList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = CauseUtilizationPaymentType::orderBy('created_at', 'asc');
            $list = $listQuery->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function donationCampaignList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = AdditionalDonation::orderBy('created_at', 'asc');
            $list = $listQuery->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }
}
