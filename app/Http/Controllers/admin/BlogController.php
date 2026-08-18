<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use App\Models\Blog;
use Illuminate\Http\Request;
use illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\BlogImage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $category = $request->query('category');
    $query = Blog::orderBy('created_at', 'desc');

    if ($category) {
        $query->where('category', $category);
    }

    $blogs = $query->get();

    return response()->json([
        'status' => true,
        'blogs' => $blogs
    ]);
}

    public function showBySlug($slug)
{
    $blog = Blog::where('slug', $slug)->firstOrFail();

    // Log the category value
    Log::info('Blog Category:', ['category' => $blog->category]);

    // Fetch related blogs with the same category name
    $relatedBlogsQuery = Blog::where('category', $blog->category)
                        ->where('id', '!=', $blog->id)
                        ->orderBy('created_at', 'desc')
                        ->limit(4);

    // Log the SQL query being executed
    Log::info('Related Blogs Query:', ['query' => $relatedBlogsQuery->toSql(), 'bindings' => $relatedBlogsQuery->getBindings()]);

    // Execute the query
    $relatedBlogs = $relatedBlogsQuery->get();

    return response()->json([
        'status' => true,
        'blog' => $blog,
        'relatedBlogs' => $relatedBlogs
    ]);
}

    public function limitedBlogs(Request $request)
    {
        $query = Blog::orderBy('created_at', 'desc');

        // Apply limit, default to 10 if not provided
        $limit = $request->input('limit', 3);

        $blogs = $query->take($limit)->get();

        return response()->json([
            'status' => true,
            'blogs' => $blogs
        ]);
    }



public function searchBlogs(Request $request)
{
    $query = $request->query('query');

    if (!$query) {
        return response()->json([
            'status' => false,
            'message' => 'Search query is required'
        ]);
    }

    $blogs = Blog::where('title', 'LIKE', "%$query%")
                ->orWhere('content', 'LIKE', "%$query%")
                ->orderBy('created_at', 'desc')
                ->get();

    return response()->json([
        'status' => true,
        'blogs' => $blogs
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
            'title' => 'required',
            'slug' => 'required|unique:blogs,slug'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        $model = new Blog();

        $model->title = $request->title;
        $model->slug = Str::slug($request->slug);
        $model->content = $request->content;
        $model->short_desc = $request->short_desc;
        $model->status = $request->status;
        $model->category = $request->category;
        $model->author = $request->author;
        $model->tags = $request->tags;
        // $model->image = $request->image;
        $model->save();

                 // save temp images

         if($request->imageId > 0){

            $tempImage = BlogImage::find($request->imageId);

            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName =strtotime('now').$model->id.'.'.$ext;

                //create small thumbnail here

                $soucrePath = public_path('uploads/temp/'.$tempImage->name);

                $destPath = public_path('uploads/blog/small/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(400, 380);
                $image->save($destPath);

                //create large thumbnail here

                $destPath = public_path('uploads/blog/large/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->scaleDown(1200);
                $image->save($destPath);

                $model->image = $fileName;
                $model->save();
            }
         }

        return response()->json([
            'status' => true,
            'message' => 'Blog created successfully'
        ]);

    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $blog = Blog::find($id);

                 if($blog == null){
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $blog
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Blog $blog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $blog = Blog::find($id);

    if ($blog == null) {
        return response()->json([
            'status' => false,
            'message' => 'Blog not found'
        ]);
    }

    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'slug' => 'required|unique:blogs,slug,' . $id . ',id',
        'imageId' => 'nullable|integer'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Update blog details
    $blog->title = $request->title;
    $blog->slug = Str::slug($request->slug);
    $blog->content = $request->content;
    $blog->short_desc = $request->short_desc;
    $blog->status = $request->status;
    $blog->category = $request->category;
    $blog->author = $request->author;
    $blog->tags = $request->tags;

    // Replace image if new imageId is provided
    if ($request->imageId > 0) {
        $oldImage = $blog->image;
        $tempImage = BlogImage::find($request->imageId);

        if ($tempImage != null) {
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);
            $fileName = strtotime('now') . $blog->id . '.' . $ext;

            // Create small thumbnail
            $sourcePath = public_path('uploads/temp/' . $tempImage->name);
            $destPathSmall = public_path('uploads/blog/small/' . $fileName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);
            $image->coverDown(400, 380);
            $image->save($destPathSmall);

            // Create large thumbnail
            $destPathLarge = public_path('uploads/blog/large/' . $fileName);
            $image = $manager->read($sourcePath);
            $image->scaleDown(1200);
            $image->save($destPathLarge);

            $blog->image = $fileName;

            // Delete old images
            if ($oldImage != '') {
                File::delete(public_path('uploads/blog/large/' . $oldImage));
                File::delete(public_path('uploads/blog/small/' . $oldImage));
            }

            // Save blog with new image
            $blog->save();
        }
    } else {
        $blog->save();
    }

    return response()->json([
        'status' => true,
        'message' => 'Blog updated successfully'
    ]);
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $blog = Blog::find($id);

                 if($blog == null){
            return response()->json([
                'status' => false,
                'message' => 'Blog not found'
            ]);
        }
        $blog->delete();
          return response()->json([
            'status' => true,
            'message' => 'Blog deleted successfully'
        ]);
    }
}
