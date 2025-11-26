@extends('layouts.app')

@section('title', isset($task) ? 'Edit task' : 'Create a new task')


@section('content')
  <form method="POST"
   action="{{ isset($task) ? route('tasks.update', ['task' => $task->id]) : route('tasks.store') }}">
    @csrf
    @method(isset($task) ? 'PUT' : 'POST')
    <div class="mb-4">
      <label for="title">
        Title
      </label>
      <input type="text" name="title" id="title" 
      class="@error('title') border-red-500 @enderror" 
      value="{{ $task->title ?? old('title') }}">
      @error('title')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>
    <div class="mb-4">
    <label for="description">
      Description
    </label>
    <textarea name="description" id="description"
      class="@error('title') border-red-500 @enderror" 
    >{{ $task->description ?? old('description') }}
  </textarea>
    @error('description')
      <p class="error">{{ $message }}</p>
    @enderror
  </div>
    <div class="mb-4">
      <label for="long_description">Long Description</label>
      <textarea name="long_description" id="long_description" 
      class="@error('title') border-red-500 @enderror"  rows="10">{{ $task->long_description ?? old('long_description') }}</textarea>
      @error('long_description')
        <p class="error">{{ $message }}</p>
      @enderror
    </div>

    <div class="flex gap-2">
      <button type="submit" class="btn">@isset($task) 
        Update
         @else 
        Add 
        @endisset 
        Task</button>
        <a href="{{ route('tasks.index') }}" class="link">
          Cancel</a>
    </div>
  </form>
@endsection