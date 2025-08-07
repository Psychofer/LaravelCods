<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    function getStudents(){

        $students= \App\Models\Student::all();
        $data= new \App\Models\Student;
        echo $data->testFunction();
        return view('students', ['data' => $students]);
    }
    function add(Request $request){
        $student= new Student();
        $student->name=$request->name;
        $student->email=$request->email;
        $student->phone=$request->phone;

        $result=$student->save();
        if($request){
            return redirect('list');
        }else {
            return "Kayıt başarısız";
        }
    }

    // function list(){
        
    //     $studentData= Student::paginate(3);
    //     return view('list-student',['students' => $studentData]);
    // }
    // function delete($id){
    //     $isDelete=Student::destroy($id);
    //     if($isDelete){
    //         return redirect('list');
    //     } else {
    //         return "Kayıt silinmedi";
    //     }
    // }
    function edit($id){
        $studentData=Student::find($id);
       return view('edit-student',['data' => $studentData]);
    }

    function editStudent(Request $request,$id){
        $student=Student::find($id);
        $student->name=$request->name;
        $student->email=$request->email;
        $student->phone=$request->phone;

        if($student->save()){
            return redirect('list');
        } else {
            return "Kayıt güncellenmedi";
        }
    }

    function search(Request $request){
        $studentData= Student::where('name','like',"%$request->search%")->get();
        return view('list-student',['students' => $studentData,'search'=>$request->search]);
    }

    function deleteMultiple(Request $request){
        $result=Student::destroy($request->ids);
        
        if($request){
            return redirect('list');
        } else {
            return "öğrenci silindi ";
        }
    }

    // function list(){
    //     return Student::all();
    // }

    function save(){
        $student= new Student();
        $student->name="tony";
        $student->phone="3333";
        $student->email="tony@gmail.com";

        if($student->save()){
            return "Kayıt başarılı";
        } else {
            return "Kayıt başarısız";
        }

    }

    function list(){
        return Student::all();
    }

    function addStudent(Request $request){
        $rules= array(
            'name'=>'required|min:2 |max:10',
            'phone'=>'required|min:2',
            'email'=>'required|email',
        );
        $validation= Validator::make($request->all(),$rules);
        if($validation->fails()){
            return $validation->errors();
        }else{
            $student= new Student();
            $student->name=$request->name;
            $student->phone=$request->phone;
            $student->email=$request->email;
        
            if($student->save()){
                return ["result"=>"yeni öğrenci eklendi."];
            } else {
                return ["result"=>"öğrenci eklenemedi."];
            }
        }
        
    }

    function updateStudent(Request $request){
        $student= Student::find($request->id);
        $student->name=$request->name;
        $student->phone=$request->phone;
        $student->email=$request->email;

        if($student->save()){
            return ["result"=>"öğrenci güncellendi."];
        } else {
            return ["result"=>"öğrenci güncellenemedi."];
        }
    }
    function deleteStudent($id){
        $student= Student::destroy($id);
        if($student){
            return ["result"=>"öğrenci silindi."];
        } else {
            return ["result"=>"öğrenci silinemedi."];
        }
    }

    function searchStudent($name){
        $student= Student::where('name','like',"%$name%")->get();
        if($student){
            return ["result"=>$student];
        } else {
            return ["result"=>"öğrenci bulunamadı."];
        }
    }
}
