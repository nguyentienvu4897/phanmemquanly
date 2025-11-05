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

                                <button class="btn btn-primary export-button" ng-click="export()">
                                    <i class="fa fa-file-excel-o"></i>
                                    Xuất excel
                                </button>
                            </div>


                        </div>
                    </div>
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Mã hàng</th>
                            <th rowspan="2">Tên hàng</th>
                            <th colspan="2">Theo HĐ</th>
                            <th colspan="2">Đã xuất</th>
                            <th colspan="2">Chưa xuất</th>
                            <th rowspan="2">Ngày xuất</th>
                            <th rowspan="2">Ngày bàn giao</th>
                            <th rowspan="2">Biên bản bàn giao</th>
                        </tr>
                        <tr>
                            <th>SL</th>
                            <th>Giá trị</th>
                            <th>SL</th>
                            <th>Giá trị</th>
                            <th>SL</th>
                            <th>Giá trị</th>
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
                            <td class="text-right"><% (product.exported_qty * product.exported_price) | number %></td>
                            <td class="text-right"><% contractType == 3 ? '-' : ((product.quantity - product.exported_qty) | number)  %></td>
                            <td class="text-right"><% contractType == 3 ? '-' : ((product.quantity * product.price - product.exported_qty * product.exported_price) | number) %></td>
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
            $scope.contract_id = null;
            $scope.contractType = 1;

            $scope.getExportSummary = function(contractId) {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('contract.getExportSummary', ['id' => 'contractId']) }}".replace('contractId', contractId),
                    success: function(response) {
                        if (response.success) {
                            $scope.export_products = response.data;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.searchContract = new BaseSearchModal({
                title: "Hợp đồng",
                ajax: {
                    url: "{!! route('contract.searchData') !!}",
                    data: function (d, context) {
                        DatatableSearchModal.mergeSearch(d, context);
                        d.type = 'contract-detail';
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
                const reg = /<a[^>]*>([^<]+)<\/a>/g
                $scope.contract_code = reg.exec(obj.code)[1];
                $scope.contractType = obj.type;
                $scope.getExportSummary(obj.id);
                $scope.contract_id = obj.id;
            })

            $scope.export = function (){
                if (!$scope.contract_code) {
                    toastr.warning('Chưa chọn hợp đồng');
                    return;
                }
                url = "{{route('saleReports.contractDetails.export', ['id' => 'contractId'] )}}".replace('contractId', $scope.contract_id);
                window.location.href = url;
            }
        })
    </script>
@endsection
