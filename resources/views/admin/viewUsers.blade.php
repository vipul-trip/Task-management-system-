@extends('layout.main')
@section('content')
<div class="content-page">
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card border">
                        <div class="card-header my-0  bg-secondary">
                            <div class="float-end text-light d-inline"><a href="{{route('addUser')}}" class="btn btn-primary">Add New</a></div>
                            <h3 class="card-title my-0 text-light">User List</h3>
                        </div>
                        <hr class="my-0">
                        <div class="card-body">
                            @if($message=Session::get('success'))
                            <div class="alert alert-success">{{$message}}</div>
                            @endif
                            @if($message=Session::get('error'))
                            <div class="alert alert-danger">{{$message}}</div>
                            @endif
                            <div class="table-responsive">
                                <div id="show_active_id">
                                    <a class="btn btn-primary" data-toggle="collapse" href="#multiCollapseExample1" type="button" aria-expanded="false" aria-controls="multiCollapseExample1">Active</a>
                                    <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#multiCollapseExample2" aria-expanded="false" aria-controls="multiCollapseExample2">Inactive</button>
                                </div>
                                <table class="table table-centered table-striped dt-responsive nowrap w-100" id="user-datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th style="width: 75px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(getUsers() as $user)
                                        <tr class="user-row" data-status="{{$user->status}}">
                                            <td>{{$loop->iteration}}</td>
                                            <td class="table-user">
                                                <img src="../assets/images/users/user-4.jpg" alt="table-user" class="me-2 rounded-circle">
                                                <a href="javascript:void(0);" class="text-body fw-semibold">{{$user->name}}</a>
                                            </td>
                                            <td>{{$user->email}}</td>
                                            <td>
                                                @if($user->status)
                                                <a href="{{route('changeStatus',$user->id)}}" id="active_id" onclick="return confirm('Are you sure to Inactive this User?')">
                                                    <span class="badge badge-soft-success rounded-pill px-1">Active</span>
                                                </a>
                                                @else
                                                <a href="{{route('changeStatus',$user->id)}}" id="inactive_id" onclick="return confirm('Are you sure to Active this User?')">
                                                    <span class="badge badge-soft-danger rounded-pill px-1">Inactive</span>
                                                </a>
                                                @endif
                                            </td>
                                            <td> {{viewDate($user->created_at)}}</td>
                                            <td class="text-nowrap">
                                                <a href="{{route('editUser',$user->id)}}" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a>
                                                <a href="{{route('deleteUser',$user->id)}}" class="action-icon" onclick="return confirm('Are you sure to delete this user?')"> <i class="mdi mdi-delete"></i></a>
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

<script type="text/javascript">
    $(document).ready(function(){
        $('#show_active_id .btn').click(function(){
            var buttonType = $(this).text().toLowerCase(); 
            $('.user-row').each(function(){
                var userStatus = $(this).data('status');
                if(buttonType == 'active' && userStatus == 1){
                    $(this).show();
                } else if(buttonType == 'inactive' && userStatus == 0){
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });
    });
</script>

@endsection

