<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class pageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $pages = Page::latest();

        if($request->keyword !=''){
            $pages = $pages->where('name','like','%'.$request->keyword.'%');
        }

        $pages = $pages->paginate(10);

        return view('admin.pages.list',compact('pages'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $validator = Validator::make($request->all(),[
             'name' => 'required',
             'slug' => 'required'
       ]);

       if($validator->passes()){
            $page = new Page();
            $page->name = $request->name;
            $page->slug = $request->slug;
            $page->content = $request->content;
            $page->save();

            session()->flash('success','Page Added Successfully!!');

            return response()->json([
                'status' => true,
                'message' => 'Page Added Successfully!!'
            ]);
       }else{
         return response()->json([
            'status' => false,
            'error'  => $validator->errors()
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
        $pages = Page::find($id);

        if($pages == null){
            session()->flash('error','Page Not Found');
            return redirect()->route('page.index');
        }

        return view('admin.pages.edit',compact('pages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $page = Page::find($id);

        if($page == null) {
            session()->flash('error','Page Not Found');
            return response()->json([
                'status' => true
            ]);
        }

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'slug' => 'required'
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'error' => $validator->errors()
            ]);
        }else{
            $page->name = $request->name;
            $page->slug = $request->slug;
            $page->content = $request->content;
            $page->save();

            session()->flash('success','Pages Updated SuccessFully!!');

            return response()->json([
                'status' => true,
                'message' => 'Pages Updated SuccessFully!!'
            ]);
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pages = Page::find($id);

        if($pages == null) {
          session()->flash('success','Page Not Found');
          return response()->json([
            'status' => true
          ]);
        }

        $pages->delete();

        session()->flash('success','Pages Deleted SuccessFully!!');

        return response()->json([
            'status' => true,
            'message' => 'Pages Deleted SuccessFully!!'
        ]);
        
    }
}
