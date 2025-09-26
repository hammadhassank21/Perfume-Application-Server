@extends('admin.layouts.main')

@section('section')




<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header">
            <div class="d-flex justify-content-between align-items-center">
                <div class="">
                    <h3 class="page-title">{{ $title ?? '' }}</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">
                                Dashboard
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            {{ $title ?? '' }}
                        </li>
                    </ul>
                </div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-rounded">
                    <i class="fa-solid fa-circle-arrow-left"></i>
                    Back
                </a>
            </div>
        </div>
        <!-- /Page Header -->

        <div class="row">
            <div class="col-lg-12">
                <div class="card customShadow">
                    <form action="{{ route('admin.update', $admin->id) }}" method="POST">
                        @csrf
                        <div class="card-body">
                            <div class="row">
                                <div class="col-lg-6 form-group">
                                    <label for="name">Name</label>
                                    <input type="text" name="name" class="form-control" placeholder="Please enter name..." value="{{ old('name', $admin->name) }}" required>
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="email">Email</label>
                                    <input type="email" name="email" class="form-control" placeholder="Please enter email..." value="{{ old('email', $admin->email) }}" required>
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="password">Password</label>
                                    <input type="password" name="password" class="form-control" placeholder="Please enter password..." value="" />
                                    <!-- Optional: If you don't want to update password, you can hide this input -->
                                </div>

                                <div class="col-lg-6 form-group">
                                    <label for="password_confirmation">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Please confirm password..." value="" />
                                    <!-- Optional: Same as above, this can be hidden if you don't want to update the password -->
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="text-end">
                                <button type="submit" class="btn btn-primary btn-rounded">
                                    Update
                                </button>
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
