<?php


namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\BlockUserRequest;
use App\Http\Requests\Users\ChangeRoleRequest;
use App\Services\Users\UserService;
use Inertia\Inertia;

class UserController extends Controller
{

    public function show(UserService  $service){
        return Inertia::render('admin/UsersPage', ['users' => $service->store()]);
    }

    public function changeRoleUser(ChangeRoleRequest $request, UserService $service) {
        $user_role = $service->changeRole((int) $request->validated('user_id'));

        if ($user_role) return back()->with('success', 'Права администратора выданы.');
        else return back()->with('success', 'Права администратора забраны.');

    }
    public function blockUser(BlockUserRequest $request, UserService $service) {
        $blocked = $service->blocked((int) $request->validated('user_id'));

        return back()->with('success', $blocked ? 'Пользователь заблокирован.' : 'Блокировка пользователя снята.');

    }
}
