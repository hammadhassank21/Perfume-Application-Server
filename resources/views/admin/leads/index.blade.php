@extends('admin.layouts.main')

@section('section')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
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
                                <h4 class="card-title">
                                    Leads: {{ $list->count() }}
                                </h4>
                            </div>
                        </div>
                        <div class="card-body">
                            <table class="datatable table table-hover table-bordered table-striped table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <!--<th>Type</th>-->
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($list as $item)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>

                                            <td>
                                                {{ ucfirst($item->name ?? 'Name') }}
                                            </td>
                                            <td>
                                                {{ $item->email ?? 'Email' }}
                                            </td>

                                            <td>
                                                {{ \Illuminate\Support\Str::limit($item->message, 30, $end = '...') }}
                                            </td>

                                            <!--<td>-->
                                            <!--    @if ($item->type === 'coach')-->
                                            <!--        <span class="badge bg-primary">Coach</span>-->
                                            <!--    @elseif($item->type === 'support')-->
                                            <!--        <span class="badge bg-success">Support</span>-->
                                            <!--    @else-->
                                            <!--        <span class="badge bg-secondary">{{ $item->type ?? 'Type' }}</span>-->
                                            <!--    @endif-->
                                            <!--</td>-->

                                            <td>
                                                <ul class="list-unstyled">
                                                    <li>
                                                        {{ $item->created_at->format('d M Y') }}
                                                    </li>
                                                    <li>
                                                        {{ $item->created_at->format('g:i A') }}
                                                    </li>
                                                </ul>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.lead.detail', ['id' => $item->id]) }}"
                                                    class="btn btn-sm btn-rounded btn-success">
                                                    <i class="fa-solid fa-eye"></i>
                                                    View
                                                </a>
                                                <button class="btn btn-sm btn-danger btn-rounded" type="button"
                                                    data-bs-toggle="modal" data-bs-target="#delete{{ $item->id }}">
                                                    <i class="fa fa-trash"></i>
                                                    Delete
                                                </button>
                                            </td>
                                        </tr>

                                        {{-- Modal For Deletion Of lead  --}}
                                        <div class="modal fade" id="delete{{ $item->id }}" tabindex="-1"
                                            aria-labelledby="exampleModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h1 class="modal-title fs-5" id="exampleModalLabel">
                                                            {{ ucfirst($item->name) }}</h1>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="text-center text-danger">
                                                            <h1>
                                                                <i class="fa-solid fa-circle-exclamation"></i>
                                                            </h1>
                                                            <h2>Are you sure you want to delete this lead?</h2>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Close</button>
                                                        <a href="{{ route('admin.lead.delete', ['id' => $item->id]) }}"
                                                            class="btn btn-primary btn-rounded">
                                                            Yes, Delete
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- End Moda  --}}
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
@endsection
