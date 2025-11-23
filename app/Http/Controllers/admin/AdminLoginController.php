<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AdminLoginController extends Controller
{
    public function index (){
        return view('admin.login');
    }

    public function authenticate(Request $request){

        $validator = Validator::make($request->all(),[
            'email'    => 'required|email',
            'password' => 'required'
        ]);


        if($validator->passes()){
            
            // validate Login 
            $user = User::where('email','=',$request->email)->first();
            if($user && $request->password == $user->password){
                Auth::guard('admin')->login($user);
                if($user->role == 1){
                    return redirect()->route('admin.dashboard');
                }else{
                Auth::guard('admin')->logout($user);
                    return redirect()->route('admin.login')->with('error', 'you are not authorizeed to access admin panel.');
                }
            }else{
                return redirect()->route('admin.login')->with('error', 'Either Email/Password is incorrect');
            }

            // if(Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password],$request->get('remember'))){
              
            //     return redirect()->route('admin.dashboard');

            // }else{

            //  return redirect()->route('admin.login')->with('error', 'Either Email/Password is incorrect');

            // }

        }else{
            return redirect()->route('admin.login')
                   ->withErrors($validator)
                   ->withInputs($request->only('email'));
        }
    }
}
