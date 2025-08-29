<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use Database\Factories\StudentFactory;
use Illuminate\Support\Facades\Route;

// Common routes naming 
// index - Show all data
// show - show a single data 
// create - Show a form to add new data
// store - store a data 
// edit - show form to a data
// update - update a data
// destroy - delete a data


  Route::controller(UserController::class)->group(function(){
      Route::get('/login','login')->name('login')->middleware('guest');
      Route::post('/login/process','process' );
      Route::get('/register', 'resgister');
      Route::post('/store','store');
      Route::post('/logout','logout');
  });
  
  
  

    Route::controller(StudentController::class)->group(function(){
      Route::get('/', [StudentController::class, 'index'])->middleware('auth');
      Route::get('/add/student', 'create');
      Route::post('/add/student', 'store');
      Route::get('/student/{id}',  'show');
      Route::put('/student/{student}',  'update');
      Route::delete('/student/{student}',  'destroy');
    });

  //  Route::get('/add/student',[StudentController::class, 'create']);
  //   Route::post('/add/student',[StudentController::class, 'store']);

  //   Route::get('/student/{id}', [StudentController::class, 'show']);
  //   Route::put('/student/{student}', [StudentController::class, 'update']);

  //   Route::delete('/student/{student}', [StudentController::class, 'destroy']);

  
 

  

  


// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', function () {
//     return view('index');
// });

// Route::get('/',[StudentController::class, 'index']);

// Route::get('/user', [UserController::class, 'index']);

// Route::get('/user/{id}',[UserController::class, 'show']);

// Route::get('/students', [StudentController::class, 'index']);
// Route::get('/student/{id}', [StudentController::class, 'show']);




// Route::get('/user', [UserController::class, 'index'])->name('login');

// Route::get('/user/{id}',[UserController::class, 'show'])->middleware('auth');



// Route::get('/user/{id}/{group}', function($id, $group){
//     return response($id.'-'.$group,200 );
// });

// Route::get('/request-json', function(){
//     return response()->json(['name' => 'Clarence', 'age'=>23]);
// });

// Route::get('/request-download', function(){
//     $path = public_path().'/sampletext.txt';
//     $name = 'sample.text';
//     $headers = array('content-type : application/text-plain');

//     return response()->download($path, $name, $headers);
// });


