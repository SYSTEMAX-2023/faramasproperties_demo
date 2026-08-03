@extends('index')

@php
$tenants = App\Models\Tenant::latest()->get();

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

$tenants = DB::table('tenants')
    ->leftJoin('contracts', 'contracts.tenant_id', '=', 'tenants.id')
    ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
    ->select(\DB::raw("tenants.*"))
    ->distinct()
    ->get();

    $tenants = App\Models\Tenant::hydrate($tenants->toArray());
    
    //$tenants_with_contract = App\Models\Tenant::with('contracts')->get();
    
   

   
    
  
@endphp







@section('title')
Tenant List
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
                <h3>Tenant List</h3>
            </div>
            <div class="col-sm-6 right">
            @can('TENANT_CREATE')
                    <!-- Bookmark Start-->
                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('tenant_create') }}"><i data-feather="plus-circle"></i>New Tenant</a></button>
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
                            <th>ID</th>
                            <th>Type</th>
                            <th>Tenant Name</th>
                            <th>Nationality</th>
                            <th>Address</th>
                            <th>Property Name</th>
                            <th>Lease Type</th>
                            <th>Status</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody><?php //print_r($tenants);?>
                        @foreach($tenants as $tenant)
                        <tr>
                            <td class="">{{@$tenant->id}}</td>
                            <td class="" style="text-transform: Capitalize" >{{@$tenant->tenant_type}}</td>
                            <td class="">{{@$tenant->fullName}}</td>
                            <td class="">{{@$tenant->nationality}}</td>
                            <td class="">{{@$tenant->address}}</td>
                            @php
                                $allProperties = collect();
                            
                                foreach ($tenant->contracts->where('status', 1)->where('hand_over_status', 0) as $contract) {
                                    if (empty($contract->property_id)) continue;
                            
                                    $ids = array_filter(explode(',', $contract->property_id));
                                    $properties = App\Models\Property::with(['structure','floor'])
                                                    ->whereIn('id', $ids)
                                                    ->get();
                            
                                    $allProperties = $allProperties->merge($properties);
                                }
                            
                                $allProperties = $allProperties->unique('id');
                            @endphp
                            
                            <td>
                                {{ $allProperties->map(fn($property) => $property->name)->implode(' , ') }}
                            </td>

                            <td class="">{{@$tenant->tenantDetails[0]->clt_name?: 'Rent'}}</td>
                            <td class="">
                             @php
                                    $activeContract = DB::table('contracts')
                                        ->where('tenant_id', $tenant->id)
                                        ->where('status', 1)
                                        ->where('end_date', '>', now())
                                        ->exists();
                                @endphp
                                
                                @if ($activeContract)
                                    <button type="button" class="btn btn-primary btn-xs">Active</button>
                                @else
                                    <button type="button" class="btn btn-danger btn-xs">Inactive</button>
                                @endif


                            <td class="">
                                <a href="{{ route('tenant_view', $tenant->slug)}}"><i data-feather="eye" class="icon-eye"></i></a>
                                @can('TENANT_EDIT')
                                <a href="{{ route('tenant_edit', $tenant->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                                @endcan
                                {{-- @can('STATEMENT_VIEW')
                                <a href="{{ route('tenant_statement', $tenant->slug)}}"><i data-feather="file" class="icon-file"></i></a>
                                @endcan --}}
                                @can('TENANT_DELETE')
                                <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$tenant->id}}"><i data-feather="delete" class="icon-delete"></i></a>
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
<!-- Multi-Column Ends-->


<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" tenant="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" tenant="document">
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
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Tenant</button>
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
