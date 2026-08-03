@extends('index')

@php

$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
$structures = \Auth::user()->structures()->get();

$lts = App\Models\LeaseType::contract()->get();
$pcs = App\Models\PropertyCategory::all();
$pcts = App\Models\PropertyCategoryType::all();

$properties = App\Models\Property::whereIn('structure_id',$user_structures)->get();
@endphp

@section('title')
Finance Report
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

<div class="container">

    <div class="row">
        <div class="col-sm-12 card">
            <div class="card-header pb-0">
                <h5>Occupancy Report</h5>
            </div>
            <hr>
            <div class="card-body">
                <form class="form theme-form" method="POST" action="{{ route('occupance_query')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">

                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3"><label class="form-label" for="name">Structure</label>
                                <select required class="form-select input-air-primary" id="structure_id" name="structure_id">
                                    <option value="" disabled selected>Select Structure</option>
                                    @foreach ($structures as $ct)
                                        <option value="{{ $ct->id }}">
                                            {{ $ct->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- <div class="col">
                            <div class="mb-3"><label class="form-label" for="name">Property Category</label>
                                <select required class="form-select input-air-primary" id="property_category_id" name="property_category_id" required>

                                    <option value="" disabled selected>Select Property Category</option>
                                    @foreach ($pcs as $pc)
                                    <option value="{{$pc->id}}" data-pcname="{{$pc->name}}">{{$pc->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div> --}}

                        {{-- <div class="col" id="property_category_type_div">
                            <div class="mb-3"><label class="form-label" id="property_type_label" for="name">Property Type</label>
                                <select required class="form-select input-air-primary" id="property_category_type_id" name="property_category_type_id">

                                    <option value="" disabled selected>Select Property Category</option>
                                    @foreach ($pcts as $pc)
                                    <option value="{{$pc->id}}" data-pc-id="{{$pc->property_category_id}}"> {{$pc->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

 --}}
                        <div class="col-md-6 col-sm-12">
                            <div class="mb-3"><label class="form-label" for="name">Property</label>
                                <select required class="form-select input-air-primary" id="property_id" name="property_id" required>
                                    <option value="" disabled selected>Select Property</option>
                                    @foreach ($properties as $ct)
                                    <option value="{{$ct->id}}" data-structure-id="{{$ct->structure_id}}" data-pc-id="{{$ct->property_category_id}}" data-pct-id="{{$ct->property_category_type_id}}">{{$ct->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>



                    </div>
                    <div class="row">
                        <div class="col">
                            <div>
                                <button class="btn btn-primary" type="submit">Get the Report</button></div>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        @isset($data['records'])


        <div class="col-sm-12 card">
            <div class="card-body">

                @if ($data['records']->count() < 1) <p style="padding: 2em" class="text-center">
                    No data to display
                    </p>

                    @else

                    <div class="row">
                        <div>
                            <button data-id="tb_occupancy" onclick="printContent('tb_occupancy');" class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button" style="float: right; margin-left: 2em" type="button"><i data-feather="printer"></i>Print</a></button>
                            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" onclick="fnExcelReport1('tb_occupancy');" style="float: right; margin-left: 2em" type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                        </div>
                    </div>
                    <hr>

                    <div class="table-responsive">
                        <table id="tb_occupancy" class="table ">
                            <thead>
                                <tr>
                                    <th colspan="8">
                                        <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                    </th>
                                </tr>
                                <tr>
                                    <th>ID</th>
                                    <th>Tenant Name</th>
                                    <th>Contract Start</th>
                                    <th>Contract End</th>
                                    <th>Rental Price</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $total_cost = 0;
                                @endphp
                                <?php //print_r($data['records']);?>

                                @foreach($data['records'] as $record)

                                <tr>
                                    <td class="">{{$record->id}}</td>
                                    <td class="">{{$record->tenant->fullName}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($record->start_date)->format('Y-m-d')}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($record->end_date)->format('Y-m-d')}}</td>
                                    <td class="">{{number_format($record->property_currency =='USD' ? $record->term_amount : $record->term_amount_tzs, 2)}} {{$record->property_currency}}</td>
                                    <td class="">{{$record->end_date < Carbon\Carbon::now() ? 'Inactive' : 'Active'}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
            </div>
        </div>
        @endisset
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

<script>

$('#structure_id').on('change', function() {
            $("#property_id option").show();
            $("#property_id option").not(`[data-structure-id='${this.value}']`).hide();
        });

    $('#property_category_id').on('change', function() {
        var pcname = $(this).find(':selected').attr('data-pcname');
        $("#property_type_label").text(pcname + " Type");
        $('#property_category_type_div').show();

        if (this.value == 62) {
            // $('#property_category_type_div').hide();
        }

        $("#property_category_type_id option").show();
        $("#property_id option").show();
        $("#property_category_type_id option").not(`[data-pc-id='${this.value}']`).hide();
        $("#property_id option").not(`[data-pc-id='${this.value}']`).hide();
    });

    $('#property_category_type_id').on('change', function() {
        $("#property_id option").not(`[data-pct-id='${this.value}']`).hide();
    });

</script>

@endsection
