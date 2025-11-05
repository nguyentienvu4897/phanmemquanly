@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('pages/timeline/style.css') }}">
<style>
	.user-profile {
		padding: 0!important;
	}
	.user-profile img {
		border-radius: 100%;
	}
	.cd-container {
		max-width: unset!important;
	}
</style>
@endsection
@section('title')
    Lịch sử cập nhật thông tin hàng hóa
@endsection

@section('breadcrumb')
    {!! Breadcrumbs::render('historyPro') !!}
@endsection

@section('content')

<div class="row" ng-controller="ProductHistory" ng-cloak>
	<div class="col-md-12">

		<div class="card">
			<div class="card-header">
				<h5>Lịch sử thay đổi</h5>
			</div>

			<div class="card-block">
                <div class="text-center">
                    <h4 ng-if="!versions || !versions.length">Chưa có dữ liệu</h4>
                </div>
				<div class="main-timeline" ng-if="versions && versions.length > 0">
					<div class="cd-timeline cd-container m-0 w-100">
						<div class="cd-timeline-block" ng-repeat="item in versions track by $index" ng-if="item.histories.length">
							<div class="cd-timeline-icon bg-primary">
								<div class="user-profile">
									<img ng-if="!item.user.info.image && !item.user.image" src="{{ asset('images/default-avatar.png') }}" width="45" height="45" alt="" title="<% item.user.fullname %>">
									<img ng-if="!item.user.image && item.user.info.image" src="<% item.user.info.image %>" width="45" height="45" alt="" title="<% item.user.info.fullname %>">
									<img ng-if="item.user.image" src="<% item.user.image %>" width="45" height="45" alt="" title="<% item.user.info.fullname %>">
								</div>
							</div>
							<!-- cd-timeline-img -->
							<div class="cd-timeline-content card_main">
								<div class="card-block">
									<table class="table table-bordered no-more-tables table-head-border" ng-if="item.histories.length > 0">
										<thead>
											<tr>
												<th class="text-center v-align-middle">STT</th>
												<th class="text-center v-align-middle">Tên trường sửa</th>
												<th class="text-center v-align-middle">Giá trị cũ</th>
												<th class="text-center v-align-middle">Giá trị mới</th>
											</tr>
										</thead>
										<tbody>
											<tr ng-repeat="row in item.histories">
												<td class="text-center"><% $index + 1 %></td>
												<td class="text-center"><% getNameColumn[row.column_name] || row.column_name %></td>
                                                <td>
                                                    <p ng-if="isHtml(row.column_name)" ng-bind-html="trustAsHtml(row.old_value)"></p>
                                                    <p ng-if="isNormal(row.column_name)"><% row.old_value %> </p>
													<div ng-if="row.column_name == 'units'">
														<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
															<li class="nav-item" ng-repeat="u in row.old_value" ng-class="{'active': $index == 0}">
                                                                <a class="nav-link h-100 d-flex align-items-center" data-toggle="tab"
																	href="#units-old<% item.idx %>-<% $index %>" role="tab">
																	<span ng-if="u.unit_coefficient != 1"><% u.unit.name %></span>
																	<b ng-if="u.unit_coefficient == 1" title="Đơn vị cơ bản"><% u.unit.name %></b>
																</a>
															</li>
														</ul>
														<div class="tab-content tab-custom">
															<div class="tab-pane p-0" ng-repeat="u in row.old_value" ng-class="{'active': $index == 0}"
																id="units-old<% item.idx %>-<% $index %>">
																<div class="row">
																	<div class="col-md-4">
																		<div class="form-group">
																			<label class="form-label">Hệ số quy đổi</label>
																			<input class="form-control" type="text" ng-value="u.unit_coefficient | number" disabled>
																		</div>
																	</div>
																	<div class="col-md-4">
																		<div class="form-group">
																			<label class="form-label">Giá vốn</label>
																			<input class="form-control" type="text" ng-value="u.cost_price | number" disabled>
																		</div>
																	</div>
																	<div class="col-md-4">
																		<div class="form-group">
																			<label class="form-label">Giá mua ngoài</label>
																			<input class="form-control" type="text" ng-value="u.buy_price | number" disabled>
																		</div>
																	</div>
																</div>
																<hr>
																<table class="table no-more-tables">
																	<thead>
																		<tr>
																			<th>Loại giá</th>
																			<th>Hệ số</th>
																			<th>Giá bán</th>
																			<th>Định mức đàm phán giá (%)</th>
																			<th>Ngày hiệu lực</th>
																		</tr>
																	</thead>
																	<tbody>
																		<tr ng-repeat-start="price in u.prices track by $index">
																			<td rowspan="<% price.expected_prices.length + 1 %>"><% getNamePrice(price.price_type_id) %></td>
																			<td><% price.coefficient | number %></td>
																			<td><% price.price | number %></td>
																			<td class="text-center"><% price.sale_max_percent | number %></td>
																			<td><b class="text-success">Đang áp dụng</b></td>
																		</tr>
																		<tr ng-repeat="p in price.expected_prices">
																			<td><% p.coefficient | number %></td>
																			<td><% p.price | number %></td>
																			<td class="text-center"><% p.sale_max_percent | number %></td>
																			<td><% p.effect_date | date:'dd/MM/yyyy' %></td>
																		</tr>
																		<tr ng-repeat-end></tr>
																	</tbody>
																</table>
															</div>
														</div>
													</div>


													<div ng-if="row.column_name == 'accessories' || row.column_name == 'recipe' || row.column_name == 'install_accessories'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>Mã phụ kiện</th>
																	<th>Tên phụ kiện</th>
																	<th>Code đặt hàng</th>
																	<th>Đơn vị tính</th>
																	<th>Số lượng</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.old_value track by $index">
																	<td><% p.product_code %></td>
																	<td><% p.product_name %></td>
																	<td><% p.order_code %></td>
																	<td><% p.unit_name %></td>
																	<td class="text-center"><% p.qty | number %></td>
																</tr>
																<tr ng-if="!row.old_value.length">
																	<td colspan="5">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
													<div ng-if="row.column_name == 'repair_accessories'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>Mã phụ kiện</th>
																	<th>Tên phụ kiện</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.old_value track by $index">
																	<td><% p.product_code %></td>
																	<td><% p.product_name %></td>
																</tr>
																<tr ng-if="!row.old_value.length">
																	<td colspan="2">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
													<div ng-if="row.column_name == 'tech_attachments'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>STT</th>
																	<th>Danh mục</th>
																	<th>Tài liệu</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.old_value track by $index">
																	<td><% $index + 1 %></td>
																	<td><% p.type %></td>
																	<td>
																		<div class="d-flex">
																			<div class="document-item" ng-repeat="d in p.files">
																				<a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
																				<a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
																			</div>
																		</div>
																	</td>
																</tr>
																<tr ng-if="!row.old_value.length">
																	<td colspan="3">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
													<div ng-if="row.column_name == 'company_coefficients'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>STT</th>
																	<th>Công ty</th>
																	<th>Hệ số</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.old_value track by $index">
																	<td><% $index + 1 %></td>
																	<td><% p.company %></td>
																	<td class="text-center"><% p.coefficient | number %></td>
																</tr>
																<tr ng-if="!row.old_value.length">
																	<td colspan="3">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
                                                    <div ng-if="row.column_name == 'product_cate'">
														<table class="table no-more-tables">
															<tbody>
																<tr ng-repeat="p in row.old_value track by $index">
																	<td><% $index + 1 %></td>
																	<td><% p %></td>
																</tr>
															</tbody>
														</table>
													</div>
                                                </td>
												<td>
                                                    <p ng-if="isHtml(row.column_name)" ng-bind-html="trustAsHtml(row.new_value)"></p>
                                                    <p ng-if="isNormal(row.column_name)"><% row.new_value %></p>
													<div ng-if="row.column_name == 'units'">
														<ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
															<li class="nav-item" ng-repeat="u in row.new_value" ng-class="{'active': $index == 0}">
																<a class="nav-link h-100 d-flex align-items-center" data-toggle="tab"
																	href="#units-new<% item.idx %>-<% $index %>" role="tab">
																	<span ng-if="u.unit_coefficient != 1"><% u.unit.name %></span>
																	<b ng-if="u.unit_coefficient == 1" title="Đơn vị cơ bản"><% u.unit.name %></b>
																</a>
															</li>
														</ul>
														<div class="tab-content tab-custom">
															<div class="tab-pane p-0" ng-repeat="u in row.new_value" ng-class="{'active': $index == 0}"
																id="units-new<% item.idx %>-<% $index %>">
																<div class="row">
																	<div class="col-md-4">
																		<div class="form-group">
																			<label class="form-label">Hệ số quy đổi</label>
																			<input class="form-control" type="text" ng-value="u.unit_coefficient | number" disabled>
																		</div>
																	</div>
																	<div class="col-md-4">
																		<div class="form-group">
																			<label class="form-label">Giá vốn</label>
																			<input class="form-control" type="text" ng-value="u.cost_price | number" disabled>
																		</div>
																	</div>
																	<div class="col-md-4">
																		<div class="form-group">
																			<label class="form-label">Giá mua ngoài</label>
																			<input class="form-control" type="text" ng-value="u.buy_price | number" disabled>
																		</div>
																	</div>
																</div>
																<hr>
																<table class="table no-more-tables">
																	<thead>
																		<tr>
																			<th>Loại giá</th>
																			<th>Hệ số</th>
																			<th>Giá bán</th>
																			<th>Định mức đàm phán giá (%)</th>
																			<th>Ngày hiệu lực</th>
																		</tr>
																	</thead>
																	<tbody>
																		<tr ng-repeat-start="price in u.prices track by $index">
																			<td rowspan="<% price.expected_prices.length + 1 %>"><% getNamePrice(price.price_type_id) %></td>
																			<td><% price.coefficient | number %></td>
																			<td><% price.price | number %></td>
																			<td class="text-center"><% price.sale_max_percent | number %></td>
																			<td><b class="text-success">Đang áp dụng</b></td>
																		</tr>
																		<tr ng-repeat="p in price.expected_prices">
																			<td><% p.coefficient | number %></td>
																			<td><% p.price | number %></td>
																			<td class="text-center"><% p.sale_max_percent | number %></td>
																			<td><% p.effect_date | date:'dd/MM/yyyy' %></td>
																		</tr>
																		<tr ng-repeat-end></tr>
																	</tbody>
																</table>
															</div>
														</div>
													</div>
													<div ng-if="row.column_name == 'accessories' || row.column_name == 'recipe' || row.column_name == 'install_accessories'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>Mã phụ kiện</th>
																	<th>Tên phụ kiện</th>
																	<th>Code đặt hàng</th>
																	<th>Đơn vị tính</th>
																	<th>Số lượng</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.new_value track by $index">
																	<td><% p.product_code %></td>
																	<td><% p.product_name %></td>
																	<td><% p.order_code %></td>
																	<td><% p.unit_name %></td>
																	<td class="text-center"><% p.qty | number %></td>
																</tr>
																<tr ng-if="!row.new_value.length">
																	<td colspan="5">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
													<div ng-if="row.column_name == 'repair_accessories'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>Mã phụ kiện</th>
																	<th>Tên phụ kiện</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.new_value track by $index">
																	<td><% p.product_code %></td>
																	<td><% p.product_name %></td>
																</tr>
																<tr ng-if="!row.new_value.length">
																	<td colspan="2">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
													<div ng-if="row.column_name == 'tech_attachments'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>STT</th>
																	<th>Danh mục</th>
																	<th>Tài liệu</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.new_value track by $index">
																	<td><% $index + 1 %></td>
																	<td><% p.type %></td>
																	<td>
																		<div class="d-flex">
																			<div class="document-item" ng-repeat="d in p.files">
																				<a href="<% d.path %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
																				<a href="<% d.path %>" target="_blank" class="mt-1 text-ellipsis" title="<% d.name %>"><% d.name %></a>
																			</div>
																		</div>
																	</td>
																</tr>
																<tr ng-if="!row.new_value.length">
																	<td colspan="3">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
													<div ng-if="row.column_name == 'company_coefficients'">
														<table class="table no-more-tables">
															<thead>
																<tr>
																	<th>STT</th>
																	<th>Công ty</th>
																	<th>Hệ số</th>
																</tr>
															</thead>
															<tbody>
																<tr ng-repeat="p in row.new_value track by $index">
																	<td><% $index + 1 %></td>
																	<td><% p.company %></td>
																	<td class="text-center"><% p.coefficient | number %></td>
																</tr>
																<tr ng-if="!row.new_value.length">
																	<td colspan="3">Chưa có dữ liệu</td>
																</tr>
															</tbody>
														</table>
													</div>
                                                    <div ng-if="row.column_name == 'product_cate'">
														<table class="table no-more-tables">
															<tbody>
																<tr ng-repeat="p in row.new_value track by $index">
																	<td><% $index + 1 %></td>
																	<td><% p %></td>
																</tr>
															</tbody>
														</table>
													</div>
                                                </td>
											</tr>
										</tbody>
									</table>
									<div class="button-tool pb-2 text-right">
										<a href="/admin/product_versions/<% item.id %>" class="btn btn-info">
                                            <i class="fa fa-history"></i> Xem phiên bản
                                        </a>
									</div>
								</div>
								<span class="cd-date"><% getDate(item.time) | date: 'H:mm:s dd/MM/yyyy' %></span>
								<span class="cd-details"></span>
							</div>
							<!-- cd-timeline-content -->
						</div>
						<!-- cd-timeline-block -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection

