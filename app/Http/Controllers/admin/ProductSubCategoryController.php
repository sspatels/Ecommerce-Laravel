<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\subcategory;
use Illuminate\Http\Request;

class ProductSubCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

       if(!empty($request->category_id)){
        $subcategories =  subcategory::where('category_id',$request->category_id)
        ->OrderBy('name','Asc')
        ->get();

        return response()->json([
            'status' => true,
            'subcategories' => $subcategories
        ]);

       }else{

        return response()->json([
            'status' => true,
            'subcategories' => []
        ]);
       }
      
    }

}
