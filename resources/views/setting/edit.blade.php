@extends('index')

@php
$setting = $data['setting'];
@endphp

@section('title')
Add New Setting
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Setting</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('setting_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="setting_id" name="setting_id" value="{{$setting->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Setting Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Setting Name" value="{{ $setting->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Setting Value</label>
                        <input required  class="form-control input-air-primary" id="value" name="value" type="text" placeholder="Setting Value" value="{{ $setting->value }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $setting->description }}</textarea>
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
