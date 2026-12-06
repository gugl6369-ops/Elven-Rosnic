<?php

namespace App\Services\Social;

use App\Models\Reaction;

class ReactionService
{
    public function add(int $user_id, string $reaction_type, int $comment_id): bool
    {
        $reaction = Reaction::query()
            ->where('user_id', $user_id)
            ->where('comment_id', $comment_id);

        $current = $reaction->first();

        if ($current?->reaction_type === $reaction_type) {
            $reaction->delete();
            return false;
        }

        Reaction::query()->updateOrInsert(
            ['user_id' => $user_id, 'comment_id' => $comment_id],
            ['reaction_type' => $reaction_type],
        );

        return true;
    }
}
