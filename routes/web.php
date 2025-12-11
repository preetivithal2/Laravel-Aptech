<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});


// function user($email){
//         return view('contact-us' , ['email' => $email]);
//     }

// Route::get('/about/{name}', function ($name) {
//     echo $name;
//     return view('about' , ["name" => $name]);
// });



// route::view('/home' , 'home');

//  route::redirect('/home' , '/');

// route::get('user' , [UserController::class, 'getuser']);

// route::get('contact' , [UserController::class, 'user']);



public function store(Request $request)
{
    $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:students,email',
    ]);

}

?>