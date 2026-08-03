@extends('index')

@php
    $user_structures = \Auth::user()->structures()->pluck('id')->toArray();
     
    $vacant_properties = \App\Models\Property::where('property_category_id', 61)
         ->whereIn('structure_id', $user_structures)
        ->whereNotExists(function ($query) {
         $query->select(\DB::raw(1))
          ->from('contracts')
         ->where('status', 1)
         ->where('end_date', '>', \Carbon\Carbon::now())
         ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
         })
         ->count();
         
     $vacant_units = \App\Models\Property::where('property_category_id', 62)
        ->whereIn('structure_id', $user_structures)
        ->whereNotExists(function ($query) {
        $query->select(\DB::raw(1))
         ->from('contracts')
         ->where('status', 1)
         ->where('end_date', '>', \Carbon\Carbon::now())
          ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
          })
         ->count();
         
    $occupied_properties = \App\Models\Property::where('property_category_id', 61)
    ->whereIn('structure_id', $user_structures)
    ->whereExists(function ($query) {
        $query->select(DB::raw(1))
              ->from('contracts')
              ->where('status', 1)
              ->where('end_date', '>', \Carbon\Carbon::now())
              ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
    })
    ->count();
    
    $occupied_units = \App\Models\Property::where('property_category_id', 62)
    ->whereIn('structure_id', $user_structures)
    ->whereExists(function ($query) {
        $query->select(DB::raw(1))
              ->from('contracts')
              ->where('status', 1)
              ->where('end_date', '>', \Carbon\Carbon::now())
              ->whereRaw("FIND_IN_SET(properties.id, REPLACE(contracts.property_id, ' ', '')) > 0");
    })
    ->count();
@endphp

@section('title')
Home
@endsection

@section('head')
<!-- DevExtreme theme -->
<link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/21.2.3/css/dx.light.css">

<style>
    #pie {
        height: 440px;
    }

    #pie * {
        margin: 0 auto;
    }

</style>

@endsection
@section('content')

