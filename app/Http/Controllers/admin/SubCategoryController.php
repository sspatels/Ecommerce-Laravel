<?php

namespace App\Http\Controllers\admin;

use App\Models\Category;
use App\Models\subcategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class SubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $subcategory =  subcategory::select('subcategories.*','categories.name as categoryName')
                                   ->latest('subcategories.id')
                                   ->leftJoin('categories','categories.id','subcategories.category_id');
    
        if(!empty($request->get('keyword'))){
            $subcategory = $subcategory->where('subcategories.name', 'like', '%'.$request->get('keyword').'%');
            $subcategory = $subcategory->orWhere('categories.name', 'like', '%'.$request->get('keyword').'%');

        }

        $subcategory = $subcategory->paginate(10);
        return view('admin.subcategory.list',compact('subcategory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $category = new Category();
       $category = Category::orderBy('name', 'asc')->get();
       return view('admin.subcategory.create',compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category'  => 'required|not_in:0',
            'name' => 'required',
            'slug' => 'required|unique:subcategories'
        ]);

        if($validator->passes()){

            $subcategory = new subcategory ();
            $subcategory->name = $request->name;
            $subcategory->slug = $request->slug;
            $subcategory->status = $request->status;
            $subcategory->showHome = $request->showHome;
            $subcategory->category_id = $request->category;
            $subcategory->save();

            Session::flash('success', 'Sub-Category Added Successfully!!');

            return response()->json([
                'status'  => true,
                'success' => 'Sub Category Added Successfully!!'
            ]);
        }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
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
        $category = Category::all();
        $subcategory = subcategory::find($id);

        $data = ['category' => $category, 'subcategory' => $subcategory];

        if(!empty($subcategory)){
           return view('admin.subcategory.edit',$data);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subcategory = subcategory::find($id);

        if(empty($subcategory)){
            return response()->json([
                'status' => false,
                'notFound' => true,
                'meassge' => 'Sub Category Not Found'
            ]);
        }

        $validator = Validator::make($request->all(),[
            'category'  => 'required|not_in:0',
            'name' => 'required',
            'slug' => 'required|unique:subcategories,slug,'.$subcategory->id.',id'
        ]);

          if($validator->passes()){
            $subcategory->name = $request->name;
            $subcategory->slug = $request->slug;
            $subcategory->status = $request->status;
            $subcategory->showHome = $request->showHome;
            $subcategory->category_id = $request->category;
            $subcategory->save();

            Session::flash('success', 'Sub-Category Updated Successfully!!');


            return response()->json([
                'status' => true,
                'success' => 'Sub Category Updated Successfully!!'
            ]);

          }else{
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ]);
          }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subcategory = subcategory::find($id);

        if(empty($subcategory)){
            return response()->json([
                'status' => false,
                'message' => 'Sub Category Not Found!!'
            ]);
        }

        $subcategory->delete();

        Session::flash('success', 'Sub-Category Deleted Successfully!!');

        return response()->json([
            'status' => true,
            'message' => 'Sub Category Deleted Successfully!!'
        ]);

        
    }
}
