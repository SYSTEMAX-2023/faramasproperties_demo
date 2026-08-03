@php
$notifications = App\Models\Notification::where('status', 1)->orderBy('id','desc')->get();
@endphp

@if(\Auth::user()->nauth == 0)
<script type="text/javascript">
    window.location = "{{ route('change_password') }}";//here double curly bracket
</script>
@endif

<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="PMS Property Management System. For managing Malls and Towers, Invoices, Vaccancy, etc.">
    <meta name="keywords" content="PMS, Property Management System, pms, Malls and Towers, Invoices, Vaccancy">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <title>PMS | @yield('title') </title>
    <!-- Google font-->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">
    <!-- Font Awesome-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/fontawesome.css') }}">
    <!-- ico-font-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/icofont.css') }}">
    <!-- Themify icon-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/themify.css') }}">
    <!-- Flag icon-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/flag-icon.css') }}">
    <!-- Feather icon-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/feather-icon.css') }}">
    <!-- Plugins css start-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/animate.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/chartist.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/date-picker.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/prism.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/vector-map.css') }}">
    <!-- Plugins css Ends-->
    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/bootstrap.css') }}">
    <!-- App css-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/style.css') }}">
    <link id="color" rel="stylesheet" href="{{ url('assets/css/color-1.css') }}" media="screen">
    <!-- Responsive css-->
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/responsive.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/jquery.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/fixedHeader.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/select2.css') }}">





    {{-- <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.3/css/jquery.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/fixedheader/3.2.0/css/fixedHeader.dataTables.min.css"> --}}
    @yield('head')
    <link rel="stylesheet" type="text/css" href="{{ url('assets/css/custom.css') }}">
    <style>
        .img-fluid {
  max-width: 70% !important;
  height: auto;
}
    </style>
</head>
<body class="body_classes">

    <!-- Loader starts-->
    <div class="loader-wrapper">
        <div class="theme-loader">
            <div class="loader-p"></div>
            
            
        </div>
    </div>
    <!-- Loader ends-->
    <!-- page-wrapper Start       -->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Page Header Start-->
        <div class="page-main-header">
            <div class="main-header-right row m-0">
                <div class="main-header-left">
                    <div class="logo-wrapper"><a href="{{ url('/') }}"><img class="img-fluid" src="{{ url('assets/images/logo/logo.png') }}" alt=""></a></div>
                    <div class="dark-logo-wrapper"><a href="{{ url('/') }}"><img class="img-fluid" src="{{ url('assets/images/logo/dark-logo.png') }}" alt=""></a></div>
                    <div class="toggle-sidebar"><i class="status_toggle middle" data-feather="align-center" id="sidebar-toggle"></i></div>
                </div>
                <div class="left-menu-header col">
                    <ul>
                        <li>
                            <form class="form-inline search-form">
                                <div class="search-bg"><i class="fa fa-search"></i>
                                    <input required  class="form-control-plaintext" placeholder="Search here.....">
                                </div>
                            </form><span class="d-sm-none mobile-search search-bg"><i class="fa fa-search"></i></span>
                        </li>
                    </ul>
                </div>
                <div class="nav-right col pull-right right-menu p-0">
                    <ul class="nav-menus">
                        <li><a class="text-dark" href="#!" onclick="javascript:toggleFullScreen()"><i data-feather="maximize"></i></a></li>
                        <li class="onhover-dropdown">
                            <a href="{{ route('change_password') }}"><div class="bookmark-box" data-bs-toggle="tooltip" data-bs-placement="top" title="" data-bs-original-title="Change Password"><i data-feather="lock"></i></div></a>
                        </li>

                        <li class="onhover-dropdown">
                            <div class="notification-box"><i data-feather="bell"></i><span class="dot-animated"></span></div>

                           @php
                           $i = 0;
                           @endphp
                                @foreach ($notifications as $n)
                                @can($n->notification_type->code)
                                @php
                                $i++
                                @endphp
                                @endcan
                                @endforeach

                            <ul class="notification-dropdown onhover-show-div">
                                <li>
                                    <p class="f-w-700 mb-0">You have {{ $i}} Notifications<span class="pull-right badge badge-primary badge-pill">{{$i }}</span></p>
                                </li>

                                @foreach ($notifications as $n)
                                @can($n->notification_type->code)
                                <li class="noti-secondary">
                                    <a href="{{ route('notification_view', $n->slug) }}">
                                        <div class="media"><span class="notification-bg bg-light-secondary"><i data-feather="check-circle"> </i></span>
                                            <div class="media-body">
                                                <p>{{ $n->title}}</p><span>{{ $n->created_at->diffForHumans(); }}</span>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                @endcan
                                @endforeach


                            </ul>
                        </li>
                        <li>
                            <div class="mode"><i class="fa fa-moon-o"></i></div>
                        </li>
                        <li class="onhover-dropdown p-0">
                            <button class="btn btn-primary-light" type="button"><a href="{{ route('logout') }}"><i data-feather="log-out"></i>Log out</a></button>
                        </li>
                    </ul>
                </div>
                <div class="d-lg-none mobile-toggle pull-right w-auto"><i data-feather="more-horizontal"></i></div>
            </div>
        </div>
        <!-- Page Header Ends                              -->
        <!-- Page Body Start-->
        <div class="page-body-wrapper sidebar-icon">
            <!-- Page Sidebar Start-->
            @include('includes.nav')
            <!-- Page Sidebar Ends-->
            <div class="page-body">
                <!-- Container-fluid starts-->
                @yield('content')

                <!-- Container-fluid Ends-->

                 <!-- Vertically centered modal-->
<div class="modal fade" id="cancelModal" tabindex="-1" role="dialog" aria-labelledby="cancelModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="cancel_modal" action="#" method="GET" style="display: none;">
  
            </form>
  
            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to Cancel this operation</h6>
               
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">No</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); history.back();">Yes, Cancel</button>
                </div>
            </div>
        </div>
    </div>
  </div>
            </div>
            <!-- footer start-->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6 footer-copyright">
                            <p class="mb-0">Copyright {{Carbon\Carbon::now()->format('Y')}} © FARAMAS All rights reserved</p>
                        </div>
                        <div class="col-md-6">
                            <p class="pull-right mb-0">Hand crafted & made with <i class="fa fa-heart font-secondary"></i></p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    <!-- latest jquery-->
    <script src="{{ url('assets/js/jquery-3.5.1.min.js') }}"></script>

    <!-- feather icon js-->
    <script src="{{ url('assets/js/icons/feather-icon/feather.min.js') }}"></script>
    <script src="{{ url('assets/js/icons/feather-icon/feather-icon.js') }}"></script>
    <!-- Sidebar jquery-->
    <script src="{{ url('assets/js/sidebar-menu.js') }}"></script>
    <script src="{{ url('assets/js/config.js') }}"></script>
    <!-- Bootstrap js-->
    <script src="{{ url('assets/js/bootstrap/popper.min.js') }}"></script>
    <script src="{{ url('assets/js/bootstrap/bootstrap.min.js') }}"></script>
    <!-- Plugins JS start-->
    <script src="{{ url('assets/js/chart/chartist/chartist.js') }}"></script>
    <script src="{{ url('assets/js/chart/chartist/chartist-plugin-tooltip.js') }}"></script>
    <script src="{{ url('assets/js/chart/knob/knob.min.js') }}"></script>
    <script src="{{ url('assets/js/chart/knob/knob-chart.js') }}"></script>
    <script src="{{ url('assets/js/chart/apex-chart/apex-chart.js') }}"></script>
    <script src="{{ url('assets/js/chart/apex-chart/stock-prices.js') }}"></script>
    <script src="{{ url('assets/js/prism/prism.min.js') }}"></script>
    <script src="{{ url('assets/js/clipboard/clipboard.min.js') }}"></script>
    <script src="{{ url('assets/js/counter/jquery.waypoints.min.js') }}"></script>
    <script src="{{ url('assets/js/counter/jquery.counterup.min.js') }}"></script>
    <script src="{{ url('assets/js/counter/counter-custom.js') }}"></script>
    <script src="{{ url('assets/js/custom-card/custom-card.js') }}"></script>
    <script src="{{ url('assets/js/notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-us-aea-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-uk-mill-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-au-mill.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-chicago-mill-en.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-in-mill.js') }}"></script>
    <script src="{{ url('assets/js/vector-map/map/jquery-jvectormap-asia-mill.js') }}"></script>
    <script src="{{ url('assets/js/dashboard/default.js') }}"></script>
    <script src="{{ url('assets/js/notify/index.js') }}"></script>
    <script src="{{ url('assets/js/datepicker/date-picker/datepicker.js') }}"></script>
    <script src="{{ url('assets/js/datepicker/date-picker/datepicker.en.js') }}"></script>
    <script src="{{ url('assets/js/datepicker/date-picker/datepicker.custom.js') }}"></script>
    <script src="{{ url('assets/js/tooltip-init.js') }}"></script>
    <script src="{{ url('assets/js/tooltip-init.js') }}"></script>
    <script src="{{ url('assets/js/tooltip-init.js') }}"></script>
    <script src="{{ url('assets/js/select2/select2.full.min.js') }}"></script>
    <script src="{{ url('assets/js/select2/select2-custom.js') }}"></script>

    <script src="{{ url('assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            // Setup - add a text input to each footer cell
            $('#my_data_table thead tr')
                .clone(true)
                .addClass('filters')
                .appendTo('#my_data_table thead');

            var table = $('#my_data_table').DataTable({
                "lengthMenu": [ 15, 25, 50, 75, 100 ],
                "order": [[ 0, "desc" ]],
                // "scrollY": "200px"
                // , "scrollCollapse": true
                // , "paging": false
                orderCellsTop: true
                , fixedHeader: true
                , initComplete: function() {
                    var api = this.api();

                    // For each column
                    api
                        .columns()
                        .eq(0)
                        .each(function(colIdx) {
                            // Set the header cell to contain the input element
                            var cell = $('.filters th').eq(
                                $(api.column(colIdx).header()).index()
                            );
                            var title = $(cell).text();
                            $(cell).html('<input type="text" placeholder="' + title + '" />');

                            // On every keypress in this input
                            $(
                                    'input'
                                    , $('.filters th').eq($(api.column(colIdx).header()).index())
                                )
                                .off('keyup change')
                                .on('keyup change', function(e) {
                                    e.stopPropagation();

                                    // Get the search value
                                    $(this).attr('title', $(this).val());
                                    var regexr = '({search})'; //$(this).parents('th').find('select').val();

                                    var cursorPosition = this.selectionStart;
                                    // Search the column for that value
                                    api
                                        .column(colIdx)
                                        .search(
                                            this.value != '' ?
                                            regexr.replace('{search}', '(((' + this.value + ')))') :
                                            ''
                                            , this.value != ''
                                            , this.value == ''
                                        )
                                        .draw();

                                    $(this)
                                        .focus()[0]
                                        .setSelectionRange(cursorPosition, cursorPosition);
                                });
                        });
                }
            , });
        });

    </script>

    <script>
        $('input[required]').prev('label').append('<span style="color: red"> *</span>');
        $('select[required]').prev('label').append('<span style="color: red"> *</span>');
        $('textarea[required]').prev('label').append('<span style="color: red"> *</span>');
    </script>



    @yield('scripts')


    <!-- Plugins JS Ends-->
    <!-- Theme js-->
    <script src="{{ url('assets/js/script.js') }}"></script>
    <!-- login js-->
    <!-- Plugin used-->

</body>
</html>
