@extends('index')

@php
$property_feature = $data['property_feature'];
@endphp

@section('title')
Add New Property Feature
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Property Feature</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('property_feature_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="property_feature_id" name="property_feature_id" value="{{$property_feature->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Property Feature Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Property Feature Name" value="{{ $property_feature->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $property_feature->description }}</textarea>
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
