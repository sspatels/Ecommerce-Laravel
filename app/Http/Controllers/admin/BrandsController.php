<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class BrandsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $brand = brand::latest();

        if(!empty($request->get('keyword'))){
             $brand =  $brand->where('name', 'like', '%'.$request->get('keyword').'%');
        }

        $brand = brand::paginate(10);
        return view('admin.brand.list',compact('brand'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brand.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required|unique:brands'
        ]);

        if($validator->passes()){
            $brand = new brand();
            $brand->name = $request->name;
            $brand->slug = $request->slug;
            $brand->status = $request->status;
            $brand->save();

            Session::flash('success', 'Brand Added Successfully!!');

            return response()->json([
                'status' => true,
                'success' => 'Brands Added Successfully!!'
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
        $brand = brand::find($id);

        if(empty($brand)){
            return redirect()->route('brand.brands');
        }

        return view('admin.brand.edit',compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $brand = brand::find($id);

           if(empty($brand)){
                return response()->json([
                    'status' => false,
                    'notFound' => true,
                    'message' => 'Brand Not Found'
                ]);
            }

            $validator = Validator::make($request->all(),[
                'name' => 'required',
                'slug' => 'required|unique:brands,slug,'.$brand->id.',id'
            ]);

            if($validator->passes()){
                $brand->name = $request->name;
                $brand->slug = $request->slug;
                $brand->status = $request->status;
                $brand->save();

                Session::flash('success', 'Brand Updated Successfully!!');

                return response()->json([
                    'status' => true,
                    'success'=> 'Brand Updated Successfully'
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
        $brand = brand::find($id);

        if(empty($brand)){
            return response()->json([
                'status' => false,
                'message' => 'Brand Not Found'
            ]);
        }

        $brand->delete();


        Session::flash('success', 'Brand Deleted Successfully!!');

        return response()->json([
            'status' => true,
            'message' => 'Brand Deleted Succesfully!!'
        ]);
    }
}
