<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $projects = auth()->user()->projects()->latest()->get();
        return Inertia::render('Client/Dashboard', [
            'projects' => $projects
        ]);
    }
}
