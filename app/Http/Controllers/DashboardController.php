<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return redirect()->route('admin.employees');
        } elseif ($user->role === 'teknisi') {
            return redirect()->route('teknisi.schedules');
        } elseif ($user->role === 'client') {
            return redirect()->route('client.schedules');
        }
        abort(403);
    }
}
