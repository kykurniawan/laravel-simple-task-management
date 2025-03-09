@extends('layouts.main')

@section('title', 'Create Task')

@section('content')
    <div class="max-w-lg mx-auto">
        <x-header-panel title="Create Task">
            <x-slot name="actions">
                <x-button-link href="{{ route('task.index') }}">Back</x-button-link>
            </x-slot>
        </x-header-panel>
        <div class="border border-gray-200 p-4 rounded-lg bg-gray-100">
            <form action="{{ route('task.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" id="name"
                        class="mt-1 p-2 rounded-lg border border-gray-200 bg-white w-full text-gray-500"
                        value="{{ old('name') }}">
                    <x-input-error name="name" />
                </div>
                <div class="mb-4">
                    <label for="priority" class="block text-sm font-medium text-gray-700">Priority</label>
                    <input type="number" name="priority" id="priority"
                        class="mt-1 p-2 rounded-lg border border-gray-200 bg-white w-full text-gray-500"
                        value="{{ old('priority') }}">
                    <x-input-error name="priority" />
                </div>
                <div class="mb-4">
                    <label for="project" class="block text-sm font-medium text-gray-700">Project</label>
                    <select name="project_id" id="project"
                        class="mt-1 p-2 rounded-lg border border-gray-200 bg-white text-gray-500">
                        <option value="">No Project</option>
                        @foreach ($projects as $project)
                            <option @if (old('project_id') == $project->id) selected @endif value="{{ $project->id }}">
                                {{ $project->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error name="project" />
                </div>
                <x-button type="submit" class="bg-gray" theme="sky">Save</x-button>
            </form>
        </div>
    </div>
@endsection
