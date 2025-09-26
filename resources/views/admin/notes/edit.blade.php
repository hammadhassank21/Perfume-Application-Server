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
                                <a href="{{ route('admin.notes.management') }}">
                                    Note Management
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $title ?? '' }}
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.notes.management') }}" class="btn btn-primary btn-rounded">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card customShadow">
                        <form action="{{ route('admin.notes.update', $note->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-6 form-group">
                                        <label for="first_name">Name</label>
                                        <input type="text" name="name" class="form-control"
                                            value="{{ old('name', $note->name) }}" placeholder="Please enter name..."
                                            required>
                                    </div>


                                    

                                   

                                    <div class="form-group col-lg-6">
                                        <label for="">Image</label>
                                        <input type="file" class="form-control" name="image">

                                        @if (!empty($note->image))
                                            <div class="mt-3">
                                                <img src="{{ asset('note/' . $note->image) }}"
                                                    alt="Current Image" style="max-width: 150px; border-radius:50%;">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="text-end">
                                    <input type="submit" class="btn btn-primary btn-rounded" value="Update">
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
@endsection
