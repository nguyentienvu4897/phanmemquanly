@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập kho: {{ $import->code }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Danh sách hàng hóa</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <select ng-model="info.supplier_id"
                                        class="form-control select2">
                                    <option value="" ng-selected="!info.supplier_id">Chọn nhà cung cấp</option>
                                    <option ng-repeat="supplier in suppliers" ng-value="supplier.id"  ng-selected="info.supplier_id == supplier.id"><% supplier.fullname %></option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Năm sản xuất</label>
                                <select ng-model="info.year"
                                        class="form-control select2">
                                    <option value="" ng-selected="!info.year">Chọn năm sản xuất</option>
                                    <option ng-repeat="year in listYear" ng-value="year"  ng-selected="info.year == year"><% year %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <table class="table table-bordered no-more-tables table-head-border table-hover">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Tên hàng hóa</th>
                            <th rowspan="2">Model</th>
                            <th rowspan="2">Mã hàng hóa</th>
                            <th rowspan="2">Thương hiệu</th>
                            <th rowspan="2">Mẫu in</th>
                            <th rowspan="2">Đơn vị tính</th>
                            <th rowspan="2">Ngày sản xuất <span class="text-danger">(*)</span></th>
                            <th rowspan="2">Hạn sử dụng</th>
                            <th colspan="2" class="text-center">Số lượng in</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="warehouseImportLot in warehouseImportLots">
                                <td><% $index + 1 %></td>
                                <td><% warehouseImportLot.product_name %></td>
                                <td><% warehouseImportLot.model_name %></td>
                                <td><% warehouseImportLot.code %></td>
                                <td><% warehouseImportLot.brand_name %></td>
                                <td><% barcode_type(warehouseImportLot) %></td>
                                <td>
                                    <select ng-model="warehouseImportLot.unit_id"
                                            class="form-control select2">
                                        <option ng-repeat="unit in warehouseImportLot.product.list_units" ng-value="unit.id"  ng-selected="warehouseImportLot.unit_id == unit.id"><% unit.name %></option>
                                    </select>
                                </td>
                                <td>
                                    <input ng-if="warehouseImportLot.product.group.barcode_template_type == 3" class="form-control mb-1 date" ng-model="warehouseImportLot.nsx" type="text" placeholder="Ngày sản xuất"/>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="warehouseImportLot.invalid">
                                        <strong>Bắt buộc nhập</strong>
                                    </span>
                                </td>
                                <td>
                                    <input ng-if="warehouseImportLot.product.group.barcode_template_type == 3" class="form-control mb-1 date" ng-model="warehouseImportLot.hsd" type="text" placeholder="Hạn sử dụng"/>
                                </td>
                                <td class="text-center">
                                    <input class="form-control" type="number" ng-model="warehouseImportLot.barcode_number">
                                </td>
                            </tr>
                            <tr ng-repeat-end>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="text-right">
        {{-- <button type="button" class="btn btn-success btn-cons" ng-click="printBarcode('barcode', true)">
            <i ng-if="!loading.submit" class="fa fa-barcode"></i>
            In barcode + tem phụ
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="printBarcode('barcode')">
            <i ng-if="!loading.submit" class="fa fa-barcode"></i>
            In barcode
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="printBarcode('')">
            <i ng-if="!loading.submit" class="fa fa-barcode"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            In tem phụ
        </button> --}}
        <div class="btn-group btn-success btn-cons">
            <button class="btn btn-success btn-cons btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i ng-if="!loading.submit" class="fa fa-barcode"></i>
                    In barcode + tem phụ
            </button>
            <div class="dropdown-menu">
                <a ng-if="has_barcode_template_1" ng-click="printBarcode('barcode', true)" class="dropdown-item">
                    <i class="fa fa-file"></i> Khổ giấy 1 tem
                </a>
                <a ng-if="has_barcode_template_2" ng-click="printBarcode('barcode', true, true)" class="dropdown-item">
                    <i class="fa fa-file"></i> Khổ giấy 2 tem
                </a>
            </div>
        </div>
        <div class="btn-group btn-success btn-cons">
            <button class="btn btn-success btn-cons btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i ng-if="!loading.submit" class="fa fa-barcode"></i>
                    In barcode
            </button>
            <div class="dropdown-menu">
                <a ng-if="has_barcode_template_1" ng-click="printBarcode('barcode', false)" class="dropdown-item">
                    <i class="fa fa-file"></i> Khổ giấy 1 tem
                </a>
                <a ng-if="has_barcode_template_2" ng-click="printBarcode('barcode', false, true)" class="dropdown-item">
                    <i class="fa fa-file"></i> Khổ giấy 2 tem
                </a>
            </div>
        </div>
        <div class="btn-group btn-success btn-cons">
            <button class="btn btn-success btn-cons btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i ng-if="!loading.submit" class="fa fa-barcode"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                In tem phụ
            </button>
            <div class="dropdown-menu">
                <a ng-if="has_barcode_template_1" ng-click="printBarcode('', false)" class="dropdown-item">
                    <i class="fa fa-file"></i> Khổ giấy 1 tem
                </a>
                <a ng-if="has_barcode_template_2" ng-click="printBarcode('', false, true)" class="dropdown-item">
                    <i class="fa fa-file"></i> Khổ giấy 2 tem
                </a>
            </div>
        </div>
        <a href="{{ route('warehouseImport.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseImportLotDetail')
@include('partials.classes.warehouse.WarehouseImportLot')
@include('partials.classes.warehouse.WarehouseImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.warehouseImportLots = @json($data);
    $scope.form = new WarehouseImport(@json($data));
    var currentYear = @json($year);
    var warehouseImport = @json($import);
    var supplier_id = warehouseImport.supplier_id;
    $scope.has_barcode_template_2 = @json($has_barcode_template_2);
    $scope.has_barcode_template_1 = @json($has_barcode_template_1);
    $scope.info = {
        supplier_id: supplier_id || '',
        year: Number(currentYear),
    }
    $scope.suppliers = @json($suppliers);
    $scope.units = @json($units);
    $scope.listYear = [];
    for(var i = 10; i >= 0; i--) {
        $scope.listYear.push(Number(currentYear) - i);
    }
    @include('warehouse.warehouse_imports.formJs')

    $scope.barcode_type = function(warehouseImportLot) {
        let typeId = warehouseImportLot.product.group.barcode_template_type;
        let type = findType(BARCODE_TEMPLATE_TYPES, typeId);
        return type ? type.name : '';
    }

    $scope.printBarcode = function(type, showFull = false, twoCode = 'false') {
        let data = [];
        let invalid = false;
        for(let i = 0; i < $scope.warehouseImportLots.length; i++) {
            let item = $scope.warehouseImportLots[i];
            let barcodeData = {
                barcode_number: item.barcode_number || 0,
                warehouse_import_lot_id: item.id,
                unit_id: item.unit_id,
                nsx: item.nsx || '',
                hsd: item.hsd || ''
            };
            data.push(barcodeData);
            if(item.product.group.barcode_template_type == 3 && (!item.nsx || item.nsx == '')) {
                $scope.warehouseImportLots[i].invalid = true;
                invalid = true;
            }
        }

        if(invalid) {
            toastr.error('Nhập thiếu thông tin');
        } else {
            let paramsId = '';
            let paramsNumber = '';
            let paramsUnit = '';
            let paramsNsx = '';
            let paramsHsd = '';
            for(let i = 0; i < data.length; i++) {
                paramsId += `warehouse_import_lot_id[]=${data[i].warehouse_import_lot_id}`
                if(i < data.length - 1) paramsId += '&';
            }

            for(let i = 0; i < data.length; i++) {
                paramsNumber += `barcode_number[]=${data[i].barcode_number}`
                if(i < data.length - 1) paramsNumber += '&';
            }

            for(let i = 0; i < data.length; i++) {
                paramsUnit += `unit_id[]=${data[i].unit_id}`
                if(i < data.length - 1) paramsUnit += '&';
            }

            for(let i = 0; i < data.length; i++) {
                paramsNsx += `nsx[]=${data[i].nsx}`
                if(i < data.length - 1) paramsNsx += '&';
            }

            for(let i = 0; i < data.length; i++) {
                paramsHsd += `hsd[]=${data[i].hsd}`
                if(i < data.length - 1) paramsHsd += '&';
            }
            var url = `/admin/products/barcode?${paramsNsx}&${paramsHsd}&${paramsId}&${paramsNumber}&${paramsUnit}&supplier_id=${$scope.info.supplier_id}&year=${$scope.info.year}&type=${type}&twoCode=${twoCode}`;
            if(showFull) url = `/admin/products/barcode?${paramsNsx}&${paramsHsd}&${paramsId}&${paramsNumber}&${paramsUnit}&type=${type}&supplier_id=${$scope.info.supplier_id}&year=${$scope.info.year}&show_full=true&twoCode=${twoCode}`;
            var win = window.open(url, '_blank');
            win.focus();
        }
    }
})
</script>
@endsection
