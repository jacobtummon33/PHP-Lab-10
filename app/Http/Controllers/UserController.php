<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;


class UserController extends Controller {


    public function register(Request $request) {
        $incomingData = $request->validate([
            "name" => ["required", "string", "max:255"],
            "email" => ["required", "string"],
            "password" => ["required", "string", "min:7"] 
        ]);

      $incomingData["password"] = bcrypt($incomingData["password"]);

      $user = User::create($incomingData);
      auth()->login($user);
      return redirect("/page1");
       

    }



    public function login(Request $request) {
        $credentials = $request->validate([
            'name' => ['required','string'],
            'password' => ['required', 'string'],
        ]);
        if(auth()->attempt([
            "name"=> $credentials["name"],
            "password"=> $credentials["password"]
        ])) {
            $request->session()->regenerate();
            return redirect()->intended("/page1");
        } else {
            return redirect("/page1")->withErrors([
                "loginError" => "Invalid information"
            ]);
        }
    }
public function logout(Request $request) {
    auth()->logout();
    return redirect("/");
}
}











?>