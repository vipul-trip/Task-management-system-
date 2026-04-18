@extends('layout.main')
@section('content')

<div class="content-page">
    <div class="content">
        <div class="container-fluid mt-3">
            <div class="row">
                <div class="col-md-12">
                    <div class="card border">
                        <div class="card-header my-0  bg-secondary">
                            <h3 class="card-title my-0 text-light">Edit User Detail</h3>
                        </div>
                        <hr class="my-0">
                        <div class="card-body">
                            <div class="row justify-content-center">
                                <div class="col-md-8 col-lg-6 col-xl-4">
                                    <div class="card bg-pattern">
                                        <div class="card-body p-4">
                                            <form action="{{route('updateUser')}}" method="post">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{$user->id}}">
                                                <div class="mb-3">
                                                    <label for="fullname" class="form-label">Name</label>
                                                    <input class="form-control" type="text" name="name" value="{{old('name') ? old('name') : $user->name}}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="emailaddress" class="form-label">Email</label>
                                                    <input class="form-control" type="email"  name="email" value="{{old('email') ? old('email') : $user->email}}">
                                                    @if($errors->has('email'))
                                                    <span class="text-danger">{{$errors->first('email')}}</span>
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">Password</label>
                                                    <div class="input-group input-group-merge">
                                                        <input type="password" class="form-control" name="password">
                                                        <div class="input-group-text" data-password="false">
                                                            <span class="password-eye"></span>
                                                        </div>
                                                    </div>
                                                    @if($errors->has('password'))
                                                    <span class="text-danger">{{$errors->first('password')}}</span>
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <label for="password" class="form-label">Confirm Password</label>
                                                    <div class="input-group input-group-merge">
                                                        <input type="password" class="form-control" name="password_confirmation">
                                                        <div class="input-group-text" data-password="false">
                                                            <span class="password-eye"></span>
                                                        </div>
                                                    </div>
                                                    @if($errors->has('password'))
                                                    <span class="text-danger">{{$errors->first('password')}}</span>
                                                    @endif
                                                </div>
                                                <div class="mb-3">
                                                    <div class="form-check">
                                                        <input type="checkbox" name="terms" class="form-check-input" value="yes">
                                                        <label class="form-check-label" for="checkbox-signup">I accept <a href="javascript: void(0);" class="text-dark">Terms and Conditions</a></label>
                                                    </div>
                                                    @if($errors->has('terms'))
                                                    <span class="text-danger">{{$errors->first('terms')}}</span>
                                                    @endif
                                                </div>
                                                <div class="text-center d-grid">
                                                    <button class="btn btn-success" type="submit"> Update </button>
                                                </div>
                                            </form>
                                        </div> <!-- end card-body -->
                                    </div>
                                </div> <!-- end col -->
                            </div>
                        </div>
                    </div> 
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
