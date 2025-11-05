@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập hàng: {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_imports.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit || !form.allocated_complete">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit || !form.allocated_complete">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Duyệt
        </button>
        <a href="{{ route('productImport.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.order.BuyContractFastDelivery2')
@include('partials.classes.warehouse.OrderImportContractCost')
@include('partials.classes.warehouse.OrderImportContract')
@include('partials.classes.warehouse.SupplierImportCost')
@include('partials.classes.warehouse.PickUpCost')
@include('partials.classes.warehouse.InlandImportCost')
@include('partials.classes.warehouse.ForeignImportCost')
@include('partials.classes.warehouse.ForeignImportCostNotTax')
@include('partials.classes.warehouse.ProductImportLotAccounting')
@include('partials.classes.warehouse.ProductImportLotCustomer')
@include('partials.classes.warehouse.ProductImportLot')
@include('partials.classes.warehouse.ProductImportTabProduct')
@include('partials.classes.warehouse.ProductImportTab')
@include('partials.classes.warehouse.ProductImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new ProductImport(@json($data), {mode: 'edit'});
    $scope.employees = @json($employees);
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);
    $scope.accounts = @json($accounts);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    $scope.arrange_delivery_price = $scope.form.arrange_delivery.price;
    $scope.arrange_delivery_type = $scope.form.arrange_delivery.arrange_type;
    $scope.accounts_s = @json($accounts_s);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());

    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getByCompany());
    if (!$scope.form.is_import_direct) {
        $scope.accounting_warehouses = $scope.accounting_warehouses.filter(val => val.warehouse_id == $scope.form.warehouse_id);
    } else {
        $scope.accounting_warehouses = $scope.accounting_warehouses.filter(val => val.is_import_export_direct);
    }

    $scope.changeArrangeDelivery = function(value) {
        if (value != $scope.arrange_delivery_type) {
            $scope.form.arrange_delivery.price = $scope.arrangeDeliveries.find(val => val.id == value)?.company_price.toLocaleString('en') || 0;
        } else {
            $scope.form.arrange_delivery.price = $scope.arrange_delivery_price
        }
        $scope.form.syncPickUp();
    }

    $scope.submit = function(status = 3) {
        // validate prepick qty
        if ($scope.form.type == 11 && !$scope.form.validatePrepickQty()) {
            toastr.warning('Vui lòng phân bổ lại hàng giữ');
            return false;
        }
        // if (($scope.form.type == 11) && !$scope.form.validateAllocationPickUp()) {
        //     toastr.warning('Vui lòng phân bổ lại bốc hạ hàng');
        //     return false;
        // }
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;

        data = jsonToFormData(data);
        $scope.form.inland_costs.forEach((val, index) => {
            if (val._file_name) data.append(`inland_costs[${index}][attachment]`, $('#inland_document' + index).get(0).files[0]);
        });
        $scope.form.pick_up_costs.forEach((val, index) => {
            if (val._file_name) data.append(`pick_up_costs[${index}][attachment]`, $('#pick_up_document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('productImport.update', $object->id) }}",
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
                    else window.location.href = "{{ route('productImport.all') }}";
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

    @include('warehouse.product_imports.formJs')
})
</script>
@endsection
