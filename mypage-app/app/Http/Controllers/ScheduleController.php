<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        // タブ
        $tab = $request->get('tab', 'schedule');

        // 不正値対策
        if (!in_array($tab, ['schedule', 'entry', 'completed'])) {
            $tab = 'schedule';
        }

        // $unreadScheduleCount = Schedule::where('user_id', $userId)
        //     ->where('status', 'schedule')
        //     ->where('is_read', false)
        //     ->count();

        // $unreadEntryCount = Schedule::where('user_id', $userId)
        //     ->where('status', 'entry')
        //     ->where('is_read', false)
        //     ->count();

        // $unreadCompletedCount = Schedule::where('user_id', $userId)
        //     ->where('status', 'completed')
        //     ->where('is_read', false)
        //     ->count();

        return view('schedule.index', compact(
            'tab',
            // 'unreadScheduleCount',
            // 'unreadEntryCount',
            // 'unreadCompletedCount',
        ));
    }
}