@section('script')
<script>
    app.controller('ProductHistory', function ($scope, $timeout, $sce) {
        $scope.product = @json($product);
        $scope.versions = @json($versions);
        $scope.units = @json($units);

        $scope.getNameColumn = {
            name: "Tên",
            product_type: "Đối tượng",
            product_cate: "Loại hàng hóa",
            model_id: "Model",
            barcodes: "Code đặt hàng (cũ)",
			barcode_id: "Code đặt hàng",
            code: "Mã sản phẩm",
            guarantee: "Thời gian bảo hành",
            guarantee_type: "Loại bảo hành",
            brand_id: "Thương hiệu",
            manufacture_id: "Hãng sản xuất",
            origin_id: "Xuất xứ",
            units: "Giá theo đơn vị",
            group_id: "Nhóm",
            attributes: "Thông số kĩ thuật",
            norm: "Định mức công lắp đặt",
            product_attributes: "Đặc điểm",
			suppliers: "Nhà cung cấp",
			promotion: "Khuyến mãi",
			english_name: "Tên tiếng Anh",
			note: 'Ghi chú',
			customs_name: 'Tên khai báo hải quan',
			hs_code: 'HS Code',
			import_tax: 'Thuế nhập khẩu (Không có CO)',
			import_tax_has_co: 'Thuế nhập khẩu (Có CO)',
			min_buy_qty: 'SL tối thiểu nhập mua',
			standard_accessories: 'Phụ kiện tiêu chuẩn',
			min_stock_qty: 'SL tồn kho tối thiểu',
			need_environment_tax: 'Tính thuế bảo vệ môi trường',
			environment_tax_coefficient: 'Hệ số tính thuế bảo vệ môi trường',
			rate_liquidation: '% giảm giá thanh lý',
			tech_attachments: 'Tài liệu kỹ thuật',
			accessories: 'Phụ kiện xuất kèm',
			install_accessories: 'Vật tư phục vụ lắp đặt',
			repair_accessories: 'Vật tư phục vụ sửa chữa - bảo dưỡng',
			recipe: 'Công thức ghép bộ',
			weight: "Trọng lượng",
			size: "Kích thước",
			company_coefficients: "Hệ số theo công ty"
        }

        $scope.isHtml = function(key) {
            return ['attributes', 'product_attributes', 'videos', 'standard_accessories'].includes(key);
        }

        $scope.isSpecial = function(key) {
            return ['units', 'accessories', 'install_accessories', 'repair_accessories', 'recipe', 'tech_attachments', 'company_coefficients', 'product_cate'].includes(key);
        }

        $scope.isNormal = function(key) {
            return !$scope.isHtml(key) && !$scope.isSpecial(key);
        }

        $scope.trustAsHtml = function(html) {
            return $sce.trustAsHtml(html);
        };

		$scope.getNamePrice = getNamePrice;

        $scope.getDate = function(time) {
            return new Date(time);
        };

		$scope.versions.forEach(version => {
			if (version.histories) {
				version.histories.forEach(val => {
					if ($scope.isSpecial(val.column_name)) {
						val.old_value = JSON.parse(val.old_value);
						val.new_value = JSON.parse(val.new_value);
					}
				})
			}
		})
    });
</script>
@endsection
