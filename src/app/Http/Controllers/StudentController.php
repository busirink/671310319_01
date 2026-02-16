<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    //
    public function index() {

        $students = Student::get();

        return response()->json(
            [
                'data'=>$students,
                'message'=>'ok'
            
            ]);
    }

    public function show($id){
        $student = Student::with('faculty')->where('id',$id)->first();
        //dd($student->faculty->name);
        if(!$student){
            return response()->json(['message'=>'not found']);
        }

        return response()->json(
            [
                'data'=>$student,
                'message'=>'ok'
            
            ]);


    }

    public function store(Request $request) {

        $validator = Validator::make(
            $request->all(),
            [
                'first_name'=>'required',
                'last_name'=>'required',
                'number'=>'required',
                'faculty_id'=>'required|numeric'
            ]

        );

        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()]);
        }

        Student::create([
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'number'=>$request->number,
            'faculty_id'=>$request->faculty_id

        ]);

        return response()->json(['message'=>'ok']);

    }

    public function update($id,Request $request){

        $validator = Validator::make(
            $request->all(),
            [
                'first_name'=>'required',
                'last_name'=>'required',
                'number'=>'required',
                'faculty_id'=>'required|numeric'
            ]

        );

        if ($validator->fails()){
            return response()->json(['errors'=>$validator->errors()]);
        }

        $student = Student::where('id',$id)->update([
            'first_name'=>$request->first_name,
            'last_name'=>$request->last_name,
            'number'=>$request->number
        ]);

        return response()->json(['message'=>'updated']);

    }
    public function destroy($id) {
        $student = Student::where('id',$id)->update([
            'deleted_at'=>Date('Y-m-d H:i:s'),
        ]);
        return response()->json(['message'=>'deleted']);
    }
}
