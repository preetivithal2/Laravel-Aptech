<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    function getuser(){
        return "this is a classroom!";
    }

    function user($email){
        return view('contact-us' , ['email' =>$email]);
    }
}
