@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection
@section('title')
Tổng hợp PI nhập khẩu theo nhà cung cấp
@endsection
@section('content')
    <div ng-controller="Order">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">


                        <div class="row mb-2">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Trạng thái PI</label>
                                    <select class="form-control" ng-model="form.status_pi">
                                        <option value="">Chọn trạng thái</option>
                                        <option value="1">Đã lập hợp đồng</option>
                                        <option value="2">Chưa lập hợp đồng</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Số PI</label>
                                    <input class="form-control" type="text" ng-model="form.pi_number" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Ngày PI từ</label>
                                    <input class="form-control date" type="text" ng-model="form.pi_date_from" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Ngày PI đến</label>
                                    <input class="form-control date" type="text" ng-model="form.pi_date_to" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Ngày DK giao từ</label>
                                    <input class="form-control date" type="text" ng-model="form.delivery_expected_time_from" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Ngày DK giao đến</label>
                                    <input class="form-control date" type="text" ng-model="form.delivery_expected_time_to" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_id">
                                        <option value="">Chọn thương hiệu</option>
                                        <option ng-repeat="b in brands" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_id">
                                        <option value="">Chọn hãng sản xuất</option>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hàng hóa</label>
                                    <input class="form-control" type="text" ng-model="form.product_code" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Model</label>
                                    <input class="form-control" type="text" ng-model="form.model_name" />
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu yêu cầu</label>
                                    <input class="form-control" type="text" ng-model="form.root_order_request_code" />
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Chọn phương thức giao</label>
                                    <select class="form-control select2" ng-model="form.method">
                                        <option value="">Chọn</option>
                                        <option ng-repeat="m in shipping_methods" ng-value="m.id" ng-selected="form.method == m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhóm cảng đến</label>
                                    <select class="form-control select2" ng-model="form.group_end_port_id">
                                        <option value="">Chọn</option>
                                        <option ng-repeat="m in group_end_ports" ng-value="m.id" ng-selected="form.group_end_port_id == m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Người yêu cầu</label>
                                    <select class="form-control select2" ng-model="form.requester_id">
                                        <option value="">Chọn người yêu cầu</option>
                                        <option ng-repeat="b in employees" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phòng yêu cầu</label>
                                    <select class="form-control select2" ng-model="form.department_request_id">
                                        <option value="">Chọn phòng yêu cầu</option>
                                        <option ng-repeat="b in departments" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Người mua hàng</label>
                                    <select class="form-control select2" ng-model="form.buyer_id">
                                        <option value="">Chọn người mua hàng</option>
                                        <option ng-repeat="b in employees" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhà cung cấp</label>
                                    <select class="form-control select2" ng-model="form.supplier_id" ng-change="filter(1)">
                                        <option value="">Chọn nhà cung cấp</option>
                                        <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                            <% s.fullname %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <button class="btn btn-danger search-button mr-1" ng-click="reset()"><i class="fa fa-refresh"></i></button>
                                <button class="btn btn-success" ng-click="filter(1)">
                                    Tìm kiếm
                                </button>



                                <button ng-click="createContract()"  class="btn btn-primary" ng-if="form.supplier_id" >
                                    Lập hợp đồng
                                </button>

                                <button ng-click="createAdditionalContract()"  class="btn btn-primary" ng-if="form.supplier_id" >
                                    Lập phụ lục bổ sung
                                </button>

                                {{-- <button ng-click="createContractOnlyPromotion()"  class="btn btn-primary" ng-if="form.supplier_id" >
                                    HĐ chỉ có khuyến mại
                                </button> --}}
                                <div class="border-checkbox-section" style="display:inline;" title="Chỉ có khuyến mại" ng-if="form.supplier_id">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="only_promotion" ng-model="form.only_promotion">
                                        <label class="border-checkbox-label m-0" for="only_promotion">Chỉ có khuyến mại</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-right my-auto">
                                <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                                        <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div ng-if="loading.search">
                            <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.search && !items.length">
                            Chưa có dữ liệu
                        </div>
                        <div ng-if="!loading.search && items.length" class="table-responsive sticky-table-wraper basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th class="td-width-150" rowspan="2">PI</th>
                                        <th class="space-normal" rowspan="2">Model</th>
                                        <th class="space-normal" rowspan="2">Code đặt hàng</th>
                                        <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                        <th class="space-normal" rowspan="2">ĐVT</th>
                                        <th colspan="8">Chi tiết</th>
                                    </tr>
                                    <tr>
                                        <th class="space-normal">Dự kiến giao hàng</th>
                                        <th class="td-width-150">Phương thức giao</th>
                                        <th class="td-width-150">Nhóm cảng đến</th>
                                        <th class="td-width-300">Khách hàng</th>
                                        <th class="space-normal">SL PI</th>
                                        <th class="space-normal">Đã lập HĐ</th>
                                        <th class="space-normal">Chưa lập HĐ</th>
                                        <th class="space-normal">SL lập HĐ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="i in items">
                                        <td class="text-center v-align-middle" rowspan="<% i.rowspan %>"><% (current.page - 1) * per_page + $index + 1 %></td>
                                        <td rowspan="<% i.rowspan %>" class="v-align-middle">
                                            <div ng-if="i.pi_number"><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% i.id %>/show" target="_blank"><% i.pi_number %></a></div>
                                            <div ng-if="i.pi_date"><b>Ngày PI:</b> <% i.pi_date %></div>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="product in i.products">
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.model_name %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.all_barcodes %>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle td-width-300">
                                            <div><b><% product.product_name %></b></div>
											<div><b>Tên TV: </b><% product.product.name %></div>
											<div><b>Mã hàng: </b><% product.product.code %></div>
                                            <div ng-if="product.note"><b>Ghi chú: </b><% product.note %></div>
                                        </td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.unit_name %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="d in product.deliveries" ng-init="c = d.customers[0]">
                                        <td class="v-align-middle">
                                            <% c.delivery_expected_time %>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" disabled>
                                                <option value="">Chọn phương thức giao</option>
                                                <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-300">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>

                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>

                                            <div ng-if="c.type == 2">
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>
                                                <b>Tồn kho</b>
                                            </div>
                                        </td>
                                        <td class="v-align-middle"><% c.qty %></td>
                                        <td class="v-align-middle"><% c.contracted_qty %></td>
                                        <td class="v-align-middle"><% c.qty - c.contracted_qty %></td>
                                        <td class="v-align-middle"><% c.qty - c.contracted_qty %></td>
                                    </tr>
                                    <tr ng-repeat="c in d.customers track by $index" ng-if="$index > 0">
                                        <td class="v-align-middle">
                                            <% c.delivery_expected_time %>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.method" disabled>
                                                <option value="">Chọn phương thức giao</option>
                                                <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-150">
                                            <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                <option value="">Chọn</option>
                                                <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                    <% m.name %>
                                                </option>
                                            </select>
                                        </td>
                                        <td class="v-align-middle td-width-300">
                                            <div ng-if="c.type == 1">
                                                <% c.customer.code %>
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>

                                                <div ng-if="form.expand">
                                                    <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                    <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                                    <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                </div>
                                            </div>

                                            <div ng-if="c.type == 2">
                                                <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                    - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                </div>
                                                <b>Tồn kho</b>
                                            </div>
                                        </td>
                                        <td class="v-align-middle"><% c.qty %></td>
                                        <td class="v-align-middle"><% c.contracted_qty %></td>
                                        <td class="v-align-middle"><% c.qty - c.contracted_qty %></td>
                                        <td class="v-align-middle"><% c.qty - c.contracted_qty %></td>
                                    </tr>

                                    <tr ng-repeat-end class="p-0 border-none"></tr>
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

    </div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.order.PurchaseInvoice')
