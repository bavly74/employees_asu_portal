@extends('layouts.master')
@section('title')
Alumni Profiles
@endsection
@section('css')
<link rel="stylesheet" href="{{ asset(mix('/css/custom.css')) }}">
@endsection

@section('content')

<div class="container">
    <div class="row">
        <form action="{{ route('alumni.index') }}" method="get">
            <div class="form-group">
                <select name="faculty" class="form-control">
                    <option>Choose a faculty ...</option>
                        @foreach($faculties as $faculty)
                            <option value="{{ $faculty->id }}">{{ $faculty->name_ar }}</option>
                        @endforeach
                        
                </select>
                <button type="submit">Search</button>
            </div>
        </form>
    </div>

    <div class="row">
        <table>
            <thead>
                <th>Name</th>
            </thead>

            <tbody>
                @foreach($data as $row)
                <td>{{ $row->user->name }}</td>
                @endforeach
            </tbody>
            
        </table>
        {{ $data->links() }}
    </div>
</div>

@endsection