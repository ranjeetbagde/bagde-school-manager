@extends('layouts.master')
@section('page_title', 'Section - '.$s->name)
@section('content')
    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Section Details</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <td class="font-weight-bold">Name</td>
                    <td>{{ $s->name }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Class</td>
                    <td>
                        @if($s->my_class)
                            <a href="{{ route('classes.show', $s->my_class->id) }}">{{ $s->my_class->name }}</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Teacher</td>
                    <td>
                        @if($s->teacher_id)
                            <a href="{{ route('users.show', Qs::hash($s->teacher_id)) }}">{{ $s->teacher->name }}</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Active</td>
                    <td>{{ $s->active ? 'Yes' : 'No' }}</td>
                </tr>
                </tbody>
            </table>

            <div class="text-right">
                @if(Qs::userIsTeamSA())
                    <a href="{{ route('sections.edit', $s->id) }}" class="btn btn-primary"><i class="icon-pencil"></i> Edit</a>
                @endif
                <a href="{{ route('sections.index') }}" class="btn btn-light">Back to Sections</a>
            </div>
        </div>
    </div>

@endsection
