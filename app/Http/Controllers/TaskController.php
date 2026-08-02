<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Activity;
use App\Models\Committee;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager loading untuk activity dan committee
        $tasks = Task::with(['activity', 'committee'])->latest()->get();
        return view('task.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $activities = Activity::all();
        $committees = Committee::all();
        return view('task.create', compact('activities', 'committees'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'activity_id'  => 'required|exists:activities,id',
            'committee_id' => 'nullable|exists:committees,id',
            'nama_task'    => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'deadline'     => 'required|date',
            'status'       => 'required|in:To Do,Progress,Review,Done',
        ]);

        Task::create($validated);
        return redirect()->route('task.index')->with('success', 'Tugas berhasil ditambahkan!');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $activities = Activity::all();
        $committees = Committee::all();
        return view('task.edit', compact('task', 'activities', 'committees'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'activity_id'  => 'required|exists:activities,id',
            'committee_id' => 'nullable|exists:committees,id',
            'nama_task'    => 'required|string|max:255',
            'deskripsi'    => 'nullable|string',
            'deadline'     => 'required|date',
            'status'       => 'required|in:To Do,Progress,Review,Done',
        ]);

        $task->update($validated);
        return redirect()->route('task.index')->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('task.index')->with('success', 'Tugas berhasil dihapus!');
    }
}
