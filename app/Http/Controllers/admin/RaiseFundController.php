<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use App\Models\RaiseFund;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RaiseFundController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index()
    {
        $raise_fund = RaiseFund::orderBy('created_at', 'desc')->get();
            return response()->json([
                'status' => true,
                'requestedfunds' => $raise_fund
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = validator::make($request->all(), [
            'name' => 'required',
            'mobile' => 'required',
            'email' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        $model = new RaiseFund();

        $model->name = $request->name;
        $model->mobile = $request->mobile;
        $model->email = $request->email;
        $model->category = $request->category;
        $model->needed_amount = $request->needed_amount;

        $model->save();

        return response()->json([
            'status' => true,
            'message' => 'Raise Fund Request created successfully'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $raise_fund = RaiseFund::find($id);

        if($raise_fund == null){
            return response()->json([
                'status' => false,
                'message' => 'Request not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $raise_fund
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RaiseFund $raiseFund)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $raise_fund = RaiseFund::find($id);

        if ($raise_fund == null) {
            return response()->json([
                'status' => false,
                'message' => 'Request not found'
            ]);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'mobile' => 'required'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        }
        
           $raise_fund->name = $request->name;
            $raise_fund->mobile = $request->mobile;
            $raise_fund->email = $request->email;
            $raise_fund->category = $request->category;
            $raise_fund->needed_amount = $request->needed_amount;

            $raise_fund->save();

        return response()->json([
            'status' => true,
            'message' => 'Request updated successfully'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $raise_fund = RaiseFund::find($id);

                 if($raise_fund == null){
            return response()->json([
                'status' => false,
                'message' => 'Request not found'
            ]);
        }
        $raise_fund->delete();
          return response()->json([
            'status' => true,
            'message' => 'Request deleted successfully'
        ]);
    }
}
