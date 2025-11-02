<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        if ($role->value == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role->value == 'seller') {
            return redirect()->route('seller.dashboard');
        } else {
            // Default redirect for customers or any other role
            return redirect()->route('customer.dashboard');
        }
    }
}