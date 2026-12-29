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
        $response = DB::select("SELECT * from student_tb;");

        $totalstudent = count($response);
        $totalcourse = count(DB::select("select DISTINCT student_course  from student_tb;"));
        $totalinst = count(DB::select("select DISTINCT student_institute  from student_tb;"));
        $year = DB::select("SELECT course_duration from student_tb;");
        $avgval = 0;
        for ($i = 0; $i < count($year); $i++) {
            $avgval += $year[$i]->course_duration;
        }
        $avgduration =  $avgval / count($year);



        return view("student.index", compact("response", "totalstudent", "totalcourse", "totalinst", "avgduration"));
    }
    function studentedit($id)
    {
        $finddata = DB::selectOne("SELECT * from student_tb where id = $id");

        return view("student.edit", compact("finddata"));
    }
    function studentupdate($id, Request $req)
    {

        $req->validate([
            "studentname" => "required",
            "studentemail" => "required",
            "studentdob" => "required",
            "studentgender" => "required",
            "studentinstitute" => "required",
            "studentcourse" => "required",
            "studentcourseduration" => "required",
            "studentaddress" => "required"
        ]);
        $profileimage = "";
        if ($req->studentimage != null) {
            $profileimage = $req->studentimage;
        } else {
            $profileimage = $req->oldimg;
        }

        $query = DB::update("UPDATE student_tb Set student_name ='$req->studentname', student_email='$req->studentemail',student_dob='$req->studentdob',student_profile_image='$profileimage',student_course='$req->studentcourse',student_gender='$req->studentgender',student_institute='$req->studentinstitute',student_address='$req->studentaddress',course_duration='$req->studentcourseduration' where id = $id;");
        if ($query) {
            return redirect("/student/");
        }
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
            "studentcourse" => "required",
            "studentcourseduration" => "required",
            "studentaddress" => "required"
        ]);

        $query = DB::insert("INSERT INTO student_tb (student_name,student_email,student_dob,student_profile_image,student_course,student_gender,student_institute,student_address,course_duration) values('$req->studentname','$req->studentemail','$req->studentdob','$req->studentimage','$req->studentcourse','$req->studentgender','$req->studentinstitute','$req->studentaddress','$req->studentcourseduration');");
        if ($query) {
            return redirect("/student/");
        }
    }
    function studentdelete($id){
        $delete = DB::delete("DELETE from student_tb where id = $id");
         return redirect("/student/");
    }
}
