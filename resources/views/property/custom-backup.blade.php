@extends('index')

@php
$property_categories = App\Models\Property::all();
$pfs = App\Models\PropertyFeature::all();
@endphp

@section('title')
Property List
@endsection

@section('head')

{{-- <link rel="stylesheet" type="text/css" href="{{ url('assets/css/datatables.css') }}"> --}}

<link rel="stylesheet" href="https://cdn3.devexpress.com/jslib/21.2.3/css/dx.light.css">


<style>
    #gridContainer {
        height: 440px;
    }

    .options {
        padding: 20px;
        margin-top: 20px;
        background-color: rgba(191, 191, 191, 0.15);
    }

    .caption {
        font-size: 18px;
        font-weight: 500;
    }

    .option {
        margin-top: 10px;
    }

    .option>span {
        margin-right: 10px;
    }

    .option>.dx-selectbox {
        display: inline-block;
        vertical-align: middle;
    }

</style>

@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Property List</h3>
            </div>
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button">
                    <a href="{{ route('property_create') }}">
                        <i data-feather="plus-circle"></i>New Property</a></button>
                <!-- Bookmark Ends-->
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <div class="demo-container">
            <div id="gridContainer"></div>
            <div class="options">
                <div class="caption">Options</div>
                <div class="option">
                    <span>Apply Filter</span>
                    <div id="useFilterApplyButton"></div>
                </div>
                <div class="option">
                    <div id="filterRow"></div>
                </div>
                <div class="option">
                    <div id="headerFilter"></div>
                </div>
            </div>
        </div>



    <!-- Vertically centered modal-->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Property Delete</h5>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="delete_modal" action="{{ route('property_delete') }}" method="POST" style="display: none;">
                    {{ csrf_field() }}
                    <input type="hidden" id="property_id" name="property_id" value="">
                </form>

                <div class="modal-body">
                    <h6 class="font-weight-semibold">Are you sure you want to delete this Property?</h6>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                        <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Property</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection

    @section('scripts')
    <script src="{{ url('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <!-- DevExtreme library -->
    <script type="text/javascript" src="https://cdn3.devexpress.com/jslib/21.2.3/js/dx.all.js"></script>
    <script src="{{ url('assets/js/datatable/datatables/datatable.custom.js') }}"></script>
    <script>
        $(".delete_icon").on('click', function() {
            var data = $(this).attr("data-id");
            $("#property_id").val(data);
        });

    </script>
    <script>


var req = new XMLHttpRequest();
req.responseType = 'json';
req.open('POST', 'http://localhost/pms/api/custom', true);
req.onload  = function() {
  var  orders = req.response;
   console.log(2, series_data)

   const dataGrid = $('#gridContainer').dxDataGrid({
                dataSource: orders
                , keyExpr: 'id'
                , columnsAutoWidth: true
                , showBorders: true
                , filterRow: {
                    visible: true
                    , applyFilter: 'auto'
                , }
                , searchPanel: {
                    visible: true
                    , width: 240
                    , placeholder: 'Search...'
                , }
                , headerFilter: {
                    visible: true
                , }
                , columns: [{
                        dataField: 'id'
                        , caption: 'ID'
                        , width: 140
                    }, {
                        dataField: 'name'
                        , caption: 'Name'
                        , width: 140
                    }
                    , {
                        dataField: 'category'
                        , caption: 'Category'
                        , width: 140
                    }
                    , {
                        dataField: 'type'
                        , caption: 'Type'
                        , width: 140
                    }
                    , {
                        dataField: 'lease'
                        , caption: 'Lease'
                        , width: 140
                    }
                    , {
                        dataField: 'structure'
                        , caption: 'Structure'
                        , width: 140
                    }
                    , {
                        dataField: 'floor'
                        , caption: 'Floor'
                        , width: 140
                    }
                    , {
                        dataField: 'area'
                        , caption: 'Area'
                        , width: 140
                    }
                    , {
                        dataField: 'selling_price'
                        , caption: 'Selling Price'
                        , width: 140
                    }
                    , {
                        dataField: 'rent_price'
                        , caption: 'Rent Price'
                        , width: 140
                    }
                    , {
                        dataField: 'status'
                        , caption: 'Status'
                        , width: 140
                    }
                    , {
                        dataField: 'options'
                        , caption: 'Options'
                        , width: 140
                    }
                ]
            }).dxDataGrid('instance');

            const applyFilterTypes = [{
                key: 'auto'
                , name: 'Immediately'
            , }, {
                key: 'onClick'
                , name: 'On Button Click'
            , }];

            const applyFilterModeEditor = $('#useFilterApplyButton').dxSelectBox({
                items: applyFilterTypes
                , value: applyFilterTypes[0].key
                , valueExpr: 'key'
                , displayExpr: 'name'
                , onValueChanged(data) {
                    dataGrid.option('filterRow.applyFilter', data.value);
                }
            , }).dxSelectBox('instance');

            $('#filterRow').dxCheckBox({
                text: 'Filter Row'
                , value: true
                , onValueChanged(data) {
                    dataGrid.clearFilter();
                    dataGrid.option('filterRow.visible', data.value);
                    applyFilterModeEditor.option('disabled', !data.value);
                }
            , });

            $('#headerFilter').dxCheckBox({
                text: 'Header Filter'
                , value: true
                , onValueChanged(data) {
                    dataGrid.clearFilter();
                    dataGrid.option('headerFilter.visible', data.value);
                }
            , });

            function getOrderDay(rowData) {
                return (new Date(rowData.OrderDate)).getDay();
            }
};

var req = new XMLHttpRequest();
req.responseType = 'json';
req.open('POST', 'http://localhost/pms/api/custom', true);
req.onload  = function() {
  var  orders = req.response;
   console.log(2, series_data)
req.send(null);

        });


        const orders = [{
                id: '1'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '2'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '3'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '4'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '5'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            },{
                id: '1'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '2'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '3'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '4'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '5'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            },{
                id: '1'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '2'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '3'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '4'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
            , {
                id: '5'
                , name: 'name'
                , category: 'category'
                , type: 'type'
                , lease: 'lease'
                , structure: 'structure'
                , floor: 'floor'
                , area: 'area'
                , selling_price: 'selling_price'
                , rent_price: 'rent_price'
                , status: 'status'
                , options: 'options'
            }
        ];

    </script>

    @endsection
