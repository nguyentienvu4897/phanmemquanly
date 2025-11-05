@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Kiểm kê kho theo hàng hóa: {{$object->code}}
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày kiểm kê</label>
                                <input type="text" class="form-control date"
                                    value="<% form.created_at %>" disabled>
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-value="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Thủ kho duyệt</label>
                                <select class="form-control select2" ng-model="form.approver_id">
                                    <option value="" ng-selected="!form.approver_id">Chọn thủ kho</option>
                                    <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="form.approver_id == e.id">
                                        <% e.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['approver_id'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.approver_comment">
                            <div class="form-group">
                                <label>Ghi chú duyệt</label>
                                <textarea rows="3" class="form-control" ng-model="form.approver_comment" disabled></textarea>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File kết quả (PDF): </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.result_documents">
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
                            <div class="button-tool pb-3 text-right">
                                <a href="" data-toggle="modal" class="btn btn-info import-excel"><i class="fa fa-upload"></i> Import</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="!form.checked">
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
                                        <th colspan="2">Số lượng</th>
                                    </tr>
                                    <tr>
                                        <th>Trên sổ</th>
                                        <th>Thực kiểm</th>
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
                                            <td>
                                                <input class="form-control short-quantity" ng-model="detail.real_qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.positions.' + $parent.$index + '.details.' + $index + '.real_qty'][0] %></strong>
                                                </span>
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
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('inventory.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

    <div class="modal fade" id="importFile" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">

                    <h4 ng-if="!place.id" class="semi-bold">Import</h4>

                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">File</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="file"  id="import_file" name="import_file">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['import_file']">
                                        <strong><% errors['import_file'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-body" ng-if="loading.info">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-cons"
                            ng-click="import()" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Import
                    </button>
                    <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Hủy
                    </a>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>

    <div class="modal fade" id="invalidRows" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="form">
            @csrf
            <div class="modal-dialog modal-lg modal-dialog-large">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Lỗi dữ liệu</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">

                        <table class="table table-bordered table-hover">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Dòng</th>
                                <th>Loại</th>
                                <th>Chi tiết</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="row in invalid_rows track by $index">
                                <td><% $index + 1 %></td>
                                <td><% row.row %></td>
                                <td><% row.type_error %></td>
                                <td><% row.details %></td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i
                                class="fa fa-remove"></i> Đóng
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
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
@include('partials.classes.warehouse.InventoryProductPositionDetail')
@include('partials.classes.warehouse.InventoryProductPosition')
@include('partials.classes.warehouse.InventoryProduct')
@include('partials.classes.warehouse.InventoryMember')
@include('partials.classes.warehouse.Inventory')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    let data = @json($data);
    $scope.form = new Inventory({
        ...data,
    });
    $scope.loading = {};
    $scope.employees = EMPLOYEES;

    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('inventory.storeResult', $object->id) }}",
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

    $(document).on('click', '.import-excel', function() {
        $('#importFile').modal('show');
    })

    $scope.import = function() {
        $scope.loading.submit = true;
        $scope.errors = null;
        $scope.invalid_rows = null;
        let data = new FormData();
        data.append('import_file', $('#import_file').get(0).files[0]);
        $.ajax({
            type: 'POST',
            url: "{{ route('inventory.importExcel', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {

                if(response.invalid_rows && response.invalid_rows.length) {
                    $scope.invalid_rows = response.invalid_rows;
                    console.log( $scope.invalid_rows)
                    $('#invalidRows').modal('show');
                    $('#importFile').modal('hide');
                }
                if (response.success) {
                    toastr.success(response.message);
                    let reponseData = response.data;

                    $scope.form.products = reponseData.products;
                    console.log($scope.form.products);
                    $('#importFile').modal('hide');
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
