<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateUserRoleRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

#[Middleware('auth')]
#[Middleware('permission:gestionar-roles')]
class UserRoleController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with('roles')
            ->orderBy('name')
            ->get();

        $roles = Role::query()
            ->orderBy('name')
            ->pluck('name');

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function update(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $user->syncRoles($request->validated('roles', []));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Roles actualizados correctamente.');
    }
}
