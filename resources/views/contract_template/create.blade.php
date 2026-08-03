@extends('index')

@php
// $users = App\User::all();
@endphp

@section('title')
Add New Contract Template
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
      <h5>Add New Contract Template</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('contract_template_store')}}" enctemplate="multipart/form-data">
        {{ csrf_field() }}
      <div class="card-body">
        <div class="row">
          <div class="col">
            <div class="mb-3">
              <label class="form-label" for="name">Contract Template Name</label>
              <input required  class="form-control input-air-primary" id="name"  name="name" template="text" placeholder="Contract Template Name">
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
        <button class="btn btn-primary" template="submit">Submit</button>
        <input class="btn btn-light" template="reset" value="Cancel">
      </div>
    </form>
  </div>

@endsection

@section('scripts')


@endsection
