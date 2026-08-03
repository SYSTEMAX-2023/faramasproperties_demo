@extends('index')
@php

// $tenants = App\Tenant::all();
$nationalities = App\Models\Nationality::all();
$id_types = App\Models\IdentityType::all();
@endphp

@section('title')
Add New Tenant
@endsection

@section('head')


@endsection
@section('content')
<div class="card">
    <div class="card-header pb-0">
        <h5>Add New Tenant</h5>
    </div>
    <form class="form theme-form" method="POST" action="{{ route('tenant_store')}}" enctype="multipart/form-data">
        {{ csrf_field() }}
        <div class="card-body">
            <h6 class="mt-3"> Tenant Type</h6>
            <hr />
            <div class="row">
              
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Tenant Type</label>
                        <select required class="form-select input-air-primary" id="tenant_type" name="tenant_type" >
                            <option value="" disabled selected>Select Type</option>
                            <option value="individual">Individual</option>
                            <option value="corporate">Corporate</option>
                        </select>
                    </div>
                </div>


            </div>
            
             <div id='type_content'>
             <div id='tenant'>
            
            <h6 class="mt-3" id="tpacs"> Tenant Particulars</h6>
            <hr />
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Fisrt Name</label>
                        <input required class="form-control input-air-primary" id="first_name" name="first_name" type="text" placeholder="First Name">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Middle Name</label>
                        <input   class="form-control input-air-primary" id="middle_name" name="middle_name" type="text" placeholder="Middle Name">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Last Name</label>
                        <input required class="form-control input-air-primary" id="last_name" name="last_name" type="text" placeholder="Last Name">
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Birth Date</label>
                        <input class="datepicker-here form-control digits" id="birthdate" name="birthdate" type="text" data-language="en">
                    </div>
                </div>


                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Nationality Name</label>
                        <select required class="form-select input-air-primary" id="nationality" name="nationality" >
                            <option value="" disabled selected>Select Nationality</option>
                            @foreach ($nationalities as $nationality)
                            <option value="{{$nationality->name}}">{{$nationality->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Identity Card Type</label>
                        <select required class="form-select input-air-primary" id="identity_type_id" name="identity_type_id" >
                            <option value="" disabled selected>Select Identity Type</option>
                            @foreach ($id_types as $it)
                            <option value="{{$it->id}}">{{$it->name}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="mb-3"><label class="form-label" for="name">Identity Card No</label>
                        <input required class="form-control input-air-primary" id="identity_no" name="identity_no" type="text" placeholder="Identity Card No">

                    </div>
                </div>

            </div>


            <h6 class="mt-3">Contact Details</h6>
            <hr />
            <div class="row">
                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Address</label>
                        <input required  class="form-control input-air-primary" id="address" name="address" type="text" placeholder="Address">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Office Telephone</label>
                        <input   class="form-control input-air-primary" id="tel_office" name="tel_office" type="phone" placeholder="Office Telephone">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Home Telephone</label>
                        <input   class="form-control input-air-primary" id="tel_home" name="tel_home" type="phone" placeholder="Home Telephone">
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Mobile No.</label>
                        <input required  class="form-control input-air-primary" id="mobile" name="mobile" type="phone" placeholder="Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Office Email</label>
                        <input   class="form-control input-air-primary" id="email_office" name="email_office" type="email" placeholder="Office Email">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Personal Email</label>
                        <input class="form-control input-air-primary" id="email_personal" name="email_personal" type="email" placeholder="Personal Email">
                    </div>
                </div>

            </div>


            <h6 class="mt-3">Occupation Details</h6>
            <hr />
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Occupation Type</label>
                        <input   class="form-control input-air-primary" id="occupation" name="occupation" type="text" placeholder="Human Resource Manager">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Employer Name</label>
                        <input   class="form-control input-air-primary" id="employer_name" name="employer_name" type="text" placeholder="ABC Company Ltd">
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Physical Address</label>
                        <input   class="form-control input-air-primary" id="physical_address" name="physical_address" type="text" placeholder="Physical Address">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Mobile No.</label>
                        <input   class="form-control input-air-primary" id="mobile_office" name="mobile_office" type="phone" placeholder="Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Service Duration(Years)</label>
                        <input   class="form-control input-air-primary" id="duration_of_service" name="duration_of_service" type="number" placeholder="1">
                    </div>
                </div>

            </div>


            <h6 class="mt-3">Referee Details</h6>
            <hr />
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Name</label>
                        <input   class="form-control input-air-primary" id="ref_1_name" name="ref_1_name" type="text" placeholder="Referee Name">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Position</label>
                        <input   class="form-control input-air-primary" id="ref_1_position" name="ref_1_position" type="text" placeholder="Referee Position">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Address</label>
                        <input   class="form-control input-air-primary" id="ref_1_address" name="ref_1_address" type="text" placeholder="Referee Address">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Mobile No.</label>
                        <input   class="form-control input-air-primary" id="ref_1_mobile" name="ref_1_mobile" type="phone" placeholder="Referee Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Email</label>
                        <input   class="form-control input-air-primary" id="ref_1_email" name="ref_1_email" type="email" placeholder="Referee Email">
                    </div>
                </div>

            </div>

{{--
            <h6 class="mt-3">Last Referee Details</h6>
            <hr />
            <div class="row">
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Name</label>
                        <input  class="form-control input-air-primary" id="ref_2_name" name="ref_2_name" type="text" placeholder="Referee Name">
                    </div>
                </div>
                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Position</label>
                        <input   class="form-control input-air-primary" id="ref_2_position" name="ref_2_position" type="text" placeholder="Referee Position">
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Address</label>
                        <input   class="form-control input-air-primary" id="ref_2_address" name="ref_2_address" type="text" placeholder="Referee Address">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Referee Mobile No.</label>
                        <input   class="form-control input-air-primary" id="ref_2_mobile" name="ref_2_mobile" type="phone" placeholder="Referee Mobile">
                    </div>
                </div>

                <div class="col-md-6 col-sm-12">
                    <div class="mb-3">
                        <label class="form-label" for="name">Email</label>
                        <input   class="form-control input-air-primary" id="ref_2_email" name="ref_2_email" type="email" placeholder="Referee Email">
                    </div>
                </div>

            </div>
            --}}
             </div>
             </div>
            
            
         
        <div id="attachments_div"> </div>
        <div class="row">
            <hr/>
            <button class="col-lg-2 btn btn-outline-success btn-sm add_attachment_item" style="float:right" type="button">Add Attachment</button>
            <hr/>
        </div>


        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Submit</button>
            <input class="btn btn-light" type="reset" data-bs-toggle="modal" data-bs-target="#cancelModal" value="Cancel">
        </div>
    </form>
</div>

@endsection

@section('scripts')

<script>
      
      
            $(document).on('click', '.add_attachment_item', function () {
                var html = '<div class="row attachment_item"  style="padding: 1.5em 0 0.5em;  transition: 2s"><div class="col-sm-5 col-xs-12"><input required  class="form-control input-air-primary" id="attachment_title[]" name="attachment_title[]" type="text" placeholder="Attachment Title" value=""></div><div class="col-sm-5 col-xs-12"><input id="attachment_file[]"  name="attachment_file[]" class="form-control" type="file" required></div><div class="col-sm-2 col-xs-12"><button class="btn btn-outline-danger btn-sm remove_element" type="button">Remove</button></div></div>';
                $('#attachments_div').append(html);
             $('input[required]').prev('label').append('<span style="color: red"> *</span>');
            $('select[required]').prev('label').append('<span style="color: red"> *</span>');
            $('textarea[required]').prev('label').append('<span style="color: red"> *</span>');
            });

            $(document).on('click', 'button.remove_element', function () {
                $(this).closest('div.attachment_item').remove();
            });
            
        $('#tenant_type').on('change', function() {
            $('#tenant').remove();
            $('#corporate').remove();
            
        if (this.value == 'individual') {  
            var html = '<div id="tenant"><h6 class="mt-3" id="tpacs"> Tenant Particulars</h6><hr /><div class="row"><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Fisrt Name</label><input required class="form-control input-air-primary" id="first_name" name="first_name" type="text" placeholder="First Name"></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Middle Name</label><input   class="form-control input-air-primary" id="middle_name" name="middle_name" type="text" placeholder="Middle Name"></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Last Name</label><input required class="form-control input-air-primary" id="last_name" name="last_name" type="text" placeholder="Last Name"></div></div><div class="col-lg-3 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Birth Date</label><input class="datepicker-here form-control digits" id="birthdate" name="birthdate" type="text" data-language="en"></div></div><div class="col-lg-3 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Nationality Name</label><select required class="form-select input-air-primary" id="nationality" name="nationality" ><option value="" disabled selected>Select Nationality</option>@foreach ($nationalities as $nationality)<option value="{{$nationality->name}}">{{$nationality->name}}</option>@endforeach</select></div></div><div class="col-lg-3 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Identity Card Type</label><select required class="form-select input-air-primary" id="identity_type_id" name="identity_type_id" ><option value="" disabled selected>Select Identity Type</option>@foreach ($id_types as $it)<option value="{{$it->id}}">{{$it->name}}</option>@endforeach</select></div></div><div class="col-lg-3 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Identity Card No</label><input required class="form-control input-air-primary" id="identity_no" name="identity_no" type="text" placeholder="Identity Card No"></div></div></div><h6 class="mt-3">Contact Details</h6><hr /><div class="row"><div class="col-sm-12"><div class="mb-3"><label class="form-label" for="name">Address</label><input required  class="form-control input-air-primary" id="address" name="address" type="text" placeholder="Address"></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Office Telephone</label><input   class="form-control input-air-primary" id="tel_office" name="tel_office" type="phone" placeholder="Office Telephone"></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Home Telephone</label><input   class="form-control input-air-primary" id="tel_home" name="tel_home" type="phone" placeholder="Home Telephone"></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Mobile No.</label><input required  class="form-control input-air-primary" id="mobile" name="mobile" type="phone" placeholder="Mobile"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Office Email</label><input   class="form-control input-air-primary" id="email_office" name="email_office" type="email" placeholder="Office Email"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Personal Email</label><input  class="form-control input-air-primary" id="email_personal" name="email_personal" type="email" placeholder="Personal Email"></div></div></div><h6 class="mt-3">Occupation Details</h6><hr /><div class="row"><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Occupation Type</label><input   class="form-control input-air-primary" id="occupation" name="occupation" type="text" placeholder="Human Resource Manager"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Employer Name</label><input   class="form-control input-air-primary" id="employer_name" name="employer_name" type="text" placeholder="ABC Company Ltd"></div></div><div class="col-sm-12"><div class="mb-3"><label class="form-label" for="name">Physical Address</label><input   class="form-control input-air-primary" id="physical_address" name="physical_address" type="text" placeholder="Physical Address"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Mobile No.</label><input   class="form-control input-air-primary" id="mobile_office" name="mobile_office" type="phone" placeholder="Mobile"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Service Duration(Years)</label><input   class="form-control input-air-primary" id="duration_of_service" name="duration_of_service" type="number" placeholder="1"></div></div></div><h6 class="mt-3">Referee Details</h6><hr /><div class="row"><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Referee Name</label><input   class="form-control input-air-primary" id="ref_1_name" name="ref_1_name" type="text" placeholder="Referee Name"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Referee Position</label><input   class="form-control input-air-primary" id="ref_1_position" name="ref_1_position" type="text" placeholder="Referee Position"></div></div><div class="col-sm-12"><div class="mb-3"><label class="form-label" for="name">Referee Address</label><input   class="form-control input-air-primary" id="ref_1_address" name="ref_1_address" type="text" placeholder="Referee Address"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Referee Mobile No.</label><input   class="form-control input-air-primary" id="ref_1_mobile" name="ref_1_mobile" type="phone" placeholder="Referee Mobile"></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Email</label><input   class="form-control input-air-primary" id="ref_1_email" name="ref_1_email" type="email" placeholder="Referee Email"></div></div></div></div>';
            $('#type_content').append(html);
        } else {
            var html = '<div id="corporate"><h6 class="mt-3" id="tpacs"> Company Particulars</h6><hr /><div class="row"><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Company Name</label><input required class="form-control input-air-primary" id="first_name" name="first_name" type="text" placeholder=""></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Nature of Business</label><input required class="form-control input-air-primary" id="employer_name" name="employer_name" type="text" placeholder=""></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="tin">TIN No</label><input required class="form-control input-air-primary" id="tin" name="tin" type="text" placeholder=""></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="vrn">VRN No</label><input class="form-control input-air-primary" id="vrn" name="vrn" type="text" placeholder=""></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Office Telephone</label><input   class="form-control input-air-primary" id="tel_office" name="tel_office" type="phone" placeholder=""></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Mobile No.</label><input required  class="form-control input-air-primary" id="mobile" name="mobile" type="phone" placeholder=""></div></div><div class="col-lg-4 col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Office Email</label><input   class="form-control input-air-primary" id="email_office" name="email_office" type="email" placeholder=""></div></div></div><h6 class="mt-3">Company Representative Details</h6><hr /><div class="row"><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Representative Full Name</label><input  class="form-control input-air-primary" id="ref_2_name" name="ref_2_name" type="text" placeholder="" required></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Address</label><input   class="form-control input-air-primary" id="ref_2_address" name="ref_2_address" type="text" placeholder="" required></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Mobile No.</label><input   class="form-control input-air-primary" id="ref_2_mobile" name="ref_2_mobile" type="phone" placeholder="" required></div></div><div class="col-md-6 col-sm-12"><div class="mb-3"><label class="form-label" for="name">Email</label><input   class="form-control input-air-primary" id="ref_2_email" name="ref_2_email" type="email" placeholder="" required></div></div></div></div>';
            $('#type_content').append(html);
        }
        $('input[required]').prev('label').append('<span style="color: red"> *</span>');
        $('select[required]').prev('label').append('<span style="color: red"> *</span>');
        $('textarea[required]').prev('label').append('<span style="color: red"> *</span>');
    });
</script>

@endsection
