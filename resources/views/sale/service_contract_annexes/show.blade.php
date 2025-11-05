@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection
@section('title')
Chi tiết phụ lục giảm
@endsection

@section('content')
<div ng-controller="ContractShow">
	<div class="row">
		<div class="col-md-9">
			<div class="card">
				<div class="card-header d-flex">
					<h4>Thông tin chung</h4>
					<div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
					</div>
				</div>
				<div class="card-block">
					<div class="row" ng-cloak>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Hợp đồng</label>
								<input type="text" class="form-control" placeholder="Hợp đồng..."
									ng-model="form.contract.code" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Số phụ lục</label>
								<input class="form-control" ng-model="form.code" type="text" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Khách hàng</label>
								<input class="form-control" value="<% form.contract.customer_name %>" type="text" disabled>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">CMND/MST</label>
								<input class="form-control" ng-model="form.contract.identity_card_number" type="text" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Ngày cấp</label>
								<input class="form-control" type="text" disabled
										value="<% form.contract.identity_card_date ? (form.contract.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Nơi cấp</label>
								<select class="form-control" ng-model="form.contract.identity_card_place" disabled>
									<option value="" ng-selected="!form.contract.identity_card_place">Chọn Tỉnh/TP</option>
									<option ng-repeat="province in form.provinces" ng-value="province.id"
											ng-selected="form.contract.identity_card_place == province.id">
										<% province.name %>
									</option>
								</select>
							</div>
						</div>
					</div>
					<div class="row" ng-if="form.contract.customer_type == 2">
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Người đại diện</label>
								<input class="form-control" type="text" ng-value="form.contract.deputy_name" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Chức vụ</label>
								<input class="form-control" type="text" ng-value="form.contract.deputy_role" disabled>
							</div>
						</div>
						<div class="col-md-4">
							<div class="form-group">
								<label class="form-label">Diễn giải </label>
								<input class="form-control" ng-model="form.contract.note" type="text" disabled>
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
					<div class="row">
						<div class="col-md-12 p-b-15">
							<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#dich_vu"
                                       role="tab" aria-expanded="true">Gói dịch vụ</a>
                                </li>
								<li class="nav-item">
									<a class="nav-link" data-toggle="tab" href="#hang_hoa"
									role="tab" aria-expanded="true">Hàng hóa</a>
								</li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#dich_vu_dinh_kem"
                                       role="tab" aria-expanded="false">Dịch vụ đính kèm</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#chi_phi"
                                       role="tab" aria-expanded="false">Chi phí</a>
                                </li>
                                <li class="nav-item" ng-if="form.allowDiscountDelivery">
                                    <a class="nav-link" data-toggle="tab" href="#van_chuyen"
                                       role="tab" aria-expanded="false">Vận chuyển</a>
                                </li>
							</ul>
							<div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="dich_vu">
                                    <table
                                        class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Tên thiết bị, dịch vụ</th>
                                            <th rowspan="2">Cấp dịch vụ</th>
                                            <th rowspan="2">Hàng hóa áp dụng</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th colspan="2">Số lượng</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Thành tiền</th>

                                        </tr>
                                        <tr>
                                            <th>Trên hợp đồng</th>
                                            <th>Giảm</th>
                                        </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                        <tr ng-repeat="i in form.items track by $index" class="odd-row">
                                            <td class="text-center"><b><% $index + 1%></b></td>
                                            <td>
                                                <b><% i.service_code %> - <% i.service_name %></b>
                                            </td>
                                            <td><% i.contract_item.service_level.level.name %></td>
                                            <td><% i.contract_item.product_code %> - <% i.contract_item.product_name %></td>
                                            <td>Gói</td>
                                            <td class="text-center">
                                                <span><% i.contract_qty | number %></span>
                                            </td>
                                            <td class="text-right"><% i.qty %></td>
                                            <td class="text-right"><% i.price | number %></td>
                                            <td class="text-right"><% i.total_decrease | number %></td>

                                        </tr>
                                        </tbody>
                                    </table>
                                    <div class="no-item text-center" ng-if="form.items.length == 0">
                                        <p>Chưa có dịch vụ nào</p>
                                    </div>
                                </div>
								<div class="tab-pane p-0" id="hang_hoa">
									<table
										class="table table-bordered no-more-tables table-head-border">
										<thead>
											<tr>
												<th rowspan="2">STT</th>
												<th rowspan="2">Ảnh</th>
												<th rowspan="2">Tên hàng</th>
												<th rowspan="2">Mã hàng</th>
												<th rowspan="2">ĐVT</th>
												<th colspan="2">Số lượng</th>
												<th rowspan="2">Đơn giá</th>
												<th rowspan="2">Thành tiền</th>
											</tr>
											<tr>
												<th>Trên hợp đồng</th>
												<th>Giảm</th>
											</tr>
										</thead>
										<tbody ng-cloak>
											<tr ng-repeat="product in form.products" ng-class="{'disabled': product.quantity == 0, 'invalid': form.warehouse_liquidation_id && product.in_stock < product._quantity}">
												<td class="text-center"><% $index + 1 %></td>
												<td><img ng-src="<% product.contract_product.avatar %>" alt="" style="max-width: 50px"></td>
												<td>
													<% product.contract_product.product_name %>
													<div ng-if="product.note">
														<b>Ghi chú: </b><% product.note %>
													</div>
												</td>
												<td><% product.contract_product.code %></td>
												<td class="text-center">
													<span><% product.contract_product.unit_name %></span>
												</td>
												<td class="text-center">
													<span><% product.contract_qty | number %></span>
												</td>
												<td class="text-center"><% product.qty %></td>
												<td class="text-right no-wrap"><% product.price | number %></td>
												<td class="text-right"><% product.total_decrease | number %></td>
											</tr>
										</tbody>
									</table>
                                    <div class="no-item text-center" ng-if="form.products.length == 0">
                                        <p>Chưa có hàng hóa nào</p>
                                    </div>
								</div>
                                <div class="tab-pane p-0" id="dich_vu_dinh_kem">
                                    <table
                                        class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Dịch vụ đính kèm</th>
                                            <th>Tổng tiền hợp đồng</th>
                                        </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                        <tr ng-repeat="r in form.revenue_costs track by $index" >
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% r.name %></td>
                                            <td class="text-right"><% r.contract_price | number:0 %></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <div class="no-item text-center" ng-if="form.revenue_costs.length == 0">
                                        <p>Chưa có dịch vụ đính kèm nào</p>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="chi_phi">
                                    <table
                                        class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Chi phí</th>
                                            <th>Tổng tiền hợp đồng</th>
                                        </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                        <tr ng-repeat="c in form.costs track by $index" >
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% c.name %></td>
                                            <td class="text-right"><% c.contract_price | number:0 %></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                    <div class="no-item text-center" ng-if="form.costs.length == 0">
                                        <p>Chưa có chi phí nào</p>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="van_chuyen" ng-if="form.allowDiscountDelivery">
                                    <table
                                        class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>Tổng tiền hợp đồng</th>
                                            <th>Số tiền điều chỉnh giảm</th>
                                            <th>Thành tiền sau giảm</th>
                                        </tr>
                                        </thead>
                                        <tbody ng-cloak>
                                        <tr>
                                            <td class="text-right"><% form.contract_delivery_cost | number:0 %></td>
                                            <td class="text-right"><% form.delivery_annex_discount %></td>
                                            <td class="text-right"><% form.delivery_after_annex_discount | number:0 %></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="card">
				<div class="card-header">
					<h4>Thông tin thanh toán</h4>
				</div>
				<div class="card-block" ng-cloak>
					<div class="row">
						<div class="col-md-3 offset-md-6 text-right">
							Giá trị trước điều chỉnh
						</div>
						<div class="col-md-3 p-b-5">
							<input class="form-control text-right" ng-value="form.contract_value_before_annex | number"
								type="text" disabled>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 offset-md-6 text-right">
							Tổng điều chỉnh giảm
						</div>
						<div class="col-md-3 p-b-5">
							<input class="form-control text-right" ng-value="form.total_decrease | number"
								type="text" disabled>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 offset-md-6 text-right">
							VAT
						</div>
						<div class="col-md-3 p-b-5">
							<div class="input-group mb-0">
								<input class="form-control text-right" type="text"
									ng-value="form.vat_percent" disabled>
								<span class="input-group-addon">
									%
								</span>
								<input class="form-control text-right" type="text"
									ng-value="form.vat_cost | number" disabled>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 offset-md-6 text-right">
							Tổng điều chỉnh giảm sau VAT
						</div>
						<div class="col-md-3 p-b-5">
							<input class="form-control text-right" ng-value="form.total_decrease_after_vat | number"
								type="text" disabled>
						</div>
					</div>
					<div class="row">
						<div class="col-md-3 offset-md-6 text-right">
							Giá trị sau điều chỉnh
						</div>
						<div class="col-md-3 p-b-5">
							<input class="form-control text-right" ng-value="form.contract_value_after_annex | number"
								type="text" disabled>
						</div>
					</div>
				</div>
			</div>
			@if ($object->canApprove())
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
		</div>
		<div class="col-md-3">
			<div class="card">
				<div class="card-header">
					<h4>Tài khoản ngân hàng</h4>
				</div>
				<div class="card-block">
					<div class="row" ng-cloak>
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">Số tài khoản</label>
								<input class="form-control" ng-model="form.contract.account_number" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Tên tài khoản</label>
								<input class="form-control uppercase" ng-model="form.contract.account_name" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Ngân hàng</label>
								<input class="form-control" ng-model="form.contract.bank_name" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Tỉnh/TP</label>
								<select class="form-control" ng-model="form.contract.bank_province_id" disabled>
									<option value="" ng-selected="!form.contract.bank_province_id">Chọn Tỉnh/TP</option>
									<option ng-repeat="province in form.provinces track by $index"
											ng-selected="form.contract.bank_province_id == province.id"
											ng-value="province.id"><% province.name %>
									</option>
								</select>
							</div>
							<div class="form-group">
								<label class="form-label">Chi nhánh</label>
								<input class="form-control" ng-model="form.contract.bank_branch" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header">
					<h4>Liên hệ</h4>
				</div>
				<div class="card-block">
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">Tên liên hệ</label>
								<input class="form-control" ng-model="form.contract.customer_contact_name" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Địa chỉ liên hệ</label>
								<input class="form-control" ng-model="form.contract.contact_address" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Điện thoại </label>
								<input class="form-control" ng-model="form.contract.customer_contact_phone" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="card">
				<div class="card-header">
					<h4>Tài khoản công ty</h4>
				</div>
				<div class="card-block">
					<div class="row" ng-cloak>
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">Số tài khoản</label>
								<input class="form-control" ng-value="form.contract.company_account_number" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Tên tài khoản</label>
								<input class="form-control uppercase" ng-value="form.contract.company_account_name" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Ngân hàng</label>
								<input class="form-control" ng-value="form.contract.company_bank_name" type="text" disabled>
							</div>
							<div class="form-group">
								<label class="form-label">Chi nhánh</label>
								<input class="form-control" ng-value="form.contract.company_bank_branch" type="text" disabled>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>

	<div class="text-right">
		@if ($object->canApprove())
		<button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
			ng-disabled="loading.submit">
			<i ng-if="!loading.submit" class="fa fa-check"></i>
			<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
			Duyệt
		</button>
		<button type="button" class="btn btn-danger btn-cons" ng-click="submit(3)"
			ng-disabled="loading.submit">
			<i ng-if="!loading.submit" class="fa fa-times"></i>
			<i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
			Không duyệt
		</button>
		<a href="{{ route('ServiceContractAnnex.index') }}?type=approve" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
		@else
		<a href="{{ route('ServiceContractAnnex.index') }}" class="btn btn-danger btn-cons">
			<i class="fa fa-remove"></i> Quay lại
		</a>
		@endIf
	</div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.sale.ServiceContractAnnex')
<script>
    app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
        $scope.form = new ServiceContractAnnex(@json($object), {mode: 'show'});
		$scope.loading = {};

        $scope.submit = function(status) {
            $scope.loading.submit = true;
            $scope.errors = {};

            let dataSubmit = {
                comment: $scope.form.comment,
                status: status
            };

            let url = "{{ route('ServiceContractAnnex.approve', $object->id) }}";
            $.ajax({
                type: 'POST',
                url: url,
                data: dataSubmit,
                success: function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('ServiceContractAnnex.index') }}?type=approve";
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading.submit = false;

                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra!');
                    $scope.loading.submit = false;

                },
                complete: function() {
                    $scope.$apply();
                }
            });
        }
    });
</script>
@endsection
