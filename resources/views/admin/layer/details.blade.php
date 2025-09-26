@extends('admin.layouts.main')

@section('section')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">{{ $title }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $title }}</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-sm-12">
                    <div class="card customShadow">
                        <div class="card-header">
                            <h4 class="card-title mb-0">
                                Layers for User: {{ $user->name }}
                                <span class="text-muted small">(Total: {{ $user->count() }})</span>
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Layer Name</th>
                                            <th>Brands</th>
                                            <th>Image</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($user->layers as $layer)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $layer->layer_name }}</td>
                                                <td>
                                                    @foreach($layer->brand_name as $brand)
                                                        <span class="badge bg-primary">{{ $brand }}</span>
                                                    @endforeach
                                                </td>
                                                <td>
                                                    <img src="{{ asset('layer/' . $layer->image) }}" 
                                                         alt="Layer Image" 
                                                         class="img-thumbnail" 
                                                         width="80">
                                                </td>
                                                <td>{{ $layer->created_at->format('M d, Y') }}</td>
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
@endsection