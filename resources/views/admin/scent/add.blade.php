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
                                <a href="{{ route('admin.scent.management') }}">
                                    Scent Management
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $title ?? '' }}
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.scent.management') }}" class="btn btn-primary btn-rounded">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card customShadow">
                        <form action="{{ route('admin.scent.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-lg-6 form-group">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            placeholder="enter name.." class="form-control" required>
                                    </div>

                                    <div class="col-lg-6 form-group">
                                        <label>Brand Name</label>
                                        <input type="text" name="brand_name" value="{{ old('brand_name') }}"
                                            placeholder="enter brand name.." class="form-control">
                                    </div>
                                    <div class="col-lg-6 form-group">
                                        <label>Release Date</label>
                                        <input type="date" name="release_date" value="{{ old('release_date') }}"
                                            class="form-control">
                                    </div>
                                    


                                    @foreach (['winter', 'summer', 'autumn', 'spring'] as $season)
                                        <div class="col-lg-3 form-group">
                                            <label>{{ ucfirst($season) }} (1 - 100%)</label>
                                            <input type="number" name="{{ $season }}" min="1" max="100"
                                                value="{{ old(" $season ") }}" class="form-control" required
                                                placeholder="enter percentage">
                                        </div>
                                    @endforeach


                                    <div class="col-lg-12 form-group">
                                        <label>Upload Images</label>
                                        <input type="file" name="images[]" multiple class="form-control"
                                            accept="image/*">
                                    </div>

                                    <div class="col-lg-12 form-group">
                                        <label>Select Notes</label>
                                        <div class="row">
                                            @foreach ($notes as $note)
                                                <div class="col-md-3">
                                                    <label>
                                                        <input type="checkbox" name="notes[]" value="{{ $note->name }}">
                                                        {{ $note->name }}
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="col-lg-12 form-group">
                                        <label>Description</label>
                                        <textarea name="description" style="height: 200px" class="form-control" rows="3"
                                            placeholder="please enter description here...">{{ old('description') }}</textarea>
                                    </div>

                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="card-footer text-end">
                                <input type="submit" class="btn btn-primary btn-rounded" value="Submit">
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