<div class="container-fluid dashboard-default-sec">
    <div class="row">
        @can('DASHBOARD_SUMMARY_BOXES')
        <div class="col-xl-6 box-col-12 des-xl-100">
            <div class="row">

                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <a href="{{route('property_custom', 'appartments')}}">
                        <div class="card income-card card-primary" style="background: #eaa72c;">
                            <div class="card-body text-center">
                                <div class="round-box bg_white">
                                    <i data-feather="home"></i>
                                </div>
                                <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;"> {{ App\Models\Property::where('property_category_id', 61)->whereIn('structure_id',$user_structures)->count() }}</h5>
                                <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Apartments</p>
                                <div class="parrten">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <a href="{{route('property_custom', 'mall_units')}}">
                        <div class="card income-card card-secondary" style="background: #354168;">
                            <div class="card-body text-center">
                                <div class="round-box bg_white">
                                    <i data-feather="layers"></i>
                                </div>
                                <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;"> {{ App\Models\Property::where('property_category_id', 62)->whereIn('structure_id',$user_structures)->count() }}</h5>
                                <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Units</p>
                                <div class="parrten">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <a href="{{route('property_custom', 'appartments_vaccant')}}">
                        <div class="card income-card card-primary" style="background: #207443;">
                            <div class="card-body text-center">
                                <div class="round-box bg_white">
                                    <i data-feather="home"></i>
                                </div>
                                <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;">{{ $vacant_properties }} </h5>
                                <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Vacant Apartments</p>
                                <div class="parrten">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <a href="{{route('property_custom', 'malls_vaccant')}}">
                        <div class="card income-card card-secondary" style="background: #68355c;">
                            <div class="card-body text-center">
                                <div class="round-box bg_white">
                                    <i data-feather="layers"></i>
                                </div>
                                <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;">  {{ $vacant_units }}  </h5>
                                <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Vacant Units</p>
                                <div class="parrten">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-xl-6 box-col-12 des-xl-100">
            <div class="row">

                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <a href="{{route('property_custom', 'appartments_occupied')}}">
                        <div class="card income-card card-primary" style="background: #eaa72c;">
                            <div class="card-body text-center">
                                <div class="round-box bg_white">
                                    <i data-feather="home"></i>
                                </div>
                                <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;"> {{ $occupied_properties }}</h5>
                                <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Apartments Occupied</p>
                                <div class="parrten">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <a href="{{route('property_custom', 'malls_occupied')}}">
                        <div class="card income-card card-primary" style="background: #68355c;">
                            <div class="card-body text-center">
                                <div class="round-box bg_white">
                                    <i data-feather="layers"></i>
                                </div>
                                <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;"> {{ $occupied_units }}</h5>
                                <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Units Occupied</p>
                                <div class="parrten">
                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                        <g>
                                            <g>
                                                <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                            </g>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <div class="card income-card card-secondary" style="background: #207443;">
                        <div class="card-body text-center">
                            <div class="round-box bg_white">
                                <i data-feather="target"></i>
                            </div>
                            <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Tsh {{ number_format(( 
                                DB::table('invoices')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                                ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                                ->leftJoin('payments','invoices.id','=','payments.invoice_id')
                                ->whereIn('properties.structure_id',$user_structures)
                                ->whereNotIn('invoices.invoice_category_id',['94'])
                                ->select(DB::raw("SUM(payments.amount_tzs) as sum"))
                                ->value('sum') + 
                              
                              DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'invoices.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->where('invoices.invoice_category_id', 93)
                                                        ->whereIn('properties.structure_id', $user_structures)
                                                         ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum')
                                
                                ),2) }}</h5>
                            <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Total Collections </p>
                            <div class="parrten">
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                    <g>
                                        <g>
                                            <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-md-3 col-sm-6 box-col-3 des-xl-25 rate-sec">
                    <div class="card income-card card-secondary" style="background: #354168;">
                        <div class="card-body text-center">
                            <div class="round-box bg_white">
                                <i data-feather="slash"></i>
                            </div>
                            <h5 style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Tsh  {{ number_format( DB::table('invoices')
                                ->leftJoin('invoice_items', 'invoice_items.invoice_id', '=', 'invoices.id')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                                ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                               ->whereNotIn('invoices.invoice_category_id',['94'])
                                ->whereIn('properties.structure_id',$user_structures)
                                ->leftJoin('payments','invoices.id','=','payments.invoice_id')
                                ->select(DB::raw("SUM(invoice_items.total_amount_tzs) as sum"))
                                ->value('sum') - DB::table('payments')
                                ->leftJoin('invoices', 'payments.invoice_id', '=', 'invoices.id')
                                ->leftJoin('payment_schedules', 'payment_schedules.id', '=', 'invoices.payment_schedule_id')
                                ->leftJoin('contracts', 'contracts.id', '=', 'payment_schedules.contract_id')
                                ->leftJoin('properties', 'properties.id', '=', 'contracts.property_id')
                               ->leftJoin('invoice_categories', 'invoice_categories.id', '=', 'invoices.invoice_category_id')
                               ->whereNotIn('invoices.invoice_category_id',['94'])
                                ->whereIn('properties.structure_id',$user_structures)
                                ->select(DB::raw("SUM(payments.amount_tzs) as sum"))
                                ->value('sum') - 
                                DB::table('invoices')
                                                        ->leftJoin('payments', 'invoices.id', '=', 'payments.invoice_id')
                                                        ->leftJoin('contracts', 'contracts.id', '=', 'invoices.contract_id')
                                                        ->leftJoin('properties', 'contracts.property_id', '=', 'properties.id')
                                                        ->where('invoices.invoice_category_id', 93)
                                                        ->whereIn('properties.structure_id', $user_structures)
                                                         ->select(DB::raw('SUM(payments.amount_tzs) as sum'))
                                                    ->value('sum'),2) }}</h5>
                            <p style="color : white; text-shaddow: 1px 2px 3px #7777771c;">Total Invoice Dues</p>
                            <div class="parrten">
                                <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px" viewbox="0 0 512 512" style="enable-background:new 0 0 512 512;" xml:space="preserve">
                                    <g>
                                        <g>
                                            <path d="M256,0C114.615,0,0,114.615,0,256s114.615,256,256,256s256-114.615,256-256S397.385,0,256,0z M96,100.16                                            c50.315,35.939,80.124,94.008,80,155.84c0.151,61.839-29.664,119.919-80,155.84C11.45,325.148,11.45,186.851,96,100.16z M256,480                                            c-49.143,0.007-96.907-16.252-135.84-46.24C175.636,391.51,208.14,325.732,208,256c0.077-69.709-32.489-135.434-88-177.6                                            c80.1-61.905,191.9-61.905,272,0c-98.174,75.276-116.737,215.885-41.461,314.059c11.944,15.577,25.884,29.517,41.461,41.461                                            C353.003,463.884,305.179,480.088,256,480z M416,412v-0.16c-86.068-61.18-106.244-180.548-45.064-266.616                                            c12.395-17.437,27.627-32.669,45.064-45.064C500.654,186.871,500.654,325.289,416,412z"></path>
                                        </g>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @endcan


        @can('DASHBOARD_SALES_CHARTS')
        <div class="col-xl-12 box-col-12 des-xl-100 dashboard-sec" style="padding: 1em; margin : 2em 0">
            <div class="dx-viewport demo-container">
                <div id="sales_chart"></div>
            </div>
        </div>
        @endcan


        @can('DASHBOARD_OCCUPANCY_CHARTS')
        <div class="col-xl-4 box-col-6 des-xl-100 dashboard-sec" style="padding: 0.5em">
            <div class="dx-viewport demo-container">
                <div class="dx-viewport demo-container">
                    <div id="occupancy_chart"></div>
                </div>
            </div>
        </div>
        @endcan

        @can('DASHBOARD_CONTRACTS_CHARTS')
        <div class="col-xl-4 box-col-6 des-xl-100 dashboard-sec" style="padding: 0.5em">

            <div class="dx-viewport demo-container">
                <div class="dx-viewport demo-container">
                    <div id="contracts_chart"></div>
                </div>
            </div>
        </div>
        @endcan

        @can('DASHBOARD_TENANTS_CHARTS')
        <div class="col-xl-4 box-col-6 des-xl-100 dashboard-sec" style="padding: 0.5em">

            <div class="dx-viewport demo-container">
                <div class="dx-viewport demo-container">
                    <div id="tenants_chart"></div>
                </div>
            </div>
        </div>

        @endcan

    </div>
