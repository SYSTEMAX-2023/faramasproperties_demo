@extends('index')

@php
$maintenance= $data['maintenance'];
$property= App\Models\Property::find($maintenance->property_id);
$structure= App\Models\Structure::find($maintenance->structure_id);
$floor= App\Models\Floor::find($maintenance->floor_id);
@endphp

@section('title')
Maintenance List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Maintenance Details</h3>
            </div>
            <div class="col-sm-6 right">
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('maintenance_list') }}"><i data-feather="plus-circle"></i>Maintenance Records List</a></button>

            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="job-search">
        <div class="card-body">
            <div class="media"><img class="img-40 img-fluid m-r-20" src="{{ url('assets/images/job-search/4.jpg') }}" alt="">
                <div class="media-body">
                    <h6 class="f-w-600"><a href="javascript:void(0)">{{$property->name}}</a></h6>
                    <p>{{ $property->property_category->name}}</p>

                    @if (empty($maintenance->verified_by))
                    @can('MAINTENACE_VERIFY')
                    <button onclick="event.preventDefault();
                            document.getElementById('frm-maintenance-verify').submit();" class=" btn btn-outline-success btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('maintenance_verify') }}"><i data-feather="check"></i>Verify</a></button>
                    @endcan

                    @elseif(empty($maintenance->approved_by))
                    @can('MAINTENACE_APPROVE')
                    <button onclick="event.preventDefault();
                document.getElementById('frm-maintenance-approve').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="{{ route('maintenance_approve') }}"><i data-feather="check-circle"></i>Approve</a></button>
                    @endcan
                    @elseif($maintenance->status ==1 && $maintenance->completion_status !=1)
                    @can('MAINTENACE_FEEDBACK_CREATE')
                    <button onclick="event.preventDefault();
                document.getElementById('frm-maintenance-feedback').submit();" class=" btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right; margin-left: 1em" type="button"><a href="#"><i data-feather="check-circle"></i>Add Completion Feedback</a></button>
                    @endcan
                    @endif


                    <form id="frm-maintenance-pdf" action="{{ route('maintenance_pdf') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="maintenance_id" name="maintenance_id" value="{{$maintenance->id }}">
                    </form>
                    <form id="frm-maintenance-verify" action="{{ route('maintenance_verify') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="maintenance_id" name="maintenance_id" value="{{$maintenance->id }}">
                    </form>
                    <form id="frm-maintenance-approve" action="{{ route('maintenance_approve') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="maintenance_id" name="maintenance_id" value="{{$maintenance->id }}">
                    </form>
                    <form id="frm-maintenance-feedback" action="{{ route('maintenance_feedback', $maintenance->slug ) }}" method="GET" style="display: none;">
                        {{ csrf_field() }}
                        <input type="hidden" id="maintenance_id" name="maintenance_id" value="{{$maintenance->id }}">
                    </form>

                </div>
            </div>
            <div class="job-description">
                <h6>Maintenance Description</h6>
                <p class="text-start">{{ $maintenance->description }}</p>
            </div>
        </div>
    </div>
</div>


<div class="row">

    <div class="col">
        <div class="card">
            <div class="job-search">
                <div class="card-body">
                    <div class="media"><img class="img-40 img-fluid m-r-20" src="../assets/images/job-search/2.jpg" alt="">
                        <div class="media-body">

                            <h6>Maintenance Details </h6>
                            <hr>
                            <ul>
                                <li>Maintenance Name : <strong>{{ $maintenance->name }}</strong> </li>
                                <li>Maintenance Structure : <strong>{{$structure->name}}</strong> </li>
                                <li>Maintenance Floor : <strong>{{$floor->name}}</strong> </li>
                                <li>Maintenance Property : <strong>{{$property->name}}</strong> </li>
                                <li>Completion Status : <strong>{{ $maintenance->completion_status==1 ? 'Completed' : 'Not Completed'}}</strong> </li>
                                <li>Completion Remarks : <strong>{{ $maintenance->completion_remarks }}</strong> </li>
                                <li>Request Date : <strong>{{ Carbon\Carbon::parse($maintenance->created_at)->format('Y-m-d')}}</strong> </li>
                                <li>Verification Date:@if(empty($maintenance->approved_at))
                                    <button type="button" class="btn btn-danger btn-xs">Not Verified</button>
                                    @else
                                    <strong>{{ Carbon\Carbon::parse($maintenance->approved_at)->format('Y-m-d') }}</strong>
                                    @endif </li>
                                <li>Approval Date: @if(empty($maintenance->approved_at))
                                    <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                                    @else
                                    <strong>{{ Carbon\Carbon::parse($maintenance->approved_at)->format('Y-m-d') }}</strong>
                                    @endif
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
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
                <h5 class="modal-title">Maintenance Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('maintenance_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="maintenance_id" name="maintenance_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Maintenance?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Maintenance</button>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#maintenance_id").val(data);
        });

    </script>

    @endsection
