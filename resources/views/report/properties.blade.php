@extends('index')

@php

$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();

$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
@endphp

@section('title')
    Properties Reports
@endsection

@section('head')
    <style>
        th,
        td {
            padding: 0.4em 1em;
        }

        .tb_item {
            margin: 3em 0;
        }

        @media print {
            body {
                zoom: 50%;
            }
        }
    </style>
@endsection
@section('content')

    <div class="container-fluid">
        <div class="page-header">
            <div class="row">
                <div class="col-sm-6">
                    <h3>System Reports</h3>
                </div>
                <div class="col-sm-6 right">
                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a
                            href="{{ route('invoice_list') }}">
                            <i data-feather="plus-circle"></i>Properties Reports</a></button>

                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-12 card">
        <div class="card-header pb-0">
            <h5>Reports Query</h5>
        </div>
        <hr>
        <div class="card-body">
            <form class="form theme-form" method="POST" action="{{ route('properties_query') }}"
                enctype="multipart/form-data">
                {{ csrf_field() }}

                <div class="row">
                    <div class="">
                        <div class="mb-3"><label class="form-label" for="name">Structures</label>
                            <select required class="form-select input-air-primary" id="structures" name="structures[]"
                                multiple="">
                                @foreach ($structures as $structure)
                                    <option value="{{ $structure->id }}">{{ $structure->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="">
                        <div>
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>


    @isset($data['inputs'])

    @php
        $active_contracts = $data['active_contracts'];
        $properties = $data['properties'];
        
    @endphp
    
        <div class="card">
            <div class="card-header">
                
            </div>
            <div class="card-body"><br><br>
                <div class="tabbed-card">
                    <ul class="pull-right nav nav-tabs border-tab nav-success" id="top-tabdanger" role="tablist">
                        <li class="nav-item"><a class="nav-link active" id="top-home-danger" data-bs-toggle="tab"
                                href="#appartments" role="tab" aria-controls="appartments" aria-selected="true"><i
                                    class="icofont icofont-ui-home"></i>Occupied Apartments</a>
                            <div class="material-border"></div>
                        </li>
                        <li class="nav-item"><a class="nav-link" id="profile-top-danger" data-bs-toggle="tab"
                                href="#mall-units" role="tab" aria-controls="mall-units" aria-selected="false"><i
                                    class="icofont icofont-building-alt"></i>Occupied Office Units</a>
                            <div class="material-border"></div>
                        </li>

                        <li class="nav-item"><a class="nav-link" id="top-home-danger" data-bs-toggle="tab"
                                href="#vac_apps" role="tab" aria-controls="vac_apps" aria-selected="false"><i
                                    class="icofont icofont-ui-home"></i>Vacant Apartments</a>
                            <div class="material-border"></div>
                        </li>
                        <li class="nav-item"><a class="nav-link" id="profile-top-danger" data-bs-toggle="tab"
                                href="#vac_mall_units" role="tab" aria-controls="vac_mall_units" aria-selected="false"><i
                                    class="icofont icofont-building-alt"></i>Vacant Office Units</a>
                            <div class="material-border"></div>
                        </li>
                    </ul>
                    <h3 class="pull-left" style="padding:20px !important;"><b>Properties Reports</b></h3>

                    <div class="tab-content" id="top-tabContentdanger">

                        <hr>
                        <div class="tab-pane fade active show" id="appartments" role="tabpanel" aria-labelledby="top-home-tab">


                            <div class="row">
                                <div>
                                    <button data-id="tb_apartments_occ" onclick="printContent('tb_apartments_occ');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</a></button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_apartments_occ');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                                </div>
                            </div>
                            <hr>

                            <div class="table-responsive">
                                <table id="tb_apartments_occ" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="10">
                                                <h2 class="text-center"> OCCUPIED APPARTMENTS REPORT</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Structure</th>
                                            <th>Floor</th>
                                            <th>Property Type</th>
                                            <th>Property Name</th>
                                            <th>Tenant Name</th>
                                            <th>Lease Type</th>
                                            <th>Bedrooms No.</th>
                                            <th>Bathrooms No.</th>
                                            <th>Rental Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <tbody>
                                            @foreach ($active_contracts as $cn)
                                                @if ($cn->property->property_category_id == 61)
                                                    {{-- Split property_id into an array if there are multiple properties --}}
                                                    @php
                                                        $property_ids = explode(',', $cn->property_id); // Split by comma
                                                    @endphp
                                        
                                                    {{-- Loop through each property_id --}}
                                                    @foreach ($property_ids as $property_id)
                                                        {{-- Get the current property by its ID --}}
                                                        @php
                                                            $property = \App\Models\Property::find($property_id);
                                                        @endphp
                                        
                                                        @if ($property)
                                                            <tr>
                                                                <td class="">{{ $property->id }} {{ $property->property_id }}</td>
                                                                <td class="">{{ $property->structure->name ?? '' }}</td>
                                                                <td class="">{{ $property->floor->name ?? '' }}</td>
                                                                <td class="">{{ $property->property_category->name }}</td>
                                                                <td class="">{{ $property->name }}</td>
                                                                <td class="">{{ $cn->tenant->fullName }}</td>
                                                                <td class="">{{ $property->lease_type->name }}</td>
                                                                <td class="">
                                                                    {{ \App\Models\FeatureValue::where(['property_feature_id' => 11, 'property_id' => $property->id])->pluck('feature_value')->first() }}
                                                                </td>
                                                                <td class="">
                                                                    {{ \App\Models\FeatureValue::where(['property_feature_id' => 12, 'property_id' => $property->id])->pluck('feature_value')->first() }}
                                                                </td>
                                                                <td class="">
                                                                    {{ number_format($property->currency == 'USD' ? $property->rent_price : $property->rent_price_tzs, 2) }} {{ $property->currency }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endforeach
                                        </tbody>

                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="mall-units" role="tabpanel" aria-labelledby="top-home-tab">


                            <div class="row">
                                <div>
                                    <button data-id="tb_units_occ" onclick="printContent('tb_units_occ');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</a></button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_units_occ');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                                </div>
                            </div>
                            <hr>


                            <div class="table-responsive">
                                <table id="tb_units_occ" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="10">
                                                <h2 class="text-center"> OCCUPIED OFFICE UNITS REPORT</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Structure</th>
                                            <th>Floor</th>
                                            <th>Property Type</th>
                                            <th>Property Name</th>
                                            <th>Tenant Name</th>
                                            <th>Rental Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       <tbody>
                                            @foreach ($active_contracts as $cn)
                                                @if ($cn->property->property_category_id == 62)
                                                    {{-- Split property_id into an array if there are multiple properties --}}
                                                    @php
                                                        $property_ids = explode(',', $cn->property_id); // Split by comma
                                                    @endphp
                                        
                                                    {{-- Loop through each property_id --}}
                                                    @foreach ($property_ids as $property_id)
                                                        {{-- Get the current property by its ID --}}
                                                        @php
                                                            $property = \App\Models\Property::find($property_id);
                                                        @endphp
                                        
                                                        @if ($property)
                                                            <tr>
                                                                <td class="">{{ $property->id }}</td>
                                                                <td class="">{{ $property->structure->name ?? '' }}</td>
                                                                <td class="">{{ $property->floor->name ?? '' }}</td>
                                                                <td class="">{{ $property->property_category->name }}</td>
                                                                <td class="">{{ $property->name }}</td>
                                                                <td class="">{{ $cn->tenant->fullName }}</td>
                                                                <td class="">
                                                                    {{ number_format($property->currency == 'USD' ? $property->rent_price : $property->rent_price_tzs, 2) }} {{ $property->currency }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="vac_apps" role="tabpanel" aria-labelledby="top-home-tab">


                            <div class="row">
                                <div>
                                    <button data-id="tb_vac_apps" onclick="printContent('tb_vac_apps');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</a></button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_vac_apps');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                                </div>
                            </div>
                            <hr>


                            <div class="table-responsive">
                                <table id="tb_vac_apps" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="9">
                                                <h2 class="text-center"> Vacant APPARTMENTS REPORT</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Structure</th>
                                            <th>Floor</th>
                                            <th>Property Type</th>
                                            <th>Property Name</th>
                                            <th>Lease Type</th>
                                            <th>Bedrooms No.</th>
                                            <th>Bathrooms No.</th>
                                            <th>Rental Price</th>
                                        </tr>
                                    </thead>
                                   <tbody>
                                        @foreach ($properties as $cn)
                                            @if ($cn->property_category_id == 61)
                                                {{-- Check if the property is vacant (no active contracts with future end date) --}}
                                                @php
                                                    // Check if the property is vacant (no active contracts with future end date)
                                                    $vacant = $cn->contracts->where('status', 1)
                                                        ->where('end_date', '>', \Carbon\Carbon::now())
                                                        ->count() <= 0;
                                    
                                                    // Check if the current property ID exists in any contract's property_id (comma-separated)
                                                    $noActiveContractsForProperty = !\App\Models\Contract::whereRaw("FIND_IN_SET(?, property_id)", [$cn->id])
                                                        ->where('status', 1)
                                                        ->where('end_date', '>', \Carbon\Carbon::now())
                                                        ->exists();
                                                @endphp
                                    
                                                {{-- Only display the property if it is vacant and not part of any active contract --}}
                                                @if ($vacant && $noActiveContractsForProperty)
                                                    <tr>
                                                        <td class="">{{ $cn->id }}</td>
                                                        <td class="">{{ $cn->structure->name ?? '' }}</td>
                                                        <td class="">{{ $cn->floor->name ?? '' }}</td>
                                                        <td class="">{{ $cn->property_category->name }}</td>
                                                        <td class="">{{ $cn->name }}</td>
                                                        <td class="">{{ $cn->lease_type->name }}</td>
                                                        <td class="">
                                                            {{ \App\Models\FeatureValue::where(['property_feature_id' => 11, 'property_id' => $cn->id])->pluck('feature_value')->first() }}
                                                        </td>
                                                        <td class="">
                                                            {{ \App\Models\FeatureValue::where(['property_feature_id' => 12, 'property_id' => $cn->id])->pluck('feature_value')->first() }}
                                                        </td>
                                                        <td class="">{{ number_format($cn->currency == 'USD' ? $cn->rent_price : $cn->rent_price_tzs, 2) }} {{$cn->currency}}</td>
                                                    </tr>
                                                @endif
                                            @endif
                                        @endforeach
                                    </tbody>

                                </table>
                            </div>
                        </div>


                        <div class="tab-pane fade" id="vac_mall_units" role="tabpanel" aria-labelledby="top-home-tab">


                            <div class="row">
                                <div>
                                    <button data-id="tb_vacc_mall_units" onclick="printContent('tb_vacc_mall_units');"
                                        class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                        style="float: right; margin-left: 2em" type="button"><i
                                            data-feather="printer"></i>Print</a></button>
                                    <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                        onclick="fnExcelReport1('tb_vacc_mall_units');" style="float: right; margin-left: 2em"
                                        type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                                </div>
                            </div>
                            <hr>


                            <div class="table-responsive">
                                <table id="tb_vacc_mall_units" class="table ">
                                    <thead>
                                        <tr>
                                            <th colspan="6">
                                                <h2 class="text-center"> Vacant OFFICE UNITS REPORT</h2>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>ID</th>
                                            <th>Structure</th>
                                            <th>Floor</th>
                                            <th>Property Type</th>
                                            <th>Property Name</th>
                                            <th>Rental Price</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                       
                                     
                                            @foreach ($properties as $cn)
                                                @if ($cn->property_category_id == 62)
                                                    {{-- Check if the property is vacant (no active contracts with future end date) --}}
                                                    @php
                                                        // Check if the property is vacant (no active contracts with future end date)
                                                        $vacant = $cn->contracts->where('status', 1)
                                                            ->where('end_date', '>', \Carbon\Carbon::now())
                                                            ->count() <= 0;
                                        
                                                        // Check if the current property ID exists in any contract's property_id (comma-separated)
                                                        $noActiveContractsForProperty = !\App\Models\Contract::whereRaw("FIND_IN_SET(?, property_id)", [$cn->id])
                                                            ->where('status', 1)
                                                            ->where('end_date', '>', \Carbon\Carbon::now())
                                                            ->exists();
                                                    @endphp
                                        
                                                    {{-- Only display the property if it is vacant and not part of any active contract --}}
                                                    @if ($vacant && $noActiveContractsForProperty)
                                                        <tr>
                                                            <td class="">{{ $cn->id }}</td>
                                                            <td class="">{{ $cn->structure->name ?? '' }}</td>
                                                            <td class="">{{ $cn->floor->name ?? '' }}</td>
                                                            <td class="">{{ $cn->property_category->name }}</td>
                                                            <td class="">{{ $cn->name }}</td>
                                                            <td class="">{{ number_format($cn->currency == 'USD' ? $cn->rent_price : $cn->rent_price_tzs, 2) }} {{$cn->currency}}</td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach


                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endisset

            </div>
        </div>
    </div>



    <!--</div>-->
    <!--</div>-->
    <!--</div>-->

@endsection

@section('scripts')
    <script>
        function fnExcelReport1(x) {
            var tab_text = "<table border='2px'><tr bgcolor='#87AFC6'>";
            var textRange;
            var j = 0;
            tab = document.getElementById(x); // id of table

            for (j = 0; j < tab.rows.length; j++) {
                tab_text = tab_text + tab.rows[j].innerHTML + "</tr>";
                //tab_text=tab_text+"</tr>";
            }

            tab_text = tab_text + "</table>";
            tab_text = tab_text.replace(/<A[^>]*>|<\/A>/g, ""); //remove if u want links in your table
            tab_text = tab_text.replace(/<img[^>]*>/gi, ""); // remove if u want images in your table
            tab_text = tab_text.replace(/<input[^>]*>|<\/input>/gi, ""); // reomves input params

            var ua = window.navigator.userAgent;
            var msie = ua.indexOf("MSIE ");

            if (msie > 0 || !!navigator.userAgent.match(/Trident.*rv\:11\./)) // If Internet Explorer
            {
                txtArea1.document.open("txt/html", "replace");
                txtArea1.document.write(tab_text);
                txtArea1.document.close();
                txtArea1.focus();
                sa = txtArea1.document.execCommand("SaveAs", true, "Say Thanks to Sumit.xls");
            } else //other browser not tested on IE 11
                sa = window.open('data:application/vnd.ms-excel,' + encodeURIComponent(tab_text));

            return (sa);
        }
    </script>
    <script>
        function printContent(el) {
            var restorepage = $('body').html();
            var printcontent = $('#' + el).clone();
            $('body').empty().html(printcontent);
            window.print();
            $('body').html(restorepage);
        }
    </script>
@endsection
