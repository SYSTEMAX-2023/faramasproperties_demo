@extends('index')

@php
    // $account_accounts = \Auth::user()->accounts()->pluck('id')->toArray();
    // $accounts = App\Models\Account::whereIn('id',$account_accounts)->get();
    $accounts = App\Models\Account::all();
@endphp

@section('title')
Account List
@endsection

@section('head')


@endsection
@section('content')

<div class="container-fluid">
    <div class="page-header">
        <div class="row">
            <div class="col-sm-6">
                <h3>Account List</h3>
            </div>
            @can('LANDLORD_ACCOUNT_CREATE')
            <div class="col-sm-6 right">
                <!-- Bookmark Start-->
                <button class="btn btn-outline-primary btn-sm iconic-btn todoitem" style="float: right" type="button"><a href="{{ route('account_create') }}"><i data-feather="plus-circle"></i>New Account</a></button>
                <!-- Bookmark Ends-->
                @endcan
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="display" id="my_data_table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Account Name</th>
                        <th>Account NO</th>
                        <th>Currency</th>
                        <th>FSP</th>
                        <th>Landlord</th>
                        <th>Date Created</th>
                        <th>Options</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accounts as $account)
                    <tr>
                        <td class="">{{$account->id}}</td>
                        <td class="">{{@$account->acc_name}}</td>
                        <td class="">{{@$account->acc_no}}</td>
                        <td class="">{{@$account->currency}}</td>
                        <td class="">{{@$account->fsp_name}}</td>
                        <td class="">{{@$account->landlord->name}}</td>
                        <td class="">{{@$account->created_at}}</td>
                        <td class="">                            
                            <a href="{{ route('account_view', $account->slug)}}"><i data-feather="eye" class="icon-eye"></i></a>
                            @can('LANDLORD_ACCOUNT_EDIT')
                            <a href="{{ route('account_edit', $account->slug)}}"><i data-feather="edit" class="icon-edit"></i></a>
                            @endcan
                            @can('LANDLORD_ACCOUNT_DELETE')
                            <a href="#" class="delete_icon" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="{{$account->id}}"> <i data-feather="delete" class="icon-delete"></i></a>
                            @endcan

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Vertically centered modal-->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Account Delete</h5>
                <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="delete_modal" action="{{ route('account_delete') }}" method="POST" style="display: none;">
                {{ csrf_field() }}
                <input type="hidden" id="account_id" name="account_id" value="">
            </form>

            <div class="modal-body">
                <h6 class="font-weight-semibold">Are you sure you want to delete this Account?</h6>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-primary" type="button" onclick="event.preventDefault(); document.getElementById('delete_modal').submit();">Delete Account</button>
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
        $("#account_id").val(data);
    });

</script>

@endsection
