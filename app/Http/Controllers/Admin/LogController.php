<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminActivityLog;

class LogController extends Controller
{
      public function index()
    {
        $logs = AdminActivityLog::latest()->get();
        return view('admin.logs.index', compact('logs'));
    }
}
