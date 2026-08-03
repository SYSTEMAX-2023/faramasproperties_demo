@extends('index')
@php

// $users = App\User::all();
$roles = App\Models\Role::all();
@endphp

@section('title')
Add New User
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
      <h5>Add New User</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('user_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
      <div class="card-body">

        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">First Name</label>
              <input required  class="form-control input-air-primary" id="first_name"  name="first_name" type="text" placeholder="First Name">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Middle Name</label>
              <input required  class="form-control input-air-primary" id="middle_name"  name="middle_name" type="text" placeholder="Middle Name">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Last Name</label>
              <input required  class="form-control input-air-primary" id="last_name"  name="last_name" type="text" placeholder="Last Name">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Email</label>
              <input required  class="form-control input-air-primary" id="email"  name="email" type="email" placeholder="Email">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Mobile</label>
              <input required  class="form-control input-air-primary" id="mobile"  name="mobile" type="phone" pattern="^[0]*[6|7]{1}[0-9]{8}"
              title="Phone number must be 10 digits starting with 0" placeholder="Mobile">
            </div>
          </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="mb-3"><label class="form-label" for="name">Role Name</label>
                    <select required class="form-select input-air-primary" id="role_id" name="role_id">
                        <option value="" disabled selected>Select Role</option>
                        @foreach ($roles as $role)
                        <option value="{{$role->id}}">{{$role->description}}</option>
                        @endforeach
                    </select>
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
