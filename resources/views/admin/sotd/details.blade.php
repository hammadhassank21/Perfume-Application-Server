@extends('admin.layouts.main')

@section('section')
    <style>
        .perfume-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
        }
        .badge-layer {
            background-color: #28a745;
            color: white;
        }
        .badge-scent {
            background-color: #17a2b8;
            color: white;
        }
        .table-container {
            overflow-x: auto;
        }
        .day-cell {
            min-width: 120px;
        }
        .date-cell {
            min-width: 100px;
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
                                <a href="{{ route('admin.sotd.management') }}">SOTD Management</a>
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
                                SOTD Entries for {{ $user->name }}
                                <span class="text-muted small">(Total: {{ $sotdEntries->count() }})</span>
                            </h4>
                        </div>
                        
                        @if($sotdEntries->isEmpty())
                        <div class="card-body">
                            <div class="alert alert-info">
                                <h5>No SOTD Entries Found</h5>
                                <p class="mb-0">This user hasn't created any Scent of the Day entries yet.</p>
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
                                            <th>Type</th>
                                            <th class="date-cell">Date</th>
                                            <th class="day-cell">Day</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($sotdEntries as $entry)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($entry->collection->image)
                                                            <img src="{{ asset('collection/' . $entry->collection->image) }}"
                                                                alt="Perfume Image" 
                                                                class="perfume-image me-2">
                                                        @else
                                                            <div class="bg-light d-flex justify-content-center align-items-center perfume-image me-2">
                                                                <i class="fas fa-wind text-muted"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div>{{ $entry->collection->perfume_name ?? 'N/A' }}</div>
                                                            <small class="text-muted">
                                                                Added: {{ $entry->created_at->format('m/d/Y') }}
                                                            </small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>{{ $entry->collection->brand ?? 'N/A' }}</td>
                                                <td>
                                                    @if ($entry->is_layer == 1)
                                                        <span class="badge badge-layer">Layer</span>
                                                    @else
                                                        <span class="badge badge-scent">Scent</span>
                                                    @endif
                                                </td>
                                                <td class="date-cell">
                                                    {{ \Carbon\Carbon::parse($entry->date)->format('m/d/Y') }}
                                                </td>
                                                <td class="day-cell">
                                                    {{ \Carbon\Carbon::parse($entry->date)->format('l') }}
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