@extends('index')

@php
@endphp

@section('title')
Add New Invoice
@endsection

@section('head')

@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Invoice</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('invoice_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Name</label>
                        <input required  class="form-control input-air-primary" id="name" name="name" type="text" placeholder="">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Invoice Cost</label>
                        <input required  class="form-control input-air-primary" id="cost" name="cost" type="number" value=""
                        placeholder="" min="0">
                    </div>
                </div>
        </div>

            <div class="row">
                <div class="col">
                    <div>
                        <label class="form-label" for="description">Description</label>
                        <textarea class="form-control input-air-primary" name="description" id="description"
                            rows="3"></textarea>
                    </div>
                </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Submit</button>
            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
        </div>
    </div>
    </form>
</div>

@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

@endsection
