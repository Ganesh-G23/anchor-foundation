<?php

namespace App\Http\Controllers\Frontend;

use App\Exceptions\ApiStatusZeroException;
use App\Http\Controllers\Controller;
use App\Models\CauseApplication;
use App\Models\CauseApplicationCategory;
use App\Models\CauseApplicationQuotation;
use App\Models\CauseApplicationStatus;
use App\Models\EntityRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CauseCreatedMail;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CauseApplicationController extends Controller
{
    function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $search = $request->input('search', '');
            $offset = ($page - 1) * $perPage;

            $query = CauseApplication::with(['causeApplicationCategories.causeCategory'])
                ->orderBy('created_at', 'desc');

            if ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                    $query->orWhere('description', 'like', '%' . $search . '%');
                });
            }

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $query->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'search' => $search,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];

            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    // function store(Request $request)
    // {
    //     return handleApiRequest(function () use ($request) {
    //         $user = $request->user();
    //         $entityRegistrationId = $user->id;

    //         $entityRegistration = EntityRegistration::where('id', $entityRegistrationId)->first();
    //         if (!$entityRegistration) {
    //             throw new ApiStatusZeroException('Entity registration not found');
    //         }

    //         if (!$entityRegistration->approved_at) {
    //             throw new ApiStatusZeroException('Your registration is not approved yet. Please wait for approval.');
    //         }

    //         // Step 1: Basic Information
    //         try {
    //             $request->validate([
    //                 'cause_category_ids' => 'required|array',
    //                 'cause_category_ids.*' => 'required|exists:cause_categories,id',
    //                 'name' => 'required|string|max:255',
    //                 'description' => 'required|string',
    //             ]);
    //         } catch (\Illuminate\Validation\ValidationException $e) {
    //             return response()->json([
    //                 'success' => false,
    //                 'errors' => formatErrors($e->errors()),
    //                 'error_step' => 0,
    //             ]);
    //         }

    //         // Step 2: Financial Details
    //         try {
    //             $request->validate([
    //                 'amount' => 'required|numeric|min:0',
    //                 'quotations' => 'array',
    //                 'quotations.*.provider_name' => 'nullable|string|max:255',
    //                 'quotations.*.contact_number' => 'nullable|required_with:quotations.*.provider_name|string|max:255',
    //                 'quotations.*.amount' => 'nullable|required_with:quotations.*.provider_name|numeric|min:0',
    //                 'quotations.*.attachments' => 'nullable|array',
    //                 'quotations.*.attachments.*' => 'nullable|string',
    //             ]);
    //         } catch (\Illuminate\Validation\ValidationException $e) {
    //             return response()->json([
    //                 'success' => false,
    //                 'errors' => formatErrors($e->errors()),
    //                 'error_step' => 1,
    //             ]);
    //         }

    //         // Step 3: Additional Details
    //         try {
    //             $request->validate([
    //                 'photos' => 'nullable|array',
    //                 'photos.*' => 'nullable|string',
    //                 'special_appeal' => 'nullable|string',
    //                 'deadline' => 'nullable|date',
    //             ]);
    //         } catch (\Illuminate\Validation\ValidationException $e) {
    //             return response()->json([
    //                 'success' => false,
    //                 'errors' => formatErrors($e->errors()),
    //                 'error_step' => 3,
    //             ]);
    //         }

    //         // Step 4: Location Details
    //         try {
    //             $request->validate([
    //                 'latitude' => 'nullable|numeric|between:-90,90',
    //                 'longitude' => 'nullable|numeric|between:-180,180',
    //             ]);
    //         } catch (\Illuminate\Validation\ValidationException $e) {
    //             return response()->json([
    //                 'success' => false,
    //                 'errors' => formatErrors($e->errors()),
    //                 'error_step' => 4,
    //             ]);
    //         }

    //         $id = $request->id;

    //         if ($id) {
    //             if ($request->cause_application_status_id == CauseApplicationStatus::APPROVED) {
    //                 throw new ApiStatusZeroException('Cause application is already approved');
    //             }
    //             $causeApplication = CauseApplication::find($id);
    //             if (!$causeApplication) {
    //                 throw new ApiStatusZeroException('Cause application not found');
    //             }
    //         } else {
    //             $causeApplication = new CauseApplication();
    //             // Generate unique UID for new cause applications
    //             $causeApplication->uid = generateCauseApplicationUid();
    //         }

    //         $photos = $request->photos;
    //         if ($photos && is_array($photos)) {
    //             $photoNames = [];
    //             foreach ($photos as $index => $photo) {
    //                 $moveRes = resizeAndMoveImage($photo, 'uploads/cause_applications', 'cause');
    //                 if (!$moveRes['success']) {
    //                     throw ValidationException::withMessages([
    //                         "photos.{$index}" => [$moveRes['error']],
    //                     ]);
    //                 }
    //                 $photoNames[] = $photo;
    //             }
    //             $causeApplication->photos = $photoNames;
    //         }

    //         // $after_photos = $request->after_photos;
    //         // if ($after_photos && is_array($after_photos)) {
    //         //     $afterPhotoNames = [];
    //         //     foreach ($after_photos as $photo) {
    //         //         $moveRes = moveImage('uploads/temp', 'uploads/cause_applications', $photo);
    //         //         if (!$moveRes['success']) {
    //         //             throw new ApiStatusZeroException($moveRes['error']);
    //         //         }
    //         //         $afterPhotoNames[] = $photo;
    //         //     }
    //         //     $causeApplication->photos = $afterPhotoNames;
    //         // }

    //         $photo = $request->photo;
    //         if ($photo) {
    //             $moveRes = resizeAndMoveImage($photo, 'uploads/cause_applications', 'cause');
    //             if (!$moveRes['success']) {
    //                 throw new ApiStatusZeroException($moveRes['error']);
    //             }
    //             $causeApplication->photo = $photo;
    //         }

    //         $thumbnailImage = $request->thumbnail_image;
    //         if ($thumbnailImage) {
    //             $moveRes = resizeAndMoveImage($thumbnailImage, 'uploads/cause_applications', 'cause');
    //             if (!$moveRes['success']) {
    //                 throw new ApiStatusZeroException($moveRes['error']);
    //             }
    //             $causeApplication->thumbnail_image = $thumbnailImage;
    //         }

    //         // $causeApplication->cause_category_ids = $request->cause_category_ids;
    //         $causeApplication->entity_registration_id = $entityRegistrationId;
    //         $causeApplication->name = $request->name;
    //         $causeApplication->slug = createSlug('cause_applications', $request->name, $causeApplication->id);
    //         $causeApplication->description = $request->description;
    //         $causeApplication->amount = $request->amount;
    //         $causeApplication->total_amount = $request->amount;
    //         $causeApplication->commission_percentage = 0;
    //         $causeApplication->special_appeal = $request->special_appeal;
    //         $causeApplication->deadline = $request->deadline;
    //         $causeApplication->latitude = $request->latitude;
    //         $causeApplication->longitude = $request->longitude;
    //         $causeApplication->cause_application_status_id = CauseApplicationStatus::PENDING_FOR_REVIEW;
    //         $causeApplication->save();

    //         CauseApplicationQuotation::where('cause_application_id', $causeApplication->id)->delete();

    //         foreach ($request->quotations as $quotation) {
    //             if (!$quotation['provider_name']) {
    //                 continue;
    //             }
    //             $quotationId = $quotation['id'] ?? null;
    //             if ($quotationId) {
    //                 $causeApplicationQuotation = CauseApplicationQuotation::withTrashed()->find($quotationId);
    //                 if (!$causeApplicationQuotation) {
    //                     throw new ApiStatusZeroException('Something went wrong. Invalid data found.');
    //                 }
    //                 $causeApplicationQuotation->restore();
    //             } else {
    //                 $causeApplicationQuotation = new CauseApplicationQuotation();
    //                 $causeApplicationQuotation->cause_application_id = $causeApplication->id;
    //             }

    //             // Handle attachments (PDF files)
    //             $attachments = $quotation['attachments'] ?? [];
    //             if ($attachments && is_array($attachments) && count($attachments) > 0) {
    //                 $attachmentNames = [];
    //                 foreach ($attachments as $attachment) {
    //                     if ($attachment) {
    //                         $moveRes = moveImage('uploads/temp', 'uploads/cause_applications/quotations', $attachment);
    //                         if (!$moveRes['success']) {
    //                             throw new ApiStatusZeroException($moveRes['error']);
    //                         }
    //                         $attachmentNames[] = $attachment;
    //                     }
    //                 }
    //                 $causeApplicationQuotation->attachments = $attachmentNames;
    //             } else {
    //                 // Set empty array if no attachments provided
    //                 $causeApplicationQuotation->attachments = [];
    //             }

    //             $causeApplicationQuotation->provider_name = $quotation['provider_name'];
    //             $causeApplicationQuotation->contact_number = $quotation['contact_number'];
    //             $causeApplicationQuotation->amount = $quotation['amount'];
    //             $causeApplicationQuotation->status = 'pending';
    //             $causeApplicationQuotation->save();
    //         }

    //         $causeCategoryIds = $request->cause_category_ids;

    //         CauseApplicationCategory::where('cause_application_id', $causeApplication->id)->delete();
    //         foreach ($causeCategoryIds as $causeCategoryId) {
    //             $causeApplicationCategory = new CauseApplicationCategory();
    //             $causeApplicationCategory->cause_application_id = $causeApplication->id;
    //             $causeApplicationCategory->cause_category_id = $causeCategoryId;
    //             $causeApplicationCategory->save();
    //         }

    //         // Send email to creator
    //         Mail::send(new CauseCreatedMail($causeApplication, $entityRegistration->email, $entityRegistration->name, false));

    //         // Send email to all admins
    //         $admins = User::where('status', 1)->get();
    //         foreach ($admins as $admin) {
    //             Mail::send(new CauseCreatedMail($causeApplication, $admin->email, $admin->name, true));
    //         }

    //         $this->response['msg'] = 'Cause application created successfully. Please wait for approval.';
    //         $this->response['data'] = $causeApplication;
    //         return response()->json($this->response);
    //     });
    // }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $causeApplication = CauseApplication::find($id);

            if (!$causeApplication) {
                throw new ApiStatusZeroException('Cause application not found');
            }

            $causeApplication->load(['causeApplicationCategories.causeCategory']);

            $this->response['data'] = $causeApplication;
            return response()->json($this->response);
        });
    }
}
