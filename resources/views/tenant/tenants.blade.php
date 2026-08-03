@extends('index')

@php
$tenants = App\Models\Tenant::tenants()->get();
@endphp

@section('title')
Tenant List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-sm-6">
          <h3>Tenant List</h3>
        </div>
        <div class="col-sm-6 right">
          <!-- Bookmark Start-->
           <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('tenant_create') }}"><i data-feather="plus-circle"></i>New Tenant</a></button>
          <!-- Bookmark Ends-->
        </div>
      </div>
    </div>
  </div>

<div class="card">
    <div class="card-body">
      <div class="table-responsive">
        {{-- <table class="display" id="my_data_table"> --}}
            <table id="example" class="display" style="width:100%">
          <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
              <th>TenantGroup</th>
              <th>Date Created</th>
              <th>Options</th>
            </tr>
          </thead>
          <tbody>
                @foreach($tenants as $tenant)
                <tr>
                    <td class="">{{$tenant->id}}</td>
                    <td class="">{{$tenant->name}}</td>
                    <td class="">{{$tenant->tenantgroup->name}}</td>
                    <td class="">{{$tenant->created_at}}</td>
                    <td class="">
                        <a href="{{ route('tenant_edit', $tenant->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                        <a href="#" class="delete_icon"  data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$tenant->id}}">  <i data-feather="delete" class="icon-delete"></i></a>
                    </td>
                </tr>
                @endforeach
          </tbody>
        </table>
      </div>
    </div>
   </div>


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
            <button class="btn btn-primary" type="button"  onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Tenant</button>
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
<script>
    $(document).ready(function () {
    // Setup - add a text input to each footer cell
    $('#example thead tr')
        .clone(true)
        .addClass('filters')
        .appendTo('#example thead');

    var table = $('#example').DataTable({
        orderCellsTop: true,
        fixedHeader: true,
        initComplete: function () {
            var api = this.api();

            // For each column
            api
                .columns()
                .eq(0)
                .each(function (colIdx) {
                    // Set the header cell to contain the input element
                    var cell = $('.filters th').eq(
                        $(api.column(colIdx).header()).index()
                    );
                    var title = $(cell).text();
                    $(cell).html('<input type="text" placeholder="' + title + '" />');

                    // On every keypress in this input
                    $(
                        'input',
                        $('.filters th').eq($(api.column(colIdx).header()).index())
                    )
                        .off('keyup change')
                        .on('keyup change', function (e) {
                            e.stopPropagation();

                            // Get the search value
                            $(this).attr('title', $(this).val());
                            var regexr = '({search})'; //$(this).parents('th').find('select').val();

                            var cursorPosition = this.selectionStart;
                            // Search the column for that value
                            api
                                .column(colIdx)
                                .search(
                                    this.value != ''
                                        ? regexr.replace('{search}', '(((' + this.value + ')))')
                                        : '',
                                    this.value != '',
                                    this.value == ''
                                )
                                .draw();

                            $(this)
                                .focus()[0]
                                .setSelectionRange(cursorPosition, cursorPosition);
                        });
                });
        },
    });
});
</script>

@endsection