<script>
angular.module("App").requires.push('ui.bootstrap');
    app.controller('Order', function ($scope) {
        let initFilter = {
            supplier_id: '',
            customer_id: '',
            status_pi: '',
            pi_number: '',
            pi_date_from: '',
            pi_date_to: '',
            delivery_expected_time_from: '',
            delivery_expected_time_to: '',
            brand_id: '',
            manufacture_id: '',
            product_code: "",
            model_name: '',
            root_order_request_code: "",
            requester_id: '',
            department_request_id: '',
            buyer_id: '',
            method: '',
            group_end_port_id: '',
        }
        $scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
        $scope.loading = {};
        $scope.errors = {};
        $scope.employees = EMPLOYEES;
        $scope.departments = @json(\App\Model\Common\Department::getForSelect());
        $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
        $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
        $scope.shipping_methods = SHIPPING_METHODS;
        $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
        $scope.form = {
            ...initFilter
        }
        $scope.items = [];
        $scope.arrayInclude = arrayInclude;

        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 20;
        let draw = 0;

        $scope.$watchCollection('form', function () {
            $scope.filter(1);
        })
        $scope.reset = function () {
            $scope.form = {...initFilter}
        }
		$scope.filter = function(page = 1) {
			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;

            // $scope.stringParams = ``;
            // $scope.stringParams += Object.keys($scope.form).filter(val => $scope.form[val])
            //     .map(key => {
            //         return `${key}=${$scope.form[key]}`;
            //     }).join('&');
            // $scope.stringParams += `&only_promotion=${$scope.only_promotion ? '1' : '0'}`;
            // console.log($scope.stringParams);
            // $scope.stringParamsFnc();
			$.ajax({
                type: 'GET',
                url: "{{ route('purchaseInvoice.getBySupplier') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ...$scope.form,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
				},
                success: function(response) {
                    if (response.success) {
						$scope.items = response.data.data.map(val => new PurchaseInvoice(val));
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

        $scope.stringParamsFnc = () => {
            console.log($scope.only_promotion);
            $scope.stringParams = ``;
            $scope.stringParams += Object.keys($scope.form).filter(val => $scope.form[val])
                .map(key => {
                    if (key == 'only_promotion') {
                        return `${key}=${$scope.form[key] ? '1' : '0'}`;
                    }
                    return `${key}=${$scope.form[key]}`;
                }).join('&');
        }

        $scope.createContract = function () {
            $scope.stringParamsFnc();
            let href="/admin/orders/buy_contract2/create?" + $scope.stringParams;
            window.location.href = href;
        }

        $scope.createAdditionalContract = function () {
            $scope.stringParamsFnc();
            let href="/admin/orders/buy_contract2/create?type=2&" + $scope.stringParams;
            window.location.href = href;
        }


    })
</script>
@endsection
