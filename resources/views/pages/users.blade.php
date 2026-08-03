@extends('index')

@php
// $users = App\User::all();
@endphp

@section('title')
Home
@endsection

@section('head')


@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="display" id="my_data_table">
          <thead>
            <tr>
              <th>Name</th>
              <th>Date</th>
              <th>Quantity</th>
              <th>Value</th>
              <th>Rate</th>
              <th>
                <div class="setting-list">
                  <ul class="list-unstyled setting-option">
                    <li>
                      <div class="setting-primary"><i class="icon-settings"> </i></div>
                    </li>
                    <li><i class="view-html fa fa-code font-primary"></i></li>
                    <li><i class="icofont icofont-maximize full-card font-primary"></i></li>
                    <li><i class="icofont icofont-minus minimize-card font-primary"></i></li>
                    <li><i class="icofont icofont-refresh reload-card font-primary"></i></li>
                    <li><i class="icofont icofont-error close-card font-primary"></i></li>
                  </ul>
                </div>
              </th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>
                <div class="media">
                  <img class="img-fluid rounded-circle" src="http://localhost/pms/assets/images/dashboard/product-1.png" alt="" data-original-title="" title="">
                  <div class="media-body">
                    <span>Yellow New Nike shoes</span>
                  </div>
                </div>
              </td>
              <td>
                <p>16 August</p>
              </td>
              <td>
                <p>54146</p>
              </td>
              <td>
                <img class="img-fluid" src="http://localhost/pms/assets/images/dashboard/graph-1.png" alt="" data-original-title="" title="">
              </td>
              <td>
                <p>$210326</p>
              </td>
              <td>
                <p>Done</p>
              </td>
            </tr>
            <tr>
              <td>
                <div class="media">
                  <img class="img-fluid rounded-circle" src="http://localhost/pms/assets/images/dashboard/product-2.png" alt="" data-original-title="" title="">
                  <div class="media-body">
                    <span>Sony Brand New Headphone</span>
                  </div>
                </div>
              </td>
              <td>
                <p>2 October</p>
              </td>
              <td>
                <p>32015</p>
              </td>
              <td>
                <img class="img-fluid" src="http://localhost/pms/assets/images/dashboard/graph-2.png" alt="" data-original-title="" title="">
              </td>
              <td>
                <p>$548526</p>
              </td>
              <td>
                <p>Done</p>
              </td>
            </tr>
            <tr>
              <td>
                <div class="media">
                  <img class="img-fluid rounded-circle" src="http://localhost/pms/assets/images/dashboard/product-3.png" alt="" data-original-title="" title="">
                  <div class="media-body">
                    <span>Beautiful Golden Tree plant</span>
                  </div>
                </div>
              </td>
              <td>
                <p>21 March</p>
              </td>
              <td>
                <p>12548</p>
              </td>
              <td>
                <img class="img-fluid" src="http://localhost/pms/assets/images/dashboard/graph-3.png" alt="" data-original-title="" title="">
              </td>
              <td>
                <p>$589565</p>
              </td>
              <td>
                <p>Done</p>
              </td>
            </tr>
            <tr>
              <td>
                <div class="media">
                  <img class="img-fluid rounded-circle" src="http://localhost/pms/assets/images/dashboard/product-4.png" alt="" data-original-title="" title="">
                  <div class="media-body">
                    <span>Marco M Kely Handbeg</span>
                  </div>
                </div>
              </td>
              <td>
                <p>31 December</p>
              </td>
              <td>
                <p>15495</p>
              </td>
              <td>
                <img class="img-fluid" src="http://localhost/pms/assets/images/dashboard/graph-4.png" alt="" data-original-title="" title="">
              </td>
              <td>
                <p>$125424 </p>
              </td>
              <td>
                <p>Done</p>
              </td>
            </tr>
            <tr>
              <td>
                <div class="media">
                  <img class="img-fluid rounded-circle" src="http://localhost/pms/assets/images/dashboard/product-5.png" alt="" data-original-title="" title="">
                  <div class="media-body">
                    <span>Being Human Branded T-Shirt</span>
                  </div>
                </div>
              </td>
              <td>
                <p>26 January</p>
              </td>
              <td>
                <p>56625</p>
              </td>
              <td>
                <img class="img-fluid" src="http://localhost/pms/assets/images/dashboard/graph-5.png" alt="" data-original-title="" title="">
              </td>
              <td>
                <p>$112103</p>
              </td>
              <td>
                <p>Done</p>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
   </div>
@endsection

@section('scripts')


@endsection
