@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu đề nghị nhập kho: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h4><% form.type_name %></h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6" ng-if="form.product_import_request.id">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu nhập hàng</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_import_requests/<% form.product_import_request.id %>/show"
                                        target="_blank">
                                        <% form.product_import_request.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.split_export_request">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu xuất tách</label>
                                <input class="form-control" ng-value="form.split_export_request.code" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.product_import_request.id">
                            <div class="form-group">
                                <label>Người yêu cầu</label>
                                <input class="form-control" ng-value="form.product_import_request.employee_create.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.split_export_request">
                            <div class="form-group">
                                <label>Người yêu cầu</label>
                                <input class="form-control" ng-value="form.split_export_request.employee_create.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày lập</label>
                                <input class="form-control" ng-value="form.created_time" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người lập</label>
                                <input class="form-control" ng-value="form.creator" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Kho nhập</label>
                                <input class="form-control" ng-value="form.warehouse.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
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
                               role="tab" aria-expanded="true"> Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                            <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true">
                                <% tab.name %>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border" ng-if="form.products">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Thương hiệu</th>
                                        <th>SL đề nghị</th>
                                        <th>Đơn vị tính</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="product in form.products">
                                        <td><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.code %></td>
                                        <td><% product.brand_name %></td>
                                        <td class="text-center"><% product.qty | numberOrHyphen %></td>
                                        <td><% product.unit_name %></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border" ng-if="tab.products">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Thương hiệu</th>
                                        <th>SL đề nghị</th>
                                        <th>Đơn vị tính</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="product in tab.products">
                                        <td><% $index + 1 %></td>
                                        <td><% product.contract_product.product_name %></td>
                                        <td><% product.contract_product.model_name %></td>
                                        <td><% product.contract_product.code %></td>
                                        <td><% product.contract_product.brand_name %></td>
                                        <td class="text-center"><% product.qty %></td>
                                        <td><% product.contract_product.unit_name %></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card" ng-if="form.comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($req->canApprove() && $req->type != 11)
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        @endIf
        @if ($req->canApprove())
        <a href="{{ route('warehouseImport.create') }}?warehouse_import_request_id={{$req->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu nhập kho
        </a>
        @endif
        <a href="{{ route('warehouseImportRequest.all') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

    <div class="modal fade" id="denyRequest" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Ghi chú duyệt</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <textarea rows="3" class="form-control" ng-model="comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="deny()" ng-disabled="loading.deny">
                        <i ng-if="!loading.deny" class="fa fa-save"></i>
                        <i ng-if="loading.deny" class="fa fa-spinner fa-spin"></i>
                        Xác nhận
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseImportRequestTabProduct')
@include('partials.classes.warehouse.WarehouseImportRequestTab')
@include('partials.classes.warehouse.WarehouseImportRequestDetailAccWarehouse')
@include('partials.classes.warehouse.WarehouseImportRequestDetail')
@include('partials.classes.warehouse.WarehouseImportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.form = new WarehouseImportRequest(@json($data));
    $scope.accounting_warehouses = @json(\App\Model\Warehouse\AccountingWarehouse::getForSelect()).filter(val => val.warehouse_id == $scope.form.warehouse_id);
    $scope.loading = {};

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehouseImportRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehouseImportRequest.forWarehouse') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.deny = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
