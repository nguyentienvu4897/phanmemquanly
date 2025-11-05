@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu gia hạn hàng mượn: {{ $data['code'] }}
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
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Phiếu yêu cầu xuất hàng mượn</label>
                                <div class="form-control">
                                    <a href="/admin/warehouse/product_export_requests/<% form.product_export_request.id %>/show" target="blank">
                                        <% form.product_export_request.code %>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                            <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ngày hẹn trả</label>
                                <input type="text" class="form-control" ng-value="form.return_date | date:'dd/MM/yyyy'" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if ($object->canApprove())
                                <div class="form-group">
                                    <label>Ngày hẹn trả mới</label>
                                    <input type="text" class="form-control date" ng-model="form.new_return_date">
                                </div>
                            @else
                                <div class="form-group">
                                    <label>Ngày hẹn trả mới</label>
                                    <input type="text" class="form-control date" ng-model="form.new_return_date" disabled>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-12" ng-if="form.documents && form.documents.length">
                            <div class="form-group">
                                <label>File đính kèm: </label>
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
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng hóa</th>
                            <th>Model</th>
                            <th>Mã hàng hóa</th>
                            <th>Thương hiệu</th>
                            <th>SL mượn</th>
                            <th>Đã trả</th>
                            <th>Đơn vị tính</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.product_export_request.products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td class="text-center"><% product.base_exported_qty / product.unit_coefficient | number %></td>
                                <td class="text-center"><% product.borrow_returned_qty / product.unit_coefficient | number %></td>
                                <td><% product.unit_name %></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-center"><b><% form.sum_borrowed %></b></td>
                                <td class="text-center"><b><% form.sum_returned %></b></td>
                                <td></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card" ng-if="form.approver_comments">
                <div class="card-header">
                    <h4>Lịch sử ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Người duyệt</th>
                                <th>Nội dung ghi chú</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="comment in form.approver_comments">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% comment.approver %></td>
                                <td><% comment.approver_comment %></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($object->canApprove() || $object->canTPApprove() || $object->canBGDApprove())
            <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons" ng-disabled="loading.approve">
                <i class="fa fa-times"></i> Không duyệt
            </a>
        @endif
        @if ($object->canApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(2)" ng-disabled="loading.approve">
            <i ng-if="!loading.approve" class="fa fa-check"></i>
            <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
            Duyệt
        </button>
        @endIf
        @if ($object->canTPApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(4)" ng-disabled="loading.approve">
            <i ng-if="!loading.approve" class="fa fa-check"></i>
            <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
            TP Duyệt
        </button>
        @endIf
        @if ($object->canBGDApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(5)" ng-disabled="loading.approve">
            <i ng-if="!loading.approve" class="fa fa-check"></i>
            <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
            BGD Duyệt
        </button>
        @endIf
        <a href="{{ route('borrowExtendRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.BorrowExtendRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new BorrowExtendRequest(@json($data), 'show');
    $scope.getFileName = getFileName;

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowExtendRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowExtendRequest.forAccounting') }}";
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

    $scope.approve = function(status = 2) {
        $scope.loading.approve = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('borrowExtendRequest.approve', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                new_return_date: $scope.form.new_return_date,
                status: status
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('borrowExtendRequest.forAccounting') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.approve = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
