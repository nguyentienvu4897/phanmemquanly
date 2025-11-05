@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu hủy hàng giữ: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <b>Cho nhân viên: </b><% form.employee_cancel.info.code + ' - ' + form.employee_cancel.info.fullname || '_____' %>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <b>Ghi chú: </b><% form.note || '_____' %>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th rowspan="2">Khách hàng</th>
                            <th colspan="2" class="text-center">Số lượng</th>
                        </tr>
                        <tr>
                            <th class="text-center">Duyệt hủy</th>
                            <th>Đơn vị tính</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr ng-repeat-start="product in form.products">
                            <td class="v-align-middle text-center" rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                            <td class="v-align-middle" rowspan="<% product.rowspan %>">
                                <div><% product.product_name %></div>
                            </td>
                            <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                            <td rowspan="<% product.rowspan %>"><% product.product_code %></td>
                            <td rowspan="<% product.rowspan %>"><% product.brand_name %>
                            </td>
                        </tr>
                        <tr ng-repeat="customer in product.customers">
                            <td>
                                <% customer.customer.fullname %>
                            </td>
                            <td>
                               <% customer.qty %>
                            </td>

                            <td>
                                <% customer.unit_name %>
                            </td>
                        </tr>

                        <tr ng-repeat-end></tr>


                        <tr ng-if="!form.products.length">
                            <td colspan="10">Không có hàng hóa</td>
                        </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('prepickCancel.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.AccountingPrepickCancelDetail')
@include('partials.classes.warehouse.AccountingPrepickCancelDetailCustomer')
@include('partials.classes.warehouse.AccountingPrepickCancel')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.form = new AccountingPrepickCancel(@json($data));
})
</script>
@endsection
