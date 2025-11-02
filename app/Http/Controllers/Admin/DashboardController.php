<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Enums\UserRole;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSellers = User::where('role', UserRole::SELLER->value)->count();
        $totalCustomers = User::where('role', UserRole::CUSTOMER->value)->count();

        $users = User::latest()
            ->paginate(10);

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSellers',
            'totalCustomers',
            'users'
        ));
    }
}