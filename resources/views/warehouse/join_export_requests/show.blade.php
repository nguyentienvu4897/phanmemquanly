@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu xuất ghép: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6" ng-if="!form.is_export_direct">
                            <div class="form-group">
                                <label>Kho xuất</label>
                                <select class="form-control" ng-model="form.warehouse_id" disabled>
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                        <% w.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="xuat_thang" ng-model="form.is_export_direct" disabled>
                                    <label class="border-checkbox-label" for="xuat_thang">Xuất thẳng</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                                Danh sách tổng hợp
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Hàng cần ghép</th>
                                        <th rowspan="2">Cần</th>
                                        <th rowspan="2">Đơn vị tính</th>
                                        <th colspan="2">Công thức</th>
                                    </tr>
                                    <tr>
                                        <th>Nguyên vật liệu</th>
                                        <th>Số lượng</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <div><% product.product_name %></div>
                                                <b>Model: </b> <% product.model_name %><br>
                                                <b>Mã: </b> <% product.code %><br>
                                                <b>Thương hiệu: </b> <% product.brand_name %><br>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle text-center">
                                                <% product.qty | number %>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <% product.unit_name %>
                                            </td>
                                            <td colspan="2" class="p-0"></td>
                                        </tr>
                                        <tr ng-repeat="rp in product.recipe_products">
                                            <td>
                                                <div><% rp.product_name || rp.product.name %></div>
                                                <b>Model: </b> <% rp.model_name || rp.model.name %><br>
                                                <b>Mã: </b> <% rp.code %><br>
                                            </td>
                                            <td>
                                                <% rp.qty %>
                                                <% rp.unit_name %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="tong_hop">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên hàng hóa</th>
                                        <th>Mã hàng hóa</th>
                                        <th>Đơn vị tính</th>
                                        <th>Yêu cầu xuất</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="p in form.all_products" ng-class="{'invalid': p.in_stock < p.qty}">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% p.product_name %></td>
                                            <td><% p.code %></td>
                                            <td><% p.unit_name %></td>
                                            <td class="text-center"><% p.qty | number %></td>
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
        @if ($object->canApprove())
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        <a ng-if="!form.is_export_direct" href="{{ route('warehouseExportRequest.create') }}?join_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu đề nghị xuất kho
        </a>
        <a ng-if="form.is_export_direct" href="{{ route('productExport.create') }}?join_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu xuất hàng
        </a>
        @endIf
        <a href="{{ route('joinExportRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.JoinExportRequestProductRecipe')
@include('partials.classes.warehouse.JoinExportRequestProduct')
@include('partials.classes.warehouse.JoinExportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new JoinExportRequest(@json($data), 'show');

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('joinExportRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('joinExportRequest.forAccounting') }}";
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
