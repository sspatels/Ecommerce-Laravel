<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\country;
use App\Models\product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
use App\Models\CustomerAddress;
use App\Models\DiscountCoupon;
use App\Models\ShippingCharge;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Validator;
use PharIo\Manifest\Author;

class CartController extends Controller
{
    public function addToCart(Request $request){

    $product = product::with('product_image')->find($request->id);

    if($product == null){
        return response()->json([
            'status' => false,
            'message' => 'Record not found'
        ]);
    }
    // cart library 
    if(Cart::count() > 0) {
    // Product found in cart
    // Check if this product already in the cart
    // Return as message that product already added in your cart
    // if product not found in the cart, then add product in cart

    // it will give cart collection
    $cartContent = Cart::content();
    $productAlreadyExists = false;

    foreach($cartContent as $item){
        if($item->id == $product->id){
        $productAlreadyExists = true;

        }
    }

    if($productAlreadyExists == false){
        Cart::add($product->id, $product->title, 1, $product->price, ['productImage' => (!empty($product->product_image)) ?$product->product_image->first() : ''] );
        $status = true;
        $message = '<strong>'.$product->title.'</strong>'.' added in your cart successfully.';
        Session::flash('success', $message);
    }else{
        $status = false;
        $message = $product->title.' already added in cart';  
    }

    }else{
        // cart is empty

        Cart::add($product->id, $product->title, 1, $product->price, ['productImage' => (!empty($product->product_image)) ?$product->product_image->first() : ''] );
        $status = true;
        $message = '<strong>'.$product->title.'</strong>'.' added in your cart successfully.';
        Session::flash('success', $message);

    }

    return response()->json([
        'status' => $status,
        'message' => $message
    ]);
   
    }

    public function cart(){
        // dd(Cart::content());
        $cartContent = Cart::content();
        $data['cartContent'] = $cartContent;
        return view('front.cart',$data);
    }

    public function updateCart(Request $request){

        $rowId = $request->rowId;
        $qty = $request->qty;

        $itemInfo = Cart::get($rowId);

        $product = product::find($itemInfo->id);
        // check qty available in stock

        if($product->track_qty == 'Yes'){
            if($qty <= $product->qty){
                Cart::update($rowId,$qty);
                $message = 'Cart Updated Succesfully!!';
                $status = true;
                Session::flash('success', $message);
            }else{
                $message = 'Request qty('.$qty.') not available in stock';
                $status = false;
                Session::flash('error', $message);
            }
        }else{
            Cart::update($rowId,$qty);
            $message = 'Cart Updated Succesfully!!';
            $status = true;
            Session::flash('success', $message);
        }

        return response()->json([
            'status' => $status,
            'message' => $message
        ]);

    }

    public function deleteItem(Request $request){

        $itemInfo = Cart::get($request->rowId);
        if($itemInfo == null){
            $errorMessage = 'Item not found in cart';
            Session::flash('error', $errorMessage);
            return response()->json([
                'status' => false,
                'message' => $errorMessage
            ]); 
        }

        Cart::remove($request->rowId);
        $message = 'Item removed from cart successfully';
        Session::flash('success', $message);
        return response()->json([
            'status' => true,
            'message' => $message
        ]);
    }

    public function checkout() {

        $discount = 0;

        //  -- if cart is empty redirect to cart page
        if(Cart::count() == 0){
            return redirect()->route('front.cart');
        }

        // -- if user is not logged in then redirect to login page
        if(Auth::check() == false){

            if(!session()->has('url.intended')){
                session(['url.intended' => url()->current() ]);
            }
            return redirect()->route('account.login');
        }

        session()->forget('url.intended');

        $countries = country::orderBy('name','ASC')->get();

        $customAddress = CustomerAddress::Where('user_id',Auth::user()->id)->first();

         // Apply Discount Here

        $subTotal = Cart::subtotal(2,'.','');

        if(session()->has('code')){
            $code = session()->get('code');
    
            if($code->type == 'percent'){
                $discount =  ($code->discount_amount/100)*$subTotal;
            }else{
                $discount = $code->discount_amount;
            }
        }

        // Calculate shipping here
        if($customAddress != ''){
            $userCountry  = $customAddress->country_id;

            $shippingInfo = ShippingCharge::where('country_id',$userCountry)->first();
    
            // echo $shippingInfo->amount;
    
            $totalQty = 0;
            $totalShippingCharge = 0;
            $grandTotal = 0;
            foreach (Cart::content() as $item){
                $totalQty += $item->qty;
            }
    
            $totalShippingCharge = $totalQty*$shippingInfo->amount;
    
            $grandTotal = ($subTotal-$discount)+$totalShippingCharge;
    
        }else{
            $grandTotal = ($subTotal-$discount);
            $totalShippingCharge = 0;
        }


        return view('front.checkout',[
            'countries'     => $countries,
            'customAddress' => $customAddress,
            'totalShippingCharge' => $totalShippingCharge,
            'discount'  => $discount,
            'grandTotal'  => $grandTotal
        ]);
    }

