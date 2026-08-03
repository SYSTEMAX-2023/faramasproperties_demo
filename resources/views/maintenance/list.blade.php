@extends('index')

@php
$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
$maintenance_categories = App\Models\MaintenanceRecord::whereIn('structure_id',$user_structures)->get();
@endphp

@section('title')
Maintenance List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Maintenance List</h3>
            </div>
            <div class="col-sm-6 right">
                @can('MAINTENACE_CREATE')
                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                    <a href="{{ route('maintenance_create') }}"><i data-feather="plus-circle"></i>New Maintenance</a></button>
                <!-- Bookmark Ends-->
                @endcan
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
                        <th>Name</th>
                        <th>Description</th>
                        <th>Cost</th>
                        <th>Created</th>
                        <th>Approval Status</th>
                        <th>Completion Status</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($maintenance_categories as $maintenance)
                    <tr>
                        <td class="">{{$maintenance->id}}</td>
                        <td class="">{{$maintenance->name}}</td>
                        <td class="">{{$maintenance->description }}</td>                        
                        <td class="">{{ $maintenance->currency == 'USD' ? number_format($maintenance->cost,2) :  number_format($maintenance->cost_tzs,2) }} {{$maintenance->currency}}</td>
                        <td class="">{{ Carbon\Carbon::parse($maintenance->created_at)->format('Y-m-d')}}</td>
                        <td class="">
                            @if (empty($maintenance->verified_by))
                            <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                            @elseif(empty($maintenance->approved_by))
                            <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                            @else
                            <button type="button" class="btn btn-primary btn-xs">Approved</button>
                            @endif
                        </td>
                        <td class="">
                            @if ($maintenance->completion_status == 1)
                            <button type="button" class="btn btn-success btn-xs">Completed</button>
                            @else
                            <button type="button" class="btn btn-danger btn-xs">Not Completed</button>
                            @endif
                        </td>
                        <td class="">
                            <a href="{{ route('maintenance_view', $maintenance->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>

                            @can('MAINTENACE_EDIT')
                                <a href="{{ route('maintenance_edit', $maintenance->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('MAINTENACE_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$maintenance->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                            @endcan
                        </td>
                    </tr>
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
                <h5 class="modal-title">Maintenance Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('maintenance_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="maintenance_id" name="maintenance_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Maintenance?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Maintenance</button>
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
        $("#maintenance_id").val(data);
    });

</script>

@endsection
