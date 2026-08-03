@extends('index')

@php
$landlord = $data['landlord'];
@endphp

@section('title')
Edit Landlord
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Edit Landlord</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('landlord_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="landlord_id" value="{{$landlord->id}}" name="landlord_id">
        <div class="card-body">

            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Landlord Name</label><input required
                            class="form-control input-air-primary" name="name" id="name" value="{{$landlord->name}}" type="text"
                            placeholder="Landlord Name"></div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Landlord Address</label><input required
                            class="form-control input-air-primary" name="address" id="address" value="{{$landlord->address}}" type="text"
                            placeholder="Landlord Address"></div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Landlord Email</label><input required
                            class="form-control input-air-primary" name="email" id="email" value="{{$landlord->email}}" type="text"
                            placeholder="Landlord Email"></div>
                </div>
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Landlord Mobile</label><input required
                            class="form-control input-air-primary" name="mobile" id="mobile" value="{{$landlord->mobile}}" type="text"
                            placeholder="Landlord Mobile"></div>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Landlord TIN No</label><input required
                            class="form-control input-air-primary" name="tin" id="tin" value="{{$landlord->tin}}" type="text"
                            placeholder="Landlord TIN"></div>
                </div>
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Landlord VRN</label>
                        <input class="form-control input-air-primary" name="vrn" id="vrn" value="{{$landlord->vrn}}" type="text"
                            placeholder="Landlord VRN">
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
