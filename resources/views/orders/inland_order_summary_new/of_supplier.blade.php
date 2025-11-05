@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection
@section('title')
    Đơn hàng hãng theo nhà cung cấp
@endsection
@section('content')
    <div ng-controller="Order">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row mb-2">
                            <div class="col-md-4">
                                <select class="form-control select2" ng-model="form.supplier_id" ng-change="filter(1)">
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <a class="btn btn-primary" ng-if="form.supplier_id" href="/admin/orders/buy_contract2/create?supplier_id=<% form.supplier_id %>">
                                    Lập hợp đồng
                                </a>
                                <a class="btn btn-primary" ng-if="form.supplier_id" href="/admin/orders/buy_contract2/create?type=2&supplier_id=<% form.supplier_id %>">
                                    Lập phụ lục bổ sung
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div ng-if="loading.search">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.search && !form.items.length">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && form.items.length" class="table-responsive sticky-table-wraper basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Mã ĐH</th>
                                        <th colspan="7">Hàng hóa</th>
                                        <th rowspan="2">Kinh doanh</th>
                                        <th colspan="2">Khách hàng</th>
                                        <th colspan="3">Chi tiết</th>
                                        <th rowspan="2">Trạng thái</th>
                                    </tr>
                                    <tr>
                                        <th>Tên</th>
                                        <th>Mã</th>
                                        <th>Model</th>
                                        <th>Code đặt hàng</th>
                                        <th>ĐVT</th>
                                        <th>SL</th>
                                        <th>Đơn giá</th>
                                        <th>Tên KH</th>
                                        <th>SL</th>
                                        <th>Đã lập HĐ</th>
                                        <th>Đã về</th>
                                        <th>Chưa về</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="i in form.items">
                                        <td class="text-center v-align-middle" rowspan="<% i.supplier_rowspan %>"><% (current.page - 1) * per_page + $index + 1 %></td>
                                        <td rowspan="<% i.supplier_rowspan %>" class="v-align-middle">
											<div class="d-flex flex-nowrap">
												<a href="javascript:void(0)" ng-click="showDetails(i)" class="d-flex flex-nowrap">
													<% i.code %> <i ng-if="i.costs.length" class="fa fa-usd text-warning"></i>
												</a>
												<a href="javascript:void(0)" ng-click="showHistories(i)">
													<i class="fa fa-history text-primary ml-1"></i>
												</a>
											</div>
                                            <div ng-if="i.pi_code"><b>Số PI:</b> <% i.pi_code %></div>
                                            <div ng-if="i.pi_date"><b>Ngày PI:</b> <% i.pi_date %></div>
                                        </td>
                                        <td colspan="15" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat-start="product in i.products">
                                        <td rowspan="<% product.supplier_rowspan %>" class="v-align-middle" style="min-width: 400px; white-space: normal;">
                                            <div><b><% product.product_name %></b></div>
											<div><b>Tên TV: </b><% product.product.name %></div>
                                            <div ng-if="product.note"><b>Ghi chú: </b><% product.note %></div>
                                        </td>
                                        <td rowspan="<% product.supplier_rowspan %>" class="v-align-middle">
                                            <% product.code %>
                                        </td>
                                        <td rowspan="<% product.supplier_rowspan %>" class="v-align-middle">
                                            <% product.model_name %>
                                        </td>
                                        <td rowspan="<% product.supplier_rowspan %>" class="v-align-middle">
                                            <% product.product.order_code.name %>
                                        </td>
                                        <td rowspan="<% product.supplier_rowspan %>" class="v-align-middle">
                                            <% product.unit_name %>
                                        </td>
                                        <td rowspan="<% product.supplier_rowspan %>" class="text-center v-align-middle">
                                            <% product.total_qty | my_number %>
                                        </td>
                                        <td rowspan="<% product.supplier_rowspan %>" class="text-right v-align-middle">
                                            <% product.supplier_price %> <% product.parent.currency %>
                                        </td>
                                        <td colspan="8" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat-start="d in product.details">
                                        <td rowspan="<% d.supplier_rowspan %>" class="v-align-middle">
                                            <a target="_blank" href="/admin/orders/order_request2/<% d.order_request.id %>/show"><% d.order_request.code %></a>
                                            - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                                        </td>
                                        <td colspan="7" class="p-0 border-none"></td>
                                    </tr>
                                    <tr ng-repeat="c in d.customers" ng-class="{'disabled': c.detail.adjusted_qty == 0 || c.status == 0}">
                                        <td class="v-align-middle">
                                            <% c.customer_name %>
                                            <div ng-if="c.detail.note"><b>Ghi chú: </b><% c.detail.note %></div>
                                            <div ng-if="c.move_note"><b>Ghi chú điều chuyển: </b><% c.move_note %></div>
                                            <button class="btn btn-link px-0" ng-if="c.can_move" ng-click="showMoveSummary(c)">
                                                <small>Điều chuyển</small>
                                            </button>
                                            <button class="btn btn-link px-0 text-danger" ng-if="c.can_cancel" ng-click="cancelDetail(c)">
                                                <small>Hủy</small>
                                            </button>
                                        </td>
                                        <td class="text-center v-align-middle"><% c.detail.adjusted_qty | my_number %></td>
                                        <td class="text-center v-align-middle">
                                            <a href="javascript:void(0)" ng-click="showContracts(c, 'detail')">
                                                <% c.detail.contract_qty | my_number %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle"><% c.detail.allocated_qty | my_number %></td>
                                        <td class="text-center v-align-middle"><% (c.detail.adjusted_qty - c.detail.allocated_qty) | my_number %></td>
                                        <td class="v-align-middle">
                                            <b ng-if="c.status == 0" class="text-danger">Đã hủy</b>
                                            <b ng-if="c.status == 1 && c.detail.adjusted_qty == 0" class="text-danger">Không đặt</b>
                                            <b ng-if="c.status == 1 && c.detail.adjusted_qty != 0 && c.detail.adjusted_qty > c.detail.contract_qty" class="text-warning">Đang đi mua</b>
                                            <b ng-if="c.status == 1 && c.detail.adjusted_qty != 0 && c.detail.adjusted_qty == c.detail.contract_qty && c.detail.adjusted_qty > c.detail.allocated_qty" class="text-success">Đã lập hợp đồng</b>
                                            <b ng-if="c.status == 1 && c.detail.adjusted_qty != 0 && c.detail.adjusted_qty == c.detail.allocated_qty" class="text-success">Hoàn thành</b>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-if="product.addition > 0">
                                        <td class="v-align-middle">Tồn kho công ty</td>
                                        <td></td>
                                        <td class="text-center v-align-middle"><% product.addition | my_number %></td>
                                        <td class="text-center v-align-middle">
                                            <a href="javascript:void(0)" ng-click="showContracts(product, 'product')">
                                                <% product.contract_qty | my_number %>
                                            </a>
                                        </td>
                                        <td class="text-center v-align-middle"><% product.allocated_qty | my_number %></td>
                                        <td class="text-center v-align-middle"><% (product.addition - product.allocated_qty) | my_number %></td>
                                        <td class="v-align-middle">
                                            <b ng-if="product.addition == 0" class="text-danger">Không đặt</b>
                                            <b ng-if="product.addition != 0 && product.addition > product.contract_qty" class="text-warning">Đang đi mua</b>
                                            <b ng-if="product.addition != 0 && product.addition == product.contract_qty && product.addition > product.allocated_qty" class="text-success">Đã lập hợp đồng</b>
                                            <b ng-if="product.addition != 0 && product.addition == product.allocated_qty" class="text-success">Hoàn thành</b>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                    <tr ng-repeat-end class="p-0 border-none"></tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                    class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="moveSummary" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Điều chuyển</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Mã đơn hàng</th>
                                    <th>SL đặt tồn kho</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="loading.move">
                                    <td colspan="3">
                                        <i class="fa fa-spiner fa-spin"></i> Đang tải dữ liệu
                                    </td>
                                </tr>
                                <tr ng-if="!loading.move && !move_summaries.length">
                                    <td colspan="3">
                                        Không có dữ liệu
                                    </td>
                                </tr>
                                <tr ng-if="!loading.move && move_summaries.length" ng-repeat="s in move_summaries">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <a href="javascript:void(0)" ng-click="moveToSummary(s.parent.id)">
                                            <% s.parent.code %>
                                        </a>
                                    </td>
                                    <td class="text-center"><% s.addition | number %></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="summaryDetail" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Chi tiết <% current_summary.code %></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div ng-if="!loading.summary">
                            <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="false">
                                        Chi phí
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#km" role="tab" aria-expanded="false">
                                        Khuyến mại
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="chi_phi">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Chi phí</th>
                                                <th>Giá trị</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="cost in current_summary.costs">
                                                <td><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td class="text-right"><% cost.value %></td>
                                            </tr>
                                            <tr ng-if="!current_summary.costs.length">
                                                <td colspan="3">Không có chi phí</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="tab-pane p-0" id="km">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Hàng hóa</th>
                                                <th>Đơn vị</th>
                                                <th>Số lượng</th>
                                                <th>Đơn giá</th>
                                                <th>SL lập hợp đồng</th>
                                                <th>SL đã về</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="p in current_summary.promotions">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% p.product_name %></td>
                                                <td><% p.unit_name %></td>
                                                <td class="text-right"><% p.qty %></td>
                                                <td class="text-right"><% p.supplier_price %></td>
                                                <td class="text-center">
                                                    <% p.contract_qty | number %>
                                                </td>
                                                <td class="text-center">
                                                    <% p.arrived_qty | number %>
                                                </td>
                                            </tr>
                                            <tr ng-if="!current_summary.promotions.length">
                                                <td colspan="7">Không có hàng khuyến mại</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div ng-if="loading.summary"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="showContracts" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Các hợp đồng đã lập</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="!loading.contract && contracts && contracts.length">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Số hợp đồng</th>
                                    <th>Ngày lập</th>
                                    <th>Người lập</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="c in contracts">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <a href="/admin/orders/buy_contract2/<% c.id %>/show" target="blank">
                                            <% c.code %>
                                        </a>
                                    </td>
                                    <td><% c.created_at | toDate | date:'dd/MM/yyyy' %></td>
                                    <td><% c.employee_create.info.fullname %></td>
                                </tr>
                            </tbody>
                        </table>
                        <div ng-if="!loading.contract && (!contracts || !contracts.length)">Chưa có dữ liệu</div>
                        <div ng-if="loading.contract"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
                </div>
            </div>
        </div>

		<div class="modal fade" id="showHistories" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Lịch sử điều chuyển</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border" ng-if="!loading.history && histories && histories.length">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Ngày điều chuyển</th>
                                    <th>Người điều chuyển</th>
									<th>Từ PO</th>
									<th>Đến PO</th>
									<th>Tên hàng</th>
									<th>ĐVT</th>
									<th>SL</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="h in histories">
                                    <td class="text-center"><% $index + 1 %></td>
									<td><% h.created_at | toDate | date:'dd/MM/yyyy' %></td>
									<td><% h.employee.info.fullname %></td>
                                    <td>
                                        <a href="/admin/orders/order_summary2/<% h.from_order_summary2_id %>/show" target="blank">
                                            <% h.from_order_summary2.code %>
                                        </a>
                                    </td>
									<td>
                                        <a href="/admin/orders/order_summary2/<% h.to_order_summary2_id %>/show" target="blank">
                                            <% h.to_order_summary2.code %>
                                        </a>
                                    </td>
                                    <td><% h.product_name %></td>
                                    <td><% h.unit_name %></td>
									<td class="text-center"><% h.qty | number %></td>
                                </tr>
                            </tbody>
                        </table>
                        <div ng-if="!loading.history && (!histories || !histories.length)">Chưa có dữ liệu</div>
                        <div ng-if="loading.history"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.order.OrderSummary2')
