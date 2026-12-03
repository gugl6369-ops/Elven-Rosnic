<?php

namespace App\Http\Controllers\Plant;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Services\Plants\ViewService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ViewPlantController extends Controller{


    public function show(Plant $plant, ViewService $viewService)
    {
        return Inertia::render('plant/PlantPage', $viewService->view($plant));
    }
}
