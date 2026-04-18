@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0 "style="background-color:#bbff00;">
                            <div class="float-end text-light d-inline"><a href="{{route('viewTaskList')}}" class="btn btn-primary">Back</a></div>
                            <h3 class="clearfix">Updated Task Details</h3>
                        </div>
                        <hr class="my-0">
                        <div class="card-body" style="font-family:verdana;">
                            <form action="{{ route('updateTask') }}" method="POST">
                                @csrf
                                <input type="hidden" name="task_id" value="{{$task->id}}">
                                <div class="row">
                                    <div class="mb-2">
                                        <div class="table-responsive">
                                         <table class="table table-centered table-striped dt-responsive     nowrap w-100" id="products-datatable" style="font-family:geor;">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Field Name</th>
                                                    <th>Old Value</th>
                                                    <th>New Value</th>
                                                    <th>Created By</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($task->updateHistory as $history)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$history->field_name}}</td>
                                                    <td>
                                                        @if($history->field_name=='Assign To')
                                                        {{getUserById($history->old_value)->name}}
                                                        @else{{$history->old_value}}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($history->field_name=='Assign To')
                                                        {{getUserById($history->new_value)->name}}
                                                        @else{{$history->new_value}}
                                                        @endif
                                                    </td>
                                                    <td>{{$history->createdBy->name}}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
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






