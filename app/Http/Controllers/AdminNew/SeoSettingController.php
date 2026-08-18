<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CauseApplication;
use App\Exceptions\ApiStatusZeroException;
use App\Models\Project;

class SeoSettingController extends Controller
{
    function saveSeoSetting(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
               'cause_application_id' => 'required|exists:cause_applications,id',
               'seo_title' => 'nullable|string',
               'seo_description' => 'nullable|string',
               'seo_keywords' => 'nullable|string',
            ]);

            $causeApplicationId = $request->cause_application_id;
            $causeApplication = CauseApplication::find($causeApplicationId);
            if (!$causeApplication) {
                throw new ApiStatusZeroException('Cause Application not found');
            }

            $causeApplication->seo_title = $request->seo_title;
            $causeApplication->seo_description = $request->seo_description;
            $causeApplication->seo_keywords = $request->seo_keywords;
            $causeApplication->save();

            $this->response['msg'] = 'SEO settings saved successfully';  
            return response()->json($this->response);
        });
    }

    function saveProjectSeoSetting(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
               'project_id' => 'required|exists:projects,id',
               'seo_title' => 'nullable|string',
               'seo_description' => 'nullable|string',
               'seo_keywords' => 'nullable|string',
            ]);

            $projectId = $request->project_id;
            $project = Project::find($projectId);
            if (!$project) {
                throw new ApiStatusZeroException('Project not found');
            }

            $project->seo_title = $request->seo_title;
            $project->seo_description = $request->seo_description;
            $project->seo_keywords = $request->seo_keywords;
            $project->save();

            $this->response['msg'] = 'SEO settings saved successfully';  
            return response()->json($this->response);
        });
    }

}
