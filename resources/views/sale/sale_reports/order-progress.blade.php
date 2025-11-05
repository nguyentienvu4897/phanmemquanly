@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Báo cáo chi tiết thực hiện hợp đồng
@endsection

@section('content')
    <div class="row" ng-controller="saleReport">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4">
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
                                           value="<% contract_code %>" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="3">STT</th>
                            <th rowspan="3">Mã hàng</th>
                            <th rowspan="3">Tên hàng</th>
                            <th rowspan="3">SL ký HĐ</th>
                            <th rowspan="3">SL xuất giữ</th>
                            <th colspan="5">Đặt hàng</th>
                        </tr>
                        <tr>
                            <th rowspan="2">SL yêu cầu</th>
                            <th rowspan="2">SL XNK chưa đặt</th>
                            <th colspan="2">SL XNK đã đặt</th>
                            <th rowspan="2">Dự kiến ngày về</th>
                        </tr>
                        <tr>
                            <th>SL hàng đã về</th>
                            <th>SL hàng chưa về</th>
                        </tr>
                        </thead>
                        <tbody ng-cloak>
                        <tr ng-repeat="product in export_products">
                            <td><% $index + 1 %></td>
                            <td><% product.code %></td>
                            <td><% product.product_name %></td>
                            <td class="text-right"><% product.quantity| number  %></td>
                            <td class="text-right"><% (product.quantity * product.price) | number %></td>
                            <td class="text-right"><% product.exported_qty| number  %></td>
                            <td class="text-right"><% (product.exported_qty * product.price) | number %></td>
                            <td class="text-right"><% (product.quantity - product.exported_qty) | number  %></td>
                            <td class="text-right"><% (product.quantity * product.price - product.exported_qty * product.price) | number %></td>
                            <td><% product.approved_times ? product.approved_times.join(', ') : '' %></td>
                            <td></td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        app.controller('saleReport', function ($scope, $http, $sce, $rootScope) {
            $scope.export_products = [];
            $scope.contract_code = null;

            $scope.getExportSummary = function(contractId) {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('saleReports.orderProgressData') }}",
                    success: function(response) {
                        if (response.success) {
                            $scope.export_products = response.data;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };
            $scope.getExportSummary();
        })
    </script>
@endsection
