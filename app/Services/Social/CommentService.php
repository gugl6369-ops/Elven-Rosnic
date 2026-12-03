<?php

namespace App\Services\Social;

use App\Models\Comment;
use App\Models\Plant;
use App\Models\Recipe;

class CommentService
{
    public function create(Plant|Recipe $entity, int $userId, string $content): Comment
    {
        return $entity->comments()->create([
            'user_id' => $userId,
            'content' => $content,
            'is_deleted' => false,
        ]);
    }

    public function remove(Comment $comment): void
    {
        $comment->is_deleted = true;
        $comment->save();
    }
}
