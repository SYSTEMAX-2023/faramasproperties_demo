@extends('index')

@php
$permission = $data['permission'];
@endphp

@section('title')
Add New Permission
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Permission</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('permission_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="permission_id" name="permission_id" value="{{$permission->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Permission Permission Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Permission Name" value="{{ $permission->name }}">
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
