@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Quản lý vận chuyến
@endsection

@section('content')
<div ng-controller="Contract">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Số hợp đồng</label>
                                <input type="text" class="form-control" ng-model="form.code" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Khách hàng</label>
                                <input type="text" class="form-control" ng-model="form.customer_name" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày lập</label>
                                <input class="form-control" ng-value="form.created_at | date:'dd/MM/yyyy'" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người lập</label>
                                <input class="form-control" ng-value="form.creator" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày hiệu lực</label>
                                <input class="form-control" ng-value="form.valid_date | date:'dd/MM/yyyy'" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người duyệt</label>
                                <input class="form-control" ng-value="form.valid_approver.info.fullname" disabled>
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
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border table-hover">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Phiếu xuất hàng</th>
                                <th>Xe</th>
                                <th>Sở hữu xe</th>
                                <th>Lái xe</th>
                                <th>Số km</th>
                                <th>Cước vận chuyển</th>
                                <th>Đối tượng chịu phí</th>
                                <th>NCC vận chuyển</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="d in form.details">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <a href="/admin/warehouse/product_exports/<% d.warehouse_export.product_export.id %>/show" target="_blank">
                                            <% d.warehouse_export.product_export.code %>
                                        </a>
                                    </td>
                                    <td><% d.vehicle.license_plate.name %></td>
                                    <td><% d.vehicle_owner %></td>
                                    <td><% d.driver_type %> - <% d.trip.driver_name %></td>
                                    <td class="text-center"><% d.warehouse_export.total_km_actual | number %></td>
                                    <td class="text-right"><% d.total_cost_transition | number %></td>
                                    <td>
                                        <div ng-if="d.payer_employee_amount > 0">
                                            <% form.creator %> - <% d.payer_employee_amount | my_number %>
                                        </div>
                                        <div ng-if="d.payer_company_amount > 0">
                                            <% d.payer_company.name %> - <% d.payer_company_amount | my_number %>
                                        </div>
                                    </td>
                                    <td><% d.vehicle_owner %></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Số lần vận chuyển
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.details.length"
                                type="text" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Tổng km
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.sum_km | my_number" type="text" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Tổng cước
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.sum_cost | my_number" type="text" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Cước vận chuyển trên hợp đồng
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.delivery_cost | my_number" type="text" disabled>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 offset-md-6 text-right">
                            Chênh lệch
                        </div>
                        <div class="col-md-3 p-b-5">
                            <input class="form-control text-right" ng-value="form.diff | my_number" type="text" disabled>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <hr>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.ContractDeliveryManageDetail')
@include('partials.classes.sale.ContractDeliveryManage')
<script>
app.controller('Contract', function($scope) {
    $scope.loading = {};
    $scope.form = new ContractDeliveryManage(@json($data));
})
</script>
@endsection
