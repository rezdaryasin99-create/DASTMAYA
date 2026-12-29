<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', [
            'roles' => Role::cases(),
        ]);
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $user = new User($request->safe()->only(['name', 'email', 'phone', 'password']));
        $user->role = $request->enum('role', Role::class);
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('Account created for :name.', ['name' => $user->name]));
    }

    /** The properties of a deleted agent go to the admin, so no property is lost. */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();

        // The admin cannot delete their own account.
        abort_if($user->is($admin), 403);

        DB::transaction(function () use ($user, $admin) {
            $user->properties()->update(['agent_id' => $admin->id]);
            $user->delete();
        });

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('Account of :name deleted.', ['name' => $user->name]));
    }
}
