@extends('index')

@php
$service_bill_category = $data['service_bill_category'];
@endphp

@section('title')
Add New Service Bill Category
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Service Bill Category</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('service_bill_category_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="service_bill_category_id" name="service_bill_category_id" value="{{$service_bill_category->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Service Bill Category Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Service Bill Category Name" value="{{ $service_bill_category->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $service_bill_category->description }}</textarea>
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
