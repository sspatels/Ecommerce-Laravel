<?php

namespace App\Http\Controllers\admin;

use App\Models\brand;
use App\Models\product;
use App\Models\Category;
use App\Models\TempImage;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProductRating;
use App\Models\subcategory;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $products = Product::latest('id')->with('product_image');
        
        if($request->get('keyword') !=''){
            $products = $products->where('title','like', '%'.$request->keyword.'%');
        }


        $products = $products->paginate();
        return view('admin.product.list',compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data = [];
        $categories = Category::OrderBy('name','Asc')->get();
        $brands = brand::OrderBy('name','Asc')->get();

        $data['categories']=$categories;
        $data['brands']=$brands;

        return view('admin.product.create',$data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $rules = [
            'title' => 'required',
            'slug'  => 'required',
            'price' => 'required|numeric',
            'sku'   => 'required|unique:products',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            // 'related_products' => 'required',
            'is_featured' => 'required|in:Yes,No',

        ];

        if(!empty($request->track_qty) && ($request->track_qty == 'Yes')) {
            $rules['qty'] = 'required|numeric';
        }

        $validator = Validator::make($request->all(),$rules);

        if($validator->passes()){

           $product = new product();
           $product->title = $request->title;
           $product->slug  = $request->slug;
           $product->short_description = $request->short_description;
           $product->description = $request->description;
           $product->shipping_returns = $request->shipping_returns;
           $product->price = $request->price;
           $product->compare_price = $request->compare_price;
           $product->category_id = $request->category;
           $product->subcategory_id = $request->sub_category;
           $product->brand_id = $request->brand;
           $product->sku = $request->sku;
           $product->barcode = $request->barcode;
           $product->track_qty = $request->track_qty;
           $product->qty = $request->qty;
           $product->status = $request->status;
           $product->related_products = (!empty($request->related_products)) ? implode(',',$request->related_products) : '';
           $product->save();

            // Save Gallery pics

            if(!empty($request->image_array)){
                foreach($request->image_array as $temp_image_id){

                    $tempImageInfo = $temp_image_id=TempImage::find($temp_image_id);
                    $extArray = explode('.',$tempImageInfo->name);
                    $ext = last($extArray);

                    $productImage = new ProductImage();
                    $productImage->product_id = $product->id;
                    $productImage->image = 'NULL';
                    $productImage->save();

                    $imageName = $product->id.'-'.$productImage->id.'-'.time().'.'.$ext;
                    $productImage->image = $imageName;
                    $productImage->save();

                    // Genearte Product 

                    $spath = public_path().'/temp/'.$tempImageInfo->name;
                    $dpath = public_path().'/uploads/Products/'.$imageName;
                    File::copy($spath,$dpath);


                }
            }

           Session::flash('success', 'Product Added Successfully!!');

           return response()->json([
            'status' => true,
            'success' => 'Product Added Successfully!!'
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
        $data = [];

        $product = product::find($id);

        $ProductImage = ProductImage::where('product_id',$product->id)->get();

        $subcategories = subcategory::where('id',$product->subcategory_id)->OrderBy('name','Asc')->get();

        $categories = Category::OrderBy('name','Asc')->get();

        $brands = brand::OrderBy('name','Asc')->get();

        // fetch related products
        $relatedProducts[] = '';
        if($product->related_products!=''){
            $productArray = explode(',',$product->related_products);
            $relatedProducts = product::whereIn('id',$productArray)->get();
        }

        $data['ProductImage'] = $ProductImage;
        $data['product'] = $product;
        $data['categories'] = $categories;
        $data['subcategories'] = $subcategories;
        $data['brands'] = $brands;
        $data['relatedProducts'] = $relatedProducts;

        if(empty($product)){
            return redirect()->route('product.products');
        }

        return view('admin.product.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = product::find($id);

        if(empty($product)){
            return response()->json([
                'status'  => false,
                'notFound' => true,
                'message' => 'Product not found'
            ]);
        }

        $rules = [
            'title' => 'required',
            'slug'  => 'required',
            'price' => 'required|numeric',
            'sku'   => 'required|unique:products,sku,'.$product->id.',id',
            'track_qty' => 'required|in:Yes,No',
            'category' => 'required|numeric',
            'related_products' => 'required',
            'is_featured' => 'required|in:Yes,No',


        ];

        if(!empty($request->track_qty) && ($request->track_qty == 'Yes')) {
            $rules['qty'] = 'required|numeric';
        }

        $validator = Validator::make($request->all(),$rules);

        if($validator->passes()){
           
           $product->title = $request->title;
           $product->slug  = $request->slug;
           $product->short_description = $request->short_description;
           $product->description = $request->description;
           $product->shipping_returns = $request->shipping_returns;
           $product->price = $request->price;
           $product->compare_price = $request->compare_price;
           $product->category_id = $request->category;
           $product->subcategory_id = $request->sub_category;
           $product->brand_id = $request->brand;
           $product->sku = $request->sku;
           $product->barcode = $request->barcode;
           $product->track_qty = $request->track_qty;
           $product->qty = $request->qty;
           $product->status = $request->status;
           $product->related_products = (!empty($request->related_products)) ? implode(',',$request->related_products) : '';
           $product->save();

           
           Session::flash('success', 'Product Updated Successfully!!');


           return response()->json([
            'status' => true,
            'success' => 'Product Updated Successfully!!'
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
        $product = product::find($id);

        if(empty($product)){
            session::flash('error','Product Not Found');
            return response()->json([
                'status'  => true,
                'message' => 'Product Not Found!!'
            ]);
        }

        $productImages = ProductImage::where('product_id',$id)->get();

        if(empty($productImages)){
            foreach($productImages as $productImage){
             File::delete(public_path('uploads/product/'.$productImage->image));
            }

            ProductImage::where('product_id',$id)->delete();  
        }

        $product->delete();

        session::flash('success','Product Deleted Successfully!!');

        return response()->json([
            'status'  => true,
            'message' => 'Product deleted successfully'
        ]);
    }

    public function getProducts(Request $request){

        $termProduct = [];
        if($request->term != ''){
            $products = Product::where('title','like','%'.$request->term.'%')->get();

            if($products !=null){
                foreach($products as $product){
                    $termProduct[] = array('id' => $product->id, 'text' => $product->title);
                }
            }
        }
       return response()->json([
        'tags' => $termProduct,
        'status' => true
       ]); 
    }

    public function productRatings(Request $request){
        $ratings = ProductRating::select('product_ratings.*','products.title as productTitle')->orderBy('product_ratings.created_at','DESC');
        $ratings = $ratings->leftJoin('products','products.id','product_ratings.product_id');
        if($request->get('keyword') !=''){
            $ratings = $ratings->orwhere('products.title','like', '%'.$request->keyword.'%');
            $ratings = $ratings->orwhere('product_ratings.username','like', '%'.$request->keyword.'%');
        }
        $ratings = $ratings->paginate(10);
        return view('admin.product.ratings',compact('ratings'));
    }

    public function changeRatingStatus(Request $request) {
    
        $productRating = ProductRating::find($request->id);
        $productRating->status = $request->status;
        $productRating->save();

        session()->flash('success','Status changed Successfully!!');

        return response()->json([
            'status' => true
        ]);

    }

}
