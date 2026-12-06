<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Story\SaveRequest;
use App\Http\Requests\Story\UpdateRequest;
use App\Models\Story;
use App\Services\Stories\AdminStoryService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class StoryController extends Controller
{
    public function index(AdminStoryService $service)
    {
        return Inertia::render('admin/StoriesPage', ['stories' => $service->all()]);
    }

    public function store(SaveRequest $request, AdminStoryService $service): RedirectResponse
    {
        $service->create($request->validated(), (int) $request->user()->id);
        return back()->with('success', 'История создана.');
    }

    public function update(UpdateRequest $request, Story $story, AdminStoryService $service): RedirectResponse
    {
        $service->update($story, $request->validated());
        return back()->with('success', 'История обновлена.');
    }

    public function delete(Story $story, AdminStoryService $service): RedirectResponse
    {
        $service->delete($story);
        return back()->with('success', 'История удалена.');
    }
}
