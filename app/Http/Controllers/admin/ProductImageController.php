<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class ProductImageController extends Controller
{
  

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $image = $request->image;
        $ext = $image->getClientOriginalExtension();
        $tempImageLocation = $image->getPathName();

        $productImage = new ProductImage();
        $productImage->product_id = $request->product_id;
        $productImage->image = 'NULL';
        $productImage->save();

        $imageName = $request->product_id.'-'.$productImage->id.'-'.time().'.'.$ext;
        $productImage->image = $imageName;
        $productImage->save();

        $image->move(public_path().'/uploads/Products', $imageName);
       

        return response()->json([
           'status' => true,
           'image_id' => $productImage->id,
           'ImagePath' => asset('uploads/Products/'.$productImage->image),
           'message' => 'Image Saved Successfully'
        ]);

    }

    public function destroy(Request $request){

        $productImage = ProductImage::find($request->id);

        if(empty($productImage)) {
            return response()->json([
                'status' => false,
                'message' => 'Image Not Found'
            ]);
        }

        // Delete Image From Folder

        File::delete(public_path('uploads/products/'.$productImage->image));
        $productImage->delete();

        return response()->json([
            'status' => true,
            'message' => 'Image Deleted Successfully!!'
        ]);
    }

   
}
