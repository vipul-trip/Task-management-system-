{{old('priority') && old('priority')=='low' ? 'selected' :($task->type=='bug' ? 'selected' :'') }}
value="{{old('due_date') ? old('due_date') : ($task->due_date ? viewDate($task->due_date) : '') }}"
<div class="col-md-6 mb-2">
	<label class="form-label my-0"><b>Due Date<span class="text-danger">*</span></b></label>
	<input type="date" name="due_date" class="form-control" value="{{viewDate($task->due_date)}}">
	<div class="float-end text-light "><button class="btn btn-primary">Submit</button></div>
</div>
<div class="col-md-6 mb-2">
	<label class="form-label my-0"><b>Assign Date<span class="text-danger">*</span></b></label>
	<input type="date" name="due_date" class="form-control" value="{{viewDate($task->assigned_date)}}">
	<div class="float-end text-light "><button class="btn btn-primary">Submit</button></div>
</div>




<div class="modal fade" id="Assignee" tabindex="-1" role="dialog" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myCenterModalLabel">Select Assignee</h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="{{ route('updateAssignee') }}" method="POST">
				@csrf
				<input type="hidden" name="task_id" value="{{$task->id}}">
				<div class="modal-body">
					<div class="col-md-6 mb-2">
						<label class="form-label my-0"><b>Assign To</b></label>
						<select class="form-control" name="assign_to">
							<option value="">--Select--</option>
							@foreach($users as $user)
							<option value="{{$user->id}}" {{$task->assign_to==$user->id ? 'selected' :''}}>{{$user->name}}</option>
							@endforeach
						</select>
						<div class="float-end text-light "><button class="btn btn-primary">Submit</button></div>
					</div>
				</div>
			</form>
		</div>
	</div>
</div>