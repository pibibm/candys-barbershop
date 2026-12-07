<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', '30d');

        return view('Admin.reports.index', compact('period'));
    }
}