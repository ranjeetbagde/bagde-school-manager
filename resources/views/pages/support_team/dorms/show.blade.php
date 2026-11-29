@extends('layouts.master')
@section('page_title', 'Dorm - '.$dorm->name)
@section('content')
    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Dorm Details</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <td class="font-weight-bold">Name</td>
                    <td>{{ $dorm->name }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Description</td>
                    <td>{{ $dorm->description }}</td>
                </tr>
                </tbody>
            </table>

            <div class="text-right">
                @if(Qs::userIsTeamSA())
                    <a href="{{ route('dorms.edit', $dorm->id) }}" class="btn btn-primary"><i class="icon-pencil"></i> Edit</a>
                @endif
                <a href="{{ route('dorms.index') }}" class="btn btn-light">Back to Dorms</a>
            </div>
        </div>
    </div>

@endsection
