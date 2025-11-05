@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê kho theo hàng hóa
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.employee_create.info.fullname %> -
                        <span ng-if="form.status == 3" class="text-info d-inline-block">Đang tạo</span>
                        <span ng-if="form.status == 2" class="text-warning d-inline-block">Đang kiểm</span>
                        <span ng-if="form.status == 1" class="text-success d-inline-block">Chờ kho duyệt</span>
                        <span ng-if="form.status == 4" class="text-success d-inline-block">Đã xử lý</span>
                        <span ng-if="form.status == 5" class="text-success d-inline-block">Đang xử lý</span>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày kiểm kê</label>
                                <input type="text" class="form-control date"
                                    value="<% form.inventory_date | date:'dd/MM/yyyy' %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-repeat="item in form.warehouses"
                                        class="m-1 px-2 py-1 btn btn-secondary">
                                        <% item.code %> - <% item.name %>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-value="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.approver_comment">
                            <div class="form-group">
                                <label>Ghi chú duyệt</label>
                                <textarea rows="3" class="form-control" ng-model="form.approver_comment" disabled></textarea>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.comment">
                            <div class="form-group">
                                <label>Ghi chú xử lý</label>
                                <textarea rows="3" class="form-control" ng-model="form.comment" disabled></textarea>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.result_documents && form.result_documents.length">
                            <div class="form-group">
                                <label>File kết quả: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.result_documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1">File <% $index + 1 %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.documents && form.documents.length">
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1">File <% $index + 1 %></a>
                                    </div>
                                </div>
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
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                            role="tab" aria-expanded="true">
                            Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                                role="tab" aria-expanded="false">
                                Hội đồng kiểm kê
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="form.status != 1 && form.status != 4 && form.status != 5">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Đơn vị tính</th>
                                        <th>Kho</th>
                                        <th>Vị trí</th>
                                        <th>Lô</th>
                                        <th>Số lượng</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                            <td colspan="4" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat-start="position in product.positions">
                                            <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.warehouse.code %></td>
                                            <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position_code %></td>
                                            <td colspan="2" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="detail in position.details">
                                            <td ><% detail.lot_number %></td>
                                            <td class="text-center"><% detail.qty %></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="8">Chưa chọn hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="form.status == 1">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">Mã hàng hóa</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th rowspan="2">Kho</th>
                                        <th rowspan="2">Vị trí</th>
                                        <th rowspan="2">Lô</th>
                                        <th colspan="3">Số lượng</th>
                                    </tr>
                                    <tr>
                                        <th>Trên sổ</th>
                                        <th>Thực kiểm</th>
                                        <th>Chênh lệch</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                            <td colspan="5" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat-start="position in product.positions">
                                            <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.warehouse.code %></td>
                                            <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position_code %></td>
                                            <td colspan="3" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="detail in position.details">
                                            <td ><% detail.lot_number %></td>
                                            <td class="text-center"><% detail.qty %></td>
                                            <td class="text-center"><% detail.real_qty %></td>
                                            <td class="text-center"><% detail.real_qty - detail.qty %></td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>

                                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="form.status == 5 || form.status == 4">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Tên hàng hóa</th>
                                        <th rowspan="2">Model</th>
                                        <th rowspan="2">Mã hàng hóa</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th rowspan="2">Kho</th>
                                        <th rowspan="2">Vị trí</th>
                                        <th rowspan="2">Lô</th>
                                        <th colspan="3">Số lượng</th>
                                        <th rowspan="2">Hành động</th>
                                    </tr>
                                    <tr>
                                        <th>Trên sổ</th>
                                        <th>Thực kiểm</th>
                                        <th>Chênh lệch</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.product_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                            <td colspan="6" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat-start="position in product.positions">
                                            <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.warehouse.code %></td>
                                            <td rowspan="<% position.rowspan %>" class="text-center v-align-middle"><% position.position_code %></td>
                                            <td colspan="4" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="detail in position.details">
                                            <td ><% detail.lot_number %></td>
                                            <td class="text-center"><% detail.qty %></td>
                                            <td class="text-center"><% detail.real_qty %></td>
                                            <td class="text-center"><% detail.real_qty - detail.qty %></td>
                                            <td class="text-center v-align-middle">
                                                <div ng-if="detail.handles.length" class="text-left"><b>Đã xử lý:</b></div>
                                                <div ng-repeat="handle in detail.handles" class="text-left">
                                                    <% handle.handle %> - <a target="_blank" href="<% handle.handle_link %>"><% handle.handle_code %></a>
                                                </div>
                                                <div ng-if="!detail.handles.length && form.status == 4">
                                                    Không xử lý
                                                </div>
                                                @if ($object->canChangeHandle() || $object->canTransferHandle())
                                                <div class="btn-group btn-action mt-2" ng-if="detail.can_handle">
                                                    <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class = "fa fa-cog"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        @if ($object->canChangeHandle())
                                                        <a href="/admin/warehouse/inventory_exports/create?inventory_detail_id=<% detail.id %>"
                                                        class="dropdown-item" title="Xuất" ng-if="detail.qty > detail.real_qty">
                                                            <i class="fa fa-angle-right"></i> Xuất
                                                        </a>
                                                        <a href="/admin/warehouse/inventory_imports/create?inventory_detail_id=<% detail.id %>"
                                                        class="dropdown-item" title="Nhập" ng-if="detail.qty < detail.real_qty">
                                                            <i class="fa fa-angle-right"></i> Nhập
                                                        </a>
                                                        @endIf
                                                        @if ($object->canTransferHandle())
                                                        <a href="/admin/warehouse/position_transfers/inventoryExport?inventory_detail_id=<% detail.id %>"
                                                        class="dropdown-item" title="Điều chuyển đi" ng-if="detail.qty > detail.real_qty">
                                                            <i class="fa fa-angle-right"></i> Điều chuyển đi
                                                        </a>
                                                        <a href="/admin/warehouse/position_transfers/inventoryImport?inventory_detail_id=<% detail.id %>"
                                                        class="dropdown-item" title="Điều chuyển đến" ng-if="detail.qty < detail.real_qty">
                                                            <i class="fa fa-angle-right"></i> Điều chuyển đến
                                                        </a>
                                                        @endIf
                                                    </div>
                                                </div>
                                                @endIf
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="thanh_vien">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Thành viên</th>
                                    <th>Chức vụ</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="m in form.members">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% m.employee.info.fullname %></td>
                                        <td><% m.role_name %></td>
                                    </tr>
                                    <tr ng-if="!form.members.length">
                                        <td colspan="3">Chưa có thành viên</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @if ($object->canComplete())
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Xử lý</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú xử lý</label>
                                <textarea rows="3" class="form-control" ng-model="comment"></textarea>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['comment'][0] %></strong>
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
                                        <a href="<% d %>" target="_blank" class="mt-1">File <% $index + 1 %></a>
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
            @endIf

            @if ($object->canApprove())
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Kho duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú duyệt</label>
                                <textarea rows="3" class="form-control" ng-model="approver_comment"></textarea>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['approver_comment'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endIf
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve(5)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="approve(2)" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        @endIf
        @if ($object->canComplete())
        <button type="button" class="btn btn-success btn-cons" ng-click="complete()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Đánh dấu xử lý xong
        </button>
        @endIf
        <a href="{{ route('inventory.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.InventoryDetailHandle')
@include('partials.classes.warehouse.InventoryProductPositionDetail')
@include('partials.classes.warehouse.InventoryProductPosition')
@include('partials.classes.warehouse.InventoryProduct')
@include('partials.classes.warehouse.InventoryMember')
@include('partials.classes.warehouse.Inventory')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new Inventory(@json($data));

    $scope.complete = function() {
        $scope.loading.submit = true;
        let data = {
            comment: $scope.comment
        };
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('inventory.complete', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inventory.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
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

    $scope.approve = function(status = 2) {
        $scope.loading.submit = true;
        let data = {
            approver_comment: $scope.approver_comment,
            status: status
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('inventory.stockApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inventory.index') }}";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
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
