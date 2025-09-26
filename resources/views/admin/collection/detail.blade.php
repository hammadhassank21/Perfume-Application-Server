@extends('admin.layouts.main')

@section('section')
    <style>
        .perfume-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .notes-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            max-width: 300px;
        }
        .table-container {
            overflow-x: auto;
        }
        .star-rating {
            color: #ffc107;
        }
    </style>

    <!-- Page Wrapper -->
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
                                <a href="{{ route('admin.collection.management') }}">Collection Management</a>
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
                                Collections for {{ $user->name }}
                                <span class="text-muted small">(Total: {{ $collections->count() }})</span>
                            </h4>
                        </div>
                        
                        @if($collections->isEmpty())
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5>No Collections Found</h5>
                                <p class="mb-0">This user hasn't created any perfume collections yet.</p>
                            </div>
                        </div>
                        @else
                        <div class="card-body">
                            <div class="table-container">
                                <table class="table table-hover table-striped">
                                    <thead class="thead-dark">
                                        <tr>
                                            <th>#</th>
                                            <th>Perfume</th>
                                            <th>Brand</th>
                                            <th>Notes</th>
                                            <th>Launch Year</th>
                                            <th>Longevity</th>
                                            <th>Fragrance Family</th>
                                            <th>Rating</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($collections as $collection)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($collection->image)
                                                            <img src="{{ asset('collection/' . $collection->image) }}"
                                                                alt="Perfume Image" 
                                                                class="perfume-image me-2">
                                                        @else
                                                            <div class="bg-light d-flex justify-content-center align-items-center perfume-image me-2">
                                                                <i class="fas fa-wind text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>{{ $collection->perfume_name }}</div>
                                                    </div>
                                                </td>
                                                <td>{{ $collection->brand }}</td>
                                                <td>
                                                    <div class="notes-badges">
                                                        @php
                                                            $noteIds = json_decode($collection->notes, true);
                                                        @endphp
                                                        @if ($noteIds)
                                                            @foreach ($noteIds as $noteId)
                                                                @if (isset($notes[$noteId]))
                                                                    <span class="badge bg-success">{{ $notes[$noteId]->name }}</span>
                                                                @endif
                                                            @endforeach
                                                        @else
                                                            <span class="text-muted">None</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>{{ $collection->launch_year ?? 'N/A' }}</td>
                                                <td>{{ $collection->longevity ?? 'N/A' }}</td>
                                                <td>{{ $collection->fragranceFamily->name ?? 'N/A' }}</td>
                                                <td>
                                                    @if($collection->rating)
                                                        <div class="star-rating">
                                                            @for($i = 1; $i <= 5; $i++)
                                                                @if($i <= $collection->rating)
                                                                    <i class="fas fa-star"></i>
                                                                @else
                                                                    <i class="far fa-star"></i>
                                                                @endif
                                                            @endfor
                                                            <span class="ms-1">({{ $collection->rating }})</span>
                                                        </div>
                                                    @else
                                                        N/A
                                                    @endif
                                                </td>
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