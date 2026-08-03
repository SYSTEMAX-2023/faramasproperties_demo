@extends('index')

@php
    $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
    $structures = App\Models\Structure::whereIn('id',$user_structures)->get();
    $structuresss = App\Models\Structure::all();
@endphp

@section('title')
Add New Floor
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
      <h5>Add New Floor</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('floor_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
      <div class="card-body">
          
            
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
          
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Floor Name</label>
              <input required  class="form-control input-air-primary" id="name"  name="name" type="text" placeholder="Floor Name">
            </div>
          </div>
        </div>

        <div class="row">
            <div class="col">
                <div class="mb-3"><label class="form-label" for="name">Structure Name</label>
                    <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                        <option value="" disabled selected>Select Structure</option>
                        @foreach ($structures as $ct)
                        <option value="{{$ct->id}}">{{$ct->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
          <div class="col">
            <div>
              <label class="form-label" for="description">Description</label>
              <textarea class="form-control input-air-primary" name="description" id="description" rows="3"></textarea>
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
