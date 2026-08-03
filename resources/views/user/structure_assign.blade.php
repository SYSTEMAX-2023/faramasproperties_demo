@extends('index')

@php
    $user = $data['user'];
    $structures = App\Models\Structure::all();
    $user_structures = $user->structures()->pluck('id')->toArray();
@endphp

@section('title')
Assign Stuctures to Users
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Assign Stuctures to Users</h5>
    </div>


    <form class="form theme-form" method="POST" action="{{ route('structure_assign_sync')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="user_id" name="user_id" value="{{$user->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">User Name : {{ $user->fullname }}</label>
                    </div>
                </div>
            </div>
            <div class="form-group">

				<div class="form-check">
					@foreach($structures as $structure)
					<div class="form-check-label">
						<input type="checkbox" class="form-check-input"
						id="structure[{{$structure->id}}]"
						name="structure[{{$structure->id}}]"  @if(in_array($structure->id, $user_structures)) checked @endif>
						{{ $structure->name }}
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
