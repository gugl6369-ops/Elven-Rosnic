<?php


namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UpdatePoleRequest;
use App\Services\Users\PoleService;
use Illuminate\Http\RedirectResponse;

class PoleController extends Controller
{
    public function update(UpdatePoleRequest $request, PoleService $poles): RedirectResponse
    {
        $poles->update($request->user(), $request->validated());

        return back()->with('success', 'Поле сохранено.');
    }
}
