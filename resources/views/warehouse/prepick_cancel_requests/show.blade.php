@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu hủy hàng giữ: {{ $data['code'] }}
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
                        <div class="col-md-6">
                            <b>Khách hàng: </b><% form.customer.code %> - <% form.customer.fullname %>
                        </div>
                        <div class="col-md-6">
                            <b>Ghi chú: </b><% form.note || '_____' %>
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
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Mã hàng hóa</th>
                                <th rowspan="2">Thương hiệu</th>
                                <th colspan="2" class="text-center">Số lượng</th>
                                <th rowspan="2">Đơn vị tính</th>
                            </tr>
                            <tr>
                                <th class="text-center">Yêu cầu hủy</th>
                                <th class="text-center">Duyệt hủy</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.code %></td>
                                <td><% product.brand_name %></td>
                                <td class="text-center"><% product.qty %></td>
                                <td class="text-center"><% product.approved_qty | number %></td>
                                <td><% product.unit_name %></td>
                            </tr>
                        </tbody>
                    </table>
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
        <a href="{{ route('prepickCancel.create') }}?prepick_cancel_request_id={{$data['id']}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phiếu hủy hàng giữ
        </a>
        @endIf
        <a href="{{ route('prepickCancelRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
@include('partials.classes.warehouse.PrepickCancelRequestDetail')
@include('partials.classes.warehouse.PrepickCancelRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.loading = {};
    $scope.form = new PrepickCancelRequest(@json($data));

    @include('warehouse.prepick_cancel_requests.formJs')
    $scope.updateStock($scope.form);

    $scope.deny = function() {
        $scope.loading.deny = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('prepickCancelRequest.deny', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('prepickCancelRequest.forAccounting') }}";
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

    $scope.getApproveInfo = function() {
        sendRequest({
            type: 'GET',
            url: "{{ route('prepickCancelRequest.getApproveInfo', $object->id) }}",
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
})
</script>
@endsection
