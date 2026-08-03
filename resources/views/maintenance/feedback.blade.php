@extends('index')

@php
$maintenance= $data['maintenance'];
$property= App\Models\Property::find($maintenance->property_id);
$structure= App\Models\Structure::find($maintenance->structure_id);
$floor= App\Models\Floor::find($maintenance->floor_id);
@endphp

@section('title')
Add Maintenance Feedback
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">

        <h6>Maintenance Details </h6>
        <hr>
        <ul>
            <li>Maintenance Name : <strong>{{ $maintenance->name }}</strong> </li>
            <li>Maintenance Structure : <strong>{{$structure->name}}</strong> </li>
            <li>Maintenance Floor : <strong>{{$floor->name}}</strong> </li>
            <li>Maintenance Property : <strong>{{$property->name}}</strong> </li>
        </ul>
</div>

<div class="card">
    <div class="card-header pb-0">
        <h5>Add Maintenance Feedback</h5>
    </div>


    <form class="form theme-form" method="POST" action="{{ route('maintenance_feedback_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="maintenance_id" name="maintenance_id" value="{{$maintenance->id}}">
         <input type="hidden" id="maintenance_request_desc" name="maintenance_request_desc" value="{{$maintenance->name}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Completion Status</label>
                        <select required class="form-select input-air-primary" id="completion_status" name="completion_status">
                            <option value="" disabled selected>Select Completion Status</option>
                            <option value="1"> Completed</option>
                            <option value="0">Not Implemented</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Remarks</label>
                        <textarea class="form-control input-air-primary" name="completion_remarks" id="completion_remarks" rows="3"></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Submit</button>
            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
        </div>
    </form>
</div>

@endsection

@section('scripts')


@endsection


