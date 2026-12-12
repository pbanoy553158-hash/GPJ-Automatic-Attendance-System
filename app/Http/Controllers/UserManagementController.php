<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($users) use ($search): void {
                $users->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }

        return view('users.index', [
            'users' => $query->orderBy('name')->paginate(10)->withQueryString(),
            'summary' => [
                'total' => User::count(),
                'active' => User::where('is_active', true)->count(),
                'admins' => User::where('role', 'admin')->where('is_active', true)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('users.form', [
            'user' => new User,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(['admin', 'staff'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account created.');
    }

    public function edit(User $user): View
    {
        return view('users.form', [
            'user' => $user,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user),
            ],
            'role' => ['required', Rule::in(['admin', 'staff'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $isSelf = (int) $request->user()->getKey() === (int) $user->getKey();
        $willRemainActiveAdmin = $validated['role'] === 'admin'
            && (bool) $validated['is_active'];

        if ($isSelf && ! $willRemainActiveAdmin) {
            throw ValidationException::withMessages([
                'role' => 'You cannot demote or deactivate your own administrator account.',
            ]);
        }

        DB::transaction(function () use ($validated, $user): void {
            $willRemainActiveAdmin = $validated['role'] === 'admin'
                && (bool) $validated['is_active'];

            if ($user->isAdmin() && $user->is_active && ! $willRemainActiveAdmin) {
                $activeAdmins = User::query()
                    ->where('role', 'admin')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get(['id'])
                    ->count();

                if ($activeAdmins <= 1) {
                    throw ValidationException::withMessages([
                        'role' => 'At least one active administrator account must remain.',
                    ]);
                }
            }

            if (blank($validated['password'] ?? null)) {
                unset($validated['password']);
            }

            $user->update($validated);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User account updated.');
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        if ((int) $request->user()->getKey() === (int) $user->getKey()) {
            throw ValidationException::withMessages([
                'user' => 'You cannot deactivate your own account.',
            ]);
        }

        DB::transaction(function () use ($user): void {
            if ($user->isAdmin() && $user->is_active) {
                $activeAdmins = User::query()
                    ->where('role', 'admin')
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->get(['id'])
                    ->count();

                if ($activeAdmins <= 1) {
                    throw ValidationException::withMessages([
                        'user' => 'At least one active administrator account must remain.',
                    ]);
                }
            }

            $user->update(['is_active' => ! $user->is_active]);
        });

        return redirect()
            ->route('admin.users.index')
            ->with('success', $user->is_active
                ? 'User account activated.'
                : 'User account deactivated.');
    }
}
