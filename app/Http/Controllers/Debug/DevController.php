<?php

namespace App\Http\Controllers\Debug;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DevController extends Controller
{
    /**
     * Switch to a seeded user for testing purposes.
     * This controller is only available in local environment.
     */
    public function switchUser(string $role)
    {
        if (!app()->environment('local')) {
            abort(404);
        }

        $user = User::where('role', $role)->first();
        
        if (!$user) {
            return back()->with('error', "No user found with role: {$role}");
        }

        Auth::login($user);
        
        return redirect()->route('dashboard')
            ->with('success', "Switched to {$role} user: {$user->name}");
    }
}