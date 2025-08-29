<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
 

class UserController extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            "name" => ['required', 'min:4'],
            "email" => ['required', 'email', Rule::unique('users', 'email')],
            "password" => ['required', 'min:6', 'confirmed']
        ]);

        // hash password
        $validated['password'] = Hash::make($validated['password']);

        // dito na pwede mong i-save sa DB gamit User model
        // User::create($validated);

        $user = User::create($validated);
        
        Auth::login($user);
        
    }
    public function login(){
        if(View::exists('user.login')){
            return view('user.login');
        }else{
            // return abort(404);
            return response()->view('errors.404');
        }
    }
    public function process(Request $request){
        $validated = $request->validate([
            "email" => ['required', 'email'],
            "password" => ['required']
        ]);

        if(Auth::attempt($validated)){
            $request->session()->regenerate();
            return redirect('/')->with('message', "welcome back!");
        }

        return back()->withErrors(['email' => 'login failed'])->onlyInput('email');

    }

    public function resgister(){
        if(View::exists('user.register')){
            return view('user.register');
        }else{
            return response()->view('errors.404');
        }

    }
    public function logout (Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('message', 'logout successful');
    }

    public function index(){
        return 'Hello from user controller';
    }


     public function show($id){
      
       
            $data = array(
                "id" => $id,
                "name" => "Clarence Estacio", 
                "age" => 23,
                "email" => "Clarence@gmail.com"
            );
             return view('user')
            ->with('name', 'Clarence Estacio')
            ->with('age', 2)
            ->with('email', 'clarence@gmail.com')
            ->with('id', $id)
            ->with('data', $data);
    }
    // public function show($id){
    //     $data = array(
    //         "id" => $id,
    //         "name" => "Clarence Estacio", 
    //         "age" => 23,
    //         "email" => "Clarence@gmail.com"
    //     );

    //     return view('user', $data);
    // }
}
