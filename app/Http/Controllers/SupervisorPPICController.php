<?php

namespace App\Http\Controllers;

use App\Support\DashboardData;
use Illuminate\Support\Facades\Auth;

class SupervisorPPICController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', DashboardData::untuk(Auth::user()));
    }
}
