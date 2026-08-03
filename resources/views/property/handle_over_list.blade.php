@extends('index')

@php

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();

$contracts = \DB::table('contracts')
                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                ->where('handle_over_status',0)
                ->whereIn('properties.structure_id',$user_structures)
                ->select(\DB::raw("contracts.*"))->get();
                
$contracts = App\Models\Contract::hydrate($contracts->toArray());
@endphp

@section('title')
Property Handle Over
@endsection

@section('head')
@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Contract List</h3>
            </div>
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                {{-- <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                    <a href="{{ route('contract_create') }}"><i data-feather="plus-circle"></i>New Contract</a>
                </button> --}}
                <!-- Bookmark Ends-->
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
                            <th>Tenant</th>
                            <th>Strucure</th>
                            <th>Property</th>
                            <th>Start</th>
                            <th>Due Date</th>
                            <th>Options</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($contracts as $contract)
                        <tr>
                            <td class="">{{$contract->id}}</td>
                            <td class="">{{isset($contract->tenant) ? $contract->tenant->fullName : ''}}</td>
                            <td class="">{{$contract->property->structure->name}}</td>
                            <td class="">{{$contract->property->name}}</td>
                            <td class="">{{ Carbon\Carbon::parse($contract->start_date)->format('Y-m-d')}}</td>
                            <td class="">{{ Carbon\Carbon::parse($contract->end_date)->format('Y-m-d')}}</td>
                            <td class="text-center">

                                @canany(['PROPERTY_HANDLE_OVER_CREATE', 'PROPERTY_HANDLE_OVER_EDIT', 'PROPERTY_HANDLE_OVER_DELETE', 'PROPERTY_HANDLE_OVER_APPROVE', 'PROPERTY_HANDLE_OVER_VERIFY'])
                                <a href="{{ route('property_handle_over', $contract->slug)}}">
                                    <button class="btn btn-outline-primary btn-xs iconic-btn todoitem" type="button">
                                        Hand Over
                                    </button> </a>
                                @endcanany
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
