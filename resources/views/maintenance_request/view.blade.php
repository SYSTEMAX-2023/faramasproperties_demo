@extends('index')

@php
@endphp

@section('title')
    Tenant Details
@endsection

@section('head')
@endsection
@section('content')

    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>Maintenance Request Details</h3>
                </div>
                <div class="col-sm-6 right">
                    <!-- Bookmark Start-->
                    {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('tenant_approve') }}"><i data-feather="plus-circle"></i>Approve</a></button>
                <button class="btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('tenant_verify') }}"><i data-feather="plus-circle"></i>Verify</a></button> --}}
                    <!-- Bookmark Ends-->
                </div>
            </div>
        </div>
    </div>

  
    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media">
                    <div class="media-body">

                        <h6 class="f-w-600"><a href="javascript:void(0)"></a>Tenant Name: {{$maintenance->first_name}}  {{$maintenance->middle_name}}  {{$maintenance->last_name}}</h6>
                        <hr>
                         <div class="row">
                            <div class="col-lg-6 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Tenant Email :<strong>{{ $maintenance->email_personal ?: $maintenance->email_office }}</strong> </li>
                                    <li>Reporter Name : <strong>{{ $maintenance->reporter_name }}</strong> </li>
                                    <li>Priority : <strong>{{ $maintenance->priority}}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-6 col-sm-6 col-xs-12">
                                <ul>
                                   
                                    <li>Tenant Mobile : <strong>{{ $maintenance->mobile }}</strong> </li>
                                     <li>Reporter Phone : <strong>{{ $maintenance->phone }}</strong> </li>
                                      <li>Property : <strong>{{ $maintenance->name }}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-12 col-sm-12 col-xs-12">
                                <ul>
                                 <li>Description : <strong>{{ $maintenance->description}}</strong> </li>
                                 </ul>
                            </div>
                            
                        </div>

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
            $("#tenant_id").val(data);
        });
    </script>
@endsection
