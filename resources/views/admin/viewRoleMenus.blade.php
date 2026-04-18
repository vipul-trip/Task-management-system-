@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0  bg-secondary">
                            <h3 class="card-title my-0 text-light">Role Menu</h3>
                            <button type="button" class="btn btn-success mx-1 float-end" data-bs-toggle="modal" data-bs-target="#add-role">Add Role</button>
                        </div>
                        <hr class="my-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-centered table-striped dt-responsive nowrap w-100" id="role-datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Route</th>
                                            <th>Position</th>
                                            <th>Status</th>
                                            <th style="width: 75px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($role as $menu)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$menu->name}}</td>
                                            <td>{{$menu->description}}</td>
                                            <td>{{$menu->route}}</td>
                                            <td>{{$menu->position}}</td>
                                            <td>{{$menu->status}}</td>
                                            <td class="text-nowrap">
                                                @if(Auth::user()->type=='admin')
                                                <a href="#"  data-bs-toggle="modal" data-bs-target="#add-role-menu" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a>
                                                <a href='#' data-bs-toggle="modal" data-bs-target="#delete-modal" class="action-icon" > <i class="mdi mdi-delete"></i></a>
                                                @endif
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
    <div class="modal fade" id="add-role-menu" tabindex="-1" role="dialog" aria-labelledby="scrollableModalTitle"aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-body bg-yxz">
                    <div class="modal-header align-items-center my-2">
                        <form  method="POST" id="role_form_id">
                            @csrf
                            <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                            <h3 class="modal-title"><em>Add Role</em></h3>
                            <hr class="my-0">
                            <div class="d-flex align-items-center">
                                <div class="row">
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label my-0"><b>Name</b></label>
                                        <input class="form-control" type="text" name="name" required>
                                        <label for="example-textarea" class="form-label"><b>Discreption</b></label>
                                        <textarea class="form-control" name="description"  rows="5"></textarea  >
                                        <label class="form-label my-0"><b>Icon</b></label>
                                        <input class="form-control" type="text" name="icon" required>
                                        <label class="form-label my-0"><b>Position</b></label>
                                        <input class="form-control" type="number" name="position" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Save role</button>
                                    </div>                                        
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
