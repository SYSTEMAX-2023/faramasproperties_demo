@extends('index')

@php
$notifications = App\Models\Notification::all();
@endphp

@section('title')
Notification List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Notification List</h3>
            </div>
            <div class="col-sm-6 right">
                {{-- <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
            <a href="{{ route('notification_create') }}"><i data-feather="plus-circle"></i>New Notification</a>
                </button>
                <!-- Bookmark Ends--> --}}
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="display" id="my_data_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Type</th>
                        <th>Title</th>
                        <th>Text</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($notifications as $notification)
                    @can($notification->notification_type->code)
                    <tr>
                        <td class="">{{$notification->id}}</td>
                        <td class="">{{$notification->notification_type->name}}</td>
                        <td class="">{{$notification->title}}</td>
                        <td class="">{{$notification->text}}</td>
                        <td class="">{{$notification->status == 1 ? 'New' : 'Viewed'}}</td>
                        <td class="">{{ Carbon\Carbon::parse($notification->created_at)->format('Y-m-d')}}</td>
                        <td class="">
                            <a href="{{ route('notification_view', $notification->slug) }}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>

                            @can('NOTIFICATION_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$notification->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                            @endcan

                          </td>
                    </tr>
                    @endcan
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Notification Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('notification_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="notification_id" name="notification_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Notification?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Notification</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(".delete_icon").on('click', function() {
        var data = $(this).attr("data-id");
        $("#notification_id").val(data);
    });

</script>

@endsection
