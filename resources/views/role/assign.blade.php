@extends('index')

@php
$role = $data['role'];
$permissions = Spatie\Permission\Models\Permission::orderBy('name', 'asc')->get();
$role_permissions = Spatie\Permission\Models\Role::find($data['role']->id)->permissions()->pluck('id')->toArray();
@endphp

@section('title')
Assign Permissions to Roles
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Assign Permissions to Roles</h5>
    </div>


    <form class="form theme-form" method="POST" action="{{ route('assign_sync')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="role_id" name="role_id" value="{{$role->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Role Name : {{ $role->name }}</label>
                    </div>
                </div>
            </div>
            <div class="form-group">

				<div class="form-check">
					@foreach($permissions as $permission)
					<div class="form-check-label">
						<input type="checkbox" class="form-check-input"
						id="permission[{{$permission->id}}]"
						name="permission[{{$permission->id}}]"  @if(in_array($permission->id, $role_permissions)) checked @endif>
						{{ $permission->description }}
					</div>

					@endforeach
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
