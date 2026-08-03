@extends('index')

@php
$expense_type = $data['expense_type'];
@endphp

@section('title')
Add New Expense Type
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Expense Type</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('expense_type_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="expense_type_id" name="expense_type_id" value="{{$expense_type->id}}">
        <div class="card-body">
            <div class="row">
                <div class="col">
                    <div class="mb-3">
                        <label class="form-label" for="name">Expense Type Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="Expense Type Name" value="{{ $expense_type->name }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description" rows="3"> {{ $expense_type->description }}</textarea>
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
