<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            $totalUsers = User::count();
            $totalPosts = Post::count();

            $today = Carbon::today();
            $todayUsers = User::whereDate('created_at', $today)->count();
            $todayPosts = Post::whereDate('created_at', $today)->count();

            $recentPosts = Post::with('user')
                ->latest()
                ->take(10)
                ->get();

            $recentUsers = User::latest()
                ->take(10)
                ->get();

            $weeklyData = $this->getWeeklyStatistics();

            return view('admin.dashboard', compact(
                'totalUsers',
                'totalPosts',
                'todayUsers',
                'todayPosts',
                'recentPosts',
                'recentUsers',
                'weeklyData'
            ));

        } catch (\Exception $e) {
            return view('admin.dashboard', [
                'totalUsers' => 0,
                'totalPosts' => 0,
                'todayUsers' => 0,
                'todayPosts' => 0,
                'recentPosts' => collect(),
                'recentUsers' => collect(),
                'weeklyData' => []
            ]);
        }
    }

    private function getWeeklyStatistics()
    {
        $weeklyData = [];
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);

            $weeklyData[] = [
                'day' => $date->format('D'),
                'full_day' => $date->format('l'),
                'date' => $date->format('Y-m-d'),
                'users' => User::whereDate('created_at', $date)->count(),
                'posts' => Post::whereDate('created_at', $date)->count()
            ];
        }

        return $weeklyData;
    }
}
