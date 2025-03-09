<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\StoreRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::query()->orderBy('priority', 'asc')->get();

        return view('pages.task.index', [
            'tasks' => $tasks
        ]);
    }

    public function create(): View
    {
        $projects = Project::query()->orderBy('created_at', 'desc')->get();

        return view('pages.task.create', [
            'projects' => $projects
        ]);
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $task = new Task;
        $task->project_id = $request->input('project_id');
        $task->name = $request->input('name');
        $task->priority = $request->input('priority');
        $task->save();

        return to_route('task.index');
    }

    public function edit(Task $task): View
    {
        $projects = Project::query()->orderBy('created_at', 'desc')->get();

        return view('pages.task.edit', [
            'task' => $task,
            'projects' => $projects
        ]);
    }

    public function update(StoreRequest $request, Task $task): RedirectResponse
    {
        $task->project_id = $request->input('project_id');
        $task->name = $request->input('name');
        $task->priority = $request->input('priority');
        $task->save();

        return to_route('task.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return to_route('task.index');
    }
}
