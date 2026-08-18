<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonationUtilization;
use App\Exceptions\ApiStatusZeroException;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\CauseApplication;
use App\Models\OurInitiative;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class WebDonationUtilizationController extends Controller
{
    public function list(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $causeId = $request->input('cause_id');
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;

            $causeUtilization = DonationUtilization::with('paymentType')->select('id', 'donation_type_id', 'donation_id', 'amount', 'utilization_date', 'title', 'description', 'attachments', 'payment_type_id', 'payment_reference_no')->where('donation_type_id', 1)->where('donation_id', $causeId)->orderBy('created_at', 'desc');
            
            $numRows = $causeUtilization->count();
            $totalPages = ceil($numRows / $perPage);
            $list = $causeUtilization->offset($offset)->limit($perPage)->get();

            $this->response['data'] = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $list,
            ];
            return response()->json($this->response);
        });
    }

    public function get(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $causeUtilization = DonationUtilization::find($id);
            if (!$causeUtilization) {
                throw new ApiStatusZeroException('Cause Utilization not found');
            }
            $this->response['data'] = [
                'causeUtilization' => $causeUtilization,
            ];
            return response()->json($this->response);
        });
    }

    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'amount' => 'required|numeric|min:0',
                'donation_type_id' => 'required|in:1,2,3,4,5,6,7',
                'donation_id' => 'required',
                'utilization_date' => 'required',
                'payment_type_id' => 'required',
                'payment_reference_no' => 'required_unless:payment_type_id,2',
            ]);

            DB::beginTransaction();

            try {
                $id = $request->id;
                $oldAmount = 0;
                $isUpdate = false;
                $oldDonationTypeId = null;
                $oldDonationId = null;

                if ($id) {
                    $utilization = DonationUtilization::find($id);
                    if (!$utilization) {
                        throw new ApiStatusZeroException('Donation Utilization not found');
                    }
                    $oldAmount = $utilization->amount;
                    $oldDonationTypeId = $utilization->donation_type_id;
                    $oldDonationId = $utilization->donation_id;
                    $isUpdate = true;
                } else {
                    $utilization = new DonationUtilization();
                }

                $attachments = $request->attachments;

                if ($attachments && is_array($attachments)) {
                    $attachmentNames = [];
                    foreach ($attachments as $attachment) {
                        $moveRes = moveImage('uploads/temp', 'uploads/donationutilization', $attachment);

                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }

                        $attachmentNames[] = $attachment;
                    }

                    $utilization->attachments = $attachmentNames;
                }

                $utilization->title = $request->title;
                $utilization->utilization_date = $request->utilization_date;
                $utilization->description = $request->description;
                $utilization->donation_type_id = $request->donation_type_id;
                $utilization->donation_id = $request->donation_id;
                $utilization->payment_type_id = $request->payment_type_id;
                $utilization->payment_reference_no = $request->payment_reference_no;
                $utilization->save();

                $donationTypeId = $request->donation_type_id;

                if (!$id) {
                    $utilization->amount = $request->amount;
                    $utilization->save();

                    if ($donationTypeId == 1) {
                        // Cause: Update cause utilization amounts
                        $this->updateCauseUtilizationAmounts($request->donation_id, $request->amount);
                    }

                    if ($donationTypeId == 2) {
                        // Initiative: Update initiative utilization amounts
                        $this->updateInitiativeUtilizationAmounts($request->donation_id, $request->amount);
                    }

                    if ($donationTypeId == 3) {
                        // Project: Update project utilization amounts
                        $this->updateProjectUtilizationAmounts($request->donation_id, $request->amount);
                    }
                }

                // If updating and donation type or ID changed, reverse old amounts first
                // $typeOrIdChanged = false;
                // if ($isUpdate && ($oldDonationTypeId != $donationTypeId || $oldDonationId != $request->donation_id)) {
                //     $this->reverseAmountUpdate($oldDonationTypeId, $oldDonationId, $oldAmount);
                //     $typeOrIdChanged = true;
                // }

                // Update amounts based on donation type
                // If type/ID changed, treat as new entry (pass false for isUpdate)
                // $shouldTreatAsNew = $typeOrIdChanged;
                // if ($donationTypeId == 1) {
                //     // Cause: Update CauseApplication remaining_amount
                //     $this->updateCauseUtilizationAmounts($request->donation_id, $request->amount);
                //     // $this->updateCauseAmounts($request->donation_id, $request->amount, $isUpdate && !$shouldTreatAsNew, $shouldTreatAsNew ? 0 : $oldAmount);
                // } elseif ($donationTypeId == 2) {
                //     // Initiative: Update OurInitiative
                //     $this->updateInitiativeAmounts($request->donation_id, $request->amount, $isUpdate && !$shouldTreatAsNew, $shouldTreatAsNew ? 0 : $oldAmount);
                // } elseif ($donationTypeId == 3) {
                //     // Project: Update Project amounts
                //     $this->updateProjectAmounts($request->donation_id, $request->amount, $isUpdate && !$shouldTreatAsNew, $shouldTreatAsNew ? 0 : $oldAmount);
                // }

                DB::commit();

                $this->response['msg'] = 'Donation Utilization saved successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to save donation utilization: ' . $e->getMessage());
            }
        });
    }

    private function updateCauseUtilizationAmounts($causeId, $amount)
    {
        $cause = CauseApplication::find($causeId);
        $totalSettledAmount = $cause->settled_amount;
        $totalUtilizedAmount = $cause->utilized_amount;

        if ($totalUtilizedAmount == $totalSettledAmount) {
            throw new ApiStatusZeroException('Cause has already been completed. You cannot add utilization.');
        }

        if ($amount + $totalUtilizedAmount > $totalSettledAmount) {
            throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . ($totalSettledAmount - $totalUtilizedAmount));
        }

        $cause->increment('utilized_amount', $amount);

        if ($amount + $totalUtilizedAmount == $totalSettledAmount) {
            // todo: Complete cause
            $cause->is_utilized = 1;
            $cause->is_completed = 1;
            $cause->save();

            // Generate PDF when cause is completed
            $pdfUrl = generateCompletionPdf($cause, 1);

            // Store cause data in impact table after completion with PDF URL
            storeCauseInImpact($cause, $pdfUrl);
        }
    }

    private function updateInitiativeUtilizationAmounts($initiativeId, $amount)
    {
        $initiative = OurInitiative::find($initiativeId);
        if (!$initiative) {
            throw new ApiStatusZeroException('Initiative not found');
        }

        $totalUtilizedAmount = $initiative->utilized_amount;

        if ($totalUtilizedAmount == $initiative->raised_amount) {
            throw new ApiStatusZeroException('Initiative has already been completed. You cannot add utilization.');
        }

        if ($amount + $totalUtilizedAmount > $initiative->raised_amount) {
            throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . ($initiative->raised_amount - $totalUtilizedAmount));
        }

        $initiative->increment('utilized_amount', $amount);
    }

    private function updateProjectUtilizationAmounts($projectId, $amount)
    {
        $project = Project::lockForUpdate()->find($projectId);

        if (!$project) {
            throw new ApiStatusZeroException('Project not found');
        }

        $utilizedAmount = $project->utilized_amount ?? 0;
        $budget = $project->budget ?? 0;

        $remainingAmount = $budget - $utilizedAmount;

        if ($remainingAmount < $amount) {
            throw new ApiStatusZeroException('Insufficient remaining amount. Available: ' . $remainingAmount);
        }

        $project->utilized_amount = $utilizedAmount + $amount;
        $project->remaining_amount = $budget - $project->utilized_amount;

        if ($project->budget == $project->utilized_amount) {
            $project->is_completed = 1;
            $project->is_closed = 1;
        }

        $project->save();
        if ($project->budget == $project->utilized_amount) {
            storeProjectInImpact($project);

            // Generate PDF when project is completed
            // generateCompletionPdf($project, 3);
        }
    }

    // private function updateCauseAmounts($causeId, $amount, $isUpdate, $oldAmount)
    // {
    //     $cause = CauseApplication::find($causeId);
    //     if (!$cause) {
    //         throw new ApiStatusZeroException('Cause not found');
    //     }

    //     // Initialize remaining_amount if null
    //     if ($cause->remaining_amount === null) {
    //         $cause->remaining_amount = $cause->raised_amount ?? 0;
    //         $cause->settled_amount = $cause->settled_amount ?? 0;
    //         $cause->utilized_amount = $cause->utilized_amount ?? 0;
    //         $cause->save();
    //     }

    //     if ($isUpdate) {
    //         // Calculate difference for update
    //         $amountDiff = $amount - $oldAmount;
    //         $newRemainingAmount = $cause->remaining_amount - $amountDiff;

    //         // Validate that remaining_amount doesn't go negative
    //         if ($newRemainingAmount < 0) {
    //             DB::rollBack();
    //             throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $cause->remaining_amount);
    //         }

    //         $cause->increment('settled_amount', $amountDiff);
    //         $cause->increment('utilized_amount', $amountDiff);
    //         $cause->decrement('remaining_amount', $amountDiff);
    //     } else {
    //         // For new utilization, validate remaining_amount
    //         if ($cause->remaining_amount < $amount) {
    //             DB::rollBack();
    //             throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $cause->remaining_amount);
    //         }

    //         $cause->increment('settled_amount', $amount);
    //         $cause->increment('utilized_amount', $amount);
    //         $cause->decrement('remaining_amount', $amount);
    //     }

    //     $cause->refresh();
    //     if ($cause->settled_amount == $cause->utilized_amount) {
    //         $cause->is_utilized = 1;
    //         $cause->is_completed = 1;
    //         $cause->save();

    //         // Store cause data in impact table after completion
    //         storeCauseInImpact($cause);
    //     }
    // }

    // private function updateInitiativeAmounts($initiativeId, $amount, $isUpdate, $oldAmount)
    // {
    //     $initiative = OurInitiative::find($initiativeId);
    //     if (!$initiative) {
    //         throw new ApiStatusZeroException('Initiative not found');
    //     }

    //     if ($isUpdate) {
    //         // Calculate difference for update
    //         $amountDiff = $amount - $oldAmount;
    //         $newRemainingAmount = $initiative->remaining_amount - $amountDiff;

    //         // Validate that remaining_amount doesn't go negative
    //         if ($newRemainingAmount < 0) {
    //             DB::rollBack();
    //             throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $initiative->remaining_amount);
    //         }

    //         $initiative->increment('utilized_amount', $amountDiff);
    //         $initiative->decrement('remaining_amount', $amountDiff);
    //     } else {
    //         // For new utilization, validate remaining_amount
    //         if ($initiative->remaining_amount < $amount) {
    //             DB::rollBack();
    //             throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $initiative->remaining_amount);
    //         }

    //         $initiative->increment('utilized_amount', $amount);
    //         $initiative->decrement('remaining_amount', $amount);
    //     }
    // }

    // private function updateProjectAmounts($projectId, $amount, $isUpdate, $oldAmount)
    // {
    //     $project = Project::find($projectId);
    //     if (!$project) {
    //         throw new ApiStatusZeroException('Project not found');
    //     }

    //     // Initialize remaining_amount if null
    //     if ($project->remaining_amount === null) {
    //         $project->remaining_amount = $project->raised_amount ?? 0;
    //         $project->utilized_amount = $project->utilized_amount ?? 0;
    //         $project->save();
    //     }

    //     if ($isUpdate) {
    //         // Calculate difference for update
    //         $amountDiff = $amount - $oldAmount;
    //         $newRemainingAmount = $project->remaining_amount - $amountDiff;

    //         // Validate that remaining_amount doesn't go negative
    //         if ($newRemainingAmount < 0) {
    //             DB::rollBack();
    //             throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $project->remaining_amount);
    //         }

    //         $project->increment('utilized_amount', $amountDiff);
    //         $project->decrement('remaining_amount', $amountDiff);
    //     } else {
    //         // For new utilization, validate remaining_amount
    //         if ($project->remaining_amount < $amount) {
    //             DB::rollBack();
    //             throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $project->remaining_amount);
    //         }

    //         $project->increment('utilized_amount', $amount);
    //         $project->decrement('remaining_amount', $amount);
    //     }

    //     $project->refresh();
    //     if ($project->budget == $project->utilized_amount) {
    //         $project->is_completed = 1;
    //         $project->is_closed = 1;
    //         $project->save();
    //         // Store project data in impact table after completion
    //         storeProjectInImpact($project);
    //     }
    // }

    // private function reverseAmountUpdate($donationTypeId, $donationId, $amount)
    // {
    //     if ($donationTypeId == 1) {
    //         // Reverse cause amounts
    //         $cause = CauseApplication::find($donationId);
    //         if ($cause) {
    //             $cause->decrement('settled_amount', $amount);
    //             $cause->decrement('utilized_amount', $amount);
    //             $cause->increment('remaining_amount', $amount);
    //         }
    //     } elseif ($donationTypeId == 2) {
    //         // Reverse initiative amounts
    //         $initiative = OurInitiative::find($donationId);
    //         if ($initiative) {
    //             $initiative->decrement('utilized_amount', $amount);
    //             $initiative->increment('remaining_amount', $amount);
    //         }
    //     } elseif ($donationTypeId == 3) {
    //         // Reverse project amounts
    //         $project = Project::find($donationId);
    //         if ($project) {
    //             $project->decrement('utilized_amount', $amount);
    //             $project->increment('remaining_amount', $amount);
    //         }
    //     }
    // }

    /**
     * Generate PDF when cause or project is completed
     * 
     * @param mixed $entity CauseApplication or Project
     * @param int $donationTypeId 1 for Cause, 3 for Project
     * @return string|null PDF URL for causes, null for projects
     */

    /**
     * Generate PDF for completed cause
     * 
     * @param CauseApplication $cause
     * @param \Illuminate\Database\Eloquent\Collection $utilizations
     * @return string|null PDF full URL or null on failure
     */
    // private function generateCauseCompletionPdf($cause, $utilizations)
    // {
    //     try {
    //         // Load relationships
    //         $cause->load('entityRegistration', 'donations', 'causeApplicationCategories.causeCategory');

    //         // Calculate totals
    //         $totalRaised = $cause->settled_amount ?? 0;
    //         $totalUtilized = $cause->utilized_amount ?? 0;
    //         $totalDonors = $cause->donations()->count();

    //         // Generate PDF
    //         $pdf = Pdf::loadView('reports.completed-cause', [
    //             'cause' => $cause,
    //             'utilizations' => $utilizations,
    //             'totalRaised' => $totalRaised,
    //             'totalUtilized' => $totalUtilized,
    //             'totalDonors' => $totalDonors,
    //             'completionDate' => Carbon::now()->format('d M Y'),
    //         ]);

    //         $pdf->setPaper('A4', 'portrait');

    //         // Generate filename
    //         $filename = 'completed-cause-' . $cause->id . '-' . time() . '.pdf';
    //         $directory = 'uploads/completion-reports';

    //         // Create directory if it doesn't exist
    //         if (!Storage::disk('public')->exists($directory)) {
    //             Storage::disk('public')->makeDirectory($directory);
    //         }

    //         // Save PDF to storage
    //         $pdfPath = $directory . '/' . $filename;
    //         Storage::disk('public')->put($pdfPath, $pdf->output());

    //         // Get full URL
    //         $pdfUrl = Storage::disk('public')->url($pdfPath);

    //         Log::info('Completion PDF generated for cause', [
    //             'cause_id' => $cause->id,
    //             'pdf_path' => $pdfPath,
    //             'pdf_url' => $pdfUrl,
    //         ]);

    //         return $pdfUrl;
    //     } catch (\Exception $e) {
    //         Log::error('Failed to generate cause completion PDF', [
    //             'cause_id' => $cause->id,
    //             'error' => $e->getMessage(),
    //         ]);
    //         return null;
    //     }
    // }

    /**
     * Generate PDF for completed project
     * 
     * @param Project $project
     * @param \Illuminate\Database\Eloquent\Collection $utilizations
     * @return void
     */
    // private function generateProjectCompletionPdf($project, $utilizations)
    // {
    //     try {
    //         // Load relationships
    //         $project->load('initiative');

    //         // Calculate totals
    //         $totalBudget = $project->budget ?? 0;
    //         $totalUtilized = $project->utilized_amount ?? 0;

    //         // Generate PDF
    //         $pdf = Pdf::loadView('reports.completed-project', [
    //             'project' => $project,
    //             'utilizations' => $utilizations,
    //             'totalBudget' => $totalBudget,
    //             'totalUtilized' => $totalUtilized,
    //             'completionDate' => Carbon::now()->format('d M Y'),
    //         ]);

    //         $pdf->setPaper('A4', 'portrait');

    //         // Generate filename
    //         $filename = 'completed-project-' . $project->id . '-' . time() . '.pdf';
    //         $directory = 'uploads/projects/pdfs';

    //         // Create directory if it doesn't exist
    //         if (!Storage::disk('public')->exists($directory)) {
    //             Storage::disk('public')->makeDirectory($directory);
    //         }

    //         // Save PDF to storage
    //         $pdfPath = $directory . '/' . $filename;
    //         Storage::disk('public')->put($pdfPath, $pdf->output());

    //         // Save the PDF path to the project model
    //         $project->pdf_file = $filename;
    //         $project->save();

    //         Log::info('Completion PDF generated for project', [
    //             'project_id' => $project->id,
    //             'pdf_path' => $pdfPath,
    //         ]);
    //     } catch (\Exception $e) {
    //         Log::error('Failed to generate project completion PDF', [
    //             'project_id' => $project->id,
    //             'error' => $e->getMessage(),
    //         ]);
    //         throw $e;
    //     }
    // }

    /**
     * Test function to view PDF and data in browser
     * Usage: /api/frontend/test-pdf?type=cause&id=1 or /api/frontend/test-pdf?type=project&id=1
     */
    
}
