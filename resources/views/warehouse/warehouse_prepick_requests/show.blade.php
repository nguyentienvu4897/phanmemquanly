@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu xuất giữ: {{ $data['code'] }}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu xuất giữ</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_prepick_requests/<% form.parent.id %>/show" target="_blank" rel="noopener noreferrer"><% form.parent.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Loại đề nghị</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại đề nghị</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.parent.contractable">
                            <div class="form-group">
                                <label class="form-label">Hợp đồng</label>
                                <div class="form-control" ng-bind-html="trustAsHtml(form.parent.contractable.link)">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 99">
                            <div class="form-group">
                                <label class="form-label">Khách hàng</label>
                                <div class="input-group mb-0">
                                    <div class="form-control" disabled>
                                        <span disabled><% form.customer.code %> - <% form.customer_name %></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="form.type == 99">
                            <div class="form-group">
                                <label>Giữ đến ngày</label>
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text" ng-model="form.expire_date" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Người yêu cầu</label>
                                <div class="input-group mb-0">
                                    <input class="form-control" type="text" ng-model="form.parent.employee_create.info.fullname" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Phòng yêu cầu</label>
                                <div class="input-group mb-0">
                                    <input class="form-control" type="text" ng-model="form.parent.employee_create.info.department.name" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 99">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.type == 99">
                            <div class="form-group">
                                <label>File đính kèm:</label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group" ng-if="form.type == 1">
                                <label class="form-label">Phiếu yêu cầu xuất giữ</label>
                                <input type="text" class="form-control" placeholder="Yêu cầu xuất hàng..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group"><b>Ngày lập:</b> <% form.created_time %></div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group"><b>Người lập:</b> <% form.creator %></div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 1">
                            <div class="form-group">
                                <b>Người yêu cầu:</b> <% form.parent.employee_create.info.fullname || '_____' %> - <% form.parent.employee_create.info.department.name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.parent.customer.code || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Khách hàng: </b><% form.customer_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.customer_type == 2 && form.type != 99">
                            <div class="form-group">
                                <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.customer_type == 2 && form.type != 99">
                            <div class="form-group">
                                <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Điạ chỉ giao hàng: </b><% form.delivery_place || '_____' %>
                            </div>
                        </div>
                    </div>
                    <hr ng-if="form.type != 99">
                    <div class="row" ng-if="form.type != 99">
                        <div class="col-md-3">
                            <div class="form-group">
                                <b>Giữ đến ngày: </b><% form.expire_date %>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <b>Ghi chú: </b><% form.note || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>File đính kèm:</label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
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
                    <table class="table table-bordered no-more-tables table-head-border" ng-if="form.parent.id && form.products">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Thương hiệu</th>
                            <th>SL có thể giữ</th>
                            <th>SL đề nghị</th>
                            <th>Đơn vị tính</th>
                            <th>Hình ảnh tham khảo</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export}">
                                <td><% $index + 1 %></td>
                                <td>
                                    <div><% product.product_name %></div>
                                </td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td><% product.in_stock %></td>
                                <td><% product.qty %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                            <tr ng-if="form.products.length">
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td><b><% form.sum_stock %></b></td>
                                <td><b><% form.sum_qty %></b></td>
                                <td colspan="2"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
        @if (isset($data) && $data->canApprove())
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment">
                    </textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
        @else
        <div class="card" ng-if="form.comment">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
        @endIf
    <hr>
    <div class="text-right">
        @if ($data->canEdit())
        <a href="{{ route('warehousePrepickRequest.edit', $data->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        @if ($data->canApprove())
        <button ng-click="approve()" class="btn btn-success btn-cons">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i> Duyệt
        </button>
        <button ng-click="approve(3)" class="btn btn-danger btn-cons">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i> Không duyệt
        </button>
        @endIf
        <a href="{{ route('warehousePrepickRequest.all') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.WarehousePrepickRequestDetail')
@include('partials.classes.warehouse.WarehousePrepickRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.types = PREPICK_TYPES;
    $scope.form = new WarehousePrepickRequest(@json($data), { mode: 'show', scope: $scope});

    @include('warehouse.warehouse_prepick_requests.formJs')
    $scope.updateStock($scope.form);

    $scope.approve = function(status = 1) {
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('warehousePrepickRequest.approve') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                id: $scope.form.id,
                comment: $scope.form.comment,
                status
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('warehousePrepickRequest.index') }}?type=for-approve";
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
})
</script>
@endsection
