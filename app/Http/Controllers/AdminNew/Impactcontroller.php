<?php

namespace App\Http\Controllers\AdminNew;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseApplication;
use App\Models\DonationUtilization;
use App\Models\Impact;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as Pdf;

class Impactcontroller extends Controller
{
    public function save(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $user = $request->user();
            $userId = $user->id;

            $request->validate([
                'title' => 'nullable|string',
                'primary_image' => 'nullable|string',
                'before_images' => 'nullable|array',
                'after_images' => 'nullable|array',
                'thankyou_video' => 'nullable|string',
                'feedback_video' => 'nullable|string',
            ]);

            $donationId = $request->input('donation_id');
            $donationTypeId = $request->input('donation_type_id');
            $id = $request->id;
            if ($id) {
                $impact = Impact::find($id);
                if (!$impact) {
                    throw new ApiStatusZeroException('InitiativesExpenses not found');
                }
            } else {
                $impact = new Impact();
            }

            if ($donationTypeId === null || $donationTypeId === '') {
                $donationTypeId = $impact->exists ? $impact->donation_type_id : 1;
            }

            if (($donationId === null || $donationId === '') && $impact->exists) {
                $donationId = $impact->donation_id;
            }
            if ($request->has('primary_image')) {
                $primary_image = $request->primary_image;
                if ($primary_image) {
                    $moveRes = moveImage('uploads/temp', 'uploads/cause_applications', $primary_image);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $impact->primary_image = $primary_image;
                } else {
                    $impact->primary_image = null;
                }
            }

            if ($request->has('before_images')) {
                $before_images = $request->before_images ?? [];
                if (is_array($before_images) && count($before_images) > 0) {
                    $images = [];
                    foreach ($before_images as $image) {
                        $moveRes = moveImage('uploads/temp', 'uploads/cause_applications', $image);
                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }
                        $images[] = $image;
                    }
                    $impact->before_images = $images;
                } else {
                    $impact->before_images = [];
                }
            }

            if ($request->has('after_images')) {
                $after_images = $request->after_images ?? [];
                if (is_array($after_images) && count($after_images) > 0) {
                    $images = [];
                    foreach ($after_images as $image) {
                        $moveRes = moveImage('uploads/temp', 'uploads/cause_applications', $image);
                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }
                        $images[] = $image;
                    }
                    $impact->after_images = $images;
                } else {
                    $impact->after_images = [];
                }
            }

            if ($request->has('thankyou_video')) {
                $thankyou_video = $request->thankyou_video;
                if ($thankyou_video) {
                    $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/videos', $thankyou_video);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $impact->thankyou_video = $thankyou_video;
                } else {
                    $impact->thankyou_video = null;
                }
            }

            if ($request->has('feedback_video')) {
                $feedback_video = $request->feedback_video;
                if ($feedback_video) {
                    $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/videos', $feedback_video);
                    if (!$moveRes['success']) {
                        throw new ApiStatusZeroException($moveRes['error']);
                    }
                    $impact->feedback_video = $feedback_video;
                } else {
                    $impact->feedback_video = null;
                }
            }

            $impact->fill([
                'title' => $request->title ?? $impact->title,
                'description' => $request->description ?? $impact->description,
                'location' => $request->location ?? $impact->location,
                'short_description' => $request->short_description ?? $impact->short_description,
                'publish_date' => $request->publish_date ?: $impact->publish_date,
                'amount' => $request->amount ?? $impact->amount,
                'donation_id' => $donationId ?: null,
                'donation_type_id' => (int) $donationTypeId,
                'is_published' => 1,
                'published_by_id' => $userId,
            ]);
            $impact->save();

            $this->response['msg'] = 'Impact saved successfully';
            return response()->json($this->response);
        });
    }

    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = (int) ($request->page ?? 1);
            $perPage = (int) ($request->per_page ?? 25);
            $offset = ($page - 1) * $perPage;
            $search = $request->input('search', '');

            $query = Impact::query()->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('short_description', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%')
                        ->orWhere('location', 'like', '%' . $search . '%');
                });
            }

            $numRows = $query->count();
            $totalPages = (int) ceil($numRows / $perPage);
            $impacts = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $impacts,
            ];
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    public function get(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->id;
            $impact = Impact::find($id);
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }
            $this->response['data'] = $impact->toArray();
            return response()->json($this->response);
        });
    }

    public function delete(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $id = $request->id;
            $impact = Impact::find($id);
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }
            $impact->delete();
            $this->response['msg'] = 'Impact deleted successfully';
            return response()->json($this->response);
        });
    }

    public function generateCompletionPdf(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'impact_id' => 'required|integer',
            ]);
            $impactId = $request->impact_id;
            
            $impact = Impact::find($impactId);
            if (!$impact) {
                throw new ApiStatusZeroException('Impact not found');
            }

            $entity = null;
            if ($impact->donation_type_id == 1) {
                $entity = CauseApplication::find($impact->donation_id);
                $donationTypeId = $impact->donation_type_id;
                $pdfUrl = generateCompletionPdf($entity, $donationTypeId);
                // storeCauseInImpact($entity,$pdfUrl);
            } elseif ($impact->donation_type_id == 3) {
                $entity = Project::find($impact->donation_id);
                $donationTypeId = $impact->donation_type_id;
                $pdfUrl = generateCompletionPdf($entity, $donationTypeId);
                // storeProjectInImpact($entity,$pdfUrl);
            }

            $this->response['data'] = $pdfUrl;
            return response()->json($this->response);
        });
    }

    public function generateCompletionPdfTest(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            
            $donationId = 2;
            $donationTypeId = 3;

            $entity = null;
            if ($donationTypeId == 1) {
                $entity = CauseApplication::find($donationId);
            } elseif ($donationTypeId == 3) {
                $entity = Project::find($donationId);
            }

            if (!$entity) {
                throw new ApiStatusZeroException('Entity not found');
            }

            $utilizations = DonationUtilization::with('paymentType')
                    ->where('donation_type_id', $donationTypeId)
                    ->where('donation_id', $entity->id)
                    ->orderBy('utilization_date', 'asc')
                    ->get();
                    $entity->load('initiative');

                    // Calculate totals
                    $totalBudget = $entity->budget ?? 0;
                    $totalUtilized = $entity->utilized_amount ?? 0;
            
                    // Generate PDF
                    $pdf = Pdf::loadView('reports.completed-project', [
                        'project' => $entity,
                        'utilizations' => $utilizations,
                        'totalBudget' => $totalBudget,
                        'totalUtilized' => $totalUtilized,
                        'completionDate' => Carbon::now()->format('d M Y'),
                    ], [], [
                        'format' => 'A4',
                        'orientation' => 'P',
                        'margin_top' => 15,
                        'margin_bottom' => 15,
                        'margin_header' => 5,
                        'margin_footer' => 5,
                    ]);
                    
            return $pdf->stream('completed-project-' . $entity->id . '.pdf');
        });
    }
}
