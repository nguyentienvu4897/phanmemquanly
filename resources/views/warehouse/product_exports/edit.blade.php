@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu xuất hàng: {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    @include('warehouse.product_exports.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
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
@include('partials.classes.warehouse.ProductExportLotAccounting')
@include('partials.classes.warehouse.ProductExportLot')
@include('partials.classes.warehouse.ProductExportTabProduct')
@include('partials.classes.warehouse.ProductExportTab')
@include('partials.classes.warehouse.ProductExport')
@include('partials.classes.sale.SupportAccounting')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new ProductExport(@json($data), {mode: 'edit', scope: $scope});
    console.log($scope.form);
    $scope.types = EXPORT_TYPES;
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect());
    $scope.employees = @json($employees);
    $scope.arrangeDeliveries = @json($arrangeDeliveries);
    $scope.supplies = @json($supplies);
    $scope.accounts_s = @json($account_s);
    $scope.accounts = @json($accounts);
    $scope.works = @json(\App\Model\Accounting\Work::getForSelect());
    $scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
    if (!$scope.form.is_export_direct) {
        $scope.accounting_warehouses = $scope.accounting_warehouses.filter(val => val.warehouse_id == $scope.form.warehouse_id);
    } else {
        $scope.accounting_warehouses = $scope.accounting_warehouses.filter(val => val.is_import_export_direct);
    }
    $scope.payer_types = PAYER_TYPES;
    @if(isset($data_approve) && count($data_approve) > 0)
        $scope.has_form_approve = true;
        $scope.form_approve = new SupportAccounting(@json($data_approve));
        $scope.isPreview = true;
    @endif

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
            url: "{{ route('productExport.update', $object->id) }}",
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
    @include('warehouse.product_exports.formJs')

})
</script>
@endsection
