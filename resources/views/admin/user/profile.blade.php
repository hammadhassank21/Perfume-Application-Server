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
                                        src="{{ asset('user/' . $userDetails->profile_picture) }}"
                                        style="width: 100px;height: 100px;">
                                @else
                                    <img class="rounded-circle" alt="User Image"
                                        src="{{ asset('adminassets/img/profiles/avatar-01.jpg') }}"
                                        style="width: 100px;height: 100px;">
                                @endif
                            </div>
                            <div class="col ml-md-n2 profile-user-info">
                                <h4 class="user-name mb-0">{{ $userDetails->name ?? 'user name' }}</h4>
                                <h6 class="text-muted">{{ $userDetails->email }}</h6>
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
                                    <a class="nav-link" href="#collections" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Collection
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#scentoftheday" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Scent Of the Day
                                    </a>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#layers" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Layer
                                    </a>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#tray" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Tray
                                    </a>
                                </li>

                                <li class="nav-item" role="presentation">
                                    <a class="nav-link" href="#answer" data-bs-toggle="tab" aria-selected="false"
                                        tabindex="-1" role="tab">
                                        Quiz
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

                                            <div class="row">
                                                <p class="col-sm-2 text-muted">Scent Identity Report</p>
                                                <p class="col-sm-10">{{ $userDetails->identity_report }}</p>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                                <!-- Collection Tab -->
                                <div class="tab-pane" id="collections" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="datatable table table-hover table-bordered table-center mb-0">

                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Brand</th>
                                                    <th>Notes</th>
                                                    <th>Launch Year</th>
                                                    <th>Longevity</th>
                                                    <th>Fragrance Family</th>
                                                    <th>Rating</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>


                                            <tbody>
                                                @if ($collections && $collections->count() > 0)
                                                    @foreach ($collections as $index => $collection)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img src="{{ asset($collection->image ? 'collection/' . $collection->image : 'common/user.jpg') }}"
                                                                        alt="Perfume Image" width="60" class="me-2"
                                                                        style="border-radius: 8px;">
                                                                    <div>{{ $collection->perfume_name }}</div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $collection->brand }}</td>
                                                            <td>
                                                                @php
                                                                    $noteIds = json_decode($collection->notes, true);
                                                                @endphp
                                                                @if ($noteIds)
                                                                    @foreach ($noteIds as $noteId)
                                                                        @if (isset($notes[$noteId]))
                                                                            <span
                                                                                class="badge bg-success">{{ $notes[$noteId]->name }}</span>
                                                                        @endif
                                                                    @endforeach
                                                                @else
                                                                    <span class="text-muted">None</span>
                                                                @endif
                                                            </td>

                                                            <td>{{ $collection->launch_year }}</td>
                                                            <td>{{ $collection->longevity }}</td>
                                                            <td>{{ $collection->fragranceFamily->name }}</td>
                                                            <td>{{ $collection->rating }}</td>

                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger btn-rounded"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#delete{{ $collection->id }}">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Delete
                                                                </button>
                                                            </td>
                                                        </tr>

                                                        {{-- Modal For Deletion Of Colection  --}}
                                                        <div class="modal fade" id="delete{{ $collection->id }}"
                                                            tabindex="-1" aria-labelledby="exampleModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h3 class="modal-title fs-5"
                                                                            id="exampleModalLabel">
                                                                            {{ $collection->perfume_name }}

                                                                        </h3>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p class="text-danger text-center">
                                                                            Are you sure you want to inactive this
                                                                            Collection ?
                                                                        </p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-secondary btn-rounded"
                                                                            data-bs-dismiss="modal">
                                                                            Close
                                                                        </button>
                                                                        <a href="{{ route('admin.collection.delete', ['id' => $collection->id]) }}"
                                                                            class="btn btn-danger btn-rounded">
                                                                            Yes Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- End Modal Of Service  --}}
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="7" class="text-center">No collection data
                                                            available
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- scent of the day Tab -->
                                <div class="tab-pane" id="scentoftheday" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="datatable table table-hover table-bordered table-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Name</th>
                                                    <th>Brand</th>
                                                    <th>From</th>
                                                    <th>Day</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($scentOfTheDays && $scentOfTheDays->count() > 0)
                                                    @foreach ($scentOfTheDays as $index => $scentOfTheDay)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img src="{{ asset($scentOfTheDay->collection->image ? 'collection/' . $scentOfTheDay->collection->image : 'common/user.jpg') }}"
                                                                        alt="Perfume Image" width="60" class="me-2"
                                                                        style="border-radius: 8px;">
                                                                    <div>{{ $scentOfTheDay->collection->perfume_name }}
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>{{ $scentOfTheDay->collection->brand }}</td>

                                                            <td>
                                                                @if ($scentOfTheDay->is_layer == 1)
                                                                    <span class="badge bg-success">Layer</span>
                                                                @else
                                                                    <span class="badge bg-info">Scent</span>
                                                                @endif
                                                            </td>

                                                            <td>{{ \Carbon\Carbon::parse($scentOfTheDay->date)->format('l') }}
                                                            </td>
                                                            <td>{{ \Carbon\Carbon::parse($scentOfTheDay->date)->format('m/d/Y') }}
                                                            </td>

                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger btn-rounded"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#delete{{ $scentOfTheDay->id }}">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Delete
                                                                </button>
                                                            </td>

                                                        </tr>

                                                        {{-- Modal For Deletion Of Colection  --}}
                                                        <div class="modal fade" id="delete{{ $scentOfTheDay->id }}"
                                                            tabindex="-1" aria-labelledby="exampleModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h3 class="modal-title fs-5"
                                                                            id="exampleModalLabel">
                                                                            {{ $scentOfTheDay->collection->perfume_name }}


                                                                        </h3>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p class="text-danger text-center">
                                                                            Are you sure you want to delete this
                                                                            SOTD ?
                                                                        </p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-secondary btn-rounded"
                                                                            data-bs-dismiss="modal">
                                                                            Close
                                                                        </button>
                                                                        <a href="{{ route('admin.sotd.delete', ['id' => $scentOfTheDay->id]) }}"
                                                                            class="btn btn-danger btn-rounded">
                                                                            Yes Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- End Modal Of Service  --}}
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="7" class="text-center">No scent of the Day data
                                                            available
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Layer Tab -->
                                <div class="tab-pane" id="layers" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="datatable table table-hover table-bordered table-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Image</th>
                                                    <th>Layer Name</th>
                                                    <th>Brands</th>
                                                    <th>Action</th>


                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($layers && $layers->count() > 0)
                                                    @foreach ($layers as $index => $layer)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>

                                                            <td>
                                                                <img src="{{ asset($layer->image ? 'collection/' . $layer->image : 'common/user.jpg') }}"
                                                                    alt="Layer Image" width="60" class="me-2"
                                                                    style="border-radius: 8px;">
                                                            </td>

                                                            <td>{{ $layer->layer_name }}</td>

                                                            <td>
                                                                @php
                                                                    $brands = json_decode($layer->brand_name, true);
                                                                @endphp
                                                                @if ($brands && is_array($brands))
                                                                    @foreach ($brands as $brand)
                                                                        <span
                                                                            class="badge bg-primary">{{ $brand }}</span>
                                                                    @endforeach
                                                                @else
                                                                    <span class="text-muted">No Brands</span>
                                                                @endif
                                                            </td>


                                                            <td>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-danger btn-rounded"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#delete{{ $layer->id }}">
                                                                    <i class="fa-regular fa-trash-can"></i>
                                                                    Delete
                                                                </button>
                                                            </td>

                                                        </tr>


                                                        {{-- Modal For Deletion Of Colection  --}}
                                                        <div class="modal fade" id="delete{{ $layer->id }}"
                                                            tabindex="-1" aria-labelledby="exampleModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h3 class="modal-title fs-5"
                                                                            id="exampleModalLabel">
                                                                            {{ $layer->layer_name }}


                                                                        </h3>
                                                                        <button type="button" class="btn-close"
                                                                            data-bs-dismiss="modal"
                                                                            aria-label="Close"></button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <p class="text-danger text-center">
                                                                            Are you sure you want to delete this
                                                                            Layer ?
                                                                        </p>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button"
                                                                            class="btn btn-secondary btn-rounded"
                                                                            data-bs-dismiss="modal">
                                                                            Close
                                                                        </button>
                                                                        <a href="{{ route('admin.layer.delete', ['id' => $layer->id]) }}"
                                                                            class="btn btn-danger btn-rounded">
                                                                            Yes Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        {{-- End Modal Of Service  --}}
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="9" class="text-center">No layer data available
                                                        </td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>


                                <!-- Tray Tab -->
                                <div class="tab-pane" id="tray" role="tabpanel">
                                    <div class="table-responsive">
                                        <table class="datatable table table-hover table-bordered table-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Week</th>
                                                    <th>Image</th>
                                                    <th>Name</th>
                                                    <th>Brands</th>
                                                    <th>Launch Year</th>
                                                    <th>Longevity</th>
                                                    <th>Fragrance Family</th>
                                                    <th>Rating</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($weeklyRecommendations && $weeklyRecommendations->count() > 0)
                                                    @foreach ($weeklyRecommendations as $weeklyIndex => $weeklyRecommendation)
                                                        @php
                                                            $collectionIds = json_decode(
                                                                $weeklyRecommendation->recommended_collection_ids,
                                                                true,
                                                            );
                                                            $collections = \App\Models\Collections::whereIn(
                                                                'id',
                                                                $collectionIds,
                                                            )
                                                                ->take(3)
                                                                ->get();
                                                        @endphp

                                                        @foreach ($collections as $index => $collection)
                                                            <tr>
                                                                <td>{{ $loop->iteration }}</td>

                                                                <td>
                                                                    <span class="fw-bold">Week
                                                                        {{ $weeklyRecommendation->week_number }}</span>
                                                                </td>

                                                                {{-- Image --}}
                                                                <td>
                                                                    <img src="{{ asset($collection->image ? 'collection/' . $collection->image : 'common/user.jpg') }}"
                                                                        alt="Layer Image" width="60" class="me-2"
                                                                        style="border-radius: 8px;">
                                                                </td>

                                                                {{-- Layer Name --}}
                                                                <td>{{ $collection->perfume_name ?? 'N/A' }}</td>

                                                                <td>{{ $collection->brand ?? 'N/A' }}</td>


                                                                <td>{{ $collection->launch_year }}</td>
                                                                <td>{{ $collection->longevity }}</td>
                                                                <td>{{ $collection->fragranceFamily->name }}</td>
                                                                <td>{{ $collection->rating }}</td>
                                                            </tr>
                                                        @endforeach
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="5" class="text-center">No weekly scent
                                                            recommendations
                                                            available</td>
                                                    </tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div>
                                </div>





                                <!-- Question Answer Tab -->
                                <div class="tab-pane" id="answer" role="tabpanel">
                                    <div class="table-responsive">

                                        <table class="datatable table table-hover table-bordered table-center mb-0">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Question</th>
                                                    <th>Answer</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if ($useranswers && $useranswers->count() > 0)
                                                    @foreach ($useranswers as $index => $userAnswer)
                                                        <tr>
                                                            <td>{{ $loop->iteration }}</td>

                                                            {{-- Question --}}
                                                            <td>

                                                                {{ $userAnswer ? $userAnswer->question : 'N/A' }}
                                                            </td>

                                                            {{-- Answer --}}
                                                            <td>{{ $userAnswer->answer ?? 'N/A' }}</td>
                                                        </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <td colspan="3" class="text-center">No answers available</td>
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
        </div>
    @endsection
