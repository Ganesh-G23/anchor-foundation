<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BannerType;
use App\Models\Categories;
use App\Models\CauseCategory;
use App\Models\DocumentType;
use App\Models\EmergencyCategory;
use App\Models\EntityCauseCategory;
use App\Models\EntityType;
use App\Models\NewsTag;
use App\Models\NewsCategory;
use App\Models\BlogCatgeory;
use App\Models\BlogsTag;
use App\Models\CauseApplication;
use App\Models\CauseApplicationStatus;
use App\Models\DonationType;
use App\Models\OrganizationType;
use App\Models\PaymentType;
use Illuminate\Http\Request;
use App\Models\CauseUtilizationPaymentType;
use App\Models\OurInitiative;
use App\Models\WebsiteSetting;
use App\Models\DownloadCategory;
use Illuminate\Support\Facades\Storage;

class CommonController extends Controller
{
    function uploadFiles(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'mp4', 'webm', 'ogg', 'mov'];

            // Validate the files
            $request->validate([
                'files' => 'required|array',
                'files.*' => ['required', 'file', 'mimes:' . implode(',', $allowedExtensions)],
            ], [
                'files.*.required' => 'Please upload at least one file.',
                'files.*.file' => 'The uploaded item must be a valid file.',
                'files.*.mimes' => 'Only files with the following extensions are allowed: ' . implode(', ', $allowedExtensions)
            ]);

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

    function entityTypes(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $entityTypes = EntityType::select('id', 'name', 'description')
                ->where('status', 1)
                ->get();

            $this->response['data'] = $entityTypes;
            return response()->json($this->response);
        });
    }

    function documentTypes(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $documentTypes = DocumentType::select('id', 'name', 'description')
                ->where('status', 1)
                ->get();

            $this->response['data'] = $documentTypes;
            return response()->json($this->response);
        });
    }

    function organizationTypes(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $organizationTypes = OrganizationType::select('id', 'name', 'description', 'entity_type_id')
                ->with('entityType')
                ->where('status', 1)
                ->get();

            $this->response['data'] = $organizationTypes;
            return response()->json($this->response);
        });
    }

    function causeCategories(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $causeCategories = CauseCategory::select('id', 'name', 'slug', 'description')
                ->where('status', 1)
                ->orderBy('sort_order', 'asc')
                ->get();

            $this->response['data'] = $causeCategories;
            return response()->json($this->response);
        });
    }

    function myCauseCategories(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $userId = $user->id;

            $causeCategories = EntityCauseCategory::where('entity_registration_id', $userId)
                ->where('status', 1)
                ->with('causeCategory')
                ->get();

            $this->response['data'] = $causeCategories->pluck('causeCategory');
            return response()->json($this->response);
        });
    }

    function emergencyCategories(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $emergencyCategories = EmergencyCategory::select('id', 'name', 'description')
                ->where('status', 1)
                ->get();

            $this->response['data'] = $emergencyCategories;
            return response()->json($this->response);
        });
    }

    function blogCategoriesList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $Categories = BlogCatgeory::get();
            $this->response['data'] = $Categories;
            return response()->json($this->response);
        });
    }

    function newsCategoriesList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $Categories = NewsCategory::where('status', 1)->get();
            $this->response['data'] = $Categories;
            return response()->json($this->response);
        });
    }

    function newsTagsList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $Tags = NewsTag::where('status', 1)->get();
            $this->response['data'] = $Tags;
            return response()->json($this->response);
        });
    }

    function blogTagsList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $Tags = BlogsTag::where('status', 1)->get();
            $this->response['data'] = $Tags;
            return response()->json($this->response);
        });
    }

    function paymentTypeList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $paymentTypes = CauseUtilizationPaymentType::where('status', 1)->get();
            $this->response['data'] = $paymentTypes;
            return response()->json($this->response);
        });
    }

    function websiteSettings(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $websiteSetting = WebsiteSetting::first();

            // $homeSliderCauses = CauseApplication::select('id', 'name', 'slug', 'photo')->where('home_slider_cause', 1)->get();
            // $homeSliderCauses = CauseApplication::select('id', 'name', 'slug', 'photo')->where('cause_application_status_id', CauseApplicationStatus::APPROVED)->orderBy('id', 'desc')->limit(3)->get();
            $homeSliderInitiatives = OurInitiative::select('id', 'title', 'slug', 'short_description', 'image')->where('home_slider_initiative', 1)->get();
            // $homeSliderCategories = CauseCategory::select('id', 'name', 'slug', 'description', 'icon')->where('show_on_home', 1)->get();

            $data = [
                // 'home_slider_causes' => $homeSliderCauses ?? [],
                'home_slider_initiatives' => $homeSliderInitiatives ?? [],
                // 'home_slider_categories' => $homeSliderCategories ?? [],
                'navbar_button_enabled' => $websiteSetting->navbar_button_enabled ?? 0,
                'navbar_button_text' => $websiteSetting->navbar_button_text ?? '',
                'navbar_button_url' => $websiteSetting->navbar_button_url ?? '',
                'navbar_strip_enabled' => $websiteSetting->navbar_strip_enabled ?? 0,
                'navbar_strip_text' => $websiteSetting->navbar_strip_text ?? '',
                'navbar_strip_url' => $websiteSetting->navbar_strip_url ?? '',
                'first_paragraph_title' => $websiteSetting->first_paragraph_title ?? '',
                'first_paragraph_subtitle' => $websiteSetting->first_paragraph_subtitle ?? '',
                'second_paragraph_title' => $websiteSetting->second_paragraph_title ?? '',
                'second_paragraph_subtitle' => $websiteSetting->second_paragraph_subtitle ?? '',
                'navbar_cause_enabled' => $websiteSetting->navbar_cause_enabled ?? 0,
                'navbar_impact_enabled' => $websiteSetting->navbar_impact_enabled ?? 0,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function donationTypeList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $listQuery = DonationType::orderBy('created_at', 'asc');
            $list = $listQuery->get();

            $data['list'] = $list;
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function downloadCategoryList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $downloadCategories = DownloadCategory::select('id', 'name', 'slug')
                ->where('status', 1)
                ->get();
            

            $this->response['data'] = $downloadCategories;
            return response()->json($this->response);
        });
    }
}
