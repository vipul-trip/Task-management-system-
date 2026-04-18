@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0  bg-secondary">
                            <h3 class="card-title my-0 text-light">Add Task Detail</h3>
                        </div>
                        <hr class="my-0">
                        <div class="card-body">



                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection








<div class="col-md-6">
    <label class="form-label my-0"><b>Status<span class="text-danger">*</span></b></label>
    <select class="form-control" name="state" required>
        <option value="">--Select--</option>
        <option value="in-progress" {{old('state') && old('state')=='in-progress' ? 'selected' :''}}>in-progress</option>
        <option value="in-review" {{old('state') && old('state')=='in-review' ? 'selected' :''}}>in-review</option>
        <option value="hold" {{old('state') && old('state')=='hold' ? 'selected' :''}}>hold</option>
        <option value="completed" {{old('state') && old('state')=='completed' ? 'selected' :''}}>completed</option>
        <option value="pending" {{old('state') && old('state')=='pending' ? 'selected' :''}}>Pending</option>

    </select>
    @if($errors->has('state'))
    <span class="text-danger">{{$errors->first('state')}}</span>
    @endif
</div>






