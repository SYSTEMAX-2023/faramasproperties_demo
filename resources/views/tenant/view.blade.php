@extends('index')

@php
$tenant = $data['tenant'];
$contracts = $tenant->contracts;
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
                    <h3>Tenant Details</h3>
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
                <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}"
                        alt="">
                    <div class="media-body">
                        <h6 class="f-w-600"><a href="javascript:void(0)">{{ $tenant->name }}</a></h6>
                        <p>{{ $tenant->name }}</p>


                    </div>
                </div>
                <div class="job-description">
                    <h6>Tenant Description</h6>
                    <p class="text-start">{{ $tenant->description }}</p>
                </div>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="job-search">
            <div class="card-body">
                <div class="media">
                    <div class="media-body">

                        <h6>Tenant Details </h6>
                        <hr>
                        <div class="row">
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Tenant Name : <strong>{{ $tenant->name }}</strong> </li>
                                    <li>Tenant Usergroup : <strong> TENANT</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Tenant Email :
                                        <strong>{{ $tenant->email_personal ?: $tenant->email_office }}</strong>
                                    </li>
                                    <li>Tenant Mobile : <strong>{{ $tenant->mobile }}</strong> </li>
                                </ul>
                            </div>
                            <div class="col-lg-4 col-sm-6 col-xs-12">
                                <ul>
                                    <li>Registration Date : <strong>{{ $tenant->created_at }}</strong> </li>
                                    <li>Application Date : <strong>{{ $tenant->created_at }}</strong> </li>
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
                                <h6>Tenant Contracts </h6>
                                <hr>

                                @if ($contracts->count() < 1)
                                    <p>Tenant has no Contracts yet </p>
                                @else
                                    <div class="table-responsive">
                                        <div class="table-responsive">
                                            <table class="display" id="my_data_table">
                                                <thead>
                                                    <tr>
                                                        <th>Contract Name</th>
                                                        <th>Property</th>
                                                        <th>Start</th>
                                                        <th>Due Date</th>
                                                        <th>Aging</th>
                                                        <th>Status</th>
                                                        <th>Options</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($contracts as $contract)
                                                        @if (!isset($contract->property))
                                                            Deleted : {{ $contract->property_id }}
                                                            @continue
                                                        @endif
                                                        <tr>
                                                            <td class="">{{ $contract->name }}</td>
                                                            @php
                                                                $ids = explode(',', $contract->property_id); 
                                                                $properties = App\Models\Property::whereIn('id', $ids)->get();
                                                            @endphp
                                                            
                                                            <td>
                                                                @foreach($properties as $property)
                                                                    {{ $property->structure->name ?? '' }} - {{ $property->name ?? '' }}<br>
                                                                @endforeach
                                                            </td>

                                                           
                                                            <td class="">
                                                                {{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d') }}
                                                            </td>
                                                            <td class="">
                                                                {{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d') }}
                                                            </td>
                                                            <td class="">
                                                                @if($contract->status === 1 && $contract->handle_over_status === 1)
                                                                    @if (Carbon\Carbon::now()->diffInDays($contract->end_date) > 31)
                                                                        <button type="button"
                                                                                class="btn btn-success btn-xs">Current</button>
                                                                    @elseif(Carbon\Carbon::parse($contract->end_date) < Carbon\Carbon::now())
                                                                        <button type="button"
                                                                                class="btn btn-danger btn-xs">Over Due</button>
                                                                    @else
                                                                        <button type="button"
                                                                                class="btn btn-primary btn-xs">Almost Due</button>
                                                                    @endif
                                                                @elseif($contract->status === 1 && $contract->handle_over_status !== 1)
                                                                    @if (Carbon\Carbon::now()->diffInDays($contract->end_date) > 31)
                                                                        <button type="button"
                                                                                class="btn btn-success btn-xs">Current</button>
                                                                    @elseif(Carbon\Carbon::parse($contract->end_date) < Carbon\Carbon::now())
                                                                        <button type="button"
                                                                                class="btn btn-danger btn-xs">Over Due</button>
                                                                    @else
                                                                        <button type="button"
                                                                                class="btn btn-primary btn-xs">Almost Due</button>
                                                                    @endif
                                                                @else
                                                                    @if($contract->status !== 1 && empty($contract->verified_by))
                                                                        <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                                                                    @else
                                                                        <button type="button" class="btn btn-danger btn-xs">Moved Out</button>
                                                                    @endif
                                                                @endif

                                                            </td>
                                                            <td class="">
                                                                @if (empty($contract->verified_by))
                                                                    <button type="button"
                                                                        class="btn btn-danger btn-xs">Unauthorized</button>
                                                                @elseif($contract->status != 1)
                                                                    <button type="button"
                                                                        class="btn btn-secondary btn-xs">Unapproved</button>
                                                                @else
                                                                    <button type="button"
                                                                        class="btn btn-primary btn-xs">Approved</button>
                                                                @endif
                                                            </td>
                                                            <td class="">
                                                                @can('CONTRACT_CREATE')
                                                                    <a href="{{ route('contract_view', $contract->slug) }}"
                                                                        data-container="body" data-bs-toggle="tooltip"
                                                                        data-bs-placement="top" title="Popover title"><i
                                                                            data-feather="eye" class="icon-edit"></i></a>
                                                                @endcan
                                                          
                                                                @can('STATEMENT_VIEW')
                                                                    <a href="{{ route('tenant_statement', $contract->slug)}}"><i data-feather="file" class="icon-file"></i></a>
                                                                @endcan

                                                                @can('CONTRACT_EDIT')
                                                                    <a href="{{ route('contract_edit', $contract->slug) }}"><i
                                                                            data-feather="edit" class="icon-edit"></i></a>
                                                                @endcan
                                                                @can('CONTRACT_DELETE')
                                                                    <a href="#" class="delete_icon" data-bs-toggle="modal"
                                                                        data-bs-target="#deleteModal"
                                                                        data-id="{{ $contract->id }}"> <i data-feather="delete"
                                                                            class="icon-delete"></i></a>
                                                                @endcan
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
                    <h5 class="modal-title">Tenant Delete</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="delete_modal" action="{{ route('tenant_delete') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="tenant_id" name="tenant_id" value="">
                </form>

                <div class="modal-body">
                    <h6 class="font-weight-semibold">Are you sure you want to delete this Tenant?</h6>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="button"
                            onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete
                            Tenant</button>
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
