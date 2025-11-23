<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function showChangePasswordForm() {
        return view('admin.change-password');
    }

    public function changePassword(Request $request) {
        $validator = Validator::make($request->all(),[
            'old_password' => 'required',
            'new_password' => 'required|min:5',
            'confirm_password' => 'required|same:new_password'
        ]);

        if($validator->passes()){
        // $user = User::select('*')->where('id',Auth::user()->id)->first();
        $id = Auth::guard('admin')->user()->id;
        $admin = User::where('id',$id)->first();
        if($admin->password != $request->old_password){
            session()->flash('error','Your old password is incorrect, please try again');
            return response()->json([
                'status' => true
            ]);
        }
        $admin->password = $request->new_password;
        $admin->update();

        session()->flash('success','Password Updated Succesfully!!');
        return response()->json([
            'status' => true,
            'message' => 'Password Updated Succesfully!!'
        ]);

        }else{
            return response()->json([
                'status' => false,
                'error' => $validator->errors()
            ]);
        }
    }

}
