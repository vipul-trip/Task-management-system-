@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0 " style="background-color:#bbff00;">
                            <div class="float-end text-light d-inline"><a href="{{route('viewTaskList')}}" class="btn btn-primary">Back</a></div>
                            <h3 class="card-title my-0 text-light" >Edit Task Detail</h3>
                        </div>
                        <hr class="my-0">
                        <div class="card-body" style="font-family:verdana;">
                            <form action="{{ route('updateTask') }}" method="POST">
                                @csrf
                                <input type="hidden" name="task_id" value="{{$task->id}}">
                                <div class="row">
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label my-0"><b style="font-family: georgia;">Title<span class="text-danger">*</span></b></label>
                                        <input class="form-control" type="text" name="title" value="{{old('title') ? old('title') : $task->title }}"  min="10" required>
                                        @if($errors->has('title'))
                                        <span class="text-danger">{{$errors->first('title')}}</span>
                                        @endif
                                    </div>
                                    <div class="mb-2 col-md-12">
                                        <label for="example-textarea" class="form-label"><b style="font-family: georgia;">Description</b></label>
                                        <textarea class="form-control" name="description" id="example-textarea" rows="5">{{old('description') ? old('description') : $task->description}}</textarea>
                                        @if($errors->has('description'))
                                        <span class="text-danger">{{$errors->first('description')}}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <label class="form-label my-0"><b style="font-family: georgia;">Priority<span class="text-danger">*</span></b></label>
                                        <select class="form-control" name="priority" required>
                                            <option value="">--Select--</option>
                                            <option value="low" {{old('priority') && old('priority')=='low' ? 'selected' :($task->priority=='low' ? 'selected' :'')}}>Low</option>
                                            <option value="medium" {{old('priority') && old('priority')=='medium' ? 'selected' :($task->priority=='medium' ? 'selected' :'')}}>Medium</option>
                                            <option value="high" {{old('priority') && old('priority')=='high' ? 'selected' :($task->priority=='high' ? 'selected' :'')}}>High</option>
                                        </select>
                                        @if($errors->has('priority'))
                                        <span class="text-danger">{{$errors->first('priority')}}</span>
                                        @endif
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label my-0"><b style="font-family: georgia;">Type<span class="text-danger">*</span></b></label>
                                        <select class="form-control" name="type" required>
                                            <option value="">--Select--</option>
                                            <option value="new" {{old('type') && old('type')=='new' ? 'selected' :($task->type=='new' ? 'selected' :'')}}>New</option>
                                            <option value="bug" {{old('type') && old('type')=='bug' ? 'selected' :($task->type=='bug' ? 'selected' :'')}}>Bug</option>
                                            <option value="issue" {{old('type') && old('type')=='issue' ? 'selected' :($task->type=='issue' ? 'selected' :'')}}>Issue</option>
                                            <option value="modify" {{old('type') && old('type')=='modify' ? 'selected' :($task->type=='modify' ? 'selected' :'')}}>Modify</option>
                                        </select>
                                        @if($errors->has('type'))
                                        <span class="text-danger">{{$errors->first('type')}}</span>
                                        @endif
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label my-0"><b style="font-family: georgia;">Due Date<span class="text-danger">*</span></b></label>
                                        <input type="date" name="due_date" class="form-control" value="{{$task->due_date}}">
                                    </div>
                                    <div class="col-md-6 mb-2">
                                        <label class="form-label my-0"><b style="font-family: georgia;">Assign To</b></label>
                                        <select class="form-control" name="assign_to">
                                            <option value="">--Select--</option>
                                            @foreach($users as $user)
                                            <option value="{{$user->id}}" {{old('assign_to') && old('assign_to')==$user->id ? 'selected' :($task->assign_to==$user->id ? 'selected' :'')}}>{{$user->name}}</option>
                                            @endforeach
                                            
                                        </select>
                                    </div>
                                    <div class="col-md-12 mb-2 text-end">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                    </div>
                                </div>
                            </form>


                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
