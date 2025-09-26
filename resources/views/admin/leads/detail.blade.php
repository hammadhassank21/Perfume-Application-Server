@extends('admin.layouts.main')

@section('section')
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
                        <div class="card-body">

                          
                            <div class="col-12">
                                <h4 class="fw-bold mt-2">Name :</h4>
                                <p>{{ $leadDetails->name }}</p>
                            </div>

                            <div class="col-12">
                                <h4 class="fw-bold mt-2">Email :</h4>
                                <p>{{ $leadDetails->email }}</p>
                            </div>

                            <div class="col-12">
                                <h4 class="fw-bold mt-2">Message :</h4>
                                <p>{{ $leadDetails->message }}</p>
                            </div>



                        </div>
                    </div>
                </div>
            </div>





        </div>
    </div>
@endsection
