<script type="text/javascript">
$(document).ready(function(){
    $("#role_form_id").submit(function(event){
        event.preventDefault();

        var formData = $('#role_form_id').serialize();
        console.log(formData);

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
                    $('#role-datatable > tbody:last-child').append('<tr><td>'+data.count+'</td><td>'+data.role.name+'</td><td>'+data.role.description+'</td><td>'+data.role.icon+'</td><td>'+data.role.position+'</td><td class="text-nowrap"><a href="#" class="action-icon"> <i class="mdi mdi-square-edit-outline"></i></a><a data-bs-toggle="modal" data-bs-target="#delete-modal" class="action-icon"> <i class="mdi mdi-delete"></i></a><a href="#" class="action-icon"> <i class="mdi mdi-file-document"></i></a></td></tr>');
                    $('#role_form_id').html(data.roles);
                }
                else
                {
                    $("#assigned_date_error").html(data.message);
                }
            },

        });
    });
});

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
        data: { id: roleId }, 
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data){
            $('#success_id').addClass('alert-success');
            $('#success_id').html(data.message);
            $('#tbody-id').children().last().remove();

            console.log(data);
        },
        error: function(xhr, status, error){
            console.error(xhr.responseText);
        }
    });
});
});

function setRoleData(id,name,icon,position)
    {
        var roleData = {
            id: id,
            name: name,
            icon: icon,
            position: position
        };

        $('#role_id').val(roleData.id);
        $('#edit_role_id').val(roleData.name);
        $('#role_icon_id').val(roleData.icon);
        $('#role_position_id').val(roleData.position);

    }
    </script>