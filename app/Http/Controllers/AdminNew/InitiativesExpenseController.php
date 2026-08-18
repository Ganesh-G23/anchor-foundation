<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Exceptions\ApiStatusZeroException;
use App\Models\InitiativesExpenses;
use App\Models\OurInitiative;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\In;

class InitiativesExpenseController extends Controller
{
    function store(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'title' => 'required',
                'amount' => 'required|numeric|min:0',
                'initiative_id' => 'required|exists:our_initiatives,id',
                'project_id' => 'required|exists:projects,id',
            ]);

            DB::beginTransaction();

            try {
                $id = $request->id;
                $oldAmount = 0;
                $isUpdate = false;

                if ($id) {
                    $author = InitiativesExpenses::find($id);
                    if (!$author) {
                        throw new ApiStatusZeroException('InitiativesExpenses not found');
                    }
                    $oldAmount = $author->amount;
                    $isUpdate = true;
                } else {
                    $author = new InitiativesExpenses();
                }

                $documents = $request->documents;

                if ($documents && is_array($documents)) {
                    $documentNames = [];
                    foreach ($documents as $document) {
                        $moveRes = moveImage('uploads/temp', 'uploads/initiativesexpense', $document);

                        if (!$moveRes['success']) {
                            throw new ApiStatusZeroException($moveRes['error']);
                        }

                        $documentNames[] = $document;
                    }

                    $author->documents = $documentNames;
                }

                $author->title = $request->title;
                $author->add_date = Carbon::now()->toDateString();
                $author->amount = $request->amount;
                $author->description = $request->description;
                $author->initiative_id = $request->initiative_id;
                $author->project_id = $request->project_id;
                $author->save();

                // Update initiative amounts
                $initiative = OurInitiative::find($request->initiative_id);
                if ($initiative) {
                    if ($isUpdate) {
                        // Calculate difference for update
                        $amountDiff = $request->amount - $oldAmount;
                        $newRemainingAmount = $initiative->remaining_amount - $amountDiff;

                        // Validate that remaining_amount doesn't go negative
                        if ($newRemainingAmount < 0) {
                            DB::rollBack();
                            throw new ApiStatusZeroException('Insufficient remaining amount. Cannot update expense.');
                        }

                        $initiative->increment('utilized_amount', $amountDiff);
                        $initiative->decrement('remaining_amount', $amountDiff);
                    } else {
                        // For new expense, validate remaining_amount
                        if ($initiative->remaining_amount < $request->amount) {
                            DB::rollBack();
                            throw new ApiStatusZeroException('Insufficient remaining amount. Cannot add expense.');
                        }

                        $initiative->increment('utilized_amount', $request->amount);
                        $initiative->decrement('remaining_amount', $request->amount);
                    }
                }
                

                DB::commit();

                $this->response['msg'] = 'InitiativesExpenses saved successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to save expense: ' . $e->getMessage());
            }
        });
    }

    function delete(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            DB::beginTransaction();

            try {
                $author = InitiativesExpenses::find($id);
                if (!$author) {
                    throw new ApiStatusZeroException('InitiativesExpenses not found');
                }

                $expenseAmount = $author->amount;
                $initiativeId = $author->initiative_id;

                $author->delete();

                // Update initiative amounts
                $initiative = OurInitiative::find($initiativeId);
                if ($initiative) {
                    $initiative->decrement('utilized_amount', $expenseAmount);
                    $initiative->increment('remaining_amount', $expenseAmount);
                }

                DB::commit();

                $this->response['msg'] = 'InitiativesExpenses deleted successfully';
                return response()->json($this->response);
            } catch (\Exception $e) {
                DB::rollBack();
                if ($e instanceof ApiStatusZeroException) {
                    throw $e;
                }
                throw new ApiStatusZeroException('Failed to delete expense: ' . $e->getMessage());
            }
        });
    }

    public function index(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;

            $category = InitiativesExpenses::with('initiative', 'project')->orderBy('created_at', 'desc');

            if (!$category) {
                throw new ApiStatusZeroException('InitiativesExpenses not found');
            }

            $numRows = $category->count();
            $totalPages = ceil($numRows / $perPage);
            $blogs = $category->offset($offset)->limit($perPage)->get();

            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $blogs,
            ];

            $this->response['data'] = $data;

            return response()->json($this->response);
        });
    }

    function show(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $news = InitiativesExpenses::with('initiative')->find($id);
            if (!$news) {
                throw new ApiStatusZeroException('InitiativesExpenses not found');
            }
            $this->response['data'] = $news;
            return response()->json($this->response);
        });
    }
}
