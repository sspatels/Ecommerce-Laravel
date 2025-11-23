<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\User;
use App\Models\product;
use App\Models\Wishlist;
use App\Mail\ContactEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class FrontController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = product::where('is_featured','Yes')->orderBy('id','DESC')->where('status',1)->get();

        $latestProducts = product::orderBy('id','ASC')->where('status',1)->take(8)->get();

        $data['products']       = $products;
        $data['latestProducts'] = $latestProducts;

        return view('front.home',$data);
    }

    public function addToWishList(Request $request) {

        if(Auth::check() == false) {

            session(['url.intended' => url()->previous()]);

            return response()->json([
                'status' => false
            ]);
        }

        $product =  product::where('id',$request->id)->first();

        if($product == null) {
            return response()->json([
                'status'  => true,
                'message' => '<div class="alert alert-danger">Product Not Found</div>'
            ]);
        }

        // $wishlist = new Wishlist;
        // $wishlist->user_id = Auth::user()->id;
        // $wishlist->product_id = $request->id;
        // $wishlist->save();

        Wishlist::updateOrCreate(
            [
                'user_id' => Auth::user()->id,
                'product_id' => $request->id
            ],
            [
                'user_id' => Auth::user()->id,
                'product_id' => $request->id
            ]
            );


        return response()->json([
            'status'  => true,
            'message' => '<div class="alert alert-success"><strong>'.$product->title.'</strong> Added in your Wishlist</div>'
        ]);

    }

    public function page($slug) {
        $page = Page::Where('slug',$slug)->first();

        if($page == null){
            abort(404);
        }

        return view('front.page',[
            'page' => $page
        ]);
    }

    public function sendContactEmail(Request $request) {

        $validator = Validator::make($request->all(),[
            'name' => 'required',
            'email' => 'required',
            'msg_subject' => 'required',
            'message' => 'required',
        ]);

        if($validator->passes()){
         
            // send email here

            $mailData = [
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->msg_subject,
                'message' => $request->message,
                'mail_subject' => 'You have received a contact'
            ];

            $admin = User::where('id',1)->first();

            Mail::to($admin->email)->send(new ContactEmail($mailData));

            session()->flash('success','Contact Us Form Submitted Succesfully!!');

            return response()->json([
                'status' => true,
                'message' => 'Contact Us Form Submitted Succesfully!!'
            ]);

        }else{
            return response()->json([
                'status' => false,
                'error' => $validator->errors()
            ]);
        }
    }

   
}
