@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết yêu cầu đặt hàng trong nước {{$object->code}}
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
                            <div class="form-group">
                                Phòng ban: <% form.employee_create.info.department.name %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                Thương hiệu: <% form.brand.name %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                Trưởng phòng: <% form.department_approver.info.fullname %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                Người nhận yêu cầu: <% form.approver.info.fullname %>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                Ghi chú: <% form.note || '_____' %>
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
                                    <th rowspan="2">Tên hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">Code đặt hàng</th>
                                    <th rowspan="2">Mã hàng</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">Giá công bố của công ty</th>
                                    <th rowspan="2">SL tồn</th>
                                    <th rowspan="2">SL đặt</th>
                                    <th colspan="6" class="text-center">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th>Khách hàng</th>
                                    <th>SL yêu cầu</th>
                                    <th>SL sau điều chỉnh</th>
                                    <th>Ngày cần</th>
                                    <th>Ghi chú</th>
                                    @if ($object->canCancel())
                                    <th></th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <div ng-if="product.product_note">
                                            <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                        </div>
                                        <div ng-if="product.note">
                                            <b>Ghi chú: </b><% product.note %>
                                        </div>
                                        @if ($object->canApprove())
                                        <button type="button" class="btn btn-link btn-mini d-block"
                                            ng-click="product.showNote = !product.showNote" title="<% product.comment %>">
                                            <i class="fa fa-pencil"></i> <% product.comment || "Ghi chú duyệt" %>
                                        </button>
                                        <input class="form-control" type="text" ng-if="product.showNote"
                                            ng-model="product.comment" ng-blur="product.showNote = false">
                                        @else
                                        <div ng-if="product.comment">
                                            <b>Ghi chú duyệt: </b><% product.comment %>
                                        </div>
                                        @endIf
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.all_barcodes %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center">
                                        <% product.display_in_stock || '-' %>
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><% product.sum_qty %></td>
                                    <td class="p-0" colspan="5"></td>
                                </tr>
                                <tr ng-repeat="c in product.customers" ng-class="{'adjusted': c.is_adjusted}">
                                    <td><% c.customer_name %></td>
                                    <td><% c.qty %></td>
                                    <td ng-if="form.status == 1"><% c.adjusted_qty %></td>
                                    <td ng-if="form.status != 1" class="text-danger">Chưa duyệt</td>
                                    <td><% c.date_needed %></td>
                                    <td><% c.note %></td>
                                    @if ($object->canCancel())
                                    <td class="text-center" ng-if="c.can_cancel == 1">
                                        <button ng-click="c.submitCancel(c.id)" type="button" class="btn btn-small small-text text-danger">Hủy</button>
                                    </td>
                                    @endif
                                </tr>
                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @if ($object->canDepartmentApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_approver_comment">
                            <strong><% errors.department_approver_comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            @elseif ($object->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
					<div class="form-group" ng-if="form.department_approver_comment">
                        <label>Trưởng phòng duyệt</label>
                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment" disabled></textarea>
                    </div>
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_comment">
                            <strong><% errors.approver_comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            @else
            <div class="card" ng-if="form.department_approver_comment || form.approver_comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group" ng-if="form.department_approver_comment">
                        <label>Trưởng phòng</label>
                        <textarea class="form-control" rows="3" ng-model="form.department_approver_comment" disabled></textarea>
                    </div>
                    <div class="form-group" ng-if="form.approver_comment">
                        <label>Phòng mua</label>
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
                    </div>
                </div>
            </div>
            @endIf
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canDepartmentApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="submitDepartment(2)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submitDepartment(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Không duyệt
        </button>
        <a href="{{ route('inlandOrderRequest2.forDepartmentApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @elseif ($object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Không duyệt
        </button>
        <a href="{{ route('inlandOrderRequest2.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @elseif ($object->canCanCel())
            <button type="button" class="btn btn-danger btn-cons" ng-click="submitCancel()" ng-disabled="loading.submit">
                <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                Hủy
            </button>
            <a href="{{ route('inlandOrderRequest2.forApprover') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        @else
        @if ($object->canEdit())
        <a href="{{ route('inlandOrderRequest2.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('inlandOrderRequest2.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @endIf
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
                            <select class="select2-in-modal" ng-model="form.inland_order_notification2_id">
                                <option value="" ng-selected="!form.inland_order_notification2_id">Chọn luồng</option>
                                <option ng-repeat="n in notifications" value="<% n.id %>" ng-selected="form.inland_order_notification2_id == n.id">
                                    <% n.employee_create.info.fullname %> - <% n.brand.name %> - <% n.expired_date | date:'dd/MM/yyyy' %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-success btn-cons" ng-if="form.inland_order_notification2_id"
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
<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>
@include('partials.classes.order.InlandOrderRequestProductDetail2')
@include('partials.classes.order.InlandOrderRequestProduct2')
@include('partials.classes.order.InlandOrderRequest2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.toggle = true;
    $scope.form = new InlandOrderRequest2(@json($data), {mode: 'show', scope: $scope});
    $scope.notifications = @json($notifications);

    $scope.submit = function(status) {
        let data = $scope.form.approve_submit_data;
        data.status = status;
        if (!data.inland_order_notification2_id && status == 1) {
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
                            window.location.href = "{{ route('inlandOrderNotification2.create') }}?order_request=" + $scope.form.id;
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
            url: "{{ route('inlandOrderRequest2.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderRequest2.forApprover') }}";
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

    function updateApproverComment(cb) {
        if (!$scope.form.approver_comment) return cb();
        sendRequest({
            type: 'POST',
            url: "{{ route('inlandOrderRequest2.updateApproverComment', $object->id) }}",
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
            url: "{{ route('inlandOrderRequest2.departmentApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderRequest2.forDepartmentApprover') }}";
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
                    url: "{{ route('inlandOrderRequest2.cancel', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },

                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('inlandOrderRequest2.forApprover') }}";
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
