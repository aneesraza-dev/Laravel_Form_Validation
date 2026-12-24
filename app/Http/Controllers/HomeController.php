<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    function index()
    {
        return view("index");
    }
    function contactinfo()
    {
        return view("contact");
    }

    function studentcreate()
    {
        return view("student.create");
    }
    function studentindex()
    {
        return view("student.index");
    }
    function studentedit()
    {
        return view("student.edit");
    }
    function studentcreateaction(Request $req)
    {

        $req->validate([
            "studentname" => "required",
            "studentemail" => "required",
            "studentdob" => "required",
            "studentimage" => "required",
            "studentgender" => "required",
            "studentinstitute" => "required",
            "studentcourse"=>"required",
            "studentcourseduration" => "required",
            "studentaddress" => "required"
        ]);

        $query = DB::insert("INSERT INTO student_tb (student_name,student_email,student_dob,student_profile_image,student_course,student_gender,student_institute,student_address,course_duration) values('$req->studentname','$req->studentemail','$req->studentdob','$req->studentimage','$req->studentcourse','$req->studentgender','$req->studentinstitute','$req->studentaddress','$req->studentcourseduration');");
        if($query){
            return redirect("/student/");
        }
    
        }
}
