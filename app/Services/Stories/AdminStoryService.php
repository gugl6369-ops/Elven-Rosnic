<?php

namespace App\Services\Stories;

use App\Models\Story;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AdminStoryService
{
    public function all()
    {
        return Story::query()->with('author:id,name,username')->orderByDesc('id')->get();
    }

    public function create(array $data, int $authorId): Story
    {
        $media = $data['media'];
        unset($data['media']);
        return Story::query()->create($this->mediaData($media) + $data + ['author_id' => $authorId]);
    }

    public function update(Story $story, array $data): Story
    {
        $media = $data['media'] ?? null;
        unset($data['media']);
        $previousMedia = $story->media_url;
        if ($media instanceof UploadedFile) {
            $data += $this->mediaData($media);
        }
        $story->update($data);
        if ($media instanceof UploadedFile) {
            $this->removeStoredMedia($previousMedia);
        }
        return $story;
    }

    public function delete(Story $story): void
    {
        $story->delete();
        $this->removeStoredMedia($story->media_url);
    }

    private function mediaData(UploadedFile $media): array
    {
        return [
            'media_url' => '/storage/'.$media->store('stories', 'public'),
            'media_type' => str_starts_with($media->getMimeType() ?? '', 'video/') ? 'video' : 'image',
        ];
    }

    private function removeStoredMedia(string $url): void
    {
        if (str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(substr($url, strlen('/storage/')));
        }
    }
}
