@extends('index')

@php
// $conts= DB::table('contracts')->where('rental_type',1)->whereRaw('(verified_by is NULL or approved_by is NULL)')->get();
// $contracts = App\Models\Contract::hydrate($conts->toArray());


$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

 $conts = DB::table('contracts')
                        ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                        ->where('contracts.rental_type',1)
                        ->where('contracts.approved_by',NULL)
                        ->whereIn('properties.structure_id',$user_structures)
                        ->select(\DB::raw("contracts.*"))->get();




                        
        $contracts = App\Models\Contract::hydrate($conts->toArray());
      //  $contracts = $conts->toArray();
  //dd($contracts);                      
$tenants = App\Models\Tenant::all();

if(isset($data['contracts'])){
//    $contracts = $data['contracts']->normal()->get();
   $contracts = $data['contracts'];
}
@endphp

@section('title')
Contract List
@endsection

@section('head')
@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12 card">
                <div class="card-header pb-0">
                    <h5>Contract  Search</h5>
                </div>
                <hr>
                <div class="card-body">
                    <form class="form theme-form" method="POST" action="{{ route('contract_search')}}" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <input type="hidden" id="page_id" name="page_id" value="NORMAL">
                        <div class="row">
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">Start Date</label>
                                    <input class="datepicker-here form-control digits" id="start_date" name="start_date" type="text" placeholder="" value='{{ Carbon\Carbon::now()->subMonths(1)->format('Y-m-d')}}' data-language="en">
                                </div>
                            </div>
                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">End Date</label>
                                    <input class="datepicker-here form-control digits" id="end_date" name="end_date" type="text" placeholder="" value='{{ Carbon\Carbon::now()->addDays(10)->format('Y-m-d')}}' data-language="en">
                                </div>
                            </div>

                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">Status</label>
                                    <select required class="js-example-basic-single form-select input-air-primary" id="status" name="status" required>
                                        <option value="10" selected>All</option>
                                        <option value="1">Active</option>
                                        <option value="0">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col">
                                <div class="mb-3"><label class="form-label" for="name">Tenant</label>
                                    <select required class="js-example-basic-single form-select input-air-primary" id="tenant_id" name="tenant_id" required>
                                        <option value="0" selected>All Tenants</option>
                                        @foreach ($tenants as $ct)
                                        <option value="{{$ct->id}}">{{$ct->full_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col">
                                <div>
                                    <button class="btn btn-primary" type="submit">Submit</button></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-sm-6">
                <h3>Contract List</h3>
            </div>
            <div class="col-sm-6 right">
                @can('CONTRACT_CREATE')

                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                    <a href="{{ route('contract_create') }}"><i data-feather="plus-circle"></i>New Contract</a>
                </button>
                <!-- Bookmark Ends-->
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <div class="table-responsive">
            <div class="table-responsive">
                <table class="display" id="my_data_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Tenant</th>
                            <th>Property</th>
                            <th>Property Type</th>
                            <th>Lease Type</th>
                            <th>Start</th>
                            <th>Due Date</th>
                            <th>Payments</th>
                            <th>Aging</th>
                            <th>Status</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody><?php //print_r($contracts); ?>
                        @foreach($contracts as $contract)
                        <tr>
                            <td class="">{{@$contract->id}}</td>
                            <td class="">{{@$contract->name}}</td>
                            <td class=""><a href="{{ route('tenant_view', @$contract->tenant->slug)}}"><b> {{@$contract->tenant->fullName}} </b> </a></td>
                            @php
                                $ids = explode(',', $contract->property_id); // e.g. "6,24" → [6, 24]
                                $properties = App\Models\Property::whereIn('id', $ids)->get();
                            @endphp
                            
                            <td>
                                @foreach($properties as $property)
                                    {{ $property->structure->name ?? '' }} - {{ $property->name }}<br>
                                @endforeach
                            </td>
                            <!--<td class="">{{ isset($contract->property) ? $contract->property->structure->name : $contract->property_id}} - {{isset($contract->property) ? $contract->property->name : $contract->property_id}}</td>-->
                            <td class="">{{@$contract->property->property_category->name}}</td>
                            <td class=""><?php if(empty($contract->lease_type->name)){echo "Day Rental";}else{echo $contract->lease_type->name;} ?></td>
                            <td class="">{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</td>
                            <td class="">{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</td>
                             <td class="">
                                <a href="{{ route('contract_payments', $contract->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><button type="button" class="btn btn-warning btn-xs"> View </button></a>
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
                                    <button type="button" class="btn btn-danger btn-xs">Unauthorized</button>
                                @elseif(empty($contract->approved_by))
                                    <button type="button" class="btn btn-secondary btn-xs">Unapproved</button>
                                @else
                                    <button type="button" class="btn btn-primary btn-xs">Approved</button>
                                @endif
                            </td>
                            <td class="">
                                @can('CONTRACT_CREATE')
                                <a href="{{ route('contract_view', $contract->slug)}}" data-container="body" data-bs-toggle="tooltip" data-bs-placement="top" title="Popover title"><i data-feather="eye" class="icon-edit"></i></a>
                                @endcan

                                @can('CONTRACT_EDIT')
                                @if($contract->status != 1 )
                                <a href="{{ route('contract_edit', $contract->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                                 @endif
                                @endcan

                                @can('CONTRACT_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$contract->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                                @endcan
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Contract Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('contract_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="contract_id" name="contract_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Contract?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Contract</button>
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
        $("#contract_id").val(data);
    });

</script>

@endsection
