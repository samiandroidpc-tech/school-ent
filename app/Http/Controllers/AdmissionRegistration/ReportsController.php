<?php

namespace App\Http\Controllers\AdmissionRegistration;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index()
    {
        return view('AdmissionRegistration.reports.index');
    }
}