    public function processCheckout(Request $request){
        
        // Step 1 - validate details
        $validator = Validator::make($request->all(),[
            'first_name' => 'required|min:3',
            'last_name'  => 'required',
            'email'      => 'required',
            'country'    => 'required',
            'address'    => 'required|min:30',
            'apartment'  => 'required',
            'city'       => 'required',
            'state'      => 'required',
            'zip'        => 'required',
            'mobile'     => 'required',
        ]);

        if($validator->fails()){
            return response()->json([
                'status' => false,
                'error'  =>  $validator->errors()
            ]);
        }

        // step 2 - Save user address

       $user = Auth::user();

       CustomerAddress::updateorCreate(
        ['user_id' => $user->id],
        [
            'user_id' => $user->id,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'country_id' => $request->country,
            'address'    => $request->address,
            'apartment'  => $request->apartment,
            'city'       => $request->city,
            'state'      => $request->state,
            'zip'        => $request->zip,
            'mobile'     => $request->mobile
        ]
        );

        // step 3 store data in orders table

        if($request->payment_method == 'cod'){

            $discountCodeId = '';
            $promoCode = '';
            $shipping = 0;
            $discount = 0;
            $subTotal = Cart::subtotal(2,'.','');
            $grandTotal = $subTotal+$shipping;


            // Apply Discount Here

            if(session()->has('code')){
                $code = session()->get('code');
        
                if($code->type == 'percent'){
                    $discount =  ($code->discount_amount/100)*$subTotal;
                }else{
                    $discount = $code->discount_amount;
                }

                $discountCodeId = $code->id;
                $promoCode = $code->code;
        
            }

            $shippingInfo = ShippingCharge::where('country_id',$request->country_id)->first();

            $totalQty = 0;
            foreach (Cart::content() as $item){
                $totalQty += $item->qty;
            }
    
            if($shippingInfo != null){

            $shipping = $totalQty*$shippingInfo->amount;

            $grandTotal = ($subTotal-$discount)+$shipping;

        }else{

        $shippingInfo = ShippingCharge::where('country_id','rest_of_world')->first();


        // $shippingCharge = $totalQty*$shippingInfo->amount;

        $shipping = $totalQty*(120);

        $grandTotal = ($subTotal-$discount)+$shipping;


        }
            
            $order = new Order;
            $order->subtotal   = $subTotal;
            $order->shipping   = $shipping;
            $order->grand_total = $grandTotal;
            $order->discount    = $discount;
            $order->coupon_code_id    = $discountCodeId;
            $order->coupon_code    = $promoCode;
            $order->payment_status    = 'not paid';
            $order->status    = 'pending' ;
            $order->user_id    = $user->id;
            $order->first_name = $request->first_name;
            $order->last_name  = $request->last_name;
            $order->email      = $request->email;
            $order->mobile     = $request->mobile;
            $order->address    = $request->address;
            $order->apartment  = $request->apartment;
            $order->state      = $request->state;
            $order->city       = $request->city;
            $order->zip        = $request->zip;
            $order->mobile     = $request->mobile;
            $order->notes      = $request->notes;
            $order->country_id = $request->country;
            $order->save();

        // step 4 store order items in order items table

            foreach(Cart::content() as $item){
                $orderItem = new OrderItem;
                $orderItem->order_id   =  $order->id;
                $orderItem->product_id =  $item->id;
                $orderItem->name       =  $item->name;
                $orderItem->qty        =  $item->qty;
                $orderItem->price      =  $item->price;
                $orderItem->total      =  $item->price*$item->qt;
                $orderItem->save();

                // Update Product Stock
            
               $productData = Product::find($item->id);
               if($productData->track_qty == 'Yes') {
                $currentQty = $productData->qty;
                $updateQty = $currentQty-$item->qty;
                $productData->qty = $updateQty;
                $productData->save();
               }
            }

            // Send Order OrEmail
            orderEmail($order->id,'customer');

            Session::flash('success','You have Successfully placed your Order.');

            Cart::destroy();

            session()->forget('code');

            return response()->json([
                'status'  => true,
                'orderId' => $order->id,
                'message' => 'Oder Saved successfully'
            ]);
            

        }else{

        }
        

    }

