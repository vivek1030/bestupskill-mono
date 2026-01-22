<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RoleEnum;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::latest();

        if ($request->has('search') && ! empty($request->search)) {

            $searchTerm = '%'.strtolower(trim($request->search)).'%';

            $query->where(function ($q) use ($searchTerm) {

                $q->whereRaw('LOWER(email) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(username) LIKE ?', [$searchTerm]);

            });

        }

        $users = $query->paginate(20);
        $roles = RoleEnum::cases();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => ['required', new Enum(RoleEnum::class)],
        ]);

        $user = User::findOrFail($id);

        // Prevent admin from demoting themselves (optional but recommended safety)
        if ($user->id === auth()->id() && (int) $request->role !== RoleEnum::ADMIN->value) {
            return back()->with('error', 'You cannot demote yourself from Admin.');
        }

        $user->update([
            User::ROLE => $request->role,
        ]);

        return back()->with('success', 'User role updated successfully.');
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update([
            User::IS_ACTIVE => ! $user->is_active,
        ]);

        return back()->with('success', 'User status updated successfully.');
    }
}
