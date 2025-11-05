@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
Báo cáo phí vận chuyển theo hợp đồng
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
                                <label class="form-label">Chọn hợp đồng / đơn hàng</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group margin-bottom-10">
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="searchContract.open()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                    <input type="text" class="form-control" placeholder="Hợp đồng..."
                                        value="<% form.code %>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form">
                            <div class="form-group">
                                <label>Khách hàng</label>
                                <input type="text" class="form-control" ng-model="form.customer_name" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form">
                            <div class="form-group">
                                <label>Ngày lập</label>
                                <input class="form-control" ng-value="form.created_at | toDate | date:'dd/MM/yyyy'" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form">
                            <div class="form-group">
                                <label>Người lập</label>
                                <input class="form-control" ng-value="form.creator" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form">
                            <div class="form-group">
                                <label>Ngày hiệu lực</label>
                                <input class="form-control" ng-value="form.valid_date | date:'dd/MM/yyyy'" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form">
                            <div class="form-group">
                                <label>Người duyệt</label>
                                <input class="form-control" ng-value="form.valid_approver.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form">
                            <div class="text-right">
                                <a href="/admin/reports/<% form.id %>/printContractDelivery" class="btn btn-info">
                                    <i class ="fa fa-print"></i>   In
                                </a>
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
                    <div ng-if="form">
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
                                    <th>Công ty chịu</th>
                                    <th>Nhân viên chịu</th>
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
                                        <td class="text-right"><% d.payer_company_amount | my_number %></td>
                                        <td class="text-right"><% d.payer_employee_amount | my_number %></td>
                                        <td><% d.vehicle_owner %></td>
                                    </tr>
                                    <tr ng-if="form.details.length">
                                        <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                        <td class="text-center"><b><% form.sum_km | my_number %></b></td>
                                        <td class="text-right"><b><% form.sum_cost | my_number %></b></td>
                                        <td class="text-right"><b><% form.sum_company | my_number %></b></td>
                                        <td class="text-right"><b><% form.sum_employee | my_number %></b></td>
                                        <td></td>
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
                                Tổng cước vc thực tế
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
                    <div ng-if="!form">Chưa chọn hợp đồng</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ContractDeliveryManageDetail')
@include('partials.classes.sale.ContractDeliveryManage')
<script>
app.controller('Contract', function($scope) {
    $scope.loading = {};

    $scope.searchContract = new BaseSearchModal({
        title: "Hợp đồng",
        ajax: {
            url: "{!! route('contract.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseContract(obj);
    })

    $scope.chooseContract = function(parent) {
        $scope.form = null;
        sendRequest({
            type: 'GET',
            url: "/admin/contracts/" + parent.id + "/getDataForDeliveryManage",
            success: function(response) {
                if (response.success) {
                    $scope.form = new ContractDeliveryManage(response.data);
                    $scope.searchContract.close();
                }
            }
        }, $scope);
    };
})
</script>
@endsection
