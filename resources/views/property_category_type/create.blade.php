@extends('index')

@php
$pcs = App\Models\PropertyCategory::all();
@endphp

@section('title')
Add New Property Type Category
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
      <h5>Add New Property Type Category</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('property_category_type_store')}}" enctype="multipart/form-data">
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
                <div class="mb-3"><label class="form-label" for="name">Property Category</label>
                    <select required class="form-select input-air-primary" id="property_category_id"
                        name="property_category_id">

                        <option value="" disabled selected>Select Property Category</option>
                        @foreach ($pcs as $pc)
                        <option value="{{$pc->id}}">{{$pc->name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Property Type Category Name</label>
              <input required  class="form-control input-air-primary" id="name"  name="name" type="text" placeholder="Property Type Category Name">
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
