<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class ActivityLogController extends Controller
{
    public function index()
    {
        if (! Auth::check()) {
            return redirect('/');
        }

        $cacheKey = 'activity_logs';

        $logs = Cache::remember($cacheKey, 180, function () {
            return ActivityLog::with('user')
                ->latest('created_at')
                ->get();
        });

        return view('activityLog', compact('logs'));
    }
}
