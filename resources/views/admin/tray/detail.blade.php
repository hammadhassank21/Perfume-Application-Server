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
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.tray.management') }}">Tray Management</a>
                        </li>
                        <li class="breadcrumb-item active">{{ $user->name }}</li>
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
                            Trays for User: {{ $user->name }}
                            <span class="text-muted small">(Total: {{ $trays->count() }})</span>
                        </h4>
                    </div>
                    
                    @if($trays->isEmpty())
                    <div class="card-body">
                        <div class="alert alert-info">
                            <h5>No Trays Found</h5>
                            <p class="mb-0">This user hasn't created any trays yet.</p>
                        </div>
                    </div>
                    @else
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="thead-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>Perfume Name</th>
                                        <th>Brand</th>
                                        <th>Fragrance Family</th>
                                        <th>Launch Year</th>
                                        <th>Longevity</th>
                                        <th>Notes</th>
                                        <th>Rating</th>
                                        <th>Like/Dislike</th>
                                        <th>Image</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trays as $tray)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $tray->perfume_name ?? 'N/A' }}</td>
                                            <td>{{ $tray->brand ?? 'N/A' }}</td>
                                            <td>{{ $tray->fragrance_family ?? 'N/A' }}</td>
                                            <td>{{ $tray->launch_year ?? 'N/A' }}</td>
                                            <td>{{ $tray->longevity ?? 'N/A' }}</td>
                                            <td>{{ $tray->notes ?? 'N/A' }}</td>
                                            <td>
                                                @if($tray->rating)
                                                    @for($i = 1; $i <= 5; $i++)
                                                        @if($i <= $tray->rating)
                                                            <i class="fas fa-star text-warning"></i>
                                                        @else
                                                            <i class="far fa-star text-warning"></i>
                                                        @endif
                                                    @endfor
                                                    ({{ $tray->rating }})
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if($tray->like_dislike === 1)
                                                    <span class="badge bg-success">Like</span>
                                                @elseif($tray->like_dislike === 0)
                                                    <span class="badge bg-danger">Dislike</span>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @if($tray->image)
                                                    <img src="{{ asset('collection/' . $tray->image) }}" 
                                                         alt="Perfume Image" 
                                                         class="img-thumbnail" 
                                                         width="80">
                                                @else
                                                    <span class="text-muted">No image</span>
                                                @endif
                                            </td>
                                            <td>{{ $tray->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>    
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection