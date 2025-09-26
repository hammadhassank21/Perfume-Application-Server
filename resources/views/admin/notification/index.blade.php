@extends('admin.layouts.main')

@section('section')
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
                            <li class="breadcrumb-item active">
                                {{ $title ?? '' }}
                            </li>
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
                                <h4 class="card-title">
                                    Notifications: {{ $list->count() }}
                                </h4>
                                <a href="{{ route('admin.add.notification') }}" class="btn btn-primary btn-rounded">
                                    <i class="fa fa-plus"></i>
                                    Add New
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <div class="table-responsive">
                                    <table class="datatable table table-hover table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Description</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($list as $item)
                                                <tr>
                                                    <td>
                                                        {{ $loop->iteration }}
                                                    </td>
                                                    <td>
                                                        {{ $item->title ?? 'Notification Title' }}
                                                    </td>
                                                    <td>
                                                        {{ \Illuminate\Support\Str::limit($item->description, 50, $end = '...') }}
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
                                                        <a href="{{ route('admin.notification.edit', $item->id) }}"
                                                            class="btn btn-primary btn-sm btn-rounded">
                                                            <i class="fa fa-edit"></i>
                                                            Edit
                                                        </a>
                                                        <button type="button" class="btn btn-danger btn-sm btn-rounded"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#delete{{ $item->id }}">
                                                            <i class="fa fa-trash"></i>
                                                            Delete
                                                        </button>
                                                    </td>
                                                </tr>

                                                {{-- Modal For Deletion Of Speciality  --}}
                                                <div class="modal fade" id="delete{{ $item->id }}" tabindex="-1"
                                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                                    {{ $item->title ?? 'Name' }}</h1>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="text-center">
                                                                    <i class="fa-solid fa-triangle-exclamation text-danger"
                                                                        style="font-size: 30px;"></i>
                                                                    <p class="text-danger">Are you sure you want to delete
                                                                        this notification?</p>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary btn-rounded"
                                                                    data-bs-dismiss="modal">Close</button>
                                                                <a href="{{ route('admin.notification.delete', ['id' => $item->id]) }}"
                                                                    class="btn btn-danger btn-rounded">Yes, Delete</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- End Modal  --}}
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
    </div>
    <!-- /Page Wrapper -->
@endsection
