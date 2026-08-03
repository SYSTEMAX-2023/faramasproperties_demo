@extends('index')

@php
$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();
$properties = App\Models\Property::all();
$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
$floors = App\Models\Floor::all();
@endphp

@section('title')
    Add New Maintenance
@endsection
@php
$requests =DB::table('maintenance_requests')
                ->leftJoin('tenants', 'tenants.id', '=', 'maintenance_requests.tenant_id')
                ->leftJoin('properties', 'properties.id', '=', 'maintenance_requests.property')
                ->select('maintenance_requests.*','tenants.*','properties.id as property_id','properties.name as property_name','properties.floor_id as floor_id','properties.structure_id as structure_id')
                ->where('maintenance_requests.status','PENDING')
            ->get();
@endphp


@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Maintenance</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('maintenance_store') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="card-body">

                <div class="row">
    <div class="col">
        <div class="mb-3">
            <label class="form-label" for="name">Select Maintenance Request</label>
            <select required class="form-select input-air-primary" id="maintenance_request_id" name="maintenance_request_id">
                <option value="" disabled selected>Select Maintenance Request</option>
                @foreach ($requests as $request)
                    <option 
                        value="{{ $request->id }}" 
                        data-tenant="{{$request->first_name}}  {{$request->middle_name}}  {{$request->last_name}}" 
                        data-description="{{ $request->description }}"
                        data-property-id="{{ $request->property_id }}"
                         data-property-name="{{ $request->property_name }}"
                        data-structure-id="{{ $request->structure_id }}"
                        data-structure-name="{{ $request->structure_id }}"
                        data-floor-id="{{ $request->floor_id }}" data-floor-name="{{ $request->floor_id }}">
                        {{$request->first_name}}  {{$request->middle_name}}  {{$request->last_name}} - {{ $request->description }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>
</div>

<div class="row" >
    <div class="col">
        <div class="mb-3">
            <label class="form-label" for="structure_id">Tenant</label>
            <input class="form-control input-air-primary" id="tenant_name" name="tenant_name"
                type="text" value="" placeholder="" disabled>
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <label class="form-label" for="floor_id">Property</label>
            <input class="form-control input-air-primary" id="property_name" name="property_name"
                type="text" value="" placeholder="" disabled>
        </div>
    </div>
</div>
<div class="row" hidden>
    <div class="col">
        <div class="mb-3">
            <label class="form-label" for="structure_id">Structure</label>
            <input class="form-control input-air-primary" id="structure_id" name="structure_id"
                type="text" value="" placeholder="" >
        </div>
    </div>
    <div class="col">
        <div class="mb-3">
            <label class="form-label" for="floor_id">Floor</label>
            <input class="form-control input-air-primary" id="floor_id" name="floor_id"
                type="text" value="" placeholder="" >
        </div>
    </div>
</div>

<div class="row" hidden>
    <div class="col">
        <div class="mb-3">
            <label class="form-label" for="property_id">Property</label>
            <input class="form-control input-air-primary" id="property_id" name="property_id"
                type="text" value="" placeholder="" >
                 <input class="form-control input-air-primary" id="name" name="name"
                type="text" value="" placeholder="" >
        </div>
    </div>
</div>

<div class="row">
    <div class="col">
        <div>
            <label class="form-label" for="description">Description</label>
            <textarea disabled class="form-control input-air-primary" name="description2" id="description2" rows="2"></textarea>
            <textarea  hidden class="form-control input-air-primary" name="description" id="description" rows="2"></textarea><br>
        </div>
    </div>
</div>


                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Maintenance Cost</label>
                            <input required class="form-control input-air-primary" id="cost" name="cost"
                                type="number" value="" placeholder="" min="0">
                        </div>
                    </div>
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Currency</label>
                            <select required class="form-select input-air-primary" id="currency" name="currency" required>
                                <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                <option value="USD" >USD - US Dollars</option>
                            </select>
                        </div>
                    </div>
            </div>

               
                <div class="card-footer text-end">
                    <button class="btn btn-primary" type="submit">Submit</button>
                    <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal"
                        value="Cancel">
                </div>
        </form>
    </div>
@endsection

@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"
        integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        // Hide Where not Lease
        $('#structure_id').on('change', function() {
            $("#floor_id option").show();
            $("#property_id option").show();
            $("#floor_id option").not(`[data-structure-id='${this.value}']`).hide();
        });

        // Hide Where not Lease
        $('#floor_id').on('change', function() {
            $("#property_id option").show();
            $("#property_id option").not(`[data-floor-id='${this.value}']`).hide();
        });
    </script>
    
    <script>
    document.getElementById('maintenance_request_id').addEventListener('change', function() {
        var selectedOption = this.options[this.selectedIndex];

        // Extract the data attributes
        var tenantName = selectedOption.getAttribute('data-tenant');
        var description = selectedOption.getAttribute('data-description');
        var propertyId = selectedOption.getAttribute('data-property-id');
         var propertyName = selectedOption.getAttribute('data-property-name');
        var structureId = selectedOption.getAttribute('data-structure-id');
        var floorId = selectedOption.getAttribute('data-floor-id');

        // Populate the fields
        document.getElementById('structure_id').value = structureId;
        document.getElementById('floor_id').value = floorId;
        document.getElementById('property_id').value = propertyId;
        document.getElementById('description').value = description;
        document.getElementById('description2').value = description;
        document.getElementById('name').value = description;
        document.getElementById('property_name').value = propertyName;
         document.getElementById('tenant_name').value = tenantName;
    });
</script>
@endsection
