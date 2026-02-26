<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;
use Illuminate\Support\Facades\Auth;

class SiswaDashboardController extends Controller
{
    public function index()
    {
        $aspirasis = Aspirasi::where('user_id', Auth::id())
                            ->latest()
                            ->get();

        return view('siswa.dashboard', compact('aspirasis'));
    }
}