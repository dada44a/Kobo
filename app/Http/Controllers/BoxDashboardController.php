<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class BoxDashboardController extends Controller
{
    public function index(){
        return Inertia::render('Box/Dashboard');
    }

    public function workspace(){
        return Inertia::render('Box/Workspace');
    }
}
