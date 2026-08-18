<?php

namespace App\Http\Controllers\AdminNew;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Testimonial;
use App\Exceptions\ApiStatusZeroException;
use Illuminate\Support\Facades\DB;

class TestimonialController extends Controller
{
    function testimonialList(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $page = $request->input('page', 1);
            $status = $request->input('status');
            $perPage = $request->input('per_page', 12);
            $offset = ($page - 1) * $perPage;
            $testimonial = Testimonial::orderBy('sequence', 'asc');
            if ($request->filled('status')) {
                $testimonial->where('status', $status);
            }

            $numRows = $testimonial->count();
            $totalPages = ceil($numRows / $perPage);
            $testimonials = $testimonial->offset($offset)->limit($perPage)->get();
            $data = [
                'page' => $page,
                'per_page' => $perPage,
                'status' => $status,
                'total' => $numRows,
                'total_pages' => $totalPages,
                'list' => $testimonials,
            ];
            $this->response['data'] = $data;
            return response()->json($this->response);
        });
    }

    function testimonialSave(Request $request)
    {
        return handleApiRequest(function () use ($request) {
            $request->validate([
                'name' => 'required',
                'city' => 'required',
                'description' => 'required',
                'image' => 'required',
                'rating' => 'required',
                'status' => 'required',
            ]);

            $id = $request->id;
            if ($id) {
                $testimonial = Testimonial::find($id);
                if (!$testimonial) {
                    throw new ApiStatusZeroException('Testimonial not found');
                }
            } else {
                $testimonial = new Testimonial();
            }

            $image = $request->image;
            if ($image) {
                $moveRes = moveImage('uploads/temp', 'uploads/testimonials', $image);
                if (!$moveRes['success']) {
                    throw new ApiStatusZeroException($moveRes['error']);
                }
                $testimonial->image = $image;
            }

            $testimonial->name = $request->name;
            $testimonial->city = $request->city;
            $testimonial->description = $request->description;
            $testimonial->rating = $request->rating;
            $testimonial->status = $request->status;
            $testimonial->save();

            $this->response['msg'] = 'Testimonial saved successfully';
            return response()->json($this->response);
        });
    }

    function gettestimonial(Request $request, $id)
    {
        return handleApiRequest(function () use ($id) {
            $testimonial = Testimonial::find($id);
            if (!$testimonial) {
                throw new ApiStatusZeroException('Testimonial not found!');
            }
            $this->response['data'] = $testimonial;
            return response()->json($this->response);
        });
    }

    function deletetestimonial(Request $request, $id)
    {
        return handleApiRequest(function () use ($request, $id) {
            $testimonial = Testimonial::find($id);
            if (!$testimonial) {
                throw new ApiStatusZeroException('Testimonial not found');
            }
            $testimonial->delete();
            $this->response['msg'] = 'Testimonial deleted successfully';
            return response()->json($this->response);
        });
    }

    public function organizeTestimonial(Request $request)
    {
        $sequenceData = $request->input('order');

        if (!is_array($sequenceData)) {
            return response()->json(['error' => 'Invalid order data'], 422);
        }

        foreach ($sequenceData as $index => $testimonialId) {
            DB::table('testimonials')
                ->where('id', $testimonialId)
                ->update([
                    'sequence' => $index + 1,
                ]);
        }

        return response()->json([
            'message' => 'Testimonial reordered successfully',
        ]);
    }
}
