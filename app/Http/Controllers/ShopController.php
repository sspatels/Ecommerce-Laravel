<?php

namespace App\Http\Controllers;

use App\Models\brand;
use App\Models\Category;
use App\Models\product;
use App\Models\ProductRating;
use App\Models\subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ShopController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, $categorySlug = null, $subCategorySlug = null)
    {
    
        $categorySelected = '';
        $subCategorySelected = '';
        $brandsArray = [];

        
        $categories = Category::orderBy('name','ASC')->with('sub_category')->where('status',1)->where('showHome','Yes')->get();

        $brands = brand::orderBy('name','ASC')->where('status',1)->get();

        $products = product::where('status',1);

        // Apply Filters here
        if(!empty($categorySlug)){
            $category = Category::where('slug',$categorySlug)->first();
            $products = $products->where('category_id',$category->id);
            $categorySelected = $category->id;
        }

        if(!empty($subCategorySlug)) {
            $subCategory = subcategory::where('slug',$subCategorySlug)->first();
            $products = $products->where('subcategory_id',$subCategory->id);
            $subCategorySelected = $subCategory->id;
        }

        if(!empty($request->get('brand'))){
            $brandsArray = explode(',',$request->get('brand'));
            $products = $products->wherein('brand_id',$brandsArray);
        }

        if($request->get('price_min')!='' && $request->get('price_max')!=''){
            if($request->get('price_max')==1000){
                $products =  $products->whereBetween('price',[intval($request->get('price_min')),1000000]);
            }else{
                $products =  $products->whereBetween('price',[intval($request->get('price_min')),intval($request->get('price_max'))]);
            }
        }

        if(!empty($request->get('search'))){
            $products = $products->where('title','like','%'.$request->get('search').'%');
        }

        if($request->get('sort')!=''){
            if($request->get('sort')=='latest'){
                $products = $products->orderBy('id','DESC');
            }else if($request->get('sort')=='price_asc'){
                $products = $products->orderBy('price','ASC');
            }else{
                $products = $products->orderBy('price','DESC');
            }
        }else{
            $products = $products->orderBy('id','DESC');
        }


        $products = $products->orderBy('id','DESC');

        $products = $products->paginate(6);

        $data['categories'] = $categories;
        $data['brands'] = $brands;
        $data['products'] = $products;
        $data['categorySelected'] = $categorySelected;
        $data['subCategorySelected'] = $subCategorySelected;
        $data['brandsArray'] = $brandsArray;
        $data['priceMax'] = (intval($request->get('price_max')==0) ? 1000 : $request->get('price_max'));
        $data['priceMin'] = (intval($request->get('price_min')));
        $data['sort'] = $request->get('sort');


        return view('front.shop',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function product($slug)
    {
        $products = product::where('slug',$slug)
                            ->withCount('product_ratings')
                            ->withSum('product_ratings','rating')
                            ->with(['product_image','product_ratings'])
                            ->first();

        if($products==null){
            abort(404);
        }

        // Fetch related Products
        $relatedProducts = collect(); // start empty collection

        if (!empty($products->related_products)) {
            $productArray = explode(',', $products->related_products);
            $relatedProducts = Product::whereIn('id', $productArray)
                ->with('product_image')
                ->get();
        }



        $data['product'] = $products;
        $data['relatedProducts'] = $relatedProducts;

        $avgRating = '0.00';
        $avgRatingPer = 0;
        if ($products->product_ratings_count > 0){
            $avgRating = number_format(($products->product_ratings_sum_rating/$products->product_ratings_count),2);
            $avgRatingPer = ($avgRating*100)/5;
        }

        $data['avgRating'] = $avgRating;
        $data['avgRatingPer'] = $avgRatingPer;

        return view('front.product',$data);
    }

    public function saveRating(Request $request,$product_id) {
        $validator = Validator::make($request->all(),[
            'name' => 'required|min:5',
            'email' => 'required|email',
            'comment' => 'required|min:10',
            'rating' => 'required'
        ]);

        if($validator->passes()){ 
            
         $count = ProductRating::where('email',$request->email)->where('product_id',$product_id)->count();

         if($count > 0){
            session()->flash('error','You alraedy rated this product!!');
            return response()->json([
                'status' => true,
              ]);
         }
          
          
          $productRating = new ProductRating();
          $productRating->product_id  = $product_id;
          $productRating->username = $request->name;
          $productRating->email     = $request->email;
          $productRating->comment = $request->comment;
          $productRating->rating = $request->rating;
          $productRating->save();

          session()->flash('success','Thanks for your rating');

          return response()->json([
            'status' => true,
            'message' => 'Thanks for Your rating'
          ]);

        }else{
            return response()->json([
                'status' => false,
                'error' => $validator->errors()
            ]);
        }

    }
}
