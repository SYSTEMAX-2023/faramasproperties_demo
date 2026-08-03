@extends('index')

@php
$user_structures = \Auth::user()
    ->structures()
    ->pluck('id')
    ->toArray();

$structures = App\Models\Structure::whereIn('id', $user_structures)->get();
@endphp

@section('title')
Tenants Reports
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
                        <i data-feather="plus-circle"></i>Tenants Reports</a></button>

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
            <form class="form theme-form" method="POST" action="{{ route('tenants_query') }}"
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
        $contracts = $data['active_contracts'];        
    @endphp

<div class="card">
    <div class="card-header">
        <h5 class="pull-left">Tenants Reports</h5>
    </div>
    <div class="card-body">
        <div class="tabbed-card">
            <ul class="pull-right nav nav-tabs border-tab nav-success" id="top-tabdanger" role="tablist">
                <li class="nav-item"><a class="nav-link active" id="top-home-danger" data-bs-toggle="tab"
                        href="#appartments" role="tab" aria-controls="appartments" aria-selected="true"><i
                            class="icofont icofont-ui-home"></i>Apartments Tenants</a>
                    <div class="material-border"></div>
                </li>
                <li class="nav-item"><a class="nav-link" id="profile-top-danger" data-bs-toggle="tab" href="#mall-units"
                        role="tab" aria-controls="mall-units" aria-selected="false"><i
                            class="icofont icofont-building-alt"></i>Office Units Tenants</a>
                    <div class="material-border"></div>
                </li>
                <li class="nav-item"><a class="nav-link" id="contact-top-danger" data-bs-toggle="tab"
                        href="#daily-rental" role="tab" aria-controls="daily-rental" aria-selected="false"><i
                            class="icofont icofont-ui-timer"></i>Daily Rental Tenants</a>
                    <div class="material-border"></div>
                </li>
            </ul>
            <div class="tab-content" id="top-tabContentdanger">

                <hr>
                <div class="tab-pane fade active show" id="appartments" role="tabpanel" aria-labelledby="top-home-tab">


                    <div class="row">
                        <div>
                            <button data-id="tb_apartments" onclick="printContent('tb_apartments');"
                                class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                style="float: right; margin-left: 2em" type="button"><i
                                    data-feather="printer"></i>Print</a></button>
                            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                onclick="fnExcelReport1('tb_apartments');" style="float: right; margin-left: 2em"
                                type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                        </div>
                    </div>
                    <hr>


                    <div class="table-responsive">
                        <table  id="tb_apartments" class="table ">
                            <thead>
                                <tr>
                                    <th colspan="10"><h2 class="text-center"> APPARTMENTS TENANTS REPORT</h2></th>
                                </tr>
                                <tr>
                                    <th>ID</th>
                                    <th>Tenant Name</th>
                                    <th>Nationality</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Property Name</th>
                                    <th>Structure Name</th>
                                    <th>Lease Type</th>
                                    <th>Contract Start Date</th>
                                    <th>Contract End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($contracts as $cn)
                                @if ($cn->property->property_category_id == 61 && $cn->rental_type == 1)
                                <tr>
                                    <td class="">{{@$cn->tenant->id}}</td>
                                    <td class="">{{@$cn->tenant->fullName}}</td>
                                    <td class="">{{@$cn->tenant->nationality}}</td>
                                    <td class="">{{@$cn->tenant->mobile}}</td>
                                    <td class="">{{@$cn->tenant->email_personal}}</td>
                                    <td class="">
                                    <?php 
                                                    $ids = explode(',', $cn->property_id); // turns "6,24" into [6,24]
                                                    $properties = App\Models\Property::whereIn('id', $ids)->get();
                                                    if($properties->count() > 1){
                                                         foreach($properties as $property){
                                                                echo $property->name.' ,  <br>';
                                                         }
                                                        
                                                    }else{
                                                        $property = $properties->first();
                                                        echo $property->name;
                                                    }
                                                    
                                                    ?>
                                    </td>
                                    <td class="">{{@$cn->property->structure->name}}</td>
                                    <td class="">{{@$cn->lease_type->name}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($cn->start_date)->format('Y-m-d')}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($cn->cend_date)->format('Y-m-d')}}</td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="mall-units" role="tabpanel" aria-labelledby="profile-top-tab">


                    <div class="row">
                        <div>
                            <button data-id="tb_units" onclick="printContent('tb_units');"
                                class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                style="float: right; margin-left: 2em" type="button"><i
                                    data-feather="printer"></i>Print</a></button>
                            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                onclick="fnExcelReport1('tb_units');" style="float: right; margin-left: 2em"
                                type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                        </div>
                    </div>
                    <hr>


                    <div class="table-responsive">
                        <table  id="tb_units" class="table ">
                            <thead>
                                <tr>
                                    <th colspan="10"><h2 class="text-center"> OFFICE UNITS TENANTS REPORT</h2></th>
                                </tr>
                                <tr>
                                    <th>ID</th>
                                    <th>Tenant Name</th>
                                    <th>Nationality</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Property Name</th>
                                    <th>Structure Name</th>
                                    <th>Lease Type</th>
                                    <th>Contract Start Date</th>
                                    <th>Contract End Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($contracts as $cn)
                                @if ($cn->property->property_category_id == 62 && $cn->rental_type == 1)
                                <tr>
                                    <td class="">{{$cn->tenant->id}}</td>
                                    <td class="">{{$cn->tenant->fullName}}</td>
                                    <td class="">{{$cn->tenant->nationality}}</td>
                                    <td class="">{{$cn->tenant->mobile}}</td>
                                    <td class="">{{$cn->tenant->email_personal}}</td>
                                    <td class="">
                                    <?php 
                                                    $ids = explode(',', $cn->property_id); // turns "6,24" into [6,24]
                                                    $properties = App\Models\Property::whereIn('id', $ids)->get();
                                                    if($properties->count() > 1){
                                                         foreach($properties as $property){
                                                                echo $property->name.' ,  <br>';
                                                         }
                                                        
                                                    }else{
                                                        $property = $properties->first();
                                                        echo $property->name;
                                                    }
                                                    
                                                    ?></td>
                                    <td class="">{{$cn->property->structure->name}}</td>
                                    <td class="">{{$cn->lease_type->name}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($cn->start_date)->format('Y-m-d')}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($cn->end_date)->format('Y-m-d')}}</td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane fade" id="daily-rental" role="tabpanel" aria-labelledby="contact-top-tab">


                    <div class="row">
                        <div>
                            <button data-id="tb_rental" onclick="printContent('tb_rental');"
                                class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button"
                                style="float: right; margin-left: 2em" type="button"><i
                                    data-feather="printer"></i>Print</a></button>
                            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem"
                                onclick="fnExcelReport1('tb_rental');" style="float: right; margin-left: 2em"
                                type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                        </div>
                    </div>
                    <hr>


                    <div class="table-responsive">
                        <table  id="tb_rental" class="table ">
                            <thead>
                                <tr>
                                    <th colspan="10"><h2 class="text-center"> DAILY RENTAL TENANTS REPORT</h2></th>
                                </tr>
                                <tr>
                                    <th>ID</th>
                                    <th>Tenant Name</th>
                                    <th>Nationality</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Property Name</th>
                                    <th>Structure Name</th>
                                    <th>Floor</th>
                                    <th>Check In Date</th>
                                    <th>Check Out Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($contracts as $cn)
                                @if ( $cn->rental_type == 2)
                                <tr>
                                    <td class="">{{$cn->tenant->id}}</td>
                                    <td class="">{{$cn->tenant->fullName}}</td>
                                    <td class="">{{$cn->tenant->nationality}}</td>
                                    <td class="">{{$cn->tenant->mobile}}</td>
                                    <td class="">{{$cn->tenant->email_personal}}</td>
                                    <td class="">{{$cn->property->name}}</td>
                                    <td class="">{{$cn->property->structure->name}}</td>
                                    <td class="">{{$cn->property->floor->name}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($cn->start_date)->format('Y-m-d')}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($cn->cend_date)->format('Y-m-d')}}</td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endisset


</div>
</div>
</div>

<iframe id="txtArea1" style="display:none"></iframe>

<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Invoice Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('invoice_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="invoice_id" name="invoice_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Invoice?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button"
                        onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete
                        Invoice</button>
                </div>
            </div>
        </div>
    </div>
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
