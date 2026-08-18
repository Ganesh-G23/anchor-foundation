<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    // Get FAQs
    public function index() {
        return response()->json(Faq::all());
    }

    // Get a specific FAQ
    public function show($id) {
        return response()->json(Faq::findOrFail($id));
    }

    // Store a new FAQ
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string',
            'faqs'  => 'required|json',
        ]);

        $faq = Faq::create([
            'title' => $request->title,
            'faqs'  => json_decode($request->faqs, true),
        ]);

        return response()->json(['message' => 'FAQ Created', 'data' => $faq]);
    }

    // Update an FAQ
    public function update(Request $request, $id) {
        $faq = Faq::findOrFail($id);

        $request->validate([
            'title' => 'required|string',
            'faqs'  => 'required|json',
        ]);

        $faq->update([
            'title' => $request->title,
            'faqs'  => json_decode($request->faqs, true),
        ]);

        return response()->json(['message' => 'FAQ Updated', 'data' => $faq]);
    }

    // Delete an FAQ
    public function destroy($id) {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return response()->json(['message' => 'FAQ Deleted']);
    }
}

