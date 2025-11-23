<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Category;
use App\Models\TempImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

// use Image;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $categories = Category::latest();

        if(!empty($request->get('keyword'))){
            $categories = $categories->where('name', 'like', '%'.$request->get('keyword').'%');
        }

        $categories = $categories->paginate(10);
        return view('admin.category.list',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required|unique:categories',
        ]);

        if($validator->passes()){

            $category = new Category();
            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showHome = $request->showHome;
            $category->save();

            // Save Image Here

            if(!empty($request->image_id)) {
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.',$tempImage->name);
                $ext = last($extArray);

                $newImage = $category->id.'.'.$ext;
                $spath = public_path().'/temp/'.$tempImage->name;
                $dpath = public_path().'/uploads/category/'.$newImage;
                File::copy($spath,$dpath);

                // Genearting Image Thumnail
                // $img = Image::make($spath);
                // $img->resize(450,600);
                // $img->save();

                $category->image = $newImage;
                $category->save();

            }

            // $request->session()->flash('success', 'Category Added Successfully!!');


            Session::flash('success', 'Category Added Successfully!!');


            return response()->json([
                'status'  => true,
                'success' => 'Category Added Successfully!!'
            ]);

        }else{
            return response()->json([
                'status'  => false,
                'errors'  => $validator->errors() 
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
      
        $category = Category::find($id);

        if(empty($category)){
            return redirect()->route('categories.index');
        }

        return view('admin.category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $category = Category::find($id);

        if(empty($category)){
            return response()->json([
                'status'  => false,
                'notFound' => true,
                'message' => 'Category not found'
            ]);
        }

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required|unique:categories,slug,'.$category->id.',id',
        ]);

        if($validator->passes()){

            $category->name = $request->name;
            $category->slug = $request->slug;
            $category->status = $request->status;
            $category->showHome = $request->showHome;
            $category->save();

            $oldImage = $category->image;


            // Save Image Here

            if(!empty($request->image_id)) {
                $tempImage = TempImage::find($request->image_id);
                $extArray = explode('.',$tempImage->name);
                $ext = last($extArray);

                $newImage = $category->id.'-'.time().'.'.$ext;
                $spath = public_path().'/temp/'.$tempImage->name;
                $dpath = public_path().'/uploads/category/'.$newImage;
                File::copy($spath,$dpath);

                // Genearting Image Thumnail
                // $img = Image::make($spath);
                // $img->resize(450,600);
                // $img->save();

                $category->image = $newImage;
                $category->save();

                // Delete Old Images Here

                File::delete(public_path().'/uploads/category/'.$oldImage);

            }

            // $request->session()->flash('success', 'Category Added Successfully!!');
            // $request->session::flash('message', 'This is a message!'); 

            Session::flash('success', 'Category Updated Successfully!!');


            return response()->json([
                'status'  => true,
                'success' => 'Category Updated Successfully!!'
            ]);

        }else{
            return response()->json([
                'status'  => false,
                'errors'  => $validator->errors() 
            ]);
        }
    

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $category = Category::find($id);

        if(empty($category)){
            // $request->session()->flash('error','Category not found');
            return response()->json([
            'status'  => false,
            'message' => 'Category Not  Found!!'
        ]);

        // return redirect()->route('categories.index');

        }

        File::delete(public_path().'/uploads/category/'.$category->image);

        $category->delete();

        Session::flash('success', 'Category Deleted Successfully!!');

        return response()->json([
            'status'  => true,
            'message' => 'Category Deleted Sucessfully!!'
        ]);


    }
}
