<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Http\Requests\Social\ReactionRequest;
use App\Services\Social\ReactionService;
use Illuminate\Http\RedirectResponse;

class ReactionController extends Controller
{
    public function add(ReactionRequest $request, ReactionService $service): RedirectResponse
    {
        $data = $request->validated();
        $service->add((int) $request->user()->id, $data['reaction_type'], (int) $data['comment_id']);

        return back();
    }
}


