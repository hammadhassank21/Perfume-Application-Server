@extends('admin.layouts.main')

@section('section')

    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <h3 class="page-title">{{ $title ?? 'User Details' }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.user.management') }}">
                                    User Management
                                </a>
                            </li>
                            <li class="breadcrumb-item active">Profile</li>
                        </ul>
                    </div>
                    <div>
                        <a href="{{ route('admin.user.management') }}" class="btn btn-primary btn-lg btn-rounded">
                            <i class="fa-solid fa-circle-left"></i>
                            Back
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">

                <div class="col-lg-12">
                    <div class="profile-header customShadow">
                        <div class="row align-items-center">
                            <div class="col-auto profile-image">

                                @if ($userDetails->profile_picture)
                                    <img class="rounded-circle" alt="User Image"
                                        src="{{ asset('user/' . $userDetails->profile_picture) }}">
                                @else
                                    <img class="rounded-circle" alt="User Image"
                                        src="{{ asset('adminassets/img/profiles/avatar-01.jpg') }}">
                                @endif
                            </div>
                            <div class="col ml-md-n2 profile-user-info">
                                <h4 class="user-name mb-0">{{ $userDetails->name ?? 'user name' }}</h4>
                                <h6 class="text-muted">{{ $userDetails->email }}</h6>
                                <div class="user-Location">
                                    <i class="fa-solid fa-location-dot"></i>
                                    {{ $userDetails->gender }}
                                </div>
                                <div class="user-Location">
                                    <i class="fa-solid fa-phone"></i>
                                    {{ $userDetails->phone_number }}
                                </div>
                                <div class="user-Location">
                                    <i class="fa-solid fa-calendar"></i>
                                    {{ \Carbon\Carbon::now()->format('d m Y ') }}
                                    ({{ \Carbon\Carbon::now()->format('g:i A') }})
                                </div>
                            </div>
                            <div class="col-auto profile-btn">
                                <button type="button" class="btn btn-success btn-rounded">
                                    @if ($userDetails->status == 1)
                                        <span>Active</span>
                                    @else
                                        <span>Inactive</span>
                                    @endif
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-lg-12 my-2">
                    <div class="card customShadow">
                        <div class="card-header">
                            <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link active" href="#basicInfo" data-bs-toggle="tab" aria-selected="true"
                                        role="tab">
                                        Basic Info.
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#subscriptions" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Subscription
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#frequency" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Frequency
                                    </a>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#subject" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Subject
                                    </a>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#meditaion" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Meditaion
                                    </a>
                                </li>


                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#chat" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Chat
                                    </a>
                                </li>

                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Basic Info Tab -->
                                <div class="tab-pane show active" id="basicInfo" role="tabpanel">
                                    <div class="card">
                                        <div class="card-body">
                                            <h5 class="card-title d-flex justify-content-between">
                                                <span>Personal Details</span>
                                            </h5>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Name</p>
                                                <p class="col-sm-10">{{ ucfirst($userDetails->name) }}</p>
                                            </div>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Email</p>
                                                <p class="col-sm-10">{{ $userDetails->email }}</p>
                                            </div>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Contact Number</p>
                                                <p class="col-sm-10">{{ $userDetails->phone_number }}</p>
                                            </div>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Gender</p>
                                                <p class="col-sm-10">{{ $userDetails->gender }}</p>
                                            </div>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Age</p>
                                                <p class="col-sm-10">{{ $userDetails->age }}</p>
                                            </div>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Reg Date</p>
                                                <p class="col-sm-10">{{ $userDetails->created_at->format('d M Y') }}</p>
                                            </div>
                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Status</p>
                                                <p class="col-sm-10">
                                                    @if ($userDetails->status == 1)
                                                        <span class="badge badge-success">Active</span>
                                                    @else
                                                        <span class="badge badge-danger">Inactive</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Subscriptions Tab -->
                                <div class="tab-pane" id="subscriptions" role="tabpanel">
                                    <table class="table table-hover table-bordered table-striped table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Name</th>
                                                <th>Price</th>
                                                <th>Days</th>
                                                <th>Coaching Count</th>
                                                <th>Exercise Count</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        @php
                                            $sub = $userDetails->subscriptionInfo;
                                        @endphp
                                        <tbody>
                                            @if ($sub)
                                                <tr>
                                                    <td>1</td>
                                                    <td>{{ $sub->name ?? 'Subscription Name' }}</td>
                                                    <td>{{ $sub->price ?? 'Subscription Price' }}</td>
                                                    <td>{{ $sub->days ?? 'Subscription Days' }}</td>
                                                    <td>{{ $sub->coaching ?? 'Coaching Count' }}</td>
                                                    <td>{{ $sub->exercises ?? 'Exercise Count' }}</td>
                                                    <td>{{ $sub->created_at ? \Carbon\Carbon::parse($sub->created_at)->format('F j, Y') : 'N/A' }}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="7" class="text-center">No subscription data available
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Frequency Tab  -->
                                <div class="tab-pane" id="frequency" role="tabpanel">
                                    <table class="table table-hover table-bordered table-striped table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Frequency</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        @php
                                            $freq = $userDetails->frequencyInfo;
                                        @endphp
                                        <tbody>
                                            @if ($freq)
                                                <tr>
                                                    <td>1</td>
                                                    <td>{{ $freq->qty ?? 'Frequency Quantity' }} Per Week</td>
                                                    <td>{{ $freq->created_at ? \Carbon\Carbon::parse($freq->created_at)->format('F j, Y') : 'N/A' }}
                                                    </td>
                                                </tr>
                                            @else
                                                <tr>
                                                    <td colspan="3" class="text-center">No frequency data available
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Subject Tab  -->
                                <!-- Subject Tab  -->
                                <div class="tab-pane" id="subject" role="tabpanel">
                                    <table class="table table-hover table-bordered table-striped table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                {{-- <th>Name</th> --}}
                                                <th>Title</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($userDetails->subject_title)
                                                @foreach ($userDetails->subject_title as $index => $title)
                                                    <tr>
                                                        <td>{{ $loop->iteration }}</td>
                                                        {{-- <td>
                                                            @if (isset($userDetails->subjectInfo[$index]))
                                                                {{ $userDetails->subjectInfo[$index]->name ?? 'Subject Name' }}
                                                            @else
                                                                {{ 'Subject Name' }}
                                                            @endif
                                                        </td> --}}
                                                        <td>{{ $title ?? 'Subject Title' }}</td>
                                                        <td>
                                                            @if (isset($userDetails->subjectInfo[$index]))
                                                                {{ \Carbon\Carbon::parse($userDetails->subjectInfo[$index]->created_at)->format('F j, Y') }}
                                                            @else
                                                                {{ $userDetails->created_at ? \Carbon\Carbon::parse($userDetails->created_at)->format('F j, Y') : 'N/A' }}
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="4" class="text-center">No subject data available</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>


                                <!-- Meditation Tab  -->
                                <div class="tab-pane" id="meditaion" role="tabpanel">
                                    <table class="datatable table table-hover table-bordered table-center mb-0">

                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Reference</th>
                                                <th>Action</th>

                                            </tr>
                                        </thead>

                                        <tbody>
                                            @if ($meditations)
                                                @foreach ($meditations as $item)
                                                    <tr>
                                                        <td>1</td>
                                                        <td>
                                                            {{ Str::limit($item->title, 30) }}
                                                        </td>

                                                        <td>
                                                            {{ Str::limit($item->description, 70) }}

                                                        </td>
                                                        <td>
                                                            {{ Str::limit($item->reference, 30) }}

                                                        </td>

                                                        <td>
                                                            <a href="{{ route('admin.meditation.detail', ['id' => $item->id]) }}"
                                                                class="btn btn-sm btn-rounded btn-success">
                                                                <i class="fa-solid fa-eye"></i>
                                                                View
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="3" class="text-center">No Meditaion data available
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Chat Tab  -->
                                <div class="tab-pane" id="chat" role="tabpanel">
                                    <table class="table table-hover table-bordered table-striped table-center mb-0">
                                        <thead>
                                            <tr>
                                                <th>Sno#</th>
                                                <th>User Name</th>
                                                <th>Title</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @foreach ($chats as $chat)
                                                <tr>
                                                    <td>
                                                        {{ $loop->iteration }}
                                                    </td>

                                                    <td>
                                                        {{ $chat->userInfo->name }}
                                                    </td>

                                                    <td>
                                                        {{ Str::limit($chat->title, 80) }}
                                                    </td>

                                                    <td>
                                                        <ul class="list-unstyled">
                                                            <li>
                                                                <strong>Date</strong>
                                                                {{ $chat->created_at->format('d M, Y') }}
                                                            </li>
                                                            <li>
                                                                <strong>Time</strong>
                                                                {{ $chat->created_at->format('g:i A') }}
                                                            </li>
                                                        </ul>
                                                    </td>

                                                    <td>
                                                        <a href="{{ route('admin.chat.detail', $chat->id) }}"
                                                            class="btn btn-sm btn-dark btn-rounded">
                                                            <i class="fa-solid fa-user"></i>
                                                            View Chat
                                                        </a>

                                                        <button type="button" class="btn btn-sm btn-danger btn-rounded"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#delete{{ 1 }}">
                                                            <i class="fa-regular fa-trash-can"></i>
                                                            Delete
                                                        </button>
                                                    </td>
                                                </tr>

                                                {{-- Modal For Deletion Of Chat  --}}
                                                <div class="modal fade" id="delete{{ 1 }}" tabindex="-1"
                                                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h3 class="modal-title fs-5" id="exampleModalLabel">
                                                                    {{ $chat->userInfo->name }}


                                                                </h3>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p class="text-danger text-center">
                                                                    Are you sure you want to delete this chat?
                                                                </p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button"
                                                                    class="btn btn-secondary btn-rounded"
                                                                    data-bs-dismiss="modal">
                                                                    Close
                                                                </button>
                                                                <a href="" class="btn btn-danger btn-rounded">
                                                                    Yes Delete
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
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
