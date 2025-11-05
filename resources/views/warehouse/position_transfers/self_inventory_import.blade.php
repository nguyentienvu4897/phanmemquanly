@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Điều chuyển vị trí sau kiểm kho
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6" ng-if="form.inventory">
                            <div class="form-group">
                                <label>Phiếu kiểm kho</label>
                                <div class="form-control">
                                    <a target="_blank" href="/admin/warehouse/self_inventories/<% form.inventory.id %>/show">
                                        <% form.inventory.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <input class="form-control" value='<% form.warehouse.code %> - <% form.warehouse.name %>' disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <span class="text-danger">(*)</span>
                                <input type="text" class="form-control" ng-model="form.note">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['note']">
                                    <strong><% errors['note'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File đính kèm (PDF): </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                    <div class="document-item" ng-repeat="d in addition_attachments"
                                        title="<% d.name ? d.name : 'Chọn file' %>"
                                        ng-class="{'error': errors && errors['attachments.' + $index]}">
                                        <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                                class="fa fa-times"></i></a>
                                        <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="document<% $index %>" ng-if="!d.name"></label>
                                        <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="document<% $index %>" ng-if="d.name"></label>
                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                            for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                        <input class="d-none attachments" data-index="<% $index %>" type="file"
                                            accept=".pdf" id="document<% $index %>" name="attachments[]">
                                    </div>
                                    <div class="document-item">
                                        <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                            ng-click="addFile()"></a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                    <strong><% errors['attachments'][0] %></strong>
                                </span>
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
                    <table class="table table-bordered no-more-tables table-head-border table-hover">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Đơn vị tính</th>
                            <th>Vị trí xuất</th>
                            <th>Lô xuất</th>
                            <th>Tồn</th>
                            <th>Vị trí nhập</th>
                            <th>Điều chuyển</th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="addProduct()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products" ng-class="{'invalid': product.is_invalid}">
                                <td><% $index + 1 %></td>
                                <td><% product.product.product_name %></td>
                                <td><% product.product.model_name %></td>
                                <td><% product.product.code %></td>
                                <td><% product.product.unit_name %></td>
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control position-input" placeholder="Chọn vị trí..."
                                            value="<% product.from_position.code %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-secondary" type="button"
                                                ng-click="selectPosition(product, product.product.product_id, product.product.unit_id, form.warehouse.id, 'export')">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.from_position_id'][0] %></strong>
                                    </span>
                                </td>
                                <td><% product.import_lot.code %></td>
                                <td class="text-center"><% product.in_stock | number %></td>
                                <td><% product.position.code %></td>
                                <td>
                                    <input class="form-control" ng-model="product.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="12">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['products']">
                        <strong><% errors['products'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    @include('partials.modals.selectPositionModal')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Điều chuyển
        </button>
        <a href="{{ route('positionTransfer.index') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.PositionTransferInventoryImportProduct')
@include('partials.classes.warehouse.PositionTransferInventoryImport')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    let data = @json($data);
    let item = data.item;
    $scope.form = new PositionTransferInventoryImport(data, $scope);
    var searchPositionType = 'import';
    $scope.getFileName = getFileName;

    $scope.submit = function() {
        $scope.loading.submit = true;
        $scope.$applyAsync();
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('positionTransfer.selfInventoryImportStore') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('positionTransfer.index') }}";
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

    @include('partials.modals.js.selectPositionModalJs')

    $scope.choosePosition = function(obj, position) {
        if (item.position && item.position.id == position.id) {
            toastr.warning('Không thể xuất và nhập cùng một vị trí!');
        } else if ($scope.form.checkExistPosition(position.id)) {
            toastr.warning('Vị trí đã được chọn!');
        } else {
            obj.from_position = position;
            sendRequest({
                type: 'POST',
                url: "{{ route('warehouseInfo.lotStockOfProducts') }}",
                data: {
                    details: [
                        {
                            position_id: position.id,
                            import_lot_id: item.import_lot.id,
                            unit_id: item.product.unit_id
                        }
                    ]
                },
                success: function(response) {
                    if (response.success) {
                        if (response.data.length) obj.in_stock = response.data[0].qty;
                        else obj.in_stock = 0;
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
            $("#searchPosition").modal('hide');
        }
    }

    $scope.addProduct = function() {
        $scope.form.addProduct({
            ...item
        });
    };
    $scope.addProduct();

    $scope.addition_attachments = [];

    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        $scope.$apply();
    })

})
</script>
@endsection
