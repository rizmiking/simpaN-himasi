<?php

namespace App\Http\Controllers;


use App\Models\Activity;
use App\Models\Committee;
use App\Models\Task;
use App\Models\Document;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Mengambil ringkasan total data
        $totalActivities = Activity::count();
        $totalCommittees = Committee::count();
        $totalTasks = Task::count();
        $totalDocuments = Document::count();
        $completedTasks = Task::where('status', 'Selesai')->count();
        $pendingTasks = Task::where('status', '!=', 'Selesai')->count();

        // 2. Mengambil kegiatan yang statusnya BUKAN 'Selesai' untuk dipantau progresnya
        $activeActivities = Activity::with('tasks')
            ->where('status', '!=', 'Selesai')
            ->latest()
            ->get();

        return view('dashboard.index', compact(
            'totalActivities',
            'totalCommittees',
            'totalTasks',
            'totalDocuments',
            'activeActivities'
        ));


        $recentActivities = Activity::latest()->take(5)->get();

        $upcomingActivities = Activity::whereDate('start_date', '>=', now())
            ->orderBy('start_date')
            ->take(5)
            ->get();
    }
}
