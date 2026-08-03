@extends('index')

@php
$contract_type = $data['contract_type'];
@endphp

@section('title')
Add New Contract Type
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Contract Type</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('contract_type_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="contract_type_id" name="contract_type_id" value="{{$contract_type->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Contract Type Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Contract Type Name" value="{{ $contract_type->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $contract_type->description }}</textarea>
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
