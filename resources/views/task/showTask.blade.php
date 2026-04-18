@extends('layout.main')
@section('content')

<div class="container mt-5">
    <h1>View Task</h1>
    <table class="table table-bordered">
        <tr>
            <th>Title</th>
            <td>{{ $task->title }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $task->description }}</td>
        </tr>
        <tr>
            <th>Priority</th>
            <td>{{ $task->priority }}</td>
        </tr>
        <tr>
            <th>Assign To</th>
            <td>{{ $task->user->fullname }}</td>
        </tr>
        <tr>
            <th>Due Date</th>
            <td>{{ $task->due_date }}</td>
        </tr>
    </table>
    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection

