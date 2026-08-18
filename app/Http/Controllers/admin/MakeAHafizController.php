<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MakeAHafiz;

class MakeAHafizController extends Controller
{
    public function index()
    {
        $makehafiz = MakeAHafiz::first();

        if (!$makehafiz) {
            return response()->json(['message' => 'About Us not found'], 404);
        }

        return response()->json($makehafiz);
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $makehafiz = MakeAHafiz::first();

        if (!$makehafiz) {
            return response()->json(['message' => 'Record not found'], 404);
        }

        $makehafiz->update([
            'title' => $request->title,
            'content' => $request->content,
            'goal' => $request->goal,
            'raised_amount' => $request->raised_amount
        ]);

        return response()->json(['message' => 'Record updated successfully']);
    }
}
