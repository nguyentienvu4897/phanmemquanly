@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu xuất giữ: {{ $data['code'] }}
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
                        <div class="<% form.type != 99 ? 'col-md-6' : 'col-md-4' %>">
                            <div class="form-group">
                                <label class="form-label">Loại yêu cầu</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.type" disabled>
                                    <option value="">Loại yêu cầu</option>
                                    <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                        <% type.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.type == 99">
                            <div class="form-group">
                                <label class="form-label">Chọn khách hàng</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <div class="form-control" disabled>
                                        <span disabled><% form.customer.code %> - <% form.customer_name %></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="form.type == 99">
                            <div class="form-group">
                                <label>Giữ đến ngày <span class="text-danger">(*)</span></label>
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text" ng-model="form.expire_date" ng-disabled="form.status != 4">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['expire_date']">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 99">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <span class="text-danger" ng-if="form.type == 99">(*)</span>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type == 99">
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
                            <div class="form-group">
                                <label class="form-label">Hợp đồng</label>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                    value="<% form.parent.code %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Mã khách hàng: </b><% form.customer.code || '_____' %>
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
                    <hr>
                    <div class="row">
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Kho: </b><% form.warehouse.name %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <label>Giữ đến ngày <span class="text-danger">(*)</span></label>
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text" ng-model="form.expire_date" ng-disabled="form.status != 4">
                                    <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['expire_date']">
                                    <strong><% errors['expire_date'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
                            <div class="form-group">
                                <b>Ghi chú: </b><% form.note || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-6" ng-if="form.type != 99">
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
                    <table class="table table-bordered no-more-tables table-head-border" ng-if="form.type != 99 && form.parent.id && form.products">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Mã hàng hóa</th>
                                <th rowspan="2">Thương hiệu</th>
                                <th colspan="<% form.parent.type == 3 ? 3 : 4 %>" class="text-center">Số lượng</th>
                                <th rowspan="2">Đơn giá</th>
                                <th rowspan="2">Thành tiền</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2">Hình ảnh tham khảo</th>
                            </tr>
                            <tr>
                                <th class="text-center">Có thể giữ</th>
                                <th class="text-center" ng-if="form.parent.type != 3">Hợp đồng</th>
                                <th class="text-center">Đề nghị</th>
                                <th class="text-center">Được duyệt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export}">
                                <td><% $index + 1 %></td>
                                <td><div><% product.product_name %></div></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td><% product.in_stock %></td>
                                <td ng-if="form.parent.type != 3"><% product.contract_qty | number %></td>
                                <td><% product.qty | number %></td>
                                <td><% product.approved_qty | number %></td>
                                <td><% product.price | number %></td>
                                <td><% product.total_amount | number %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                            <tr ng-if="form.products.length">
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td><b><% form.sum_stock %></b></td>
                                <td ng-if="form.parent.type != 3"><b><% form.sum_contract %></b></td>
                                <td><b><% form.sum_qty %></b></td>
                                <td></td>
                                <td><b><% form.sum_amount | number %></b></td>
                            </tr>
                        </tbody>
                    </table>

					<table class="table table-bordered no-more-tables table-head-border" ng-if="form.type == 99 && form.products">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Mã hàng hóa</th>
                                <th rowspan="2">Thương hiệu</th>
                                <th colspan="3" class="text-center">Số lượng</th>
                                <th rowspan="2">Đơn giá</th>
                                <th rowspan="2">Thành tiền</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2">Hình ảnh tham khảo</th>
                            </tr>
                            <tr>
                                <th class="text-center">Có thể giữ</th>
                                <th class="text-center">Đề nghị</th>
                                <th class="text-center">Được duyệt</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products" ng-class="{'disabled': !product.need_export}">
                                <td><% $index + 1 %></td>
                                <td><div><% product.product_name %></div></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td><% product.in_stock %></td>
                                <td><% product.qty | number %></td>
                                <td><% product.approved_qty | number %></td>
                                <td><% product.price | number %></td>
                                <td><% product.total_amount | number %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center">
                                    <img width="50" height="50" ng-src="<% product.avatar %>">
                                </td>
                            </tr>
                            <tr ng-if="form.products.length">
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td><b><% form.sum_stock %></b></td>
                                <td><b><% form.sum_qty %></b></td>
								<td><b><% form.sum_approved %></b></td>
                                <td></td>
                                <td><b><% form.sum_amount | number %></b></td>
                            </tr>
                        </tbody>
                    </table>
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
        @if ($req->canManagerApprove() || $req->canBoardOfManagerApprove() || $req->canApprove())
            <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
                <i class="fa fa-times"></i> Không duyệt
            </a>
        @endif
        @if ($req->canManagerApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="approve(6)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                TP duyệt
            </button>
        @endIf
        @if ($req->canBoardOfManagerApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="approve(4)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                BGĐ duyệt
            </button>
        @endIf
        @if ($req->canApprove())
        <a href="{{ route('warehousePrepickRequest.create') }}?product_prepick_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu xuất giữ
        </a>
        @endIf
        <a href="{{ route('productPrepickRequest.all') }}" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.ProductPrepickRequestDetail')
@include('partials.classes.warehouse.ProductPrepickRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.types = PREPICK_TYPES;
    $scope.form = new ProductPrepickRequest({
        ...@json($data),
        warehouses: @json($warehouses)
    }, 'show');
    console.log($scope.form);
    $scope.loading = {};

    @include('warehouse.product_prepick_requests.formJs')
    $scope.updateStock($scope.form);

    $scope.getApproveInfo = function() {
        sendRequest({
            type: 'GET',
            url: "{{ route('productPrepickRequest.getApproveInfo', $data['id']) }}",
            success: function(response) {
                if (response.success) {
                    $scope.form.syncApproveInfo(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    $scope.getApproveInfo();

    $scope.approve = function(status = 6) {
        $scope.loading.submit = true;
        let data = {};
        data.status = status;
        data.expire_date = moment($scope.form.expire_date, "DD/MM/YYYY").format("YYYY-MM-DD");

        $.ajax({
            type: 'POST',
            url: "{{ route('productPrepickRequest.approve', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productPrepickRequest.all') }}";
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

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productPrepickRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productPrepickRequest.forAccounting') }}";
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
