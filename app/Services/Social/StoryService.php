<?php

namespace App\Services\Social;

use App\Models\Story;

class StoryService{

    public function show() {

        return Story::query()->where('is_active', true)->orderBy('id')->get([
            'id',
            'author_id',
            'media_url',
            'media_type',
            'caption',
            'link_url',
            'active_from',
            'active_until',
            'is_active',
            'created_at',
        ]);
    }

}
