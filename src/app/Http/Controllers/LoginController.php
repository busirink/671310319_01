<?php

namespace App\Http\Controllers;


use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;

class LoginController extends Controller
{
    //
    public function index() {
        
        return Inertia::render('Admin/Login');
    }

    public function store (Request $request) {

        $request->validate(
            [
                'email' => 'required|string',
                'password' => 'required|string',
            ],
            [
                'email.required' => 'กรุณากรอก email',
                'password.required' => 'กรุณากรอก password',
            ]
        );

        $user = User::where('email',$request->email)->first();
        if($user && Hash::check($request->password,$user->password)){
            Auth::login($user);
            return redirect()->to('/admin');
        }

        return redirect()->back()->withErrors(['email'=>'ไม่พบข้อมูลกรุณาตรวจสอบ Email']);
    }

    public function logout(){
        Auth::logout();
        return redirect()->to('/admin/login');
    }


}