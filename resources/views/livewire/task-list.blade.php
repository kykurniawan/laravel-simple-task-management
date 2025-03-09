<div>
    <div class="mb-2 flex gap-2">
        <div>
            <select wire:model.live="projectId" class="p-2 rounded-lg border border-gray-200 bg-gray-100 text-gray-600">
                <option value="">All Projects</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex-1">
            <input type="search" wire:model.live="search" placeholder="Search Tasks"
                class="p-2 rounded-lg border border-gray-200 bg-gray-100 w-full text-gray-600">
        </div>
    </div>
    <div class="grid gap-2" id="tasks">
        @forelse ($tasks as $task)
            <a href="{{ route('task.edit', ['task' => $task]) }}" data-task-id="{{ $task->id }}">
                <div class="shadow rounded-lg p-4 bg-gray-100 border border-gray-200 flex gap-2 items-center">
                    <div class="flex-1">
                        <h2 class="text-md font-semibold text-gray-800">
                            {{ $task->name }}
                        </h2>
                        <p class="text-sm text-gray-600">{{ $task->created_at->format('d F Y, H:m:s') }}</p>
                        @if ($task->project_id)
                            <span class="text-xs text-gray-600">{{ $task->project->name }}</span>
                        @endif
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="size-6 cursor-move handle">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </div>
                </div>
            </a>
        @empty
            <div class="p-4 bg-gray-100 border border-gray-200 rounded-lg text-gray-600 text-center">
                No tasks found
            </div>
        @endforelse
    </div>
</div>

@push('foot')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    <script>
        new Sortable(document.getElementById('tasks'), {
            animation: 150,
            ghostClass: 'bg-gray-300',
            handle : '.handle',
            onEnd: function(evt) {
                const tasks = document.getElementById('tasks');

                const items = Array.from(tasks.children).map((item, index) => ({
                    id: item.dataset.taskId,
                    priority: index + 1
                }));

                Livewire.dispatch('priority-updated', {
                    items
                });
            }
        });
    </script>
@endpush
