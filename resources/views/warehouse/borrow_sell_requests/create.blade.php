@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu yêu cầu xuất bán hàng mượn
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.borrow_sell_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Gửi
        </button>
        <a href="{{ route('borrowSellRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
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
@include('partials.classes.warehouse.BorrowSellRequestProductDetail')
@include('partials.classes.warehouse.BorrowSellRequestProduct')
@include('partials.classes.warehouse.BorrowSellRequestTab')
@include('partials.classes.warehouse.BorrowSellRequestTabProduct')
@include('partials.classes.warehouse.BorrowSellRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = BORROW_SELL_TYPES;
    $scope.loading = {};
    $scope.form = new BorrowSellRequest({});
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('firm_contract')) {
        $scope.form.firm_contract_id = urlParams.get('firm_contract');
        $scope.form.contractable_id = urlParams.get('firm_contract');
        $scope.form.contractable_type = '{!! addslashes(\App\Model\Sale\Firm\Contract\FirmContract::class) !!}';
    } else if (urlParams.get('wr_service_contract')) {
        $scope.form.wr_service_contract_id = urlParams.get('wr_service_contract');
        $scope.form.contractable_id = urlParams.get('wr_service_contract');
        $scope.form.contractable_type = '{!! addslashes(\App\Model\Customers\WrServiceContract::class) !!}';
    }

    $scope.selectVatPercent = function () {
        $scope.form.firm_contract_tab_selected = $scope.form.firm_contract_tabs_original.filter(t => t.vat_percent == $scope.form.firm_tab_vat_percent)
        if ($scope.form.firm_contract_tab_selected.length === 1) {
            $scope.form.firm_tab_ids = [$scope.form.firm_contract_tab_selected[0].id]
            getParentInfo();
        }
    }

    getParentInfo();

    function getParentInfo() {
        $scope.form.products = null;
        $scope.form.product_export_requests = [];
        let url;
        if ($scope.form.firm_contract_id) {
            url = "/admin/sale/firm-contracts/" + $scope.form.firm_contract_id + "/getDataForBorrowSell";
        } else if ($scope.form.wr_service_contract_id) {
            url = "/admin/customer-care/warranty_repair_contracts/" + $scope.form.wr_service_contract_id + "/getDataForBorrowSell";
        }
        if (url) {
            sendRequest({
                type: 'GET',
                url,
                data: {
                    tab_ids: $scope.form.firm_tab_ids,
                },
                success: function(response) {
                    if (response.success) {
                        $scope.form.contract = response.data;
                        if ($scope.form.firm_tab_ids && $scope.form.firm_tab_ids.length) {
                            $scope.is_liquidation = $scope.form.contract.type === 4;
                        } else if (response.data.vat_percent_options?.length === 1) {
                            $scope.form.firm_tab_vat_percent = response.data.vat_percent_options[0];
                            $scope.selectVatPercent()
                        }
                    }
                }
            }, $scope);
        }
    }

    $scope.getParentInfo = getParentInfo;

    $scope.searchAllContract = new BaseSearchModal({
        title: "Hợp đồng/Đơn hàng",
        ajax: {
            url: "{!! route('searchContract') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'can_export';
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'contract_type', title: "Loại hợp đồng"},
            {data: 'contract_code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng", width: "300px"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"}
        ],
        search_columns: [
            {
                data: 'contract_type', search_type: "select", placeholder: "Loại hợp đồng",
                column_data: [
                    {id: 1, name: 'Hợp đồng'},
                    {id: 2, name: 'Đơn hàng'},
                    {id: 3, name: 'Hợp đồng nguyên tắc'},
                    {id: 4, name: 'Hợp đồng thúc đẩy bán'},
                    {id: 5, name: 'Đơn hàng thúc đẩy bán'},
                    {id: 6, name: 'Phụ lục bổ sung'},
                    // {id: 7, name: 'Phụ lục HĐNT'},
                    {id: 'services', name: 'Hợp đồng gói dịch vụ'},
                    {id: 'projects', name: 'Hợp đồng dự án'},
                    {id: 'wr_service_contract', name: 'Hợp đồng dịch vụ BH - SC'},
                    {id: 'firm', name: 'Hợp đồng hãng'},
                ]
            },
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
        ],
        in_modal: true
    }, function (obj) {
        $scope.chooseContract(obj);
    }, {size: 'large'})

    $scope.chooseContract = function(contract) {
        swal({
            title: "Nếu bạn thay đổi hợp đồng các hàng hóa hiện có sẽ bị thay thế!",
            text: "Bạn có chắc chắn muốn thay đổi?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.contractable_id = contract.contract_costable_id;
                $scope.form.contractable_type = contract.contract_costable_type;
                if (contract.request_type === 'firm') {
                    $scope.form.contract = {};
                    $scope.form.firm_contract_id = contract.id;
                } else if (contract.request_type === 'wr_service_contract') {
                    $scope.form.contract = {};
                    $scope.form.wr_service_contract_id = contract.id;
                }
                getParentInfo();
                $scope.searchAllContract.close();
                $scope.$applyAsync();
            }
        })
    };

    $scope.submit = function(status = 2, check_over_limit_export = true, type_over_limit_export = '') {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data.check_over_limit_export = check_over_limit_export;
        data.type_over_limit_export = type_over_limit_export;
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowSellRequest.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowSellRequest.index') }}?type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    if (response.type == 'over_limit_export_customer' || response.type == 'over_limit_export_employee') {
                        swal({
                            title: "Xác nhận!",
                            text: response.message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: true
                        }, function (isConfirm) {
                            if (isConfirm) {
                                $scope.submit(10, false, response.type == 'over_limit_export_customer' ? 'customer' : 'employee');
                            }
                        })
                    }
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    @include('warehouse.borrow_sell_requests.formJs')
})
</script>
@endsection
