<?php

namespace App\Http\Controllers\Social;

use App\Http\Controllers\Controller;
use App\Http\Requests\Social\CommentDeleteRequest;
use App\Http\Requests\Social\CommentRequests;
use App\Models\Comment;
use App\Models\Plant;
use App\Models\Recipe;
use App\Services\Social\CommentService;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    public function add(CommentService $commentService, CommentRequests $request): RedirectResponse
    {
        $data = $request->validated();

        $entity = match ($data['entity_type']) {
            'plant' => Plant::query()->findOrFail($data['entity_id']),
            'recipe' => Recipe::query()->findOrFail($data['entity_id']),
        };

        $commentService->create(
            $entity,
            (int) $request->user()->getAuthIdentifier(),
            $data['content'],
        );

        return back()->with('success', 'Комментарий добавлен.');
    }

    public function delete(CommentDeleteRequest $request, CommentService $commentService): RedirectResponse
    {
        $comment = Comment::query()
            ->whereKey($request->validated('comment'))
            ->where('is_deleted', false)
            ->firstOrFail();

        abort_unless(
            $comment->user_id === (int) $request->user()->getAuthIdentifier(),
            403,
            'Вы можете удалить только свой комментарий.',
        );

        $commentService->remove($comment);

        return back()->with('success', 'Комментарий удалён.');
    }
}
