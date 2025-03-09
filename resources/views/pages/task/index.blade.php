@extends('layouts.main')

@section('title', 'My Tasks')

@section('content')
    <div class="max-w-lg mx-auto">
        <x-header-panel title="My Tasks">
            <x-slot name="actions">
                <x-button-link href="{{ route('task.create') }}">Add Task</x-button-link>
                <x-button-link href="{{ route('project.create') }}">Add Project</x-button-link>
            </x-slot>
        </x-header-panel>
        @livewire('task-list')
    </div>
@endsection
