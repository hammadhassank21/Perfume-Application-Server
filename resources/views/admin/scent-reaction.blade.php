@extends('admin.layouts.main')

@section('section')

<div class="page-wrapper">
    <div class="content container-fluid">

        <!-- Page Header -->
        <div class="page-header mb-4">
            <h3 class="page-title">{{ $title ?? 'Scent Reactions' }}</h3>
            {{-- <a href="{{ route('admin.scent.list') }}" class="btn btn-primary btn-sm float-end">
                <i class="fa-solid fa-circle-left"></i> Back
            </a> --}}
        </div>

        <!-- Scent Details Card -->
        <div class="card mb-4 customShadow">
            <div class="card-header">
                <h5>Scent Details</h5>
            </div>
            <div class="card-body">
                <h4>{{ $scent->name }}</h4>
                <p><strong>Brand:</strong> {{ $scent->brand_name }}</p>
                <p><strong>Description:</strong> {{ $scent->description }}</p>
                <p><strong>Release Date:</strong> {{ \Carbon\Carbon::parse($scent->release_date)->format('d M Y') }}</p>
                <p><strong>Seasons:</strong>
                    Winter ({{ $scent->winter }}), 
                    Summer ({{ $scent->summer }}), 
                    Autumn ({{ $scent->autumn }}), 
                    Spring ({{ $scent->spring }})
                </p>
            </div>
        </div>

        <!-- Likes / Dislikes Tabs -->
        <div class="card customShadow">
            <div class="card-header">
                <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" href="#likes" data-bs-toggle="tab" role="tab" aria-selected="true">Likes ({{ $likedReactions->count() }})</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" href="#dislikes" data-bs-toggle="tab" role="tab" aria-selected="false">Dislikes ({{ $dislikedReactions->count() }})</a>
                    </li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <!-- Likes Tab -->
                    <div class="tab-pane show active" id="likes" role="tabpanel">
                        @if($likedReactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Liked At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($likedReactions as $index => $reaction)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><a href="{{ route('admin.user.profile', ['id' => $reaction->user->id]) }}">{{ $reaction->user ? $reaction->user->name : 'Unknown User' }}</a></td>
                                            <td>{{ $reaction->user ? $reaction->user->email : '-' }}</td>
                                            <td>{{ $reaction->created_at->format('d M Y, g:i A') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <p>No users liked this scent yet.</p>
                        @endif
                    </div>

                    <!-- Dislikes Tab -->
                    <div class="tab-pane" id="dislikes" role="tabpanel">
                        @if($dislikedReactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>User Name</th>
                                        <th>Email</th>
                                        <th>Disliked At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($dislikedReactions as $index => $reaction)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><a href="{{ route('admin.user.profile', ['id' => $reaction->user->id]) }}">{{ $reaction->user ? $reaction->user->name : 'Unknown User' }}</a></td>
                                            <td>{{ $reaction->user ? $reaction->user->email : '-' }}</td>
                                            <td>{{ $reaction->created_at->format('d M Y, g:i A') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                            <p>No users disliked this scent yet.</p>
                        @endif
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection
