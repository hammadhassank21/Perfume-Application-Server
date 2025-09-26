@extends('admin.layouts.main')

@section('section')
    <style>
        table tbody tr {
            display: table-row;
        }
    </style>

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">{{ $title ?? '' }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="breadcrumb-item active">{{ $title ?? '' }}</li>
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
                Users with Layers: <span class="text-primary">{{ $users->count() }}</span>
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
                        <th>Total Layers</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('admin.user.profile', $user->id) }}">
                                    {{ $user->name }}
                                </a>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->collection_count }}</td>
                            <td>
                                <a href="{{ route('admin.tray.view', $user->id) }}" 
                                   class="btn btn-sm btn-success btn-rounded">
                                    <i class="fa-regular fa-eye"></i>
                                    View Layers
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">No users with layers found</td>
                        </tr>
                    @endforelse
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
            // Event listener for the search box
            $('#tableSearch').on('input', function() {
                var searchValue = $(this).val()
                    .toLowerCase(); // Get the search value and convert to lowercase
                $('table tbody tr').each(function() {
                    var rowText = $(this).text().toLowerCase(); // Get the text of each row
                    // Check if row contains the search value
                    if (rowText.indexOf(searchValue) !== -1) {
                        $(this).show(); // Show the row if it matches
                    } else {
                        $(this).hide(); // Hide the row if it doesn't match
                    }
                });
            });
        });
    </script>
@endsection
