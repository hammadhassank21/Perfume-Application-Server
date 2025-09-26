@extends('admin.layouts.main')


@section('section')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="">
                        <h3 class="page-title">{{ $title ?? '' }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">
                                    Dashboard
                                </a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.question.management') }}">
                                    Question Management
                                </a>
                            </li>
                            <li class="breadcrumb-item active">
                                {{ $title ?? '' }}
                            </li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.question.management') }}" class="btn btn-primary btn-rounded">
                        <i class="fa-solid fa-circle-arrow-left"></i>
                        Back
                    </a>
                </div>
            </div>
            <!-- /Page Header -->

            <div class="row">
                <div class="col-lg-12">
                    <div class="card customShadow">
                        <form action="{{ route('admin.answer.update', $answer->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12 form-group">
                                        <label for="first_name">Quiz Title</label>
                                        <select name="question_id" class="form-select" required>
                                            <option value="">-- Select Question --</option>
                                            @foreach ($questions as $question)
                                                <option value="{{ $question->id }}"
                                                    {{ $answer->question_id == $question->id ? 'selected' : '' }}>
                                                    {{ $question->question }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-lg-12 form-group">
                                        <label for="answer">Answer</label>
                                        <textarea class="form-control" name="answer" style="height: 300px;" required>{{ old('option_text', $answer->answer) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="text-end">
                                    <input type="submit" class="btn btn-primary btn-rounded" value="Update">
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Main Wrapper -->
@endsection
