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

    public function createStory(){
        return Inertia::render('Box/CreateStory');
    }

    public function promote(){
        return Inertia::render('Box/Promote');
    }
}
