<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $aspirasis = Aspirasi::where('user_id', Auth::id())
                            ->latest()
                            ->get();

        return view('admin.dashboard', compact('aspirasis'));
    }
}