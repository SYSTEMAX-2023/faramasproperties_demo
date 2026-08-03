@extends('index')

@php
    // $landlord_landlords = \Auth::user()->landlords()->pluck('id')->toArray();
    // $landlords = App\Models\Landlord::whereIn('id',$landlord_landlords)->get();
    $landlords = App\Models\Landlord::all();
@endphp

@section('title')
Landlord List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Landlord List</h3>
            </div>
            @can('LANDLORD_CREATE')
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('landlord_create') }}"><i data-feather="plus-circle"></i>New Landlord</a></button>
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
                        <th>Date Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($landlords as $landlord)
                    <tr>
                        <td class="">{{$landlord->id}}</td>
                        <td class="">{{$landlord->name}}</td>
                        <td class="">{{$landlord->created_at}}</td>
                        <td class="">                            
                            <a href="{{ route('landlord_view', $landlord->slug)}}"><i data-feather="eye" class="icon-eye"></i></a>
                            @can('LANDLORD_EDIT')
                            <a href="{{ route('landlord_edit', $landlord->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('LANDLORD_DELETE')
                            <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$landlord->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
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
                <h5 class="modal-title">Landlord Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('landlord_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="landlord_id" name="landlord_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Landlord?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Landlord</button>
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
        $("#landlord_id").val(data);
    });

</script>

@endsection
