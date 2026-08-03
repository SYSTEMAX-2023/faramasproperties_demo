@extends('index')

@php
    $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
    $structures = App\Models\Structure::whereIn('id',$user_structures)->get();
    $structuresss = App\Models\Structure::all();

@endphp

@section('title')
Structure List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Structure List</h3>
                <?php //print_r($user_structures);?>
            </div>
            @can('STRUCTURE_CREATE')
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('structure_create') }}"><i data-feather="plus-circle"></i>New Structure</a></button>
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
                        <th>Type</th>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Floors</th>
                        <th>Description</th>
                        <th>Date Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($structures as $structure)
                    <tr>
                        <td class="">{{$structure->id}}</td>
                        <td class="">{{$structure->structure_type->name}}</td>
                        <td class="">{{$structure->name}}</td>
                        <td class="">{{$structure->location}}</td>
                        <td class="">{{$structure->floors()->count()}}</td>
                        <td class="">{{$structure->description}}</td>
                        <td class="">{{$structure->created_at}}</td>
                        <td class="">

                            @can('STRUCTURE_EDIT')
                            <a href="{{ route('structure_edit', $structure->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('STRUCTURE_DELETE')
                            <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$structure->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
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
                <h5 class="modal-title">Structure Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('structure_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="structure_id" name="structure_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Structure?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Structure</button>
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
        $("#structure_id").val(data);
    });

</script>

@endsection
