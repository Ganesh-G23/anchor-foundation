<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class FileController extends Controller
{
    public function serveFile($folder, $file)
    {
        $path = public_path("uploads/books/$folder/$file");

        if (!file_exists($path)) {
            return response()->json(['error' => 'File not found'], 404);
        }

        return Response::file($path, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization'
        ]);
    }
}
