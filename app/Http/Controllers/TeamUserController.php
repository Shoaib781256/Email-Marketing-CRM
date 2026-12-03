<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class TeamUserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $users = User::where('company_id', $request->user()->company_id)
            ->orderBy('name')
            ->paginate(15);

        return view('team.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,marketer,viewer'],
        ]);

        $permissionsByRole = [
            'admin' => ['templates.manage', 'campaigns.manage', 'campaigns.send', 'campaigns.schedule', 'reports.view', 'contacts.manage'],
            'marketer' => ['templates.manage', 'campaigns.manage', 'campaigns.send', 'campaigns.schedule', 'reports.view', 'contacts.manage'],
            'viewer' => ['reports.view'],
        ];

        User::create([
            'company_id' => $request->user()->company_id,
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'permissions' => $permissionsByRole[$data['role']],
            'is_active' => true,
        ]);

        return back()->with('success', "Team user '{$data['name']}' created as {$data['role']}.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($user->company_id === $request->user()->company_id, 403);

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', $user->is_active ? 'User activated.' : 'User deactivated.');
    }
}
