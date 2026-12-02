<?php

namespace App\Http\Controllers;

use App\Services\HomeServices;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(Request $request, HomeServices $home): Response
    {
        return Inertia::render('HomePage', $home->show($request->user()));
    }
}
