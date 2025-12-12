<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index() {
        $user = 'Connie';
        return view('students', [
            'name' => $user,
            'course' => 'BSIT',
            'section' => '3-1'
        ]);
    }
}
