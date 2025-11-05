@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu xuất hàng mượn: {{ $data['code'] }}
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Phiếu xuất mượn</label>
                                <div class="p-2 form-control d-flex flex-wrap align-items-center">
                                    <div ng-if="!form.product_export_requests || !form.product_export_requests.length">Chưa chọn phiếu xuất mượn</div>
                                    <div ng-if="form.product_export_requests" ng-repeat="item in form.product_export_requests"
                                        class="m-1 px-2 py-1 btn btn-secondary">
                                        <a target="_blank" class="text-light" href="/admin/warehouse/product_export_requests/<% item.id %>/show"><% item.code %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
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
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2">Đơn giá</th>
                                <th rowspan="2" class="text-center">Số lượng</th>
                                <th colspan="3" class="text-center">Chi tiết</th>
                                <th rowspan="2">Thành tiền</th>
                            </tr>
                            <tr>
                                <th style="min-width: 120px">Phiếu mượn</th>
                                <th style="min-width: 100px">Xuất</th>
                                <th style="min-width: 100px">Được duyệt</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products" ng-class="{'disabled': !product.can_export}">
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <div><b>Model: </b><% product.model_name %></div>
                                        <div><b>Mã: </b><% product.code %></div>
                                        <div><b>Thương hiệu: </b><% product.brand_name %></div>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.unit_name %> <% product.unit_coefficient != 1 ? '(x' + product.unit_coefficient + ')' : '' %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% product.borrow_export_qty | number %></td>
                                    <td colspan="3" class="p-0" ng-if="product.details.length"></td>
                                    <td colspan="3" class="text-center v-align-middle" ng-if="!product.details.length">
                                        Chưa có phiếu mượn
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-right v-align-middle"><% product.total_amount | number %></td>
                                </tr>
                                <tr ng-repeat="d in product.details" ng-class="{'disabled': !product.can_export}">
                                    <td class="text-center v-align-middle">
                                        <a target="_blank" href="/admin/warehouse/product_export_requests/<% d.product_export_request.id %>/show">
                                            <% d.product_export_request.code %>
                                        </a>
                                    </td>
                                    <td class="text-center v-align-middle"><% d.qty %></td>
                                    <td class="text-center v-align-middle"><% d.approved_qty | number %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="form.products.length">
                                    <td colspan="8" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-right"><b><% form.sum_amount | number %></b></td>
                                </tr>
                            </tbody>
                        </table>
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
        <a href="{{ route('borrowExport.create') }}?borrow_export_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu xuất hàng mượn
        </a>
        @endIf
        <a href="{{ route('borrowExportRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.BorrowExportRequestProductDetail')
@include('partials.classes.warehouse.BorrowExportRequestProduct')
@include('partials.classes.warehouse.BorrowExportRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new BorrowExportRequest(@json($data), 'show');
    $scope.getFileName = getFileName;

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowExportRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowExportRequest.forAccounting') }}";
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
