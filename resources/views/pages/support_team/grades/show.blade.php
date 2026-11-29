@extends('layouts.master')
@section('page_title', 'Grade - '.$gr->name)
@section('content')
    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Grade Details</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <td class="font-weight-bold">Name</td>
                    <td>{{ $gr->name }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Grade Type</td>
                    <td>{{ $gr->class_type_id ? $class_types->where('id', $gr->class_type_id)->first()->name : 'Not Applicable' }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Mark Range</td>
                    <td>{{ $gr->mark_from.' - '.$gr->mark_to }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Remark</td>
                    <td>{{ $gr->remark }}</td>
                </tr>
                </tbody>
            </table>

            <div class="text-right">
                @if(Qs::userIsTeamSA())
                    <a href="{{ route('grades.edit', $gr->id) }}" class="btn btn-primary"><i class="icon-pencil"></i> Edit</a>
                @endif
                <a href="{{ route('grades.index') }}" class="btn btn-light">Back to Grades</a>
            </div>
        </div>
    </div>

@endsection
