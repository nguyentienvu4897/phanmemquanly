@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu gia hạn giữ: {{ $data['code'] }}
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
                        <div class="col-md-9">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label style="color: #2957a4; font-size: 13px; font-weight: 700; margin-bottom: 0.3rem">Ghi chú (Yêu cầu)</label>
                                        <textarea class="form-control" ng-model="form.note" disabled></textarea>
                                    </div>
                                </div>
                                <div class="col-md-12" ng-if="form.comment">
                                    <div class="form-group">
                                        <label style="color: #2957a4; font-size: 13px; font-weight: 700; margin-bottom: 0.3rem">Ghi chú duyệt</label>
                                        <textarea rows="3" class="form-control" ng-model="form.comment" disabled></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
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
                                    {{-- <div class="document-item" ng-if="!show">
                                        <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                            ng-click="addFile()"></a>
                                    </div> --}}
                                </div>
                                {{-- <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                    <strong><% errors['attachments'][0] %></strong>
                                </span> --}}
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
                                @if ($object->canApprove() || $object->canBKSApprove() || $object->canTPApprove())
                                    <th>
                                        <div class="border-checkbox-section" title="Cần xuất">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                                <label class="border-checkbox-label m-0" for="checkAll"></label>
                                            </div>
                                        </div>
                                    </th>
                                @endif
                                <th>Tên hàng hóa</th>
                                <th>Khách hàng</th>
                                <th>Hợp đồng</th>
                                <th>Đơn vị tính</th>
                                <th ng-if="form.status != 1">Đang giữ</th>
                                <th>Cần gia hạn</th>
                                <th>Ngày bắt đầu giữ</th>
                                <th>Hạn giữ hiện tại</th>
                                <th>Hạn giữ mới</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products" ng-if="product.extend_qty">
                                <td class="v-align-middle text-center"><% $index + 1 %></td>
                                @if ($object->canApprove() || $object->canBKSApprove() || $object->canTPApprove())
                                    <td class="v-align-middle text-center">
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-model="product.need_extend">
                                                <label class="border-checkbox-label m-0" for="product<% $index %>"></label>
                                            </div>
                                        </div>
                                    </td>
                                @endif
                                <td class="v-align-middle">
                                    <div><% product.product_name %></div>
                                    <b>Model: </b><% product.model_name %><br>
                                    <b>Mã: </b><% product.code %>
                                </td>
                                <td><% product.detail.customer.code %> - <% product.detail.customer.fullname %></td>
                                <td><a href="/admin/sale/firm-contracts/<% product.contractable_id %>" target="_blank" rel="noopener noreferrer"><% product.contractable_code %></a></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center" ng-if="form.status != 1"><% product.prepick_qty %></td>
                                <td class="text-center"><% product.extend_qty %></td>
                                <td class="text-center"><% (product.detail.start_date || product.detail.created_at) | toDate | date:'dd/MM/yyyy' %></td>
                                <td class="text-center"><% product.detail.expire_date | toDate | date:'dd/MM/yyyy' %></td>
                                @if ($object->canApprove() || $object->canBKSApprove() || $object->canTPApprove())
                                    <td>
                                        <input class="form-control date" type="text" ng-model="product.new_expire_date" ng-change="product.chooseDateForApprove(product.new_expire_date, $index)">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $index + '.new_expire_date'][0] %></strong>
                                        </span>
                                    </td>
                                @else
                                    <td class="text-center"><% product.new_expire_date %></td>
                                @endif
                            </tr>
                            <tr ng-if="form.products.length">
                                <td colspan="<% form.status != 1 ? 5 : 4 %>" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-center"></td>
                                <td class="text-center"><b><% form.sum_qty %></b></td>
                                <td></td>
                                <td></td>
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
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons" ng-disabled="loading.approve">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        {{-- <button ng-if="form.switch" class="btn btn-success btn-cons" ng-click="approve(4)" ng-disabled="loading.approve">
            <i class="fa fa-check" ng-if="!loading.approve"></i>
            <i class="fa fa-spinner fa-spin" ng-if="loading.approve"></i>
            Chuyển BKS duyệt
        </button> --}}
        <button class="btn btn-success btn-cons" ng-click="approve(2)" ng-disabled="loading.approve">
            <i class="fa fa-check" ng-if="!loading.approve"></i>
            <i class="fa fa-spinner fa-spin" ng-if="loading.approve"></i>
            KT Duyệt
        </button>
        @endIf
        @if ($object->canBKSApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(4)" ng-disabled="loading.approve">
            <i class="fa fa-check" ng-if="!loading.approve"></i>
            <i class="fa fa-spinner fa-spin" ng-if="loading.approve"></i>
            BGĐ Duyệt
        </button>
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons" ng-disabled="loading.approve">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        @endif
        @if ($object->canTPApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(5)" ng-disabled="loading.approve">
            <i class="fa fa-check" ng-if="!loading.approve"></i>
            <i class="fa fa-spinner fa-spin" ng-if="loading.approve"></i>
            TP Duyệt
        </button>
        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons" ng-disabled="loading.approve">
            <i class="fa fa-times"></i> Không duyệt
        </a>
        @endif
        <a href="{{ route('prepickExtendRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
                    <button type="button" class="btn btn-success" ng-click="deny()" ng-disabled="loading.approve">
                        <i ng-if="!loading.approve" class="fa fa-save"></i>
                        <i ng-if="loading.approve" class="fa fa-spinner fa-spin"></i>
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
@include('partials.classes.warehouse.PrepickExtendRequestDetail')
@include('partials.classes.warehouse.PrepickExtendRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.getFileName = getFileName;
    $scope.types = PREPICK_TYPES;
    $scope.form = new PrepickExtendRequest(@json($data));
    console.log($scope.form.products, @json($data));
    $scope.loading = {};

    $scope.approve = function(status) {
        $scope.loading.approve = true;
        let data = $scope.form.submit_data;
        data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('prepickExtendRequest.approve', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('prepickExtendRequest.index') }}?type=waiting_approve";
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

    $scope.deny = function() {
        $scope.loading.approve = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('prepickExtendRequest.deny', $data['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('prepickExtendRequest.index') }}?type=waiting_approve";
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

    @if ($object->status != 1)
    $scope.getDetail = function(form) {
        sendRequest({
            type: 'GET',
            url: "{{ route('prepickExtendRequest.getDataToCreate') }}",
            data: {
                warehouse_id: form.warehouse_id,
                employee_id: {{ $data['created_by'] }}
            },
            success: function(response) {
                if (response.success) {
                    form.updateQty(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }
    $scope.getDetail($scope.form);
    @endIf

})
</script>
@endsection
