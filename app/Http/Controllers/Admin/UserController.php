<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserTierRequest;
use App\Models\Tier;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/Users', [
            'users' => User::orderBy('name')->paginate(20)->through(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role->label(),
                'tier_id' => $user->tier_id,
            ]),
            'tiers' => Tier::orderBy('price_cents')->get(['id', 'name']),
        ]);
    }

    /** No real payment: the administrator changes the tier (O6). */
    public function updateTier(UpdateUserTierRequest $request, User $user): RedirectResponse
    {
        // tier_id is deliberately not mass assignable.
        $user->forceFill(['tier_id' => $request->validated('tier_id')])->save();

        return back();
    }
}
