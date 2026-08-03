@extends('index')

@php
$service_bill = $data['service_bill'];
@endphp

@section('title')
Add New Service Bill
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Service Bill</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('service_bill_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="service_bill_id" name="service_bill_id" value="{{$service_bill->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Service Bill Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Service Bill Name" value="{{ $service_bill->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $service_bill->description }}</textarea>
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
