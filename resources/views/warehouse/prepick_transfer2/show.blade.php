@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

@endsection

@section('title')
Phiếu yêu cầu điều chuyển hàng giữ: {{ $data['code'] }}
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
							<div class="form-group custom-group">
								<label class="form-label">Người nhận</label>
								<input type="text" class="form-control"
									value="<% form.to_employee.info.department.code %> - <% form.to_employee.info.fullname %>" disabled>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group custom-group">
								<label class="form-label">Khách hàng nhận</label>
								<input type="text" class="form-control" value="<% form.to_customer.code %> - <% form.to_customer.fullname %>" disabled>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group custom-group">
								<label>Hạn giữ</label>
								<input type="text" class="form-control date" ng-model="form.expire_date" ng-disabled="form.status != 4">
							</div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['expire_date']">
                                <strong><% errors['expire_date'][0] %></strong>
                            </span>
						</div>
						<div class="col-md-6">
							<div class="form-group custom-group">
								<label>Ghi chú</label>
								<input type="text" class="form-control" ng-model="form.note" disabled>
							</div>
						</div>
                        <div class="col-md-12">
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
					<table class="table table-bordered no-more-tables table-head-border">
						<thead>
							<tr>
								<th rowspan="2">STT</th>
								{{-- <th rowspan="2">
									@if ($object->canApprove())
										<div class="border-checkbox-section" title="Duyệt">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="checkAll" ng-change="changeApprove()" ng-model="form.check_all">
                                                <label class="border-checkbox-label m-0" for="checkAll"></label>
                                            </div>
                                        </div>
									@else
										Duyệt
									@endIf
								</th> --}}
								<th rowspan="2">Tên hàng</th>
								<th rowspan="2">Mã hàng</th>
								<th rowspan="2">Đơn vị tính</th>
								<th rowspan="2">Từ xuất giữ</th>
								<th colspan="2">Số lượng</th>
								<th rowspan="2">Hợp đồng</th>
							</tr>
							<tr>
								<th>Đang giữ</th>
								<th>Chuyển</th>
							</tr>
						</thead>
						<tbody>
							<tr ng-repeat="product in form.products" ng-class="{disabled: !product.approve}">
								<td class="v-align-middle text-center"><% $index + 1 %></td>
								{{-- <td class="text-center">
									<div class="border-checkbox-section">
										<div class="border-checkbox-group border-checkbox-group-primary">
											<input class="border-checkbox" type="checkbox" id="product<% $index %>" ng-change="changeApprove()" ng-model="product.approve" {{ $object->canApprove() ? '' : 'disabled' }}>
											<label class="border-checkbox-label m-0" for="product<% $index %>"></label>
										</div>
									</div>
								</td> --}}
								<td>
									<div><% product.product_name %></div>
								</td>
								<td><% product.code %></td>
								<td><% product.unit_name %></td>
								<td><% product.prepick_detail_name %></td>
								<td class="text-center"><% product.prepick_detail.qty | number %></td>
								<td class="text-center"><% product.qty %></td>
								<td><% product.contractable_code %></td>
							</tr>
							<tr ng-if="!form.products.length">
								<td colspan="8">Không có hàng hóa</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>

            <div class="row">
                <div class="col-md-6" ng-if="form.approver_comments">
                    <div class="card">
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
			    @if ($object->canApprove() || $object->canBKSApprove() || $object->canTPApprove())
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h4>Ghi chú duyệt</h4>
                        </div>
                        <div class="card-block">
                            <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.approver_comment[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                @endIf
            </div>
		</div>
	</div>

    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(2)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-check" ng-if="!loading.submit"></i>
			KT Duyệt
        </button>
        {{-- <button ng-if="form.switch" class="btn btn-success btn-cons" ng-click="approve(4)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-check" ng-if="!loading.submit"></i>
			Chuyển duyệt
        </button> --}}
        <button class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-times" ng-if="!loading.submit"></i>
			Không duyệt
        </button>
        @endIf
        @if ($object->canBKSApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(4)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-check" ng-if="!loading.submit"></i>
			BGĐ duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-times" ng-if="!loading.submit"></i>
			Không duyệt
        </button>
        @endif
        @if ($object->canTPApprove())
        <button class="btn btn-success btn-cons" ng-click="approve(5)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-check" ng-if="!loading.submit"></i>
			TP duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
            <i class="fa fa-spinner fa-spin" ng-if="loading.submit"></i>
			<i class="fa fa-times" ng-if="!loading.submit"></i>
			Không duyệt
        </button>
        @endif
        <a href="{{ route('PrepickTransfer2.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.warehouse.PrepickTransfer2')
<script>
app.controller('Warehouse', function($scope, $http, $location) {
    $scope.form = new PrepickTransfer2(@json($data), {mode: 'show', scope: $scope});
    $scope.getFileName = getFileName;
    $scope.loading = {};

    $scope.approve = function(status) {
        $scope.loading.submit = true;
		let data = $scope.form.approve_submit_data;
		data.status = status;
        $.ajax({
            type: 'POST',
            url: "{{ route('PrepickTransfer2.approve', $object->id) }}",
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('PrepickTransfer2.index') }}?type=approve";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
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

    // $scope.changeApprove = function() {
    //     let products = $scope.form.products.filter(val => val.approve).map(val => val.submit_data);
    //     sendRequest({
    //         type: 'POST',
    //         url: "{{ route('PrepickTransfer2.checkSwitchApprove') }}",
    //         data: {
    //             products: products
    //         },
    //         success: function(response) {
    //             if (response.success) {
    //                 $scope.form.switch = response.data;
    //             }
    //         },
    //     }, $scope);
    // }

    // $scope.changeApprove();

})
</script>
@endsection
