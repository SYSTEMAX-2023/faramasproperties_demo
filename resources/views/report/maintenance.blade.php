@extends('index')

@php
$lts = App\Models\LeaseType::contract()->get();
$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
$structures = App\Models\Structure::whereIn('id',$user_structures)->get();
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
                <h5>Maintenance Report</h5>
            </div>
            <hr>
            <div class="card-body">
                <form class="form theme-form" method="POST" action="{{ route('maintenance_query')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="row">
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="mb-3"><label class="form-label" for="name">Start Date</label>
                                <input class="datepicker-here form-control digits" id="start_date" name="start_date" type="text" placeholder="" value='{{ Carbon\Carbon::now()->subMonths(1)->format('Y-m-d')}}' data-language="en">
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="mb-3"><label class="form-label" for="name">End Date</label>
                                <input class="datepicker-here form-control digits" id="end_date" name="end_date" type="text" placeholder="" value='{{ Carbon\Carbon::now()->addDays(10)->format('Y-m-d')}}' data-language="en">
                            </div>
                        </div>

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="mb-3"><label class="form-label" for="name">Structures</label>
                                <select required class="form-select input-air-primary" id="structures" name="structures[]" multiple="">
                                    @foreach ($structures as $structure)
                                        <option value="{{$structure->id}}">{{$structure->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>                        

                        <div class="col-md-3 col-sm-6 col-xs-12">
                            <div class="mb-3"><label class="form-label" for="name">Currency</label>
                                <select required class="form-select input-air-primary" id="currency" name="currency"
                                    required>
                                    <option value="TZS" selected>TZS - Tanzania Shillings</option>
                                    <option value="USD">USD - US Dollars</option>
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

        @php        
            $currency = $data['inputs']['currency'];
        @endphp

        <div class="col-sm-12 card">
            <div class="card-body">

                @if ($data['records']->count() < 1) <p style="padding: 2em" class="text-center">
                    No data to display
                    </p>

                    @else

                    <div class="row">
                        <div>
                            <button data-id="tb_maintenance" onclick="printContent('tb_maintenance');" class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button" style="float: right; margin-left: 2em" type="button"><i data-feather="printer"></i>Print</a></button>
                            <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" onclick="fnExcelReport1('tb_maintenance');" style="float: right; margin-left: 2em" type="button"><i data-feather="file-text"></i>Dowload Excel</a></button>

                        </div>
                    </div>
                    <hr>

                    <div class="table-responsive">
                        <table id="tb_maintenance" class="table ">
                            <thead>
                                <tr>
                                    <th colspan="8">
                                        <h2 class="text-center"> {{ $data['report_name'] }}</h2>
                                    </th>
                                </tr>
                                <tr>
                                    <th>ID</th>
                                    <th>Creation Date</th>
                                    <th>Approval Date</th>
                                    <th>Structure</th>
                                    <th>Floor</th>
                                    <th>Property</th>
                                    <th>Description</th>
                                    <th>Cost</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $total_cost = 0;
                                @endphp

                                @foreach($data['records'] as $record)
                                @php
                                $total_cost += $currency=='USD' ? $record->cost : $record->cost_tzs;
                                @endphp

                                <tr>
                                    <td class="">{{$record->id}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($record->created_at)->format('Y-m-d')}}</td>
                                    <td class="">{{ Carbon\Carbon::parse($record->approved_at)->format('Y-m-d')}}</td>
                                    <td class="">{{$record->structure->name}}</td>
                                    <td class="">{{$record->floor->name}}</td>
                                    <td class="">{{$record->property->name}}</td>
                                    <td class="">{{$record->description}}</td>
                                    <td class="">{{ number_format($currency=='USD' ? $record->cost : $record->cost_tzs,2) }} {{$currency}}</td>
                                </tr>
                                @endforeach
                                <tr style="font-weight: bold; background-color: #14224f0d">
                                    <td class="text-right" style="" colspan="7">Total Cost</td>
                                    <td class="">{{ number_format($total_cost,2) }} {{$currency}}</td>
                                    <td class=""></td>
                                </tr>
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

@endsection
