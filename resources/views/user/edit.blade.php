@extends('index')

@php
$user = $data['user'];
$roles = App\Models\Role::all();
@endphp

@section('title')
Edit User
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Edit User</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('user_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="user_id" name="user_id" value="{{$user->id}}">

        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">First Name</label>
                        <input required  class="form-control input-air-primary" id="first_name" value="{{$user->first_name}}" name="first_name" type="text" placeholder="First Name" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Middle Name</label>
                        <input required  class="form-control input-air-primary" id="middle_name" name="middle_name" value="{{$user->middle_name}}" type="text" placeholder="Middle Name" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Last Name</label>
                        <input required  class="form-control input-air-primary" id="last_name" name="last_name" value="{{$user->last_name}}" type="text" placeholder="Last Name" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Email</label>
                        <input required  class="form-control input-air-primary" id="email" name="email" value="{{$user->email}}" type="email" placeholder="Email" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Mobile</label>
                        <input required  class="form-control input-air-primary" id="mobile" name="mobile" value="{{$user->mobile}}" type="phone" placeholder="Mobile" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Role Name</label>
                        <select required class="form-select input-air-primary" id="role_id" name="role_id" required>
                            <option value="" disabled selected>Select Role</option>
                            @foreach ($roles as $role)
                            <option value="{{$role->id}}">{{$role->description}}
                                @foreach ($user->roles as $r)
                                    {{$role->id == $r->id ? 'selected' : '' }}
                                @endforeach</option>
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
