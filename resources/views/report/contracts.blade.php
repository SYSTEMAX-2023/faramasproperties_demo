@extends('index')

@php
$lts = App\Models\LeaseType::contract()->get();
$user_structures = \Auth::user()->structures()->pluck('id')->toArray();
$structures = App\Models\Structure::whereIn('id',$user_structures)->get();
@endphp

@section('title')
Contracts Report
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
                <h5>Contracts Report Query</h5>
            </div>

            <hr>

            <div class="card-body">
                <form class="form theme-form" method="POST" action="{{ route('contracts_report') }}">
                    @csrf

                    <div class="row">

                        <!-- Start Date -->
                        <div class="col-lg-2 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input
                                    class="datepicker-here form-control digits"
                                    id="start_date"
                                    name="start_date"
                                    type="text"
                                    value="{{ Carbon\Carbon::now()->subMonths(1)->format('Y-m-d') }}"
                                    data-language="en">
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-lg-2 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input
                                    class="datepicker-here form-control digits"
                                    id="end_date"
                                    name="end_date"
                                    type="text"
                                    value="{{ Carbon\Carbon::now()->addDays(1)->format('Y-m-d') }}"
                                    data-language="en">
                            </div>
                        </div>

                        <!-- Structures -->
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Structures</label>

                                <select
                                class="form-select select2"
                                id="structures"
                                name="structures[]"
                                multiple>

                                <option value="all">All Structures</option>

                                @foreach($structures as $structure)
                                    <option value="{{ $structure->id }}">
                                        {{ $structure->name }}
                                    </option>
                                @endforeach

                            </select>
                            </div>
                        </div>

                        <!-- Aging Status -->
                        <div class="col-lg-2 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Aging Status</label>

                                <select
                                    required
                                    class="form-select input-air-primary"
                                    id="aging"
                                    name="aging">

                                    <option value="0">All</option>
                                    <option value="1">Current</option>
                                    <option value="2">Due</option>
                                    <option value="3">Over Due</option>

                                </select>
                            </div>
                        </div>

                        <!-- Currency -->
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="mb-3">
                                <label class="form-label">Currency</label>

                                <select
                                    required
                                    class="form-select input-air-primary"
                                    id="currency"
                                    name="currency">

                                    <option value="TZS" selected>
                                        TZS - Tanzania Shillings
                                    </option>

                                    <option value="USD">
                                        USD - US Dollars
                                    </option>

                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row mt-3">
                        <div class="col">
                            <button class="btn btn-primary" type="submit">
                                Submit
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

        @isset($data['contracts'])

        @php        
            $currency = $data['inputs']['currency'];
        @endphp


        <div class="col-sm-12 card">
            <div class="card-body">

                @if ($data['contracts']->count() < 1)

                <p style="padding: 2em" class="text-center">
                    No data to display
                </p>

                @else

                <div class="row">
                    <div>
                        <button data-id="tb_contracts" onclick="printContent('tb_contracts');" class="btn btn-outline-primary btn-sm iconic-btn todoitem pdf-button" style="float: right; margin-left: 2em" type="button"><i data-feather="printer"></i>Print</a></button>
                        <a href="{{ route('contracts.export', ['structures' => request('structures')]) }}"
                            class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-2"
                            style="float: right; margin-left: 2em">
                            <i data-feather="file-text"></i>
                            <span>Download Excel</span>
                        </a>

                    </div>
                </div>
                <hr>

                <div class="card shadow-sm border-0">

                <!-- HEADER -->
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Contracts Report</h5>

                    <div class="text-muted small">
                        Total: {{ count($data['contracts']) }}
                    </div>
                </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-dark">
                    <tr>
                        <th class="text-white">ID</th>
                        <th class="text-white">Contract</th>
                        <th class="text-white">Tenant</th>
                        <th class="text-white">Property</th>
                        <th class="text-white">Start</th>
                        <th class="text-white">End</th>
                        <th class="text-white">Lease</th>
                        <th class="text-white">Term</th>
                        <th class="text-white">Value</th>
                        <th class="text-white">Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($data['contracts'] as $contract)

                        @if($contract->rental_type == 1)

                            <tr>

                                <td class="fw-semibold">
                                    #{{ $contract->id }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $contract->name }}
                                    </div>
                                </td>

                                <td>
                                    {{ $contract->tenant->fullName ?? 'N/A' }}
                                </td>

                                <td>
                                    @php
                                        $ids = explode(',', $contract->property_id);
                                        $properties = App\Models\Property::whereIn('id', $ids)->get();
                                    @endphp

                                    @foreach($properties as $property)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $property->name }}
                                        </span>
                                    @endforeach
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($contract->start_date)->format('d M Y') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($contract->end_date)->format('d M Y') }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ $contract->lease_type->name ?? 'N/A' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $contract->months }} Months
                                </td>

                                <td>
                                    <span class="fw-bold text-success">
                                        {{ number_format(
                                            $currency == 'USD'
                                            ? $contract->total_amount
                                            : $contract->total_amount_tzs,
                                            2
                                        ) }} {{ $currency }}
                                    </span>
                                </td>

                                <td>
                                    @php
                                        $now = \Carbon\Carbon::now();
                                        $end = \Carbon\Carbon::parse($contract->end_date);
                                    @endphp

                                    @if((int)$contract->status === 1)

                                        @if($now->diffInDays($end, false) > 31)
                                            <span class="badge bg-success">Current</span>

                                        @elseif($end->lt($now))
                                            <span class="badge bg-danger">Overdue</span>

                                        @else
                                            <span class="badge bg-warning text-dark">Almost Due</span>
                                        @endif

                                    @else
                                        <span class="badge bg-secondary">Moved Out</span>
                                    @endif
                                </td>

                            </tr>

                        @endif

                    @empty

                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No contracts found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>
                @endif
            </div>
        </div>

        @endisset

    </div>
</div>
@endsection

<style>
/* Select2 box */
.select2-container--default .select2-selection--multiple {
    min-height: 38px !important;
    height: 38px !important;
    display: flex !important;
    align-items: center !important;
    overflow: hidden;
}

/* Center text */
.select2-container .select2-selection__rendered {
    width: 100%;
    text-align: center;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    line-height: 38px !important;
    padding-left: 10px !important;
    padding-right: 10px !important;
}

/* Hide individual tags */
.select2-selection__choice {
    display: none !important;
}
</style>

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
$(document).ready(function () {

    $('#structures').select2({
        placeholder: 'Select Structures',
        width: '100%',
        closeOnSelect: false
    });

    function updateStructuresText() {

        let selected = $('#structures').val() || [];
        let totalStructures = $('#structures option:not([value="all"])').length;

        if (selected.length === 0) {

            $('.select2-selection__rendered').text('Select Structures');

        } else if (
            selected.includes('all') ||
            selected.filter(v => v !== 'all').length === totalStructures
        ) {

            $('.select2-selection__rendered').text('All Structures');

        } else {

            $('.select2-selection__rendered').text(
                selected.filter(v => v !== 'all').length +
                ' Structure(s)'
            );
        }
    }

    $('#structures').on('change', function () {

    let selected = $(this).val() || [];

    // User selected "All Structures"
    if (selected.includes('all')) {

        let allValues = [];

        $('#structures option').each(function () {

            let value = $(this).val();

            // Skip the "all" option itself
            if (value !== 'all') {
                allValues.push(value);
            }
        });

        // Select all structure IDs
        $(this).val(allValues).trigger('change.select2');

        selected = allValues;
    }

    updateStructuresText();
});

    updateStructuresText();
});
</script>
@endsection
