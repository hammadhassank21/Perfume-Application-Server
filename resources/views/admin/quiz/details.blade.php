@extends('admin.layouts.main')

@section('section')
    <style>
        .question-card {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .answer-list {
            list-style: none;
            padding-left: 0;
        }
        .correct-answer {
            color: #28a745;
            font-weight: bold;
        }
    </style>

    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">

            <!-- Page Header -->
          
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">{{ $title }}</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.quiz.management') }}">Quizzes</a>
                            </li>
                            <li class="breadcrumb-item active">{{ $quiz->title }}</li>
                        </ul>
                    </div>
                    <div>
                        <a href="{{ route('admin.quiz.management') }}" class="btn btn-primary btn-lg btn-rounded">
                            <i class="fa-solid fa-circle-left"></i>
                            Back
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- /Page Header -->

            <div class="row">
                <div class="col-sm-12">
                    <div class="card customShadow">
                        <div class="card-header">
                            <h4 class="card-title">{{ $quiz->title }}</h4>
                        </div>
                        <div class="card-body">
                            @foreach($quiz->questions as $question)
                            <div class="question-card">
                                <h5>Question {{ $loop->iteration }}: {{ $question->question }}</h5>
                                <ul class="answer-list mt-3">
                                    @foreach($question->answers as $answer)
                                    <li class="{{ $answer->is_correct ? 'correct-answer' : '' }} mb-2">
                                      <strong>Answer {{$loop->iteration}}</strong>  {{ $answer->answer }}
                                        @if($answer->is_correct)
                                            <span class="badge bg-success ms-2">Correct Answer</span>
                                        @endif
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection