@extends('index')

@php
$landlord = $data['landlord'];
$accounts = $landlord->accounts()->get();
@endphp

@section('title')
    Landlord Details
@endsection

@section('head')
@endsection
@section('content')

    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Landlord Details</h3>
                </div>
                <div class="col-sm-6 right">
                    <!-- Bookmark Start-->
                    {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('landlord_approve') }}"><i data-feather="plus-circle"></i>Approve</a></button>
                <button class="btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('landlord_verify') }}"><i data-feather="plus-circle"></i>Verify</a></button> --}}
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
                        <h6 class="f-w-600"><a href="javascript:void(0)">{{ $landlord->name }}</a></h6>
                        <p>{{ $landlord->name }}</p>


                    </div>
                </div>
                <div class="job-description">
                    <h6>Landlord Address</h6>
                    <p class="text-start">{{ $landlord->address }}</p>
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




    <div class="row">
        <div class="col">
            <div class="card">
                <div class="job-search">
                    <div class="card-body">
                        <div class="media">
                            <div class="media-body">
                                <h6>Landlord Accounts </h6>
                                <hr>

                                @if ($accounts->count() < 1)
                                    <p>Landlord has no Accounts yet </p>
                                @else
                                    <div class="table-responsive">
                                        <div class="table-responsive">
                                            <table class="display" id="my_data_table">
                                                <thead>
                                                    <tr>
                                                        <th>Account Name</th>
                                                        <th>Account No</th>
                                                        <th>FSP</th>
                                                        <th>Options</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($accounts as $account)                                                       
                                                        <tr>
                                                            <td class="">{{ $account->acc_name }}</td>
                                                            <td class="">{{ $account->acc_no }}</td>
                                                            <td class="">{{ $account->fsp_name }}</td>
                                                            <td class="">
                                                                 <a href="{{ route('account_view', $account->slug)}}"><i data-feather="eye" class="icon-eye"></i></a>
                                                                 <a href="{{ route('account_edit', $account->slug) }}"><i data-feather="edit" class="icon-edit"></i></a>                                                                
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                @endif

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
                    <h5 class="modal-title">Landlord Delete</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="delete_modal" action="{{ route('landlord_delete') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="landlord_id" name="landlord_id" value="">
                </form>

                <div class="modal-body">
                    <h6 class="font-weight-semibold">Are you sure you want to delete this Landlord?</h6>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="button"
                            onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete
                            Landlord</button>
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
            $("#landlord_id").val(data);
        });
    </script>
@endsection
