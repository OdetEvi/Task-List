@extends('layouts.app')

@section('title', $task->title)

@section('content')
<div class="mb-4">
  <a href="{{ route('tasks.index') }}" class="text-gray-500 hover:text-blue-600">
    <- Back to the list</a>
</div>
  <p class="mb-4 text-slate-700">{{ $task->description }}</p>

  @if ($task->long_description)
    <p class="mb-4 text-slate-700">{{ $task->long_description }}</p>
  @endif

  <p class="mb-4 text-sm text-slate-500">{{ "Created at: " . $task->created_at->diffForHumans() }} . {{ "Updated at: " . $task->updated_at->diffForHumans() }}</p>
 
  <p class="mb-4">
    @if ($task->completed)
      <span class="text-green-500">Completed</span>
    @else
      <span class="text-red-500">Not Completed</span>
    @endif
  </p>

  <div class="flex gap-2">
    <a href="{{ route('tasks.edit', ['task' => $task]) }}" 
      class="btn">
      Edit</a>
 
    <form method="POST" action="{{ route('tasks.toggle-complete', ['task' => $task]) }}">
      @csrf
      @method('PUT')
      <button type="submit" class="btn">
        Toggle Complete</button>
    </form>

    <form method="POST" action="{{ route('tasks.destroy', ['task' => $task->id]) }}">
      @csrf
      @method('DELETE')
      <button type="submit" class="btn">
        Delete</button>
    </form>
  </div>
@endsection
