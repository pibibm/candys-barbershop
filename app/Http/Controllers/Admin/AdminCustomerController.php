<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminCustomerController extends Controller
{
    public function index()
    {
        $customers = [];
        if (Schema::hasTable('users')) {
            $customers = DB::table('users')->get();
        }

        return view('Admin.customers.index', compact('customers'));
    }

    public function show($id)
    {
        return back();
    }
}