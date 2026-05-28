<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Movie;
use App\Models\Series;
use App\Models\Player;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 例：よく使うKPI（モデル名はあなたのプロジェクトに合わせて調整）
        $kpi = [
            'users'  => class_exists(User::class) ? User::count() : 0,
            'movies' => class_exists(Movie::class) ? Movie::count() : 0,
            'series' => class_exists(Series::class) ? Series::count() : 0,
            'players'=> class_exists(Player::class) ? Player::count() : 0,
        ];

        // 例：直近ユーザー（なければ消してOK）
        $recentUsers = class_exists(User::class)
            ? User::latest()->take(10)->get()
            : collect();

        return view('admin.dashboard', compact('kpi', 'recentUsers'));
    }
}
