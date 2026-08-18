<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DonationUtilization;
use App\Models\CauseApplication;
use App\Models\OurInitiative;
use App\Exceptions\ApiStatusZeroException;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DonationUtilizationController extends Controller
{
    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'amount' => 'required|numeric|min:0',
                'donation_type_id' => 'required|in:1,2,3,4,5,6,7',
                'donation_id' => 'required',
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
                        $this->updateCauseUtilizationAmounts($request->donation_id, $request->amount, $isUpdate, $oldAmount);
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

    private function updateCauseAmounts($causeId, $amount, $isUpdate, $oldAmount)
    {
        $cause = CauseApplication::find($causeId);
        if (!$cause) {
            throw new ApiStatusZeroException('Cause not found');
        }

        if ($isUpdate) {
            // Calculate difference for update
            $amountDiff = $amount - $oldAmount;
            $newRemainingAmount = $cause->remaining_amount - $amountDiff;

            // Validate that remaining_amount doesn't go negative
            if ($newRemainingAmount < 0) {
                DB::rollBack();
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $cause->remaining_amount);
            }

            $cause->increment('settled_amount', $amountDiff);
            $cause->increment('utilized_amount', $amountDiff);
            $cause->decrement('remaining_amount', $amountDiff);
        } else {
            // For new utilization, validate remaining_amount
            if ($cause->remaining_amount < $amount) {
                DB::rollBack();
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $cause->remaining_amount);
            }

            $cause->increment('settled_amount', $amount);
            $cause->increment('utilized_amount', $amount);
            $cause->decrement('remaining_amount', $amount);
        }

        $cause->refresh();
        if ($cause->settled_amount == $cause->utilized_amount) {
            $cause->is_utilized = 1;
            $cause->is_completed = 1;
            $cause->save();

            // Generate PDF when cause is completed
            $pdfUrl = generateCompletionPdf($cause, 1);

            // Store cause data in impact table after completion with PDF URL
            storeCauseInImpact($cause, $pdfUrl);
        }
    }

    private function updateCauseUtilizationAmounts($causeId, $amount, $isUpdate, $oldAmount)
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

        if ($isUpdate) {
            $amountDiff = $amount - $oldAmount;
            $newRemainingAmount = $totalSettledAmount - $totalUtilizedAmount - $amountDiff;
            if ($newRemainingAmount < 0) {
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $totalSettledAmount);
            }
            $cause->increment('utilized_amount', $amountDiff);
        } else {
            $newRemainingAmount = $totalSettledAmount - $totalUtilizedAmount - $amount;
            if ($newRemainingAmount < 0) {
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $totalSettledAmount);
            }
            $cause->increment('utilized_amount', $amount);
        }

        if ($amount + $totalUtilizedAmount == $totalSettledAmount) {
            // todo: Complete cause
            $cause->is_utilized = 1;
            $cause->is_completed = 1;
            $cause->save();

            $pdfUrl = generateCompletionPdf($cause, 1);
            // Store cause data in impact table after completion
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
            // Generate PDF when project is completed
            // $pdfUrl = generateCompletionPdf($project, 3);

            // Store project data in impact table after completion
            storeProjectInImpact($project);
        }
    }

    


    private function updateProjectAmounts($projectId, $amount, $isUpdate, $oldAmount)
    {
        $project = Project::find($projectId);
        if (!$project) {
            throw new ApiStatusZeroException('Project not found');
        }

        // Initialize remaining_amount if null
        if ($project->remaining_amount === null) {
            $project->remaining_amount = $project->raised_amount ?? 0;
            $project->utilized_amount = $project->utilized_amount ?? 0;
            $project->save();
        }

        if ($isUpdate) {
            // Calculate difference for update
            $amountDiff = $amount - $oldAmount;
            $newRemainingAmount = $project->remaining_amount - $amountDiff;

            // Validate that remaining_amount doesn't go negative
            if ($newRemainingAmount < 0) {
                DB::rollBack();
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $project->remaining_amount);
            }

            $project->increment('utilized_amount', $amountDiff);
            $project->decrement('remaining_amount', $amountDiff);
        } else {
            // For new utilization, validate remaining_amount
            if ($project->remaining_amount < $amount) {
                DB::rollBack();
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $project->remaining_amount);
            }

            $project->increment('utilized_amount', $amount);
            $project->decrement('remaining_amount', $amount);
        }

        $project->refresh();
        if ($project->budget == $project->utilized_amount) {
            $project->is_completed = 1;
            $project->is_closed = 1;
            $project->save();

            // Generate PDF when project is completed
            // $pdfUrl = generateCompletionPdf($project, 3);

            // Store project data in impact table after completion with PDF URL
            storeProjectInImpact($project);
        }
    }

    private function updateInitiativeAmounts($initiativeId, $amount, $isUpdate, $oldAmount)
    {
        $initiative = OurInitiative::find($initiativeId);
        if (!$initiative) {
            throw new ApiStatusZeroException('Initiative not found');
        }

        if ($isUpdate) {
            // Calculate difference for update
            $amountDiff = $amount - $oldAmount;
            $newRemainingAmount = $initiative->remaining_amount - $amountDiff;

            // Validate that remaining_amount doesn't go negative
            if ($newRemainingAmount < 0) {
                DB::rollBack();
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update utilization. Available: ' . $initiative->remaining_amount);
            }

            $initiative->increment('utilized_amount', $amountDiff);
            $initiative->decrement('remaining_amount', $amountDiff);
        } else {
            // For new utilization, validate remaining_amount
            if ($initiative->remaining_amount < $amount) {
                DB::rollBack();
                throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add utilization. Available: ' . $initiative->remaining_amount);
            }

            $initiative->increment('utilized_amount', $amount);
            $initiative->decrement('remaining_amount', $amount);
        }
    }

    private function reverseAmountUpdate($donationTypeId, $donationId, $amount)
    {
        if ($donationTypeId == 1) {
            // Reverse cause amounts
            $cause = CauseApplication::find($donationId);
            if ($cause) {
                $cause->decrement('settled_amount', $amount);
                $cause->decrement('utilized_amount', $amount);
                $cause->increment('remaining_amount', $amount);
            }
        } elseif ($donationTypeId == 2) {
            // Reverse initiative amounts
            $initiative = OurInitiative::find($donationId);
            if ($initiative) {
                $initiative->decrement('utilized_amount', $amount);
                $initiative->increment('remaining_amount', $amount);
            }
        } elseif ($donationTypeId == 3) {
            // Reverse project amounts
            $project = Project::find($donationId);
            if ($project) {
                $project->decrement('utilized_amount', $amount);
                $project->increment('remaining_amount', $amount);
            }
        }
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            DB::beginTransaction();

            try {
                $author = DonationUtilization::find($id);
                if (!$author) {
                    throw new ApiStatusZeroException('Donation Utilization not found');
                }

                $utilizationAmount = $author->amount;
                $donationTypeId = $author->donation_type_id;
                $donationId = $author->donation_id;

                $author->delete();

                // Reverse amounts based on donation type
                if ($donationTypeId == 1) {
                    // Cause: Reverse cause amounts
                    $cause = CauseApplication::find($donationId);
                    if ($cause) {
                        $cause->decrement('settled_amount', $utilizationAmount);
                        $cause->decrement('utilized_amount', $utilizationAmount);
                        $cause->increment('remaining_amount', $utilizationAmount);
                    }
                } elseif ($donationTypeId == 2) {
                    // Initiative: Reverse initiative amounts
                    $initiative = OurInitiative::find($donationId);
                    if ($initiative) {
                        $initiative->decrement('utilized_amount', $utilizationAmount);
                        $initiative->increment('remaining_amount', $utilizationAmount);
                    }
                } elseif ($donationTypeId == 3) {
                    // Project: Reverse project amounts
                    $project = Project::find($donationId);
                    if ($project) {
                        $project->decrement('utilized_amount', $utilizationAmount);
                        $project->increment('remaining_amount', $utilizationAmount);
                    }
                }

                DB::commit();

                $this->response['msg'] = 'Donation Utilization deleted successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to delete donation utilization: ' . $e->getMessage());
            }
        });
    }

    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $donationTypeId = $request->input('donation_type_id');
            $donationId = $request->input('donation_id');

            $query = DonationUtilization::query();

            // Filter by donation_type_id if provided
            if ($donationTypeId) {
                $query->where('donation_type_id', $donationTypeId);
            }

            // Filter by donation_id if provided
            if ($donationId) {
                $query->where('donation_id', $donationId);
            }

            // Load relationships based on donation_type_id
            if ($donationTypeId == 1) {
                // For cause, only load causeApplication
                $query->with(['causeApplication', 'paymentType']);
            } elseif ($donationTypeId == 2) {
                // For initiative, only load initiative
                $query->with(['initiative', 'paymentType']);
            } elseif ($donationTypeId == 3) {
                // For project, load project with its initiative
                $query->with(['project.initiative', 'paymentType']);
            } else {
                // If no filter, conditionally load relationships based on each record's donation_type_id
                $query->with(['paymentType']);
            }

            $query->orderBy('created_at', 'desc');

            $numRows = $query->count();
            $totalPages = ceil($numRows / $perPage);
            $utilizations = $query->offset($offset)->limit($perPage)->get();

            // If no donation_type_id filter, load relationships conditionally for each record
            if (!$donationTypeId) {
                foreach ($utilizations as $utilization) {
                    if ($utilization->donation_type_id == 1) {
                        $utilization->load('causeApplication');
                    } elseif ($utilization->donation_type_id == 2) {
                        $utilization->load('initiative');
                    } elseif ($utilization->donation_type_id == 3) {
                        $utilization->load('project.initiative');
                    }
                }
            }

            $stack = [
                  'total_amount' => DonationUtilization::where('donation_id', $donationId)->where('donation_type_id', $donationTypeId)->sum('amount')
            ];

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $numRows,
                'stack' => $stack,
                'total_pages' => $totalPages,
                'list' => $utilizations,
            ];

            $this->response['data'] = $data;

            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $utilization = DonationUtilization::find($id);
            if (!$utilization) {
                throw new ApiStatusZeroException('Donation Utilization not found');
            }

            // Load relationships based on donation_type_id
            if ($utilization->donation_type_id == 1) {
                // For cause, only load causeApplication
                $utilization->load(['causeApplication', 'paymentType']);
            } elseif ($utilization->donation_type_id == 2) {
                // For initiative, only load initiative
                $utilization->load(['initiative', 'paymentType']);
            } elseif ($utilization->donation_type_id == 3) {
                // For project, load project with its initiative
                $utilization->load(['project.initiative', 'paymentType']);
            } else {
                // Fallback: load all relationships
                $utilization->load(['causeApplication', 'initiative', 'project.initiative', 'paymentType']);
            }

            $this->response['data'] = $utilization;
            return response()->json($this->response);
        });
    }
}
