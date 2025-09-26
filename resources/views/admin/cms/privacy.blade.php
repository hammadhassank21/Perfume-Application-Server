@extends('admin.layouts.main')

@section('section')
    <style>
        #editor {
            /* height: 250px; */
        }
    </style>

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
                        <form action="{{ route('admin.update.privacy') }}" id="formSubmit" method="post">
                            @csrf
                            <div class="card-header">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 class="card-title">
                                        {{ $title ?? '' }}
                                    </h4>
                                    <button type="submit" class="btn btn-primary btn-rounded">
                                        Update
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                          <textarea  class="form-control" name="value" style="height: 500px">{{$item->privacy}}</textarea>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->

    {{--  This script is working for initialization of Quill Editor  --}}
    <!--<script>-->
    <!--    const quill = new Quill('#editor', {-->
    <!--        theme: 'snow',-->
    <!--        placeholder: 'Describe your Privacy Policy',-->
    <!--    });-->

    <!--    $("#formSubmit").submit(function() {-->

    <!--        event.preventDefault();-->

    <!--        var form = $("#formSubmit");-->
    <!--        var content = quill.root.innerHTML;-->
    <!--        $("#content").val(content);-->

    <!--        form[0].submit();-->

    <!--    });-->
    <!--</script>-->
    {{--  End Script  --}}
@endsection
