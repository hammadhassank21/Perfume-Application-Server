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
                                    No. Users: <span class="text-primary">{{ $list->count() }}</span>
                                </h3>

                                <a href="{{ route('admin.user.add') }}" class="btn btn-primary btn-rounded">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    Add Users
                                </a>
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
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone Number</th>
                                            <th>Collection Count</th>
                                            <th>Status</th>
                                            <th>Registration Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($list as $item)
                                            <tr>
                                                <td>
                                                    {{ $loop->iteration }}
                                                </td>

                                                <td>
                                                    @if ($item->profile_picture)
                                                        <img src="{{ asset('user/' . $item->profile_picture) }}"
                                                            alt="{{ ucfirst($item->first_name) }}'s picture"
                                                            style="width: 30px; height: 30px; border-radius: 50%; margin-right:10px">
                                                        {{ $item->name ?? 'User Name' }}
                                                    @else
                                                        <img src="{{ asset('adminassets/img/profiles/avatar-01.jpg') }}"
                                                            alt="{{ ucfirst($item->first_name) }}'s picture"
                                                            style="width: 30px; height: 30px; border-radius: 50%; margin-right:10px">
                                                        {{ $item->name ?? 'User Name' }}
                                                    @endif
                                                </td>

                                                <td>
                                                    {{ $item->email }}
                                                </td>

                                                <td>
                                                    {{ $item->phone_number }}
                                                </td>
                                                
                                                 @php
                                                    $collectionCount = App\Models\Collections::where(
                                                        'user_id',
                                                        $item->id,
                                                    )->count();
                                                @endphp
                                                <td>
                                                    {{ $collectionCount }}
                                                </td>

                                                <td>
                                                    @if ($item->status == 0)
                                                        <span class="badge badge-danger">Blocked</span>
                                                    @elseif($item->status == 1)
                                                        <span class="badge badge-primary">Active</span>
                                                    @endif
                                                </td>

                                                <td>
                                                    <ul class="list-unstyled">
                                                        <li>
                                                            <strong>Date</strong>
                                                            {{ $item->created_at->format('d M, Y') }}
                                                        </li>
                                                        <li>
                                                            <strong>Time</strong>
                                                            {{ $item->created_at->format('g:i A') }}
                                                        </li>
                                                    </ul>
                                                </td>

                                                <td>
                                                    <a href="{{ route('admin.user.profile', ['id' => $item->id]) }}"
                                                        type="button" class="btn btn-info btn-sm btn-rounded text-white">
                                                        <i class="fa-solid fa-circle-info"></i>
                                                        Profile
                                                    </a>
                                                    <a href="{{ route('admin.user.edit', ['id' => $item->id]) }}"
                                                        class="btn btn-sm btn-success btn-rounded">
                                                        <i class="fa-regular fa-pen-to-square"></i>
                                                        Edit
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger btn-rounded"
                                                        data-bs-toggle="modal" data-bs-target="#delete{{ $item->id }}">
                                                        <i class="fa-regular fa-trash-can"></i>
                                                        Delete
                                                    </button>
                                                </td>
                                            </tr>

                                            {{-- Modal For Deletion Of Service  --}}
                                            <div class="modal fade" id="delete{{ $item->id }}" tabindex="-1"
                                                aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h3 class="modal-title fs-5" id="exampleModalLabel">
                                                                {{ ($item->name ?? 'User Name : ') . ' ' . ($item->last_name ?? '') }}

                                                            </h3>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                                aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p class="text-danger text-center">
                                                                Are you sure you want to inactive this user?
                                                            </p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary btn-rounded"
                                                                data-bs-dismiss="modal">
                                                                Close
                                                            </button>
                                                            <a href="{{ route('admin.user.delete', ['id' => $item->id]) }}"
                                                                class="btn btn-danger btn-rounded">
                                                                Yes Inactive
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End Modal Of Service  --}}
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
