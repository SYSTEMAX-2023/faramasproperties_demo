@extends('index')

@php
$tenants = App\Models\Tenant::latest()->get();

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

$tenants = \DB::table('tenants')
                ->leftJoin('contracts', 'contracts.tenant_id', '=', 'tenants.id')
                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                ->select(\DB::raw("tenants.*"))->distinct()->get();

$requests =DB::table('payment_statement')
                ->leftJoin('tenants', 'tenants.id', '=', 'payment_statement.tenant_id')
                ->leftJoin('properties', 'properties.id', '=', 'payment_statement.property')
            ->get();
            
  
$querydata =DB::table('properties')
            ->leftjoin('contracts', 'contracts.property_id', '=', 'properties.id')
            ->where('contracts.tenant_id','100135')
            ->get();
            
$tenants = App\Models\Tenant::all();
@endphp

@section('title')
Maintenance Request List
@endsection

@section('head')

<style>


</style>

@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Payment Statement List</h3>
            </div>
            <div class="col-sm-6 right">
            @can('TENANT_CREATE')
                    <!-- Bookmark Start-->
                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('payment_statement_create') }}"><i data-feather="plus-circle"></i>New Request</a></button>
                    <!-- Bookmark Ends-->
            @endcan
            </div>
        </div>
    </div>
</div>

<!-- Multi-Column Starts-->
<div class="col-sm-12">
    <div class="card">
        <div class="card-header">
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="display" id="my_data_table">
                    <thead>
                        <tr>
                            <!--<th>ID</th>-->
                            <th>Tenant Name</th>
                            <th>Office/House/Unit</th>
                            <th>Requestor Name</th>
                            <th>Date Range</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>
                   
                    
                        <?php  $n=1; foreach($requests as $request){?>
                        <tr>
                            <!--<td class=""><?php echo $n; ?></td>-->
                            <td class="">{{$request->first_name}}  {{$request->middle_name}}  {{$request->last_name}}</td>
                            <td class="">{{$request->name}}</td>
                            <td class="">{{$request->requestor_name}}</td>
                             <td class="" >{{$request->startdate}} - {{$request->enddate}}</td>
                            <td class="">
                                
                                   @if ($request->priority == 'Urgent' || $request->priority == 'High')
                                <button type="button" class="btn btn-danger btn-xs"> {{$request->priority}}</button>
                                @else
                                <button type="button" class="btn btn-primary btn-xs"> {{$request->priority}}</button>
                                @endif
                                
                               </td>
                            <td class="">{{$request->status}}</td>
                            
                            <td class="">
                                <a href="{{ route('payment_statement_view', $request->payment_statement_id)}}"><i data-feather="eye" class="icon-eye"></i></a>
                                @can('TENANT_EDIT')
                                <a href="{{ route('payment_statement_edit', $request->payment_statement_id)}}"><i data-feather="edit" class="icon-edit"></i></a>
                                @endcan
                               
                                @can('TENANT_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$request->payment_statement_id}}"><i data-feather="delete" class="icon-delete"></i></a>
                                @endcan
                            </td>
                        </tr>
                        <?php $n++; }?>
                       
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Multi-Column Ends-->


<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" tenant="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" tenant="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"> Delete Request</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('payment_statement_delete') }}" method="POST" >
                {{ csrf_field() }}
                <input type="hidden" id="request_id" name="request_id" value="">
          

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Request?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="submit" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Request</button>
                </div>
            </div>
            
              </form>
              
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(".delete_icon").on('click', function() {
        var data = $(this).attr("data-id");
        $("#request_id").val(data);
    });
</script>

@endsection
