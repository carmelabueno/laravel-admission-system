<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
Route::get('/', function () {

    $name = 'juan dela cruz';
    $age = 30;

    $programs = [
        ['id' => 1, 'code' => 'BSCS', 'name' => 'BS Computer Science', 'college' => 'College of Computing', 'slots' => 50, 'is_active' => true],
        ['id' => 2, 'code' => 'BSIT', 'name' => 'BS Information Technology', 'college' => 'College of Computing', 'slots' => 48, 'is_active' => 1],
        ['id' => 3, 'code' => 'BSIS', 'name' => 'BS Information Systems', 'college' => 'College of Computing', 'slots' => 45, 'is_active' => 1],
    ];

    return view('welcome', compact('name', 'age', 'programs'));

})->name('home');

Route::get('/sampleform', function () {
    return view('form');
});
Route::post('/sample/request', function (Request $request) {
    
    $uri = $request->path();
    $url = $request->url();
    $fullUrl = $request->fullUrl();
    $method = $request->method();
    $ip = $request->ip();
    //$name = $request->input('name');
    //$age = $request->input('age');
    $name = $request->query('name', '');

    //return 'Path: ' . $uri . '<br>URL: ' . $url . '<br>Full URL: ' . $fullUrl . '<br>Method: ' . $method . '<br>IP Address: ' . $ip . '<br>Name: ' . $name;

    return redirect()->route('home')->with('success', 'Form submitted successfully!');
})->name('sample');

Route::get('/admin/programs/{id}', function ($id) {
    return 'Program ID: ' . $id;
});

Route::get('/admin/programs/{id}/college/{collegeid}', function ($id, $collegeid) {
    return 'Program ID: ' . $id . ' College ID: ' . $collegeid;
});

Route::get('/admin/users/{page?}', function ($page = 1) {
    return 'Page: ' . $page;
});
