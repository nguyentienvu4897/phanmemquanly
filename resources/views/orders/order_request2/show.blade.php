@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết yêu cầu đặt hàng nhập khẩu {{$object->code}}
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Yêu cầu đặt hàng gốc</label>
                                <div class="form-control">
                                    <a href="/admin/orders/root_order_request/<% form.root_order_request.id %>/show"><% form.root_order_request.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Phòng ban</label>
                                <input class="form-control" type="text" value="<% form.employee_create.info.department.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Thương hiệu</label>
                                <input class="form-control" type="text" value="<% form.brand.name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Trưởng phòng</label>
                                <input class="form-control" type="text" value="<% form.department_approver.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Người nhận yêu cầu</label>
                                <input class="form-control" type="text" value="<% form.approver.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" value="<% form.note || '_____' %>" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết</h4>
                    <div style="width:180px" class="ml-auto mr-2">
                        <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form)">
                            <option value="">Xem tồn</option>
                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                                <% w.name %>
                            </option>
                        </select>
                    </div>
                </div>
                <div class="card-block">
                    <div class="table-responsive">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Hàng hóa</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">Giá công bố của công ty</th>
                                    <th rowspan="2">SL tồn</th>
                                    <th rowspan="2">SL tối thiểu đặt mua</th>
                                    <th rowspan="2">SL đặt</th>
                                    <th colspan="3" class="text-center">Khách hàng</th>
                                </tr>
                                <tr>
                                    <th>Khách hàng</th>
                                    <th>SL yêu cầu</th>
                                    <th>SL duyệt</th>

                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><b><% product.product_name %></b></div>
                                        <div><b>Mã hàng: </b><% product.code %></div>
                                        <div><b>Model: </b><% product.model_name %></div>
                                        <div><b>Code đặt hàng: </b><% product.all_barcodes %></div>
                                        <div><b>Hãng sản xuất: </b><% product.manufacture_name %></div>
                                        <div><b>Xuất xứ: </b><% product.origin_name %></div>
                                        <div ng-if="product.product_note">
                                            <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                        </div>
                                        <div ng-if="product.note">
                                            <b>Ghi chú: </b><% product.note %>
                                        </div>

                                    </td>

                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center">
                                        <% product.display_in_stock || '-' %>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center">
                                        <% product.display_min_buy_qty || '-' %>
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><% product.sum_qty %></td>
                                    <td class="p-0" colspan="3"></td>
                                </tr>
                                <tr ng-repeat="c in product.customers" ng-class="{'adjusted': c.is_adjusted, 'disabled': c.status == 0}">
                                    <td>
                                        <div><% c.customer_name %></div>
                                        <div><b>Ngày cần: </b><% c.date_needed %></div>
                                        <div><b>Ghi chú: </b><% c.note %></div>
                                    </td>
                                    <td><% c.qty %></td>
                                    <td ng-if="form.status == 1 || form.status == 0">
                                        <span ng-if="c.status != 0"><% c.adjusted_qty %></span>
                                        <span ng-if="c.status == 0" class="text-danger">Đã hủy</span>
                                    </td>
                                    <td ng-if="form.status != 1 && form.status != 0" class="text-danger">Chưa duyệt</td>
                                </tr>
                                <tr ng-if="product.order_company_qty > 0" ng-class="{'disabled': product.status == 0}">
                                    <td><b>Đặt tồn kho</b></td>
                                    <td><% product.order_company_qty | number:0 %></td>
                                    <td>
                                        <span ng-if="product.status == 0" class="text-danger">Đã hủy</span>
                                        <span ng-if="product.status == 1"><% product.order_company_qty | number:0 %></span>
                                    </td>
                                </tr>

                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <hr>
    <div class="text-right">

        <a href="{{ route('orderRequest2.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

    <div class="modal fade" id="setNotificationModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="import-excel-form">
                    <div class="modal-header">
                        <h4 class="modal-title">Chọn luồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Chọn luồng</label>
                            <span class="text-danger">(*)</span>
                            <select class="select2-in-modal" ng-model="form.order_notification2_id">
                                <option value="" ng-selected="!form.order_notification2_id">Chọn luồng</option>
                                <option ng-repeat="n in notifications" value="<% n.id %>" ng-selected="form.order_notification2_id == n.id">
                                    <% n.employee_create.info.fullname %> - <% n.brand.name %> - <% n.expired_date | date:'dd/MM/yyyy' %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-success btn-cons" ng-if="form.order_notification2_id"
                            ng-click="submit(1)" ng-disabled="loading.submit">
                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Duyệt
                        </button>
                        <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                            <i class="fa fa-remove"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
{{--<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>--}}
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.order.OrderRequestProductDetail2')
@include('partials.classes.order.OrderRequestProduct2')
@include('partials.classes.order.OrderRequest2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.toggle = true;
    $scope.form = new OrderRequest2(@json($data), {mode: 'show', scope: $scope});
    $scope.notifications = @json($notifications);
    // $scope.toggleComment = function() {
	// 	$scope.toggle = !$scope.toggle;
    // }

    // $scope.calculateTime = function(time) {
    //     if (!time) return 'Vài giây trước';
    //     time = new Date(time).getTime();
    //     var now = Date.now();
    //     var diff = now - time;
    //     if (diff < 0) return '';
    //     if (Math.round(diff / 31536000000) > 0) return Math.round(diff / 31536000000) + " năm trước";
    //     if (Math.round(diff / 2592000000) > 0) return Math.round(diff / 2592000000) + " tháng trước";
    //     if (Math.round(diff / 604800000) > 0) return Math.round(diff / 604800000) + " tuần trước";
    //     if (Math.round(diff / 86400000) > 0) return Math.round(diff / 86400000) + " ngày trước";
    //     if (Math.round(diff / 3600000) > 0) return Math.round(diff / 3600000) + " giờ trước";
    //     if (Math.round(diff / 60000) > 0) return Math.round(diff / 60000) + " phút trước";
    //     return "Vài giây trước";
    // }

    $scope.submit = function(status) {
        let data = $scope.form.approve_submit_data;
        data.status = status;
        if (!data.order_notification2_id && status == 1) {
            swal({
                title: "Chưa có luồng đặt hàng",
                text: "Bạn cần tạo luồng đặt hàng cho yêu cầu này hoặc thêm vào luồng sẵn có!",
                buttons: {
                    create: {
                        text: "Tạo luồng",
                        value: 'create'
                    },
                    set: {
                        text: "Thêm vào luồng",
                        value: 'set'
                    },
                },
            })
            .then((value) => {
                switch (value) {
                    case "create":
                        updateApproverComment(() => {
                            window.location.href = "{{ route('orderNotification2.create') }}?order_request=" + $scope.form.id;
                        });
                        break;
                    case "set":
                        $('#setNotificationModal').modal('show');
                        break;;
                }
            });
            return;
        }
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('orderRequest2.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderRequest2.forApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.submitCancel = function() {
        swal({
            title: "Hủy yêu cầu đặt hàng này",
            text: "Bạn có chắc chắn muốn thực hiện?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true,
            closeOnCancel: true
        }, function (isConfirm) {
            if (isConfirm) {
                $scope.loading.submit = true;
                $.ajax({
                    type: 'PUT',
                    url: "{{ route('orderRequest2.cancel', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },

                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('orderRequest2.forApprover') }}";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }
        })

    }

    function updateApproverComment(cb) {
        if (!$scope.form.approver_comment) return cb();
        sendRequest({
            type: 'POST',
            url: "{{ route('orderRequest2.updateApproverComment', $object->id) }}",
            data: $scope.form.approve_submit_data,
            success: function(response) {
                if (response.success) {
                    cb();
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            }
        }, $scope);
    }

    $scope.submitDepartment = function(status) {
        let data = {
            department_approver_comment: $scope.form.department_approver_comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('orderRequest2.departmentApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('orderRequest2.forDepartmentApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.updateStock = function(form) {
        if (!form.products || !form.products.length) return;
        if (!form.stock_query) {
            form.products.forEach(val => {
                val.in_stock = 0;
                val.prepick_qty = 0;
                val.in_warehouse = 0;
            })
        } else {
            let data = {
                employee_id: {{Auth::user()->id}},
                products: form.products.map(val => ({
                    product_id: val.product_id,
                }))
            };
            let query = $scope.form.stock_query.split("-");
            data[query[0]] = query[1];
            sendRequest({
                type: 'POST',
                url: "{{ route('warehouseInfo.stockOfProducts') }}",
                data: data,
                success: function(response) {
                    if (response.success) {
                        form.updateInStock(response.data);
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }
    }

    $scope.updateStock($scope.form);

    $scope.updatePrice = function(form) {
        if (!form.products || !form.products.length) return;
        sendRequest({
            type: 'POST',
            url: "{{ route('product.getPriceOfProducts') }}",
            data: {
                products: form.products.map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                }))
            },
            success: function(response) {
                if (response.success) {
                    form.updatePrice(response.data);
                } else {
                    toastr.warning(response.message);
                }
            }
        }, $scope);
    }

    $scope.updatePrice($scope.form);
})
</script>
@endsection
