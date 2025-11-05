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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu hủy hàng giữ</label>
                                <input type="text" class="form-control" placeholder="Yêu cầu hủy hàng giữ..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người yêu cầu</label>
                                <input type="text" class="form-control" value="<% form.parent.employee_create.info.fullname %>" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.customer.fullname %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <b>Kho: </b><% form.warehouse.name %>
                            </div>
                        </div>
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
                                <th colspan="2" class="text-center">Số lượng</th>
                                <th rowspan="2">Đơn vị tính</th>
                            </tr>
                            <tr>
                                <th class="text-center">Yêu cầu hủy</th>
                                <th class="text-center">Duyệt hủy</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td class="text-center"><% product.request_qty | number %></td>
                                <td class="text-center"><% product.qty %></td>
                                <td><% product.unit_name %></td>
                            </tr>
                        </tbody>
                    </table>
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
@include('partials.classes.warehouse.PrepickCancelDetail')
@include('partials.classes.warehouse.PrepickCancel')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.form = new PrepickCancel(@json($data));
})
</script>
@endsection
