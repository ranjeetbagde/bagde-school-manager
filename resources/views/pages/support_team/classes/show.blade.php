@extends('layouts.master')
@section('page_title', 'Class - '.$c->name)
@section('content')
    <div class="card">
        <div class="card-header header-elements-inline">
            <h6 class="card-title">Class Details</h6>
            {!! Qs::getPanelOptions() !!}
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <td class="font-weight-bold">Name</td>
                    <td>{{ $c->name }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Class Type</td>
                    <td>{{ $c->class_type ? $c->class_type->name : '-' }}</td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Sections</td>
                    <td>
                        @forelse($sections as $s)
                            <span> - <a href="{{ route('sections.show', $s->id) }}">{{ $s->name }}</a></span><br>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
                <tr>
                    <td class="font-weight-bold">Subjects</td>
                    <td>
                        @forelse($subjects as $sub)
                            <span> - <a href="{{ route('subjects.show', $sub->id) }}">{{ $sub->name }}</a></span><br>
                        @empty
                            -
                        @endforelse
                    </td>
                </tr>
                </tbody>
            </table>

            <div class="text-right">
                @if(Qs::userIsTeamSA())
                    <a href="{{ route('classes.edit', $c->id) }}" class="btn btn-primary"><i class="icon-pencil"></i> Edit</a>
                @endif
                <a href="{{ route('classes.index') }}" class="btn btn-light">Back to Classes</a>
            </div>
        </div>
    </div>

@endsection
