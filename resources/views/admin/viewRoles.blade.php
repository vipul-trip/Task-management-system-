@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0  bg-secondary">
                            <h3 class="card-title my-0 text-light">Role</h3>
                            <button type="button" class="btn btn-success mx-1 float-end" data-bs-toggle="modal" data-bs-target="#add-role">Add Role</button>
                        </div>
                        <div class="alert" id="success_id"></div>
                        <hr class="my-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-centered table-striped dt-responsive nowrap w-100" id="role-datatable">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Description</th>
                                            <th>Icon</th>
                                            <th>Position</th>
                                            <th style="width: 75px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbody_id">
                                        @foreach(getRoles() as $role)
                                        <tr>
                                            <td>{{$loop->iteration}}</td>
                                            <td>{{$role->name}}</td>
                                            <td>{{$role->description}}</td>
                                            <td>{{$role->icon}}</td>
                                            <td>{{$role->position}}</td>
                                            <td class="text-nowrap">
                                                @if(Auth::user()->type=='admin')
                                                <a href="#"  data-bs-toggle="modal" data-bs-target="#update-role" class="action-icon" onclick="setRoleData('{{$role->id}}','{{$role->name}}','{{$role->icon}}','{{$role->position}}')" data-description = '{{$role->description}}'> <i class="mdi mdi-square-edit-outline"></i></a>
                                                <a href='#' data-bs-toggle="modal" data-bs-target="#delete-modal" class="action-icon" onclick="setRoleIdData('{{$role->id}}')"> <i class="mdi mdi-delete"></i></a>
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
    <div class="modal fade" id="add-role" tabindex="-1" role="dialog" aria-labelledby="scrollableModalTitle"aria-hidden="true">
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
    <div id="delete-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-top">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="topModalLabel">Role Delete  </h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="role_id_form" >
                    <div class="modal-body">
                        <h5>Are You want to delete this Role</h5>
                        <input type="hidden" id="roleId"  value="">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Yes</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">No</button>
                    </div>
                </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>

    <div id="update-role" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="scrollableModalTitle"aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-body bg-yxz">
                    <div class="modal-header align-items-center my-2">
                        <form id="update_role_id" method="POST">
                            @csrf
                            <input type="hidden" id="update_id"  name="role_id"  value="">
                            <button type="button" class="btn-close float-end" data-bs-dismiss="modal" aria-label="Close"></button>
                            <h3 class="modal-title"><em>Edit Role</em></h3>
                            <hr class="my-0">
                            <div class="d-flex align-items-center">
                                <div class="row">
                                    <div class="mb-2 col-md-12">
                                        <label class="form-label my-0"><b>Name</b></label>
                                        <input class="form-control" type="text" id="update_name_id" name="name" value = "" required>
                                        <label for="example-textarea" class="form-label"><b>Discreption</b></label>
                                        <textarea class="form-control" id="update_description_id" name="description" rows="5"></textarea  >
                                        <label class="form-label my-0"><b>Icon</b></label>
                                        <input class="form-control" type="text" id="update_icon_id" name="icon" required>
                                        <label class="form-label my-0"><b>Position</b></label>
                                        <input class="form-control" type="number" id="update_position_id" name="position" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Update Role</button>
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
<script type="text/javascript">
    $(document).ready(function(){
        $("#role_form_id").submit(function(event){
            event.preventDefault();

            var formData = $('#role_form_id').serialize();
            

            $.ajax({
                url: "/admin/roles/save-role",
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
                        $('#role-datatable > tbody:last-child').append('<tr><td>'+data.count+'</td><td>'+data.role.name+'</td><td>'+data.role.description+'</td><td>'+data.role.icon+'</td><td>'+data.role.position+'</td><td class="text-nowrap"><a href="#" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a><a data-bs-toggle="modal" data-bs-target="#delete-modal" class="action-icon"> <i class="mdi mdi-delete"></i></a></td></tr>');
                        $('#role_form_id').html(data.roles);
                        $('#add-role').modal('hide');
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
<script type="text/javascript">
    function setRoleIdData(id)
    {
        $('#roleId').val(id);

    }
    $(document).ready(function(){
        $("#role_id_form").submit(function(event){
         event.preventDefault();

         var roleId = $('#roleId').val(); 

         $.ajax({
            url: "/admin/roles/delete", 
            type: 'POST',
            data: {id:roleId}, 
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(data){
                $('#success_id').addClass('alert-success');
                $('#success_id').html(data.message);
                $('#tbody_id').children().last().remove();
                $('#delete-modal').modal('hide');
                
            },
            error: function(xhr, status, error){
                console.error(xhr.responseText);
            }
        });
     });
    });
</script>
<script type="text/javascript">
    function setRoleData(id,name,icon,position)
    {
        var roleData = {
            role_id: id,
            name: name,
            icon: icon,
            position: position
        };

        $('#update_id').val(roleData.role_id);
        $('#update_name_id').val(roleData.name);
        $('#update_icon_id').val(roleData.icon);
        $('#update_position_id').val(roleData.position);

    }
</script>
<script type="text/javascript">
    $(document).ready(function()
    {
        $('#update_role_id').submit(function(event)
        {
            event.preventDefault();
            var str = "";


            var formData = $('#update_role_id').serialize();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                url: "{{url('admin/roles/update-role')}}",
                type: 'POST',
                data: formData,

                success: function(data){
                    $('#success_id').addClass('alert-success');
                    $('#success_id').html(data.message);
                    console.log(data.roles);
                    var str ="";
                    jQuery.each(data.roles,(index,role)=>{
                        str += '<tr><td>'+(index+1)+'</td><td>'+role.name+'</td><td>'+role.description+'</td><td>'+role.icon+'</td><td>'+role.position+'</td><td class ="text-nowrap"><a  href="#" data-bs-toggle="modal" data-bs-target="#update-role" class="action-icon" onclick="setRoleData('+role.id+','+role.name+','+role.icon+','+role.position+')" data-description = '+role.description+'><i class="mdi mdi-square-edit-outline"></i></a><a href="#"data-bs-toggle="modal" data-bs-target="#delete-modal" class="action-icon" onclick="setRoleIdData('+role.id+')"><i class="mdi mdi-delete"></i></a></td></tr>'
                    });
                    $('#tbody_id').html(str);
                    $('#update-role').modal('hide');

                },


                error: function(xhr, status, error)
                {
                    console.error(xhr.responseText);

                }

            });

        });
    });
</script>
@endsection