</div>


@endsection

@section('scripts')
{{-- <script type="text/javascript" src="https://code.jquery.com/jquery-3.5.1.min.js"></script> --}}
<!-- DevExtreme library -->
<script type="text/javascript" src="https://cdn3.devexpress.com/jslib/21.2.3/js/dx.all.js"></script>
<script>
    var req = new XMLHttpRequest(); 
    req.responseType = 'json';

    var params = new Object();
    params.user_id = {{{ \Auth::user()->id }}};


    req.open('POST', '{{ env('APP_URL') }}/api/charts', true);
    req.setRequestHeader("Content-Type", "application/json;charset=UTF-8");
    req.onload = function() {
        // var salesDataSource = req.response.sales;
        console.log('request', params)
        console.log('response', req.response)
        // console.log('sales', req.response.sales)
        // console.log('occupancy', req.response.occupancy)
        // alert(req.response);
        
$(() => {
    const currentYear = new Date().getFullYear();

    $('#sales_chart').dxChart({
        dataSource: req.response.sales,
        series: {
            argumentField: 'month',
            valueField: 'amount',
            name: `${currentYear} Sales`,
            type: 'bar',
            color: '#eaa72c'
        },
        title: `Yearly Sales (TSh) - ${currentYear}`,
        tooltip: {
            enabled: true,
            customizeTooltip: function (arg) {
                return {
                    text: `${arg.argument}: TSh ${arg.value.toLocaleString()}`
                };
            }
        },
        
        export: {
            enabled: true
        }
    });
});


        


        
        
        


        $(() => {
            $('#occupancy_chart').dxPieChart({
                size: {
                    width: 500
                , }
                , palette: 'Pastel'
                , dataSource: req.response.occupancy
                , series: [{
                    argumentField: 'name'
                    , valueField: 'count'
                    , label: {
                        visible: true
                        , connector: {
                            visible: true
                            , width: 1
                        , }
                        , customizeText(point) {
                            return `${point.argumentText} : ${point.valueText}`;
                        }
                    , }
                , }, ]
                , title: 'Property Occupancy'
                , export: {
                    enabled: true
                , }
                , onPointClick(e) {
                    const point = e.target;

                    toggleVisibility(point);
                }
                , onLegendClick(e) {
                    const arg = e.target;

                    toggleVisibility(this.getAllSeries()[0].getPointsByArg(arg)[0]);
                }
            , });

            function toggleVisibility(item) {
                if (item.isVisible()) {
                    item.hide();
                } else {
                    item.show();
                }
            }
        });



        $(() => {
            $('#contracts_chart').dxPieChart({
                size: {
                    width: 500
                , }
                , palette: 'Harmony Light'
                , dataSource: req.response.contracts
                , series: [{
                    argumentField: 'name'
                    , valueField: 'count'
                    , label: {
                        visible: true
                        , connector: {
                            visible: true
                            , width: 1
                        , }
                        , customizeText(point) {
                            return `${point.argumentText} : ${point.valueText}`;
                        }
                    , }
                , }, ]
                , title: 'Contracts Status'
                , export: {
                    enabled: true
                , }
                , onPointClick(e) {
                    const point = e.target;

                    toggleVisibility(point);
                }
                , onLegendClick(e) {
                    const arg = e.target;

                    toggleVisibility(this.getAllSeries()[0].getPointsByArg(arg)[0]);
                }
            , });

            function toggleVisibility(item) {
                if (item.isVisible()) {
                    item.hide();
                } else {
                    item.show();
                }
            }
        });


        $(() => {
            $('#tenants_chart').dxPieChart({
                size: {
                    width: 500
                , }
                , palette: 'Default'
                , dataSource: req.response.tenants
                , series: [{
                    argumentField: 'name'
                    , valueField: 'count'
                    , label: {
                        visible: true
                        , connector: {
                            visible: true
                            , width: 1
                        , }
                        , customizeText(point) {
                            return `${point.argumentText} : ${point.valueText}`;
                        }
                    , }
                , }, ]
                , title: 'Tenants Status'
                , export: {
                    enabled: true
                , }
                , onPointClick(e) {
                    const point = e.target;

                    toggleVisibility(point);
                }
                , onLegendClick(e) {
                    const arg = e.target;

                    toggleVisibility(this.getAllSeries()[0].getPointsByArg(arg)[0]);
                }
            , });

            function toggleVisibility(item) {
                if (item.isVisible()) {
                    item.hide();
                } else {
                    item.show();
                }
            }
        });

    };
    req.send(JSON.stringify({ "user_id": "{{{ \Auth::user()->id }}}" }));

</script>
@endsection
