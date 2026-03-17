<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Models\Student;

/* LOGIN PAGE */
Route::get('/', function () {
    return view('login');
});

/* LOGIN ACTION */
Route::post('/login', function (Request $request) {

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return redirect('/')->with('error','Invalid login');
    }

    Auth::login($user);

    return redirect('/dashboard');
});


/* PROTECTED ROUTES */
Route::middleware('auth')->group(function () {

    /* DASHBOARD */
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    /* STUDENT PAGE */
    Route::get('/students', function () {
        $students = Student::all();
        return view('students', compact('students'));
    });

    /* CREATE STUDENT */
    Route::post('/students', function (Request $request) {

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age
        ]);

        return redirect('/students');
    });

    /* DELETE STUDENT */
    Route::delete('/students/{id}', function ($id) {

        Student::find($id)->delete();

        return redirect('/students');
    });

    /* LOGOUT */
    Route::post('/logout', function () {

        Auth::logout();

        return redirect('/');
    });

});

// create multiple users
Route::get('/create-users', function () {
    return view('create-users');
});


Route::post('/create-users', function (Request $request) {

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password)
    ]);

    return "User created successfully";
});