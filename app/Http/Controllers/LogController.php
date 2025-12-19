<?php

namespace App\Http\Controllers;

use App\Models\UserLog;

class LogController extends Controller
{
    public function index()
    {
        $logs = UserLog::with('user')->latest()->get();
        return view('pages.logs.index', compact('logs'));
    }
}
