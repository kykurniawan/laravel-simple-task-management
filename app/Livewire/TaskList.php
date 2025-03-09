<?php

namespace App\Livewire;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class TaskList extends Component
{
    public $projectId = '';
    public $search = '';

    public function render()
    {
        $projects = Project::query()->orderBy('created_at', 'desc')->get();
        $query = Task::query();
        if ($this->projectId) {
            $query->where('project_id', $this->projectId);
        }
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }
        $tasks = $query->orderBy('priority', 'asc')->get();

        return view('livewire.task-list', [
            'projects' => $projects,
            'tasks' => $tasks
        ]);
    }

    #[On('priority-updated')]
    public function onPriorityUpdated($items)
    {
        DB::transaction(function () use ($items) {
            foreach ($items as $task) {
                Task::query()->where('id', $task['id'])->update(['priority' => $task['priority']]);
            }
        });
    }
}