@include('partials.classes.order.SummaryBySupplier')
<script>
angular.module("App").requires.push('ui.bootstrap');
    app.controller('Order', function ($scope) {
        $scope.loading = {};
        $scope.errors = {};

        $scope.arrayInclude = arrayInclude;

        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 20;
        let draw = 0;

        $scope.form = new SummaryBySupplier({});

		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('orderSummary2.getBySupplier') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					supplier_id: $scope.form.supplier_id,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.form.items = response.data.data;
						$scope.total_items = response.data.total;
						$scope.current.page = response.data.current_page;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.search = false;
					$scope.$applyAsync();
				}
            });
        }

		$scope.filter(1);

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
		};

        $scope.showMoveSummary = function(customer) {
            $('#moveSummary').modal('show');
            $scope.current_move = customer;
            $scope.searchMoveSummary();
        }

        $scope.showDetails = function(summary) {
            $('#summaryDetail').modal('show');
            $scope.current_summary = summary;
            $scope.loading.summary = true;
            $.ajax({
                type: 'GET',
                url: "/admin/orders/order_summary2/" + summary.id + "/getData",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {
                    if (response.success) {
						$scope.current_summary = new OrderSummary2(response.data);
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.summary = false;
					$scope.$applyAsync();
				}
            });
        }

        $scope.searchMoveSummary = function() {
            $scope.loading.move = true;
            $scope.$applyAsync();
            $.ajax({
                type: 'GET',
                url: "{{ route('orderSummary2.getSummaryToMove') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					detail_id: $scope.current_move.id,
				},
                success: function(response) {
                    if (response.success) {
						$scope.move_summaries = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.move = false;
					$scope.$applyAsync();
				}
            });
        }

        $scope.moveToSummary = function(id) {
            sendRequest({
                type: 'GET',
                url: "/admin/orders/order_summary2/" + id + "/moveDetailTo",
                data: {
					detail_id: $scope.current_move.id,
				},
                success: function(response) {
                    if (response.success) {
						$scope.filter(1);
                        $('#moveSummary').modal('hide');
					} else {
                        toastr.warning(response.message);
                    }
				}
            }, $scope);
        }

		$scope.showHistories = function(summary) {
			draw++;
			$scope.loading.history = true;
			$('#showHistories').modal('show');
            $.ajax({
                type: 'GET',
                url: "/admin/orders/order_summary2/" + summary.id + "/histories",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					draw: draw
				},
                success: function(response) {
                    if (response.success && response.draw == draw) {
						$scope.histories = response.data;
					}
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.history = false;
					$scope.$applyAsync();
				}
            });
        }

        $scope.showContracts = function(object, type) {
            $('#showContracts').modal('show');
            $scope.loading.contract = true;
            $.ajax({
                type: 'GET',
                url: "{{ route('buyContract2.getContracts') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    type: type,
                    summary_detail_id: type == 'detail' ? object.id : null,
                    summary_product_id: type == 'product' ? object.id : null
                },
                success: function(response) {
                    if (response.success) {
                        $scope.contracts = response.data;
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.contract = false;
                    $scope.$applyAsync();
                }
            });
        }

        $scope.cancelDetail = function(detail) {
            swal({
                title: "Xác nhận!",
                text: "Bạn chắc chắn muốn hủy mục này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    sendRequest({
                        type: 'POST',
                        url: "{{ route('orderSummary2.cancelDetail') }}",
                        data: {
                            detail_id: detail.id,
                        },
                        success: function(response) {
                            if (response.success) {
                                $scope.filter(1);
                            } else {
                                toastr.warning(response.message);
                            }
                        }
                    }, $scope);
                }
            })
        }

    })
</script>
@endsection
