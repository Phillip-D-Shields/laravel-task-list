@extends('layouts.app')

@section('title', 'list of tasks')

@section('content')
    <div>
        @forelse ($tasks as $task)
            <div>
                <a href="{{ route('tasks.show', ['id' => $task->id]) }}">
                    {{ $task->title }}
                </a>
            </div>
        @empty
            <div>there are no tasks</div>
        @endforelse ($tasks as $task)
    </div>
@endsection
