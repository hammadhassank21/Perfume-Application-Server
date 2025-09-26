@extends('admin.layouts.main')


@section('section')
    <!-- Page Wrapper -->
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
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.user.management') }}">
                                    User Management
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $title ?? '' }}
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.user.management') }}" class="btn btn-primary btn-rounded">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card customShadow">
                        <form action="{{ route('admin.user.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label for="first_name">Name</label>
                                        <input type="text" name="name" class="form-control"
                                            placeholder="Please enter name..." required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" class="form-control"
                                            placeholder="Please enter email..." required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="phone_number">Phone Number</label>
                                        <input type="number" name="phone_number" class="form-control"
                                            placeholder="Please enter phone number...">
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="password">Password</label>
                                        <input type="password" name="password" class="form-control"
                                            placeholder="Please enter password..." required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="password_confirmation">Confirm Password</label>
                                        <input type="password" name="password_confirmation" class="form-control"
                                            placeholder="Please confirm password..." required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label for="status">Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="" disabled {{ old('status') === null ? 'selected' : '' }}>
                                                Select Status</option>
                                            <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active
                                            </option>
                                            <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive
                                            </option>
                                        </select>
                                    </div>



                                    <div class="col-lg-12 form-group">
                                        <label for="preferences">Preference</label>
                                        <textarea name="preferences" style="height: 100px;width:100%" placeholder="Please enter your preference..."
                                            class="form-control" id="" required></textarea>
                                    </div>




                                    <div class="form-group col-lg-12">
                                        <label for="">Image </label>
                                        <input type="file" class="form-control" name="profile_picture">
                                    </div>


                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="text-end">
                                    <input type="submit" class="btn btn-primary btn-rounded" value="Submit">
                                </div>
                            </div>
                        </form>

                    </div>

                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- /Main Wrapper -->
@endsection
