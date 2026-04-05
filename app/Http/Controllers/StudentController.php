<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $fname = "Stephanie Claire";
        $lname = "Nique";
        $course = "BSIT";
        $year_level = "2nd Year";

        return view('studentinfo', compact('fname', 'lname', 'course', 'year_level'));
    }
}
