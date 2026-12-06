<?php

namespace App\Http\Controllers\Plant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Plant\CreateRequest;
use App\Http\Requests\Plant\DeleteRequest;
use App\Http\Requests\Plant\UpdateRequest;
use App\Models\Plant;
use App\Services\Plants\PlantService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class PlantController extends Controller
{

    public function index(PlantService $plantService) {
        return Inertia::render('admin/PlantsPage', ['plants' => $plantService->getPlants()]);
    }

    public function createOptions(PlantService $plantService) {
        return $plantService->viewCreate();
    }

    public function delete(DeleteRequest $request, PlantService $plantService): RedirectResponse
    {
        $plantService->delete((int) $request->validated('plant'));

        return back()->with('success', 'Растение удалено.');
    }

    public function show(Request $request, Plant $plant, PlantService $viewService)
    {
        $commentSort = $request->query('comment_sort', 'newest');
        $commentSort = in_array($commentSort, ['newest', 'oldest'], true) ? $commentSort : 'newest';

        return Inertia::render('plant/PlantPage', $viewService->view($plant, $commentSort));
    }

    public function store(CreateRequest $request, PlantService $plantService)
    {
        $plantService->create($request->validated());

        return redirect()->route('admin.plants.index');
    }

    public function update(UpdateRequest $request, Plant $plant, PlantService $plantService): RedirectResponse
    {
        $plantService->update($plant, $request->validated());

        return back()->with('success', 'Растение обновлено.');
    }
}
