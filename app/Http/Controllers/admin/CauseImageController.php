<?php

namespace App\Http\Controllers\admin;

use App\Models\CauseImage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class CauseImageController extends Controller
{
    public function store(Request $request){

            $validator = Validator::make($request->all(),[
                'image' => 'required|mimes:jpeg,png,jpg,svg'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors('image')
                ]);
            }
            $image = $request->image;

            $ext = $image->getClientOriginalExtension();
                $imageName = strtotime('now'). '.' . $ext;
            // save data in blog images table
                $model = new CauseImage();
                $model->name = $imageName;
                $model->save();

                // move image to uploads/temp folder
                $image->move(public_path('uploads/temp'), $imageName);

                // create small thumbnail here
                $soucrePath = public_path('uploads/temp/'.$imageName);
                $destPath = public_path('uploads/temp/thumb/'.$imageName);
                
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(300, 280);
                $image->save($destPath);

                return response()->json([
                    'status' => true,
                    'data' => $model,
                    'message' => 'Image uploaded successfully'
                ]);
    }
    public function storeByCustomer(Request $request){

            $validator = Validator::make($request->all(),[
                'image' => 'required|mimes:jpeg,png,jpg,svg'
            ]);
            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'errors' => $validator->errors('image')
                ]);
            }
            $image = $request->image;

            $ext = $image->getClientOriginalExtension();
                $imageName = strtotime('now'). '.' . $ext;
            // save data in blog images table
                $model = new CauseImage();
                $model->name = $imageName;
                $model->save();

                // move image to uploads/temp folder
                $image->move(public_path('uploads/temp'), $imageName);

                // create small thumbnail here
                $soucrePath = public_path('uploads/temp/'.$imageName);
                $destPath = public_path('uploads/temp/thumb/'.$imageName);
                
                $manager = new ImageManager(Driver::class);
                $image = $manager->read($soucrePath);
                $image->coverDown(300, 280);
                $image->save($destPath);

                return response()->json([
                    'status' => true,
                    'data' => $model,
                    'message' => 'Image uploaded successfully'
                ]);
    }
}
