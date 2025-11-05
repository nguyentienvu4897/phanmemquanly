@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Tạo phiếu xuất hàng
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_exports.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit || !form.can_submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Duyệt
        </button>
        <a href="{{ route('productExport.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.JoinExportRequestProductRecipe')
@include('partials.classes.warehouse.JoinExportRequestProduct')
@include('partials.classes.warehouse.JoinExportRequest')
@include('partials.classes.warehouse.ProductExportLotAccounting')
@include('partials.classes.warehouse.ProductExportLot')
@include('partials.classes.warehouse.ProductExportTabProduct')
@include('partials.classes.warehouse.ProductExportTab')
@include('partials.classes.warehouse.ProductExport')
@include('partials.classes.sale.SupportAccounting')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new ProductExport({account_debt:631, account_has: 1541}, {mode: 'create', scope: $scope});
    $scope.types = EXPORT_TYPES;
    $scope.payer_types = PAYER_TYPES;
    $scope.has_form_approve = false;
    $scope.employees = @json($employees);
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);
    $scope.accounts_s = @json($account_s);
    $scope.accounts = @json($accounts);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    $scope.arrangeDeliveries = @json($arrangeDeliveries);

    const urlParams = new URLSearchParams(window.location.search);

    $scope.change = function(value) {
        let delivery = $scope.arrangeDeliveries.find(function(val) { return val.id == value; });
        $scope.form.arrange_delivery.price = delivery ? delivery.company_price.toLocaleString('en') : '0';
    }

    if (urlParams.get('warehouse_export_id')) {
        $scope.form.warehouse_export.id = urlParams.get('warehouse_export_id');
    }

    if (urlParams.get('product_export_request_id')) {
        $scope.form.product_export_request.id = urlParams.get('product_export_request_id');
    }

    if (urlParams.get('join_export_request_id')) {
        $scope.form.type = 9;
        $scope.form.join_export_request.id = urlParams.get('join_export_request_id');
    }

    getParentInfo();

    function getParentInfo() {
        if (!$scope.form.warehouse_export.id && !$scope.form.product_export_request.id && !$scope.form.join_export_request.id) return;
        $scope.form.products = null;
        if ($scope.form.warehouse_export && $scope.form.warehouse_export.id) {
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/warehouse_exports/" + $scope.form.warehouse_export.id + "/getDataForProductExport",
                success: function(response) {
                    if (response.success) {
                        $scope.form.warehouse_export = response.data;
                        $scope.form.export_request_department = response.data.export_request_department;
                        $scope.form.export_requester = response.data.export_requester;
                        $scope.form.export_requester_id = response.data.export_requester_id;
                        $scope.form.employee_create_contract = response.data.employee_create.info
                        $scope.form.attachments = response.data.attachments
                        if ($scope.form.type == 4) {
                            $scope.form.contract_code = response.data.contract_code;
                            $scope.form.contract_type = response.data.contract_type;
                            $scope.form.contract_id = response.data.contract_id;
                            $scope.form.supplier_code = response.data.supplier_code;
                            $scope.form.supplier_name = response.data.supplier_name;
                        }
                        if ($scope.form.type == 9 || $scope.form.type == 10) {
                            $scope.form.account_debt = 1541;
                        }

                        if (response.data_approve) {
                            $scope.has_form_approve = true;
                            $scope.form_approve = new SupportAccounting(response.data_approve);
                            $scope.isPreview = true;
                        }
                        $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getByCompany()).filter(val => val.warehouse_id == $scope.form.warehouse_id);
                        calculatePayerType();
                        $scope.form.calculatePrepickQty();

                        setTimeout(() => {
                            $('.arrange-delivery-rent-type').val($scope.form.arrange_delivery.rent_type).trigger('change');
                            $('.arrange-delivery-arrange-type').val($scope.form.arrange_delivery.arrange_type).trigger('change');
                            $('.arrange-delivery-supplier-id').val($scope.form.arrange_delivery.supplier_id).trigger('change');
                        },1)

                        if($scope.form.arrange_delivery.rent_type) {
                            // mặc định tài khoản nợ = 6428
                            $scope.form.arrange_delivery.account = 6428;
                            setTimeout(() => {
                                $('.arrange-delivery-account').val($scope.form.arrange_delivery.account).trigger('change');
                            },1)

                        } else {
                            $scope.form.arrange_delivery.account = null;
                            setTimeout(() => {
                                $('.arrange-delivery-account').val($scope.form.arrange_delivery.account).trigger('change');
                            },1)
                        }



                        $("#searchRequest").modal('hide');
                    }
                }
            }, $scope);

        }
        if ($scope.form.product_export_request && $scope.form.product_export_request.id) {
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/product_export_requests/" + $scope.form.product_export_request.id + "/getDataForProductExport",
                success: function(response) {
                    if (response.success) {
                        $scope.form.product_export_request = response.data;
                        $scope.form.export_request_department = response.data.export_request_department;
                        $scope.form.export_requester = response.data.export_requester;
                        $scope.form.export_requester_id = response.data.export_requester_id;
                        $scope.form.employee_create_contract = response.data.employee_create.info
                        if ($scope.form.type == 4) {
                            $scope.form.contract_code = response.data.contract_code;
                            $scope.form.contract_type = response.data.contract_type;
                            $scope.form.contract_id = response.data.contract_id;
                            $scope.form.supplier_code = response.data.supplier_code;
                            $scope.form.supplier_name = response.data.supplier_name;
                        }

                        if (response.data.data_approve) {
                            $scope.has_form_approve = true;
                            $scope.form_approve = new SupportAccounting(response.data.data_approve);
                            $scope.isPreview = true;
                        }
                        $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getByCompany()).filter(val => val.is_import_export_direct);
                        calculatePayerType();
                        $scope.form.calculatePrepickQty();
                        console.log($scope.form);

                        $("#searchRequest").modal('hide');
                    }
                }
            }, $scope);
        }
        if ($scope.form.join_export_request && $scope.form.join_export_request.id) {
            sendRequest({
                type: 'GET',
                url: "/admin/warehouse/join_export_requests/" + $scope.form.join_export_request.id + "/getDataForWarehouseExportRequest",
                success: function(response) {
                    if (response.success) {
                        $scope.form.join_export_request = response.data;
                        $scope.form.account_debt = 1541;
                        $scope.form.export_request_department = response.data.export_request_department;
                        $scope.form.export_requester = response.data.export_requester;
                        $scope.form.export_requester_id = response.data.export_requester_id;
                        $scope.form.employee_create_contract = response.data.employee_create.info

                        $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getByCompany()).filter(val => val.is_import_export_direct);
                        calculatePayerType();
                        $("#searchRequest").modal('hide');
                    }
                }
            }, $scope);
        }

    }

    $scope.trustAsHtml = function(html) {
        return $sce.trustAsHtml(html);
    };

    $scope.clearParent = function() {
        $scope.form.clearParent();
    };

    @include('warehouse.product_exports.formJs')

    $scope.submit = function(status = 3) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        if ($scope.has_form_approve) {
            data = {...data, ...$scope.form_approve.submit_data}
        }
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('productExport.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    if (response.redirect) window.location.href = response.redirect;
                    else window.location.href = "{{ route('productExport.all') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;

                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.chooseRequest = function(id) {
        $scope.form.warehouse_export.id = id;
        getParentInfo();
    };

    $scope.searchWarehouseExport = new BaseSearchModal({
        title: "Phiếu xuất kho",
        ajax: {
            url: "{!! route('warehouseExport.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'approve';
                d.status = 2;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    }, function(obj) {
        $scope.chooseRequest(obj.id);
    })

    function calculatePayerType() {
        if ($scope.form.has_delivery) {
            if ($scope.form.warehouse_export.total_km_actual <= 30) $scope.form.payer_type = 2;
            else {
                if ($scope.form.contract && $scope.form.contract.delivery_cost > 0) $scope.form.payer_type = 2;
                else $scope.form.payer_type = 1;
            }
        }
    }

    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: `/admin/warehouse/warehouse_exports/${$scope.form.warehouse_export.id}/deleteFile`,
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, $scope);
            }
        })
    }
})
</script>
@endsection
