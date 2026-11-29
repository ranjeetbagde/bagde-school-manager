@extends('layouts.master')
@section('page_title', 'Exam - '.$ex->name)
@section('content')
    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Exam Details</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <td class="font-weight-bold">Name</td>
                    <td>{{ $ex->name }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Term</td>
                    <td>{{ 'Term '.$ex->term }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Session</td>
                    <td>{{ $ex->year }}</td>
                </tr>
                </tbody>
            </table>

            <div class="text-right">
                @if(Qs::userIsTeamSA())
                    <a href="{{ route('exams.edit', $ex->id) }}" class="btn btn-primary"><i class="icon-pencil"></i> Edit</a>
                @endif
                <a href="{{ route('exams.index') }}" class="btn btn-light">Back to Exams</a>
            </div>
        </div>
    </div>

@endsection
