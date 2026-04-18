@extends('layout.main')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0 " style="background-color:#bbff00;">
                            @if(Auth::user()->type=='admin')
                            <div class="float-end text-light d-inline"><a href="{{route('addTask')}}" class="btn btn-primary">Add New</a></div>
                            @endif
                            <h3 class="card-title my-0 text-light">Task List</h3>
                        </div>
                        <hr class="my-0">
                        <div class="card-body" style="font-family:verdana;">
                            @if($message=Session::get('success'))
                            <div class="alert alert-success">{{$message}}</div>
                            @endif
                            @if($message=Session::get('error'))
                            <div class="alert alert-danger">{{$message}}</div>
                            @endif
                            <div class="table-responsive">
                                <table class="table table-centered table-striped dt-responsive nowrap w-100" id="products-datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Priority</th>
                                            <th>Type</th>
                                            <th>Assign To</th>
                                            <th>Due Date</th>
                                            <th>Assign Date</th>
                                            <th style="width: 75px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tasks as $task)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$task->title}}</td>
                                            <td>{{$task->description}}</td>
                                            <td><span class="badge badge-soft-success">{{$task->priority}}</span></td>
                                            <td>{{$task->type}}</td>
                                            <td class="table-user">
                                                <img src="../assets/images/users/user-4.jpg" alt="table-user" class="me-2 rounded-circle">
                                                <a href="javascript:void(0);" class="text-body fw-semibold">{{$task->assignedUser? $task->assignedUser->name : 'Not Assigned'}}</a>
                                            </td>
                                            <td>{{viewDate($task->due_date)}}</td>
                                            <td>{{viewDate($task->assigned_date)}}</td>
                                            <td class="text-nowrap">
                                                @if(Auth::user()->type=='admin')
                                                    <a href="{{route('editTask',$task->id)}}" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a>
                                                    <a href="{{route('deleteTask',$task->id)}}" class="action-icon"> <i class="mdi mdi-delete" onclick="return confirm('Are you sure to delete this task?')"></i></a>
                                                @endif
                                                <a href="{{route('viewTask',$task->id)}}" class="action-icon"> <i class="mdi mdi-file-document"></i></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
