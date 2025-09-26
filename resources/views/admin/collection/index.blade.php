@extends('admin.layouts.main')

@section('section')
    <style>
        .brand-list {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
            max-width: 300px;
        }
        .badge-brand {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 120px;
        }
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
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
                            <div class="d-flex justify-content-between align-items-center">
                                <h3 class="card-title">
                                    Users with Collections: <span class="text-primary">{{ $users->count() }}</span>
                                </h3>
                            </div>
                            <div class="row mb-3 mt-3">
                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3">
                                    <input type="text" id="tableSearch" class="form-control"
                                        placeholder="Search in table...">
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="datatable table table-hover table-bordered table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>User</th>
                                            <th>Email</th>
                                            <th>Total Collections</th>
                                            <th>Brands</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($users && $users->count() > 0)
                                            @foreach ($users as $user)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.user.profile', $user->id) }}">
                                                            {{ $user->name ?? 'N/A' }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $user->email ?? 'N/A' }}</td>
                                                    <td class="text-center">
                                                        <span class="badge bg-primary">
                                                            {{ $user->collections_count }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if(count($user->brands) > 0)
                                                            <div class="brand-list">
                                                                @foreach($user->brands as $brand)
                                                                    <span class="badge bg-info badge-brand" title="{{ $brand }}">
                                                                        {{ \Illuminate\Support\Str::limit($brand, 15) }}
                                                                    </span>
                                                                @endforeach
                                                            </div>
                                                        @else
                                                            <span class="text-muted">No brands</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="action-buttons">
                                                            <a href="{{ route('admin.collection.user', $user->id) }}" 
                                                               class="btn btn-sm btn-primary">
                                                                <i class="fa-solid fa-eye"></i> View
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="6" class="text-center">No users with collections found</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <script>
        $(document).ready(function() {
            $('#tableSearch').on('input', function() {
                var searchValue = $(this).val().toLowerCase();
                $('table tbody tr').each(function() {
                    var rowText = $(this).text().toLowerCase();
                    if (rowText.indexOf(searchValue) !== -1) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
        });
    </script>
@endsection