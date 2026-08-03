@extends('index')

@php
    $account = $data['account'];
    $landlord = $account->landlord;
@endphp

@section('title')
    Account Details
@endsection

@section('head')
@endsection
@section('content')
    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Account Details</h3>
                </div>
                <div class="col-sm-6 right">
                    <!-- Bookmark Start-->
                    {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('account_approve') }}"><i data-feather="plus-circle"></i>Approve</a></button>
                <button class="btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('account_verify') }}"><i data-feather="plus-circle"></i>Verify</a></button> --}}
                    <!-- Bookmark Ends-->
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}"
                        alt="">
                    <div class="media-body">
                        <h6 class="f-w-600"><a href="javascript:void(0)">{{ $account->name }}</a></h6>
                        <p>{{ $account->name }}</p>


                    </div>
                </div>
                <div class="job-description">
                    <h6>Account Address</h6>
                    <p class="text-start">{{ $account->address }}</p>
                </div>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media">
                    <div class="media-body">

                        <h6>Account Details </h6>
                        <hr>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Account Name : <strong>{{ $account->acc_name }}</strong> </li>
                                    <li>Account Number : <strong>{{ $account->acc_no }}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Account FSP : <strong>{{ $account->fsp_name }}</strong> </li>
                                    <li>Swift Code : <strong>{{ $account->swift_code }}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Landlord Name : <strong>{{ $account->landlord->name }}</strong> </li>
                                    <li>Landlord Address : <strong>{{ $account->landlord->address }}</strong> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media">
                    <div class="media-body">

                        <h6>Landlord Details </h6>
                        <hr>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Landlord Name : <strong>{{ $landlord->name }}</strong> </li>
                                    <li>Landlord Adress : <strong>{{ $landlord->address }}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Landlord Mobile : <strong>{{ $landlord->mobile }}</strong> </li>
                                    <li>Landlord Email : <strong>{{ $landlord->email }}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Landlord TIN : <strong>{{ $landlord->tin }}</strong> </li>
                                    <li>Landlord VRN : <strong>{{ $landlord->vrn }}</strong> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Vertically centered modal-->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Account Delete</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="delete_modal" action="{{ route('account_delete') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="account_id" name="account_id" value="">
                </form>

                <div class="modal-body">
                    <h6 class="font-weight-semibold">Are you sure you want to delete this Account?</h6>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="button"
                            onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete
                            Account</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#account_id").val(data);
        });
    </script>
@endsection
