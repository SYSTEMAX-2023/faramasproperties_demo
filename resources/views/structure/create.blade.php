@extends('index')

@php
    $types = App\Models\StructureType::all();
    $landlords = App\Models\Landlord::all();  
@endphp


@section('title')
    Add New Structure
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Structure</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('structure_store') }}" enctype="multipart/form-data">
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
                
                <h6 class="mt-3" id="tpacs">Structure Details</h6>
                <hr />

                <div class="row">
                    <div class="col">
                        <div class="mb-3"><label class="form-label" for="name">Structure Type</label>
                            <select required class="form-select input-air-primary" id="structure_type_id"
                                name="structure_type_id">

                                <option value="" disabled selected>Select Structure Type</option>
                                @foreach ($types as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label class="form-label" for="name">Structure Name</label>
                            <input required class="form-control input-air-primary" id="name" name="name"
                                type="text" placeholder="Structure Name">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label class="form-label" for="name">Structure Location</label>
                            <input required class="form-control input-air-primary" id="location" name="location"
                                type="text" placeholder="Structure Location">
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col">
                        <div class="mb-3">
                            <label class="form-label" for="name">Unit Price per SQM ($)</label>
                            <input  class="form-control input-air-primary" id="price_per_sqm" name="price_per_sqm"
                                type="number" placeholder="Unit Price per SQM">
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

            <h6 class="mt-3" id="tpacs"> Landlord Details</h6>
            <hr />

            <div class="row">
                <div class="col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Landlord Name</label>
                        <select required class="form-select input-air-primary" id="landlord_id" name="landlord_id">
                            <option value="" disabled selected>Select Landlord</option>
                            @foreach ($landlords as $ct)
                            <option value="{{$ct->id}}">{{$ct->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            
            <h6 class="mt-3" id="od"> Other Details</h6>
            <hr />
            <div class="row">
                <div class="col">
                    <div class="mb-3"><label class="form-label" for="name">Other Details</label>
                    <input class="form-control input-air-primary" name="other_details" id="other_details" type="text"
                            placeholder="Other Details"></div>
                </div>
            </div>
          </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary" type="submit">Submit</button>
                <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal"
                    value="Cancel">
            </div>
        </form>
    </div>

@endsection

@section('scripts')
@endsection
