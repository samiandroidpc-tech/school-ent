<?php

namespace App\Http\Controllers\SchoolManagement;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class InstructionsController extends Controller
{
    public function index()
    {
        return view('SchoolManagement.instructions.index');
    }
}