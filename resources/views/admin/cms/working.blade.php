@extends('admin.layouts.main')

@section('section')
<style>
    #editor {
        height: 450px;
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
                        <form action="{{ route('admin.update.working') }}" id="formSubmit2" method="post">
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
                        <textarea  class="form-control" name="value" style="height: 500px">{{$item->working}}</textarea>
                            </div>


                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
    {{--  This script initializes the Summernote editor  --}}

    <!--<script>-->
    <!--    $(document).ready(function() {-->
    <!--        $('#editor').summernote({-->
    <!--            placeholder: 'Describe your privacy policy',-->
    <!--            tabsize: 2,-->
    <!--            height: 450,-->
    <!--        });-->

    <!--        $("#formSubmit2").submit(function(event) {-->
    <!--            event.preventDefault();-->

    <!--            var form = $("#formSubmit2");-->
    <!--            var content = $('#editor').summernote(-->
                    'code'); // Get the HTML content from Summernote editor
                $("#content").val(content); // Set the hidden input with the content

                form[0].submit(); // Submit the form
    <!--        });-->
    <!--    });-->
    <!--</script>-->
@endsection
