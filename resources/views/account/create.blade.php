@extends('index')

@php    
    $landlords = App\Models\Landlord::all();  
@endphp


@section('title')
    Add New Account
@endsection

@section('head')
@endsection
@section('content')
    <div class="card">
        <div class="card-header pb-0">
            <h5>Add New Account</h5>
        </div>
        <form class="form theme-form" method="POST" action="{{ route('account_store') }}" enctype="multipart/form-data">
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
                

                <h6 class="mt-3" id="tpacs"> Account Details</h6>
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
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Account Name</label><input required
                                class="form-control input-air-primary" name="acc_name" id="acc_name" type="text"
                                placeholder="Account Name"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Account No</label><input required
                                class="form-control input-air-primary" name="acc_no" id="acc_no" type="text"
                                placeholder="Account No"></div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Currency</label>
                            <select required class="form-select input-air-primary" id="currency"
                                name="currency" required>
                                <option value="TZS">TZS</option>
                                <option value="USD">USD</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Bank/FSP Name</label><input required
                                class="form-control input-air-primary" name="fsp_name" id="fsp_name" type="text"
                                placeholder="FSP Name"></div>
                    </div>
                    <div class="col-md-4 col-sm-12">
                        <div class="mb-3"><label class="form-label" for="name">Swift Code</label><input required
                                class="form-control input-air-primary" name="swift_code" id="swift_code" type="text"
                                placeholder="Swift Code"></div>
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
