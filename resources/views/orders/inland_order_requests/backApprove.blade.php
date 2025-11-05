@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
Duyệt lại giá yêu cầu đặt hàng ngoài
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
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
                                <span class="text-danger">(*)</span>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                    <div class="document-item" ng-repeat="d in addition_attachments"
                                        title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                        <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                        <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                        <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                        <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.jpg,.png,.jpeg,.docx,.xls,.xlsx,.ppt,.pptx,.doc,.zip" id="document<% $index %>" name="attachments[]">
                                    </div>
                                    <div class="document-item">
                                        <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['attachments']">
                                    <strong><% errors['attachments'][0] %></strong>
                                </span>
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
                                <th colspan="2" class="text-center space-normal">Khách hàng</th>
                                <th rowspan="2">Tổng SL đặt</th>
                                <th rowspan="2">Giá đề xuất mua trước VAT  <span class="text-danger">(*)</span></th>
                                <th rowspan="2">Giá duyệt <span class="text-danger">(*)</span></th>
                                <th rowspan="2">Thành tiền đề xuất</th>
                                <th rowspan="2">Thành tiền duyệt</th>
                                <th colspan="2" class="text-center space-normal">Chênh lệch</th>
                                <th rowspan="2">Nhà cung cấp</th>
                                <th rowspan="2">Giá niêm yết</th>
                                <th rowspan="2">Tồn bán được</th>
                            </tr>
                            <tr>
                                <th class="td-width-300">Khách hàng</th>
                                <th class="space-normal">SL yêu cầu</th>
                                <th class="space-normal">Đơn giá</th>
                                <th class="td-width-200">Thành tiền</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td rowspan="<% product.rowspan %>">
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
                                    <td rowspan="<% product.rowspan %>" class="cost-cell">
                                        <input class="form-control" ng-model="product.suggest_price">
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['products.' + $index + '.suggest_price']">
                                            <strong><% errors['products.' + $index + '.suggest_price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-right">
                                        <% product.supplier_price %>
                                    </td>
                                    <td class="text-right" rowspan="<% product.rowspan %>"><% product.total_suggest_price | my_number %></td>
                                    <td class="text-right" rowspan="<% product.rowspan %>"><% product.total_supplier_price | my_number %></td>
                                    <td colspan="2" class="p-0 border-none"></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <select class="form-control select2-dynamic supplier-chooser" ng-model="product.supplier_id">
                                            <option value="" ng-selected="!product.supplier_id">Chọn nhà cung cấp</option>
                                            <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="product.supplier_id == s.id">
                                                <% s.fullname %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['products.' + $index + '.supplier_id']">
                                            <strong><% errors['products.' + $index + '.supplier_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% product.rowspan %>"><% product.price | number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center">
                                        <% product.display_in_warehouse || '-' %>
                                    </td>
                                </tr>
                                <tr ng-repeat="(key, c) in product.customers">
                                    <td>
                                            <div><% c.customer_name %></div>
                                            <div><b>Ngày cần: </b><% c.date_needed %></div>
                                            <div ng-if="c.note"><b>Ghi chú: </b><% c.note %></div>
                                            <div ng-if="c.comment"><b>Ghi chú duyệt: </b><% c.comment %></div>
                                    </td>
                                    <td class="text-center"><% c.qty %></td>
                                    <td rowspan="<% product.customers.length %>" ng-if="key == 0" class="text-right"><% product.diff_price | my_number %></td>
                                    <td rowspan="<% product.customers.length %>"ng-if="key == 0" class="text-right" rowspan="<% product.approve_rowspan %>"><% product.total_diff_price | my_number %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr>
                                    <td colspan="8" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-right"><b><% form.total_suggest_price | my_number %></b></td>
                                    <td class="text-right"><b><% form.total_supplier_price | my_number %></b></td>
                                    <td></td>
                                    <td class="text-right"><b><% form.total_diff_price | my_number %></b></td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                        <strong><% errors['products'][0] %></strong>
                    </span>
                </div>
                <hr>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        Thành tiền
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
                            <input class="form-control text-right" type="text" only-number decimal-upto="2"  value="<% form.vat_percent %>" ng-model="form.vat_percent" disabled>
                            <span class="input-group-addon">
                                %
                            </span>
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
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment" ng-disabled="true"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.approver_comment">
                            <strong><% errors.approver_comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu & Gửi
        </button>
        <a class="btn btn-primary btn-cons" href="{{route('inlandOrderRequest.print', $object->id)}}" target="_blank">
            <i class="fa fa-print"></i>
            In
        </a>
        <a href="{{ route('inlandOrderRequest.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.order.InlandOrderRequestBuyerProduct')
@include('partials.classes.order.InlandOrderRequestProductBuyer')
@include('partials.classes.order.InlandOrderRequestBuyer')
@include('partials.classes.order.InlandOrderRequestProductDetail')
@include('partials.classes.order.InlandOrderRequestProduct')
@include('partials.classes.order.InlandOrderRequest')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new InlandOrderRequest(@json($data), {mode: 'show'});
    $scope.suppliers = @json($suppliers);
    $scope.buyers = @json($buyers);
    $scope.loading = {};
    $scope.getFileName = getFileName;
    @include('orders.inland_order_requests.formJs')
    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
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
                    url: "{{ route('inlandOrderRequest.deleteFile', $object['id']) }}",
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }
        })
    }
    $scope.submit = function(status) {
        let data = $scope.form.approve_submit_data;
        $scope.loading.submit = true;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('inlandOrderRequest.backApproveSm', $object['id']) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('inlandOrderRequest.index') }}";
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

    $(document).on('show.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).removeClass('p-0');
    })

    $(document).on('hidden.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).addClass('p-0');
    })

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
