<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\NewsImage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class NewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $category = $request->query('category');
    $query = News::orderBy('created_at', 'desc');

    if ($category) {
        $query->where('category', $category);
    }

    $news = $query->get();

    return response()->json([
        'status' => true,
        'news' => $news
    ]);
}
// latest news
public function latestNews()
{
    $latestNews = News::orderBy('created_at', 'desc')->limit(5)->get();

    return response()->json([
        'status' => true,
        'latestNews' => $latestNews
    ]);
}
//show by slug

    public function showBySlug($slug)
{
    $news = News::where('slug', $slug)->firstOrFail();

    // Log the category value
    Log::info('Blog Category:', ['category' => $news->category]);

    // Fetch related blogs with the same category name
    $relatedBlogsQuery = News::where('category', $news->category)
                        ->where('id', '!=', $news->id)
                        ->orderBy('created_at', 'desc')
                        ->limit(4);

    // Log the SQL query being executed
    Log::info('Related Blogs Query:', ['query' => $relatedBlogsQuery->toSql(), 'bindings' => $relatedBlogsQuery->getBindings()]);

    // Execute the query
    $relatedBlogs = $relatedBlogsQuery->get();

    return response()->json([
        'status' => true,
        'news' => $news,
        'relatedBlogs' => $relatedBlogs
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
            'slug' => 'required|unique:news,slug'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
        } 
        $model = new News();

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

            $tempImage = NewsImage::find($request->imageId);

            if($tempImage != null){
                $extArray = explode('.', $tempImage->name);
                $ext = last($extArray);
                $fileName =strtotime('now').$model->id.'.'.$ext;

                //create small thumbnail here

                $soucrePath = public_path('uploads/temp/'.$tempImage->name);

                $destPath = public_path('uploads/news/small/'.$fileName);
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(400, 380);
                $image->save($destPath);

                //create large thumbnail here

                $destPath = public_path('uploads/news/large/'.$fileName);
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
            'message' => 'News created successfully'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
         $news = News::find($id);

                 if($news == null){
            return response()->json([
                'status' => false,
                'message' => 'News not found'
            ]);
        }

          return response()->json([
            'status' => true,
            'data' => $news
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, $id)
{
    $news = News::find($id);

    if ($news == null) {
        return response()->json([
            'status' => false,
            'message' => 'News not found'
        ]);
    }

    $validator = Validator::make($request->all(), [
        'title' => 'required',
        'slug' => 'required|unique:news,slug,' . $id . ',id',
        'imageId' => 'nullable|integer'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => false,
            'errors' => $validator->errors()
        ]);
    }

    // Update news details
    $news->title = $request->title;
    $news->slug = Str::slug($request->slug);
    $news->content = $request->content;
    $news->short_desc = $request->short_desc;
    $news->status = $request->status;
    $news->category = $request->category;
    $news->author = $request->author;
    $news->tags = $request->tags;

    // Replace image if new imageId is provided
    if ($request->imageId > 0) {
        $oldImage = $news->image;
        $tempImage = NewsImage::find($request->imageId);

        if ($tempImage != null) {
            $extArray = explode('.', $tempImage->name);
            $ext = last($extArray);
            $fileName = strtotime('now') . $news->id . '.' . $ext;

            // Create small thumbnail
            $sourcePath = public_path('uploads/temp/' . $tempImage->name);
            $destPathSmall = public_path('uploads/news/small/' . $fileName);
            $manager = new ImageManager(Driver::class);
            $image = $manager->read($sourcePath);
            $image->coverDown(400, 380);
            $image->save($destPathSmall);

            // Create large thumbnail
            $destPathLarge = public_path('uploads/news/large/' . $fileName);
            $image = $manager->read($sourcePath);
            $image->scaleDown(1200);
            $image->save($destPathLarge);

            $news->image = $fileName;

            // Delete old images
            if ($oldImage != '') {
                File::delete(public_path('uploads/news/large/' . $oldImage));
                File::delete(public_path('uploads/news/small/' . $oldImage));
            }

            // Save blog with new image
            $news->save();
        }
    } else {
        $news->save();
    }

    return response()->json([
        'status' => true,
        'message' => 'News updated successfully'
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $news = News::find($id);

                 if($news == null){
            return response()->json([
                'status' => false,
                'message' => 'news not found'
            ]);
        }
        $news->delete();
          return response()->json([
            'status' => true,
            'message' => 'news deleted successfully'
        ]);
    }
}
