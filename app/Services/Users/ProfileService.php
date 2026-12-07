<?php

namespace App\Services\Users;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileService
{
    public function update(User $user, array $data): void
    {
        $avatar = $data['avatar'] ?? null;
        unset($data['avatar']);
        $previousAvatar = $user->avatar;

        if ($avatar instanceof UploadedFile) {
            $data['avatar'] = '/storage/'.$avatar->store('avatars', 'public');
        }

        $user->update($data);

        if ($avatar instanceof UploadedFile && is_string($previousAvatar) && str_starts_with($previousAvatar, '/storage/')) {
            Storage::disk('public')->delete(substr($previousAvatar, 9));
        }
    }
}
