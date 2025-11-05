@extends('layouts.app')
@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection
@section('title')
@if ($type == 'firm')
Tổng hợp PI trong nước theo hãng theo nhà cung cấp
@else
Tổng hợp PI trong nước tự do theo nhà cung cấp
@endif
@endsection
@section('content')
<div ng-controller="Order">
    <div class="row">
       <div class="col-lg-12">
          <div class="card accordion" id="myaccordion">
             <div class="card-block" data-toggle="collapse" data-parent="#myaccordion" data-target="#error1"  aria-expanded="true">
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
                      <button class="btn btn-success" ng-click="filter(1)">
                      Tìm kiếm
                      </button>
                      <button ng-click="createContract()"  class="btn btn-primary" ng-if="form.supplier_id" >
                      Lập hợp đồng
                      </button>
                      {{-- <a class="btn btn-primary" ng-if="form.supplier_id" href="/admin/orders/inland_buy_contract_new/create?type=2&<% stringParams %>">
                      Lập phụ lục bổ sung
                      </a> --}}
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
                            <th class="td-width-300" rowspan="2">Hàng hóa</th>
                            <th class="space-normal" rowspan="2">ĐVT</th>
                            <th colspan="6">Chi tiết</th>
                         </tr>
                         <tr>
                            <th class="space-normal">Dự kiến giao hàng</th>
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
                               <div ng-if="i.pi_number"><b>Số PI:</b> <a href="/admin/orders/inland_purchase_invoice/<% i.id %>/show" class="redirect"><% i.pi_number %></a></div>
                               <div ng-if="i.pi_date"><b>Ngày PI:</b> <% i.pi_date %></div>
                            </td>
                         </tr>
                         <tr ng-repeat-start="product in i.products">
                            <td rowspan="<% product.rowspan %>" class="v-align-middle td-width-300">
                               <div><b><% product.product_name %></b></div>
                               <div><b>Mã hàng: </b><% product.product.code %></div>
                               <div><b>Model: </b><% product.model_name %></div>
                               <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                               <div><b>Xuất xứ: </b><% product.product.origin.name %></div>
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
                            <td class="v-align-middle td-width-300">
                                <div ng-if="c.type == 1">
                                    <% c.customer.code %>
                                    <div> <a class="redirect" target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                    </div>
                                    <div ng-if="form.expand">
                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                    </div>
                                </div>
                                <div ng-if="c.type == 2">
                                    <div> <a class="redirect" target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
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
                            <td class="v-align-middle td-width-300">
                                <div ng-if="c.type == 1">
                                    <% c.customer.code %>
                                    <div> <a class="redirect" target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                    </div>
                                    <div ng-if="form.expand">
                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                        <div><b>Ngày cần:</b> <% c.date_needed | toDate | date:'dd/MM/yyyy' %></div>
                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                    </div>
                                </div>
                                <div ng-if="c.type == 2">
                                    <div> <a class="redirect" target="_blank" href="/admin/orders/inland_order_request_new/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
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
@include('partials.classes.order.InlandPurchaseInvoice')
<script>
angular.module("App").requires.push('ui.bootstrap');
    app.controller('Order', function ($scope) {
        $scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
        $scope.loading = {};
        $scope.errors = {};
        $scope.employees = EMPLOYEES;
        $scope.departments = @json(\App\Model\Common\Department::getForSelect());
        $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
        $scope.manufatures = @json(\App\Model\Product\Manufacture::getForSelect());
        $scope.form = {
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
            buyer_id: ''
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

		$scope.filter = function(page = 1) {
            // if (!$scope.form.supplier_id) {
            //     toastr.warning('Chưa chọn nhà cung cấp');
            //     return false;
            // }
            $scope.stringParams = 'type={{ $type }}&';
            $scope.stringParams += Object.keys($scope.form).filter(val => $scope.form[val])
                    .map(key => {
                        return `${key}=${$scope.form[key]}`;
                    }).join('&');


			draw++;
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('inlandPurchaseInvoice.getForContract') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ...$scope.form,
                    return_type : 2,
					per_page: $scope.per_page,
					current_page: $scope.current.page,
                    type: '{{ $type }}'
				},
                success: function(response) {
                    if (response.success) {
						$scope.items = response.data.data.map(val => new InlandPurchaseInvoice(val));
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

        $scope.createContract = function () {
            let href="/admin/orders/inland_buy_contract_new/create?" + $scope.stringParams;
            window.location.href = href;
        }

        $(document).on('click', '.redirect', function () {
            let href = $(this).attr('href');
            window.open(href, '_blank');
        })

        // $scope.redirect = function (href) {
        //     console.log(1);
        //     window.location.href = href;
        // }

    })
</script>
@endsection
