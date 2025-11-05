@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<style>
    td[id^='details-cell'] {
        background-color: #ecf2ff;
    }
    td.odd {
        background-color: #eee;
    }
    td.even {
        background-color: #fff;
    }
</style>
@endsection

@section('title')
Chi tiết yêu cầu đặt hàng ngoài {{$object->code}}
@endsection

@section('content')
<div ng-controller="OrderRequest">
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
                        <div class="col-md-12">
                            <div class="form-group">
                                Ghi chú: <% form.note || '_____' %>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File đính kèm: </label>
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
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết</h4>
                    @if ($object->status != 1)
                    <div style="width:180px" class="ml-auto mr-2">
                        <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form)">
                            <option value="">Xem tồn</option>
                            <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                                <% w.name %>
                            </option>
                        </select>
                    </div>
                    @endIf
                </div>
                <div class="card-block table-responsive">
                    @if ($object->status == 3 || $object->status == 6 || $object->status == 2)
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                <th rowspan="2">ĐVT</th>
                                <th colspan="2" class="text-center space-normal">Khách hàng</th>
                                <th rowspan="2">Tổng SL đặt</th>
                                <th rowspan="2">Giá đề xuất mua trước VAT</th>
                                <th rowspan="2">Thành tiền đề xuất</th>
                                <th colspan="2">VAT</th>
                                <th rowspan="2">Giá niêm yết</th>
                                <th rowspan="2">Tồn bán được</th>
                            </tr>
                            <tr>
                                <th class="td-width-300">Khách hàng</th>
                                <th class="space-normal">SL yêu cầu</th>
                                <th class="td-width-100">%</th>
                                <th>Số tiền</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td class="v-align-middle" rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" style="min-width:200px; max-width: 250px; white-space: normal;">
                                    <% product.product_name %>
                                    <div><b>Mã hàng: </b ><% product.code %></div>
                                    <div ng-if="product.product_note">
                                        <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                    </div>
                                    <div ng-if="product.note"><b>Nhà cung cấp đề xuất: </b ><% product.note %></div>
                                </td>
                                <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                <td colspan="2" class="p-0 border-none"></td>
                                <td rowspan="<% product.rowspan %>"><% product.sum_qty %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.suggest_price %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.total_suggest_price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right">
                                    <% product.vat_percent | number %>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right">
                                    <% product.total_amount_vat | my_number %>
                                </td>

                                <td rowspan="<% product.rowspan %>" class="text-center">
                                    <% product.price | number:0 %>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-center">
                                    <% product.display_in_warehouse || '-' %>
                                </td>
                            </tr>
                            <tr ng-repeat="c in product.customers">
                                <td>
                                    <div><% c.customer_name %></div>
                                    <div><b>Ngày cần: </b><% c.date_needed %></div>
                                    <div ng-if="c.note"><b>Ghi chú: </b><% c.note %></div>
                                    <div ng-if="c.comment"><b>Ghi chú duyệt: </b><% c.comment %></div>
                                </td>
                                <td class="text-center"><% c.qty %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <!-- <tr>
                                <td colspan="11" class="text-center"><b>Tổng cộng</b></td>
                                <td class="text-right"><b><% form.total_suggest_price | my_number %></b></td>
                            </tr> -->
                        </tbody>
                    </table>
                    @else
                        @include('orders.inland_order_requests.show_approve')
                    @endIf
                </div>
                <hr>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng cộng
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.total_cost | number %>" type="text" disabled>
                    </div>
                </div>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        VAT
                    </div>
                    <div class="col-md-3 p-b-10">
                        <div class="input-group mb-0">
                            <input class="form-control text-right" type="text" value="<% form.vat_cost | number %>" disabled>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng tiền sau VAT
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.cost_after_vat | number %>" type="text" disabled>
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
                        <label>Kiểm soát</label>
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
        <button type="button" class="btn btn-danger btn-cons" ng-click="submitDepartment(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a class="btn btn-primary btn-cons" href="{{route('inlandOrderRequest.print', $object->id)}}" target="_blank">
            <i class="fa fa-print"></i>
            In
        </a>
        <a href="{{ route('inlandOrderRequest.forDepartmentApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @elseif ($object->canApprove())
        <a href="{{ route('inlandOrderRequest.preApprove', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Duyệt
        </a>
        <a href="{{ route('inlandOrderRequest.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @else
        @if ($object->canEdit())
        <a href="{{ route('inlandOrderRequest.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('inlandOrderRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @endIf
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>
@include('partials.classes.order.InlandOrderRequestBuyerProduct')
@include('partials.classes.order.InlandOrderRequestBuyer')
@include('partials.classes.order.InlandOrderRequestProductBuyer')
@include('partials.classes.order.InlandOrderRequestProductDetail')
@include('partials.classes.order.InlandOrderRequestProduct')
@include('partials.classes.order.InlandOrderRequestSupplier')
@include('partials.classes.order.InlandOrderRequest')
<script>
app.controller('OrderRequest', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new InlandOrderRequest(@json($data), {mode: 'show', scope: $scope});
    $scope.getFileName = getFileName;

    @if ($object->status != 1)

    $scope.submitDepartment = function(status) {
        let data = {
            department_approver_comment: $scope.form.department_approver_comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderRequest.departmentApprove', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderRequest.forDepartmentApprover') }}";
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
    @else

    $(document).on('show.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).removeClass('p-0');
    })

    $(document).on('hidden.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).addClass('p-0');
    })
    @endIf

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
})
</script>
@endsection
