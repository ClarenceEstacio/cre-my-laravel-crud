<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

// use Illuminate\Support\Facades\DB;
// use Illuminate\Validation\Rules\Exists;

class StudentController extends Controller
{
    public function store(Request $request){
        $validated = $request->validate([
            "first_name" => ['required', 'min:4'],
            "last_name" => ['required', 'min:4'],
            "gender" => ['required'],
            "age" => ['required'],
            //                                             table    email-column
            "email" => ['required', 'email', Rule::unique('students', 'email')],
        ]);


        Student::create($validated);

        return redirect('/')->with('message', 'New Student was added successfully!');
        
        
        
    }
    public function login(){
        if(View::exists('user.login')){
            return view('user.login');
        }else{
            // return abort(404);
            return response()->view('errors.404');
        }
    }
    public function create(){
        if(View::exists('students.create')){
            return view('students.create')->with('title', 'Add New');
        }else{
            // return abort(404);
            return response()->view('errors.404');
        }
    }
    public function index(){
        // get all data/column from student table
        // $data = Student::all();

        //get specific data/column value from student table
        // $data = Student::where('id', 1)->get();

        //eloquent wildcard searching
        // $data = Student::where('gender', 'like', '%Rence%')->get();
        // eloquent operand or comparison
        //$data = Student::where('age', '>', 25)->get();
        // eloquent specfic gender/value
        //$data = Student::where('gender', 'Male')->get();
        //eloquent ordering [asc - desc]
        // $data = Student::where('gender', 'male')->orderBy('first_name', 'asc')->get();
        // eloquent add limit
        // $data = Student::where('gender', 'male')->orderBy('first_name', 'asc')->limit(5)->get();
        // eloquent custom query builder count groupBy
        // $data = DB::table('students')
        //     ->select(DB::raw('gender, count(*) as gender_count'))
        //     ->groupBy('gender')
        //     ->get();
        // found exception 
        // $data = Student::where('id',1)->firstOrFail()->get();  
        // $data = Student::all();
        //                      table name
        $students = DB::table('students')
            ->orderBy('created_at', 'desc')->paginate(10);

        return view('students.index', ['students' => $students]);
        // when your using composer you can direct call the view return view('students.index');
    }

    public function show($id){
        // eloquent found exception
        $data = Student::findOrFail($id);
        return view('students.edit',['student' => $data]);

    }

    public function update(Request $request , Student $student){
        $validated = $request->validate([
            "first_name" => ['required', 'min:4'],
            "last_name" => ['required', 'min:4'],
            "gender" => ['required'],
            "age" => ['required'],
            //                                             
            //"email" => ['required', 'email'],
        ]);
        $student->update($validated);
        
        // return back()->with('message', 'Your data was successfully updated');
        return redirect('/')->with('message', 'New Student was added successfully!');
        
    }
    public function destroy(Request $request , Student $student){
        $student->delete();
        return redirect('/')->with('message', 'Date was successfully Deleted');
    }
}
