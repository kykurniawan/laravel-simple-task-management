<?php

namespace App\Http\Controllers;

use App\Http\Requests\Project\StoreRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function create(): View
    {
        return view('pages.project.create');
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $project = new Project();
        $project->name = $request->input('name');
        $project->save();

        return to_route('task.index');
    }
}
