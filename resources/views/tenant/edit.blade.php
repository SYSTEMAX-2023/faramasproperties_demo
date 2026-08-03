@extends('index')
@php
$tenant = $data['tenant'];
$nationalities = App\Models\Nationality::all();
 $attachments = App\Models\Attachment::where('source_id', $tenant->id)->where('source_type','TENANT')->get();
@endphp

@section('title')
Edit Tenant
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Edit Tenant</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('tenant_update')}}" enctype="multipart/form-data">
        {{ csrf_field() }}

        <input type="hidden" id="tenant_id" name="tenant_id" value="{{$tenant->id}}">
        <input type="hidden" id="tenant_type" name="tenant_type" value="{{$tenant->tenant_type}}">
        @if($tenant->tenant_type == 'individual')

        <div class="card-body">
            <h6 class="mt-3"> Tenant Particulars</h6>
            <hr />
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Fisrt Name</label>
                        <input  class="form-control input-air-primary" id="first_name" value="{{ $tenant->first_name }}" name="first_name" type="text" placeholder="First Name">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Middle Name</label>
                        <input class="form-control input-air-primary" id="middle_name" value="{{ $tenant->middle_name }}" name="middle_name" type="text" placeholder="Middle Name">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Last Name</label>
                        <input class="form-control input-air-primary" id="last_name" value="{{ $tenant->last_name }}" name="last_name" type="text" placeholder="Last Name">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Birth Date</label>
                        <input class="datepicker-here form-control digits" id="birthdate" value="{{ $tenant->birthdate }}" name="birthdate" type="text" data-language="en">
                    </div>
                </div>


                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Nationality Name</label>
                        <select class="form-select input-air-primary" id="nationality" name="nationality">
                            <option value="" disabled selected>Select Nationality</option>
                            @foreach ($nationalities as $nationality)
                            <option value="{{$nationality->name}}" {{$tenant->nationality ==  $nationality->name? 'selected' : '' }}>{{$nationality->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>


            <h6 class="mt-3">Contact Details</h6>
            <hr />
            <div class="row">
                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Address</label>
                        <input class="form-control input-air-primary" id="address" value="{{ $tenant->address }}" name="address" type="text" placeholder="Address">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Office Telephone</label>
                        <input class="form-control input-air-primary" id="tel_office" value="{{ $tenant->tel_office }}" name="tel_office" type="phone" placeholder="Office Telephone">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Home Telephone</label>
                        <input  class="form-control input-air-primary" id="tel_home" value="{{ $tenant->tel_home }}" name="tel_home" type="phone" placeholder="Home Telephone">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Mobile No.</label>
                        <input class="form-control input-air-primary" id="mobile" value="{{ $tenant->mobile }}" name="mobile" type="phone" placeholder="Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Office Email</label>
                        <input class="form-control input-air-primary" id="email_office" value="{{ $tenant->email_office }}" name="email_office" type="email" placeholder="Office Email">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Personal Email</label>
                        <input class="form-control input-air-primary" id="email_personal" value="{{ $tenant->email_personal }}" name="email_personal" type="email" placeholder="Personal Email">
                    </div>
                </div>

            </div>


            <h6 class="mt-3">Occupation Details</h6>
            <hr />
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Occupation Type</label>
                        <input class="form-control input-air-primary" id="occupation" value="{{ $tenant->occupation }}" name="occupation" type="text" placeholder="Human Resource Manager">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Employer Name</label>
                        <input class="form-control input-air-primary" id="employer_name" value="{{ $tenant->employer_name }}" name="employer_name" type="text" placeholder="ABC Company Ltd">
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Physical Address</label>
                        <input class="form-control input-air-primary" id="physical_address" value="{{ $tenant->physical_address }}" name="physical_address" type="text" placeholder="Physical Address">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Mobile No.</label>
                        <input class="form-control input-air-primary" id="mobile_office" value="{{ $tenant->mobile_office }}" name="mobile_office" type="phone" placeholder="Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Service Duration(Years)</label>
                        <input class="form-control input-air-primary" id="duration_of_service" value="{{ $tenant->duration_of_service }}" name="duration_of_service" type="number" placeholder="1">
                    </div>
                </div>

            </div>


            <h6 class="mt-3">Referee Details</h6>
            <hr />
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Name</label>
                        <input class="form-control input-air-primary" id="ref_1_name" value="{{ $tenant->ref_1_name }}" name="ref_1_name" type="text" placeholder="Referee Name">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Position</label>
                        <input class="form-control input-air-primary" id="ref_1_position" value="{{ $tenant->ref_1_position }}" name="ref_1_position" type="text" placeholder="Referee Position">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Address</label>
                        <input class="form-control input-air-primary" id="ref_1_address" value="{{ $tenant->ref_1_address }}" name="ref_1_address" type="text" placeholder="Referee Address">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Mobile No.</label>
                        <input class="form-control input-air-primary" id="ref_1_mobile" value="{{ $tenant->ref_1_mobile }}" name="ref_1_mobile" type="phone" placeholder="Referee Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Email</label>
                        <input class="form-control input-air-primary" id="ref_1_email" value="{{ $tenant->ref_1_email }}" name="ref_1_email" type="email" placeholder="Referee Email">
                    </div>
                </div>

            </div>


        </div>
            @else

        <div class="card-body">
                <div id="corporate">
                    <h6 class="mt-3" id="tpacs"> Company Particulars</h6>
                    <hr />
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Company Name</label>
                                <input class="form-control input-air-primary" id="first_name" name="first_name" value="{{ $tenant->first_name }}" type="text" placeholder="">
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Nature of Business</label>
                                <input class="form-control input-air-primary" id="employer_name" name="employer_name" value="{{ $tenant->employer_name }}" type="text" placeholder="">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Office Telephone</label>
                                <input   class="form-control input-air-primary" id="tel_office" name="tel_office" value="{{ $tenant->tel_office }}" type="phone" placeholder="">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Mobile No.</label>
                                <input class="form-control input-air-primary" id="mobile" name="mobile" value="{{ $tenant->mobile }}" type="phone" placeholder="">
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Office Email</label>
                                <input   class="form-control input-air-primary" id="email_office" name="email_office" value="{{ $tenant->email_office }}" type="email" placeholder="">
                            </div>
                        </div>
                    </div>
                    <h6 class="mt-3">Company Representative Details</h6>
                    <hr />
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Representative Full Name</label>
                                <input  class="form-control input-air-primary" id="ref_2_name" name="ref_2_name" value="{{ $tenant->ref_2_name }}" type="text" placeholder="" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Address</label>
                                <input   class="form-control input-air-primary" id="ref_2_address" name="ref_2_address" value="{{ $tenant->ref_2_address }}" type="text" placeholder="" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Mobile No.</label>
                                <input   class="form-control input-air-primary" id="ref_2_mobile" name="ref_2_mobile" value="{{ $tenant->ref_2_mobile }}" type="phone" placeholder="" required>
                            </div>
                        </div>
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label" for="name">Email</label>
                                <input   class="form-control input-air-primary" id="ref_2_email" name="ref_2_email" value="{{ $tenant->ref_2_email }}" type="email" placeholder="" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @endif


        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Save</button>
            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
        </div>
    </form>
</div>



        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media">
                        <div class="media-body">

                            <h6>Tenant Attachments ({{$attachments->count()}}) </h6>
                            <hr>
                            
                            @if($attachments->count()>0)

                            <div class="table-responsive">
                                <table class="display" id="my_data_table">
                                    <thead>
                                        <tr>
                                            <th>Attachment ID</th>
                                            <th>Date</th>
                                            <th>Attachment Title</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                            @foreach ($attachments as $att)
                                            <tr>
                                                <td class="">{{$att->id}}</td>
                                                <td class="">{{ Carbon\Carbon::parse($att->created_at)->format('Y-m-d')}}</td>
                                                <td class="">{{$att->title}}</td>
                                                <td class="">
                                                    <button class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="margin-left: 1em">
                                                        <a href="{{ url($att->file_location) }}"><i data-feather="download"></i>Download</a>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            @else
                                <p>No Tenant Attachments</p>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>



@endsection

@section('scripts')


@endsection