    public function thankyou($id) {
        return view('front.thanks',[
            'id' => $id
        ]);
    }

    public function getOrderSummary(Request $request){
     $grandTotal = 0;
     $subTotal = Cart::subtotal(2,'.','');
     $discount = 0;
     $discountString = '';

    // Apply Discount Here

    if(session()->has('code')){
       $code = session()->get('code');

        if($code->type == 'percent'){
            $discount =  ($code->discount_amount/100)*$subTotal;
        }else{
            $discount = $code->discount_amount;
        }

        $discountString = '<div class="mt-4" id="discount-response">
            <strong>'.session()->get('code')->code.'</strong>
            <a class="btn btn-sm btn-danger" id="remove-discount"><i class="fa fa-times"></i></a>
            </div>';

    }
    

      if($request->country_id > 0){

        $shippingInfo = ShippingCharge::where('country_id',$request->country_id)->first();

        $totalQty = 0;
        foreach (Cart::content() as $item){
            $totalQty += $item->qty;
        }
        
        if($shippingInfo != null){

            $shippingCharge = $totalQty*$shippingInfo->amount;

            $grandTotal = ($subTotal-$discount)+$shippingCharge;

            return response()->json([
                'status' => true,
                'grandTotal' => number_format($grandTotal,2),
                'discount'  => number_format($discount,2),
                'discountString' => $discountString,
                'shippingCharge' => number_format($shippingCharge,2)
            ]);

        }else{

        $shippingInfo = ShippingCharge::where('country_id','rest_of_world')->first();


        // $shippingCharge = $totalQty*$shippingInfo->amount;

        $shippingCharge = $totalQty*(120);

        $grandTotal = ($subTotal-$discount)+$shippingCharge;

        return response()->json([
            'status' => true,
            'grandTotal' => number_format($grandTotal,2),
            'discount'  => number_format($discount,2),
            'discountString' => $discountString,
            'shippingCharge' => number_format($shippingCharge,2)
        ]);

        }

      }else{
       
        return response()->json([
            'status' => true,
            'grandTotal' => number_format($subTotal-$discount,2),
            'discount'  => number_format($discount,2),
            'discountString' => $discountString,
            'shippingCharge' => number_format(0,2)
        ]);
      }
    }

    public function applyDiscount(Request $request){
     
     $code = DiscountCoupon::where('code',$request->code)->first();

     if($code == null){
        return response()->json([
            'status' => false,
            'message' => 'Invalid discount coupon'
        ]);
     }

    //  check if coupon start date is valid or not

    $now = Carbon::now();

    if($code->starts_at !=''){
        $startDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->starts_at);

        if($now->lt($startDate)){
            return response()->json([
                'status' => false,
                'message' => 'Invalid discount coupon'
            ]);
        }

    }

    if($code->expires_at !=''){
        $endDate = Carbon::createFromFormat('Y-m-d H:i:s', $code->expires_at);

        if($now->gt($endDate)){
            return response()->json([
                'status' => false,
                'message' => 'Invalid discount coupon'
            ]);
        }

    }

    // Max Uses Check

    if($code->max_uses > 0) {
        $couponUsed = Order::where('coupon_code_id',$code->id)->count();

        if($couponUsed >= $code->max_uses) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid discount coupon'
            ]);
        }  
    }


    // Max Uses User Check

    if($code->max_uses_user > 0) {
        $couponUsedByUser = Order::where(['coupon_code_id' => $code->id, 'user_id' => Auth::user()->id])->count();

        if($couponUsedByUser >= $code->max_uses_user) {
            return response()->json([
                'status' => false,
                'message' => 'You Already used this Coupon'
            ]);
        }
    
    }

    // Min Amount Condition Check

    $subTotal = Cart::subtotal(2,'.','');

    if($code->min_amount > 0) {
        if($subTotal < $code->min_amount){
            return response()->json([
                'status' => false,
                'message' => 'Your min Amount must be $'.$code->min_amount.'.'
            ]); 
        }
    }





    session()->put('code',$code);

    return $this->getOrderSummary($request);

    }

    public function removeCoupon(Request $request){
        session()->forget('code');
        return $this->getOrderSummary($request);
    }

}
