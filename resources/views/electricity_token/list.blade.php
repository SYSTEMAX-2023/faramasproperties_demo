@extends('index')

@php

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
$properties = App\Models\Property::all();
$structures = App\Models\Structure::whereIn('id',$user_structures)->get();
$structuresss = App\Models\Structure::all();

$tokens = \App\Models\ElectricityToken::with('property')->orderBy('id', 'asc')->whereNotIn('status',['deleted'])->get();


if(isset($data['tokens'])){
$tokens = $data['tokens'];
}
@endphp

@section('title')
Electricity Token List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">

            <div class="col-sm-12 card">
                <div class="card-header pb-0">
                    <a href="{{ route('property_electricity_token_list')}}"><button class="btn btn-success" type="button" style="float:right">Refresh Filter</button></a>
                    <h5>Property Search</h5>
                    
                </div>
                <hr>
                <div class="card-body">
                    <form class="form theme-form" method="POST" action="{{ route('token_search_by_property')}}" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="row">
                            <div class="col">
                                <div class="mb-3">
                                    <!--<label class="form-label" for="name">Structure</label>-->
                                    <select required class="form-select input-air-primary" id="structure_id" name="structure_id" required>

                                        <option value="" disabled selected>Select Structure</option>
                                        @foreach ($structures as $structure)
                                        <option value="{{$structure->id}}">{{$structure->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col" id="property_category_type_div">
                                <div class="mb-3">
                                    <!--<label class="form-label" id="property_type_label" for="name">Property</label>-->
                                    <select required class="form-select input-air-primary" id="property_id" name="property_id">
                                        <option value="" disabled selected>Select Property</option>
                                        @foreach ($properties as $property)
                                            <option value="{{ $property->id }}" data-structure-id="{{ $property->structure_id }}">
                                                {{ $property->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                            <div class="col mb-3">
                                <div>
                                    <button class="btn btn-primary" type="submit">Search Property Tokens</button></div>
                            </div>
                    </form>
                     
                </div>
            </div>
        </div>

        <div class="col-sm-6">
            <h3>Electricity Token List</h3>
        </div>
        <div class="col-sm-6 right">
            @can('PROPERTY_CREATE')
            <!-- Bookmark Start-->
            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                <a href="{{ route('property_electricity_token_create') }}">
                    <i data-feather="plus-circle"></i>New Token</a></button>
            <!-- Bookmark Ends-->
            @endcan
        </div>


    </div>
</div>

<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <div class="table-responsive">
                <table class="display" id="my_data_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Property Name</th>
                            <th>Token Number</th>
                            <th>Units</th>
                            <th>Amout</th>
                            <th>Status</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>

                        @foreach($tokens as $data)
                        <tr>
                           <td>{{ $data->id }}</td>
                            <td>{{ $data->property->name ?? 'N/A' }}</td> {{-- display property name --}}
                            <td class="">{{ @$data->token}}</td>
                            <td class="">{{ @$data->unit}} Units</td>
                            <td>{{ @$data->currency}}  {{ number_format(@$data->amount,2) }} </td>
                            
                      <td class="">
  


                                @if (@$data->status == 'used')
                                <button type="button" class="btn btn-danger btn-xs">Used</button>
                                @else
                                <button type="button" class="btn btn-success btn-xs">Available</button>
                                @endif
                            </td>
                          

                         
                            <td class="">
                                @can('PROPERTY_EDIT')
                                @if (@$data->status == 'available')
                                <a href="{{ route('property_electricity_token_edit', @$data->id)}}"><i data-feather="edit" class="icon-edit"></i></a>
                                @endif
                                @endcan
                                @can('PROPERTY_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{@$data->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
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
                    <h5 class="modal-title">Token Delete</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="delete_modal" action="{{ route('property_electricity_token_delete') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="token_id" name="token_id" value="">
                </form>

                <div class="modal-body">
                    <h6 class="font-weight-semibold">Are you sure you want to delete this Token?</h6>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Token</button>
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
            $("#token_id").val(data);
        });

    </script>
    
    <script>
    $('#structure_id').on('change', function() {
        let selectedStructure = $(this).val();
        
        // Reset and show all options first
        $('#property_id option').hide();
        $('#property_id option[value=""]').show(); // keep "Select Property"
        
        // Show only properties that belong to selected structure
        $(`#property_id option[data-structure-id='${selectedStructure}']`).show();

        // Reset selection
        $('#property_id').val('');
    });
</script>

     <script>
    //     // Hide Where not Lease
    //     $('#structure_id').on('change', function() {
    //         $("#floor_id option").show();
    //         $("#floor_id option").not(`[data-structure-id='${this.value}']`).hide();
    //     });

     </script>

    @endsection
