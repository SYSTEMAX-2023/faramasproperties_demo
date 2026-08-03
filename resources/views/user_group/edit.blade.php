@extends('index')

@php
$user_group = $data['user_group'];
@endphp

@section('title')
Add New User Group
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New User Group</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('user_group_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="user_group_id" name="user_group_id" value="{{$user_group->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">User Group Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="User Group Name" value="{{ $user_group->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $user_group->description }}</textarea>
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
