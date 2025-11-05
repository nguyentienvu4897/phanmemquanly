@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Chi tiết yêu cầu chuyển hàng {{$object->code}}
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Ngày lập</label>
                                <input class="form-control" type="text" value="<% form.created_at %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Người lập</label>
                                <input class="form-control" type="text" value="<% form.creator %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" type="text" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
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
                                    <th rowspan="2">Giá niêm yết</th>
                                    <th rowspan="2">SL tồn</th>
                                    <th rowspan="2">SL cần</th>
                                    <th colspan="5" class="text-center">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th>Khách hàng</th>
                                    <th>SL yêu cầu</th>
                                    <th ng-if="form.status == 12">Được nhận</th>
                                    <th>Ngày cần</th>
                                    <th>Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <b>Model: </b><% product.model_name %><br>
                                        <b>Mã hàng: </b><% product.code %>
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-right">
                                        <% product.price | number %>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center">
                                        <% product.display_in_stock || '-' %>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.sum_qty %></td>
                                    <td class="p-0" colspan="5"></td>
                                </tr>
                                <tr ng-repeat="c in product.customers">
                                    <td><% c.customer_name %></td>
                                    <td class="text-center"><% c.qty %></td>
                                    <td ng-if="form.status == 12" class="text-center"><% c.allocated_qty | number %></td>
                                    <td><% c.date_needed %></td>
                                    <td><% c.note %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                            </tbody>
                        </table>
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
                        <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.comment[0] %></strong>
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
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    </div>
                </div>
            </div>
            @endIf
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button type="button" class="btn btn-danger btn-cons" ng-click="reject()" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a href="{{ route('productExportRequest.create') }}?product_transfer_request_id={{$object->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-remove"></i> Tổng hợp
        </a>
        <a href="{{ route('productTransferRequest.forAccounting') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @else
        @if ($object->canEdit())
        <a href="{{ route('productTransferRequest.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('productTransferRequest.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @endIf
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert2.min.js') }}"></script>
@include('partials.classes.warehouse.ProductTransferRequestProductDetail')
@include('partials.classes.warehouse.ProductTransferRequestProduct')
@include('partials.classes.warehouse.ProductTransferRequest')
<script>
app.controller('Warehouse', function($scope, $http, $location, $sce) {
    $scope.loading = {};
    $scope.form = new ProductTransferRequest(@json($data), 'show');
    $scope.getFileName = getFileName;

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

    $scope.reject = function() {
        let data = {
            comment: $scope.form.comment,
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('productTransferRequest.reject', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('productTransferRequest.forAccounting') }}";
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
</script>
@endsection
