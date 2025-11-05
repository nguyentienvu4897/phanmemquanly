@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê kho: {{$object->code}}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.employee_create.info.fullname %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Ngày kiểm kê</label>
                                <input type="text" class="form-control date"
                                    value="<% form.created_at %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Kho</label>
                                <input type="text" class="form-control date"
                                    value="<% form.warehouse.code %> - <% form.warehouse.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-value="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.approver_comment">
                            <div class="form-group custom-group">
                                <label>Ghi chú duyệt</label>
                                <textarea rows="3" class="form-control" ng-model="form.approver_comment"></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="required-label">File đính kèm (PDF): </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis"><% getFileName(d) %></a>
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
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                                role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                                role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="!form.checked">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-250">Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Tổng SL</th>
                                        <th>Vị trí</th>
                                        <th>Tồn theo vị trí</th>
                                        <th>Thực kiểm theo vị trí <span class="text-danger">(*)</span></th>
                                        <th>Tổng SL thực kiểm <span class="text-danger">(*)</span></th>
                                        <th class="td-width-150">Chênh lệch tổng SL thực kiểm và thực kiểm theo vị trí</th>
                                        <th class="td-width-150">Chênh lệch giữa tổng thực kiểm và tổng tồn</th>
                                        <th class="td-width-200">Ghi chú</th>
                                        <th>Hành động</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspanPos %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.product_name %></td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.product_code %></td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle"><% product.qty %></td>
                                            <td colspan="3" class="p-0"></td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle text-center">
                                                <input class="form-control" ng-model="product.real_inventory_qty" />
                                            </td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle text-center" ng-class="{'text-danger': product.diff_inventory_position_qty != 0}">
                                                <% product.diff_inventory_position_qty | number %>
                                            </td>
                                            <td rowspan="<% product.rowspanPos %>" class="v-align-middle text-center" ng-class="{'text-danger': product.diff_stock_qty != 0}">
                                                <% product.diff_stock_qty | number %>
                                            </td>
                                            <td rowspan="<% product.rowspanPos %>">
                                                <input class="form-control" ng-model="product.note" />
                                            </td>
                                            <td rowspan="<% product.rowspanPos %>"></td>
                                        </tr>
                                        <tr ng-repeat="pos in product.positions" ng-class="{'invalid': pos.invalid}">
                                            <td class="text-center v-align-middle"><% pos.position.code %></td>
                                            <td class="text-center v-align-middle"><% pos.qty %></td>
                                            <td class="text-center v-align-middle">
                                                <input class="form-control" ng-model="pos.real_inventory_qty" />
                                            </td>
                                        </tr>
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
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="m in form.employees">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td>
                                            <select class="select2-dynamic form-control" ng-model="m.employee_id" disabled>
                                                <option value="">Chọn thành viên</option>
                                                <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="m.employee_id == e.id">
                                                    <% e.name %>
                                                </option>
                                            </select>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.employees.length">
                                        <td colspan="4">Chưa có thành viên</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="save()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="saveAndSendApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và Gửi duyệt
        </button>
        <a href="{{ route('accountingInventory.index') }}" class="btn btn-danger btn-cons">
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

@include('warehouse.accounting_inventories.partials.AccountingInventoryProductPosition')
@include('warehouse.accounting_inventories.partials.AccountingInventoryProductWarehouse')
@include('warehouse.accounting_inventories.partials.AccountingInventoryProduct')
@include('warehouse.accounting_inventories.partials.AccountingInventoryEmployee')
@include('warehouse.accounting_inventories.partials.AccountingInventory')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.getFileName = getFileName;
    $scope.form = new AccountingInventory(@json($data), {scope: $scope, mode: 'update-result'});
    $scope.loading = {};
    $scope.employees = EMPLOYEES;

    $scope.submit = function(status = '') {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        data.append('status', status.toString());
        $.ajax({
            type: 'POST',
            url: "{{ route('accountingInventory.storeResult', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('accountingInventory.index') }}";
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

    $scope.save = function () {
        $scope.submit(2);
    }

    $scope.saveAndSendApprove = function () {
        $scope.submit(3);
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
