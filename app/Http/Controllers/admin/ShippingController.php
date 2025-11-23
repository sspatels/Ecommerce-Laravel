<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\country;
use App\Models\ShippingCharge;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class ShippingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $countries = country::get();
        $countries = country::all();
        $data['countries'] = $countries;

        $shippingCharges = ShippingCharge::select('shipping_charges.*','countries.name')->leftjoin('countries','countries.id','shipping_charges.country_id')->get();

        $data['shippingCharges'] = $shippingCharges;
        return view('admin.shipping.create',$data);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'country' => 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator->passes()){
            
            $shipping = new ShippingCharge;
            $shipping->country_id = $request->country;
            $shipping->amount    = $request->amount;
            $shipping->save();

          session()->flash('success','Shipping Added Successfully');
          

            return response()->json([
                'status' => true,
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

        $shippingCharges = ShippingCharge::find($id);
        $data['shippingCharges'] = $shippingCharges;

        $countries = country::all();
        $data['countries'] = $countries;
        return view('admin.shipping.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(),[
            'country' => 'required',
            'amount' => 'required|numeric'
        ]);

        if($validator->passes()){
            $shipping = ShippingCharge::find($id);
            $shipping->country_id = $request->country;
            $shipping->amount      = $request->amount;
            $shipping->save();

            session()->flash('success','Shipping Updated Successfully');

            return response()->json([
                'status' => true,
                'message'=> 'Shipping Updated Successfully'
            ]);


        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $shipping = ShippingCharge::find($id);
        $shipping->delete();

        session()->flash('success','Shipping Deleted Successfully!!');

        return response()->json([
            'status' => true,
            'message' => 'Shipping Deleted Successfully!!'
        ]);

    }
}
