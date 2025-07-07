@extends('basicdata::layouts.master')
@section('title' , 'Alumni')
@section('content')
<div class="wrap-content container" id="container">
    <!-- start: PAGE TITLE -->
    <section id="page-title" class="padding-top-15 padding-bottom-15" style="padding-bottom: 0px !important;">
        <div class="row">
            <div class="col-sm-8">
                <h1 class="mainTitle" style="font-weight: 700;">Alumni Manager</h1>
                <br>
                <ul class="breadcrumbs">
                    <li>
                        <a id="first" href="#">
                            <span>You Are Here</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('dashboard') }}">
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span>Alumni</span>
                        </a>
                    </li>
                </ul>
            </div>
            <ol class="breadcrumb" style="margin: 0 !important;">
                <li>
                    <span>Dashboard</span>
                </li>
                <li class="active">
                    <span>Edit delete Alumni</span>
                </li>
            </ol>
        </div>
    </section>
    <!-- end: PAGE TITLE -->

    <!-- start: DYNAMIC TABLE -->
    <div class="container-fluid container-fullw bg-white">
        <div class="row">
            <div class="col-md-12">

                <table class="table table-light sample_1 table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center">#</th>
                            <th class="text-center">Name</th>
                            <th class="text-center">Email</th>
                            <th class="text-center">Faculty</th>
                            <th class="text-center">Show</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $row)
                        <tr>
                            <td class="text-center">{{ $row->id }}</td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->user->name ?? 'N/A' }}</p>
                            </td>
                            <td class="text-center">
                                <p class="max-w-xs mx-auto overflow-ellipsis overflow-hidden">
                                    {{ $row->user->email ?? 'N/A' }}</p>
                            </td>
                            
                            <td class="text-center">
                                {{ $row->faculty->name ?? '' }}
                            </td>

                            <td class="text-center">
                                
                                <a href="{{ route('alumni.showInfo',['id'=>$row->id]) }}" class="btn btn-primary">View </a>
                            </td>

                            <td class="text-center">
                                <a href="{{ route('alumni.approve',['id'=>$row->id]) }}" class="btn btn-primary">Approve </a>
                            <button type="button" class="btn btn-danger ml-4" data-toggle="modal" data-target="#rejectModal" data-id="{{ $row->id }}">
                                Reject
                            </button>
                            </td>
                        </tr>
                            <!-- Modal -->
                        <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="rejectModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <form method="POST" action="{{ route('alumni.reject',['id'=>$row->id]) }}">
                                    @csrf
                                    <input type="hidden" name="id" id="student-id">
                                    
                                    <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="rejectModalLabel">Reject Student</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="message">Rejection Message:</label>
                                            <textarea name="message" class="form-control" required></textarea>
                                        </div>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-danger">Reject</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


</div>
@endsection

@section('js')
<script>
    $('#rejectModal').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var studentId = button.data('id');
        $(this).find('#student-id').val(studentId);
    });
</script>
@endsection