<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('can:view_dashboard', ['only' => ['index']]);
    }
    public function index()
    {
        return view('dashboard');
    }
}
