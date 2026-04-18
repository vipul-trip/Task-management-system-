@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content" >
        <div class="container-fluid mt-3">
            <div class="row" >
                <div class="col-md-12" >
                    <div class="card border" >
                        <div class="card-header my-0" style="background-color:#bbff00;"> 
                            <a class="btn btn-primary float-end text-light mx-1" href="{{route('viewTaskList')}}" class=  "btn btn-primary">Back</a>
                            <a class="btn btn-info float-end mx-1" href="{{route('taskUpdateHistory',$task->id)}}">Task Update History</a>
                            <button type="button" class="btn btn-success mx-1 float-end" data-bs-toggle="modal" data-bs-target="#add-note">Add Notes</button>
                            <h3 class="clearfix" style="color:white;">Task Detail</h3>
                        </div>
                        <hr class="my-0">
                        <div class="alert" id="success_id"></div>

                        @if($message=Session::get('success'))
                        <div class="alert alert-success">{{$message}}</div>
                        @endif
                        @if($message=Session::get('error'))
                        <div class="alert alert-danger">{{$message}}</div>
                        @endif
                        <div class="card-body">
                            <div class="row">
                                <div>
                                    <h3 class="mt-3" style="font-family: verdana; "><i class=" text-decoration-underline" style="font-family: Georgia, serif;">State</i>: <span class="badge badge-soft-success">{{$task->state}}</span></h3>
                                </div>
                                <div class="col-md-8">
                                    <h4 class="mt-3" style="font-family: verdana;"><em style="font-family: Georgia, serif;">Title</em>: {{$task->title}}</h4>
                                    <h5 class="mt-3" style="font-family: verdana;"><em style="font-family: Georgia, serif;">Description : </em>{{$task->description}}</h5>
                                    <h4 class="mt-3" style="font-family: verdana;"><em style="font-family: Georgia, serif;">Priority : </em>{{$task->priority}}</h4>
                                    <h5 class="mt-3" style="font-family: verdana;"><em style="font-family: Georgia, serif;">Type : </em>{{$task->type}}</h5>
                                </div>
                                <div class="col-md-4">
                                    <div class="container-fluid mx-5 my-0">
                                     <p style="font-size: 120%;"><b><em>Assign To : </em></b><i><span id="assign_to_id">{{$task->assignedUser? $task->assignedUser->name : 'Not Assigned'}}</span></i>
                                         @if(Auth::user()->type=='admin')
                                         <a href="#" class="action-icon mx-2" data-bs-toggle="modal" data-bs-target="#Assignee"> <i class="mdi mdi-square-edit-outline"></i></a>
                                     @endif</p>

                                     <p style="font-size: 120%;"><b><em>Due Date : </em></b><i><span id="due_date_id">{{viewDate($task->due_date)}}</span></i>
                                         @if(Auth::user()->type=='admin')
                                         <a href="#" class="action-icon mx-2" data-bs-toggle="modal" data-bs-target="#due_date"><i class="mdi mdi-square-edit-outline"></i></a>
                                     @endif</p>

                                     <p style="font-size: 120%;"><b><em>Assign Date : </em></b><i><span id="assigned_date_id">{{viewDate($task->assigned_date)}}</span></i>
                                         @if(Auth::user()->type=='admin')
                                         <a href="#" class="action-icon mx-2"  data-bs-toggle="modal" data-bs-target="#assigned_date"> <i class="mdi mdi-square-edit-outline"></i></a>
                                     @endif</p>
                                 </div>
                             </div>
                         </div>
                         <div class="row">
                            <div class="card">
                                <div class="card-header">
                                    <h4><b>Task Notes</b></h4>
                                </div>
                                <div class="card-body">
                                    <ul class="conversation-list" data-simplebar="init" style="max-height: 180%;">
                                        @foreach($task->notes as $note)
                                        @if(Auth::user()->id==$note->createdBy->id)
                                        <li class="clearfix odd">
                                            <div class="chat-avatar">
                                                <img src="{{url('assets/images/users/user-1.jpg')}}" class="rounded" alt="Geneva M">
                                                <i style="font-size: 9px;">{{viewTime($note->created_at)}}</i>
                                            </div>
                                            <div class="conversation-text">
                                                <div class="text-wrap: pretty;">
                                                    <i>{{$note->createdBy->name}}</i>
                                                    <p>{{$note->notes}}</p>
                                                </div>
                                            </div>
                                        </li>
                                        @else
                                        <li class="clearfix">
                                            <div class="chat-avatar">
                                                <img src="{{url('assets/images/users/user-5.jpg')}}" class="rounded" alt="James Z">
                                                <i style="font-size: 9px;">{{viewTime($note->created_at)}}</i>
                                            </div>
                                            <div class="conversation-text">
                                                <div class="text-wrap: pretty;">
                                                    <i>{{$note->createdBy->name}}</i>
                                                    <p>{{$note->notes}}</p>
                                                </div>
                                            </div>
                                        </li>
                                        @endif
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> 
            </div>
        </div>
    </div>
    <div class="modal fade" id="Assignee" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" >
                <div class="modal-header bg-xyz ">
                    <h4 class="modal-title my-0" id="myCenterModalLabel">Select Assignee</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <hr class="my-0">
                <form action="{{ route('updateAssignee') }}" method="POST" id="form_id">
                    @csrf
                    <input type="hidden" name="task_id" value="{{$task->id}}">
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label my-0"><b>Assign To</b></label>
                            <select class="form-control" name="assign_to">
                                <option value="">--Select--</option>
                                @foreach($users as $user)
                                <option value="{{$user->id}}" {{$task->assign_to==$user->id ? 'selected' :''}}>{{$user->name}}</option>
                                @endforeach
                            </select>
                            <span id="assign_to_error" class="text-danger"></span>
                            <div class="float-end text-light my-3"><button class="btn btn-primary">Submit</button></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="due_date" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-xyz ">
                    <h4 class="modal-title my-0" id="myCenterModalLabel">Select Due Date</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <hr class="my-0">
                <form action="{{ route('updateDueDate') }}" method="POST" id="due_date_form_id">
                    @csrf
                    <input type="hidden" name="task_id" value="{{$task->id}}">
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label my-0"><b>Due Date<span class="text-danger">*</span></b></label>
                            <input type="text" name="due_date" class="form-control" value="{{viewDate($task->due_date)}}">
                            <span id="assign_to_error" class="text-danger"></span>
                            <div class="float-end text-light my-3"><button class="btn btn-primary">Submit</button></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="assigned_date" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-headern bg-xyz ">
                    <h4 class="modal-title my-0" id="myCenterModalLabel">Select Assigned Date</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <hr class="my-0">
                <form action="{{ route('updateAssignDate') }}" method="POST" id="assign_date_form_id">
                    @csrf
                    <input type="hidden" name="task_id" value="{{$task->id}}">
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label my-0"><b>Assigned Date<span class="text-danger">*</span></b></label>
                            <input type="text" name="assigned_date" class="form-control" value="{{viewDate($task->assigned_date)}}">
                            <div class="float-end text-light my-3"><button class="btn btn-primary mt-2">Submit</button></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="modal fade" id="add-note" tabindex="-1" role="dialog" aria-labelledby="scrollableModalTitle"aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="modal-header align-items-center my-2">
                        <form action="{{ route('saveTaskNote') }}" method="POST">
                            @csrf
                            <input type="hidden" name="task_id" value="{{$task->id}}">
                            <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                            <h4 class="modal-title">Notes</h4>
                            <div class="d-flex align-items-center">
                                <label class="form-label mx-2 my-3" ><b>Status<span class="text-danger">*</span></b></label>
                                <select class="form-control" name="status" required>
                                    <option value="">--Select--</option>
                                    <option value="in-progress" {{old('status') && old('status')=='in-progress' ? 'selected' :''}}>Inprogress</option>
                                    <option value="in-review" {{old('status') && old('status')=='in-review' ? 'selected' :''}}>Inreview</option>
                                    <option value="hold" {{old('status') && old('status')=='hold' ? 'selected' :''}}>Hold</option>
                                    <option value="assigned" {{old('status') && old('status')=='assigned' ? 'selected' :''}}>Assigned</option>
                                    <option value="pending" {{old('status') && old('status')=='pending' ? 'selected' :''}}>Pending</option>
                                    <option value="completed" {{old('status') && old('status')=='completed' ? 'selected' :''}}>Completed</option>
                                </select>
                                @if($errors->has('status'))
                                <span class="text-danger">{{$errors->first('status')}}</span>
                                @endif
                            </div>
                            <textarea class="form-control" name="notes" rows="5" cols="50" minlength="30" required></textarea>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-primary">Save Notes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if($errors->has('note'))
    <script type="text/javascript">
        document.getElementById('add-note').show();
    </script>
    @endif
    <script type="text/javascript">
        $(document).ready(function(){
            $("#form_id").submit(function(event){
                event.preventDefault();

                var formData = $('#form_id').serialize();
                console.log(formData);

                $.ajax({
                    url: "/tasks/task-list/update-Assignee",
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data){
                        if(data.success)
                        {
                            $('#success_id').addClass('alert-success');
                            $('#success_id').html(data.message);
                            $('#assign_to_id').html(data.assign_to);
                            $('#Assignee').modal('hide');
                            $("#assign_to_error").html('');
                        }
                        else
                        {
                            $("#assign_to_error").html(data.message);
                        }
                    },

                });
            });
        });


    </script>
    <script type="text/javascript">
        $(document).ready(function(){
            $("#due_date_form_id").submit(function(event){
                event.preventDefault();

                var formData = $('#due_date_form_id').serialize();
                console.log(formData);

                $.ajax({
                    url: "/tasks/task-list/update-Due-Date",
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data){
                        if(data.success)
                        {
                            $('#success_id').addClass('alert-success');
                            $('#success_id').html(data.message);
                            $('#due_date_id').html(data.due_date);
                            $('#due_date').modal('hide');
                            $("#due_date_error").html('');
                        }
                        else
                        {
                            $("#due_date_error").html(data.message);
                        }
                    },

                });
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function(){
            $("#assign_date_form_id").submit(function(event){
                event.preventDefault();

                var formData = $('#assign_date_form_id').serialize();
                console.log(formData);

                $.ajax({
                    url: "/tasks/task-list/update-Assign-Date",
                    type: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data){
                        if(data.success)
                        {
                            $('#success_id').addClass('alert-success');
                            $('#success_id').html(data.message);
                            $('#assigned_date_id').html(data.assigned_date);
                            $('#assigned_date').modal('hide');
                            $("#assigned_date_error").html('');
                        }
                        else
                        {
                            $("#assigned_date_error").html(data.message);
                        }
                    },

                });
            });
        });
    </script>
</div>
@endsection
