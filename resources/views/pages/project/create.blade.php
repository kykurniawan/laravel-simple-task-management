@extends('layouts.main')

@section('title', 'Create Project')

@section('content')
    <div class="max-w-lg mx-auto">
        <x-header-panel title="Create Project">
            <x-slot name="actions">
                <x-button-link href="{{ route('task.index') }}">Back</x-button-link>
            </x-slot>
        </x-header-panel>
        <div class="border border-gray-200 p-4 rounded-lg bg-gray-100">
            <form action="{{ route('project.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" id="name"
                        class="mt-1 p-2 rounded-lg border border-gray-200 bg-white w-full text-gray-500"
                        value="{{ old('name') }}">
                    <x-input-error name="name" />
                </div>
                <x-button type="submit" class="bg-gray" theme="sky">Save</x-button>
            </form>
        </div>
    </div>
@endsection
