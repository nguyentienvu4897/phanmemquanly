@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phiếu báo hàng về: {{ $object->code }}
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
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Số Invoice</label>
                                <div class="form-control">
                                    <span ng-bind-html="trustAsHtml(form.invoice_link)"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="nhap_thang" ng-model="form.is_import_direct" disabled>
                                    <label class="border-checkbox-label" for="nhap_thang">Nhập thẳng</label>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3" ng-if="!form.is_import_direct">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Chọn kho nhận</label>
                                <select class="form-control select2" ng-model="form.warehouse_id" disabled>
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in form.warehouse_alls" value="<% w.id %>" ng-selected="form.warehouse_id == w.id">
                                        <% w.code %> - <% w.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Dự kiến về kho</label>
                                <input type="text" class="form-control date" ng-model="form.expected_time" disabled />
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">Hợp đồng</label>
                                <div class="form-control">
                                    <span ng-bind-html="trustAsHtml(form.contract_link)"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#chi_tiet"
                            role="tab" aria-expanded="true">Chi tiết</a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="chi_tiet">
                            <div class="card-header d-flex">
                                <h4>1. Hàng hóa</h4>
                            </div>
                            <div class="mb-5 basic-table" style="max-height: 700px;">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="space-normal">PI</th>
                                            <th class="space-normal">Model</th>
                                            <th class="space-normal">Code đặt hàng</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th class="space-normal">ĐVT</th>
                                            <th class="space-normal">Tổng SL</th>
                                            <th>Khách hàng</th>
                                            <th class="space-normal">SL</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <div ng-if="product.pi_number"><b>Số PI:</b> <% product.pi_number %></div>
                                                <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.all_barcodes %></td>
                                            <td rowspan="<% product.rowspan %>" class="td-width-300 v-align-middle">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle">
                                                <% product.qty | number %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat="c in product.details">
                                            <td class="v-align-middle td-width-300">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %>
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request2.id %>/show"> <% c.order_request2.code %> </a>
                                                        - <% c.order_request2.employee_create.info.fullname %> - <% c.order_request2.employee_create.info.department.code %>
                                                    </div>

                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>

                                                <div ng-if="c.type == 2">
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request2.id %>/show"> <% c.order_request2.code %> </a>
                                                        - <% c.order_request2.employee_create.info.fullname %> - <% c.order_request2.employee_create.info.department.code %>
                                                    </div>
                                                    <b>Tồn kho</b>
                                                </div>
                                            </td>
                                            <td class="v-align-middle"><% c.qty %></td>
                                        </tr>
                                        <tr ng-repeat-end class="p-0 border-none"></tr>
                                        <tr ng-if="!form.products.length">
                                            <td colspan="9">Không có hàng hóa</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card-header d-flex">
                                        <h4>2. Khuyến mại</h4>
                                    </div>
                                    <div class="mb-5">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th class="td-width-300">Hàng hóa</th>
                                                    <th>ĐVT</th>
                                                    <th>SL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat="product in form.invoice2.promotions">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td class="td-width-300">
                                                        <div><b><% product.product_name %></b></div>
                                                        <div><b>Tên TV:</b> <% product.product.name %></div>
                                                        <div><b>Mã hàng:</b> <% product.product.code %></div>
                                                    </td>
                                                    <td><% product.unit_name %></td>
                                                    <td>
                                                        <% product.qty %>
                                                        <div>Hợp đồng: <% product.contract_qty | number %></div>
                                                        <div ng-repeat="p in product.annex_addition_json">
                                                            <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr ng-if="!form.invoice2.promotions.length">
                                                    <td colspan="4">Không có hàng khuyến mại</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card-header d-flex">
                                        <h4>3. Hàng bảo hành</h4>
                                    </div>
                                    <div class="mb-5">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th class="td-width-300">Hàng hóa</th>
                                                    <th>ĐVT</th>
                                                    <th>SL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat="product in form.invoice2.product_guarantees">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td class="td-width-300">
                                                        <div><b><% product.product_name %></b></div>
                                                        <div><b>Tên TV:</b> <% product.product.name %></div>
                                                        <div><b>Mã hàng:</b> <% product.product.code %></div>
                                                    </td>
                                                    <td><% product.unit_name %></td>
                                                    <td>
                                                        <% product.qty %>
                                                        <div>Hợp đồng: <% product.contract_qty | number %></div>
                                                        <div ng-repeat="p in product.annex_addition_json">
                                                            <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr ng-if="!form.invoice2.product_guarantees.length">
                                                    <td colspan="4">Không có hàng bảo hành</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card-header d-flex">
                                        <h4>4. Hàng thừa thiếu</h4>
                                    </div>
                                    <div class="mb-5">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                                <tr>
                                                    <th>STT</th>
                                                    <th class="td-width-300">Hàng hóa</th>
                                                    <th>ĐVT</th>
                                                    <th>SL</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat="product in form.invoice2.product_discrepancies">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td class="td-width-300">
                                                        <div><b><% product.product_name %></b></div>
                                                        <div><b>Tên TV:</b> <% product.product.name %></div>
                                                        <div><b>Mã hàng:</b> <% product.product.code %></div>
                                                    </td>
                                                    <td><% product.unit_name %></td>
                                                    <td>
                                                        <% product.qty %>
                                                        <div>Hợp đồng: <% product.contract_qty | number %></div>
                                                        <div ng-repeat="p in product.annex_addition_json">
                                                            <b>Phụ lục <% p.code %>:</b><% p.qty | number %>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr ng-if="!form.invoice2.product_discrepancies.length">
                                                    <td colspan="4">Không có hàng thừa thiếu</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        @if ($object->canImport())
        <a href="{{ route('orderImportRequest.create') }}?notify_id={{$object->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-sticky-note-o"></i> Tạo phân bổ chi phí
        </a>
        @endIf
        <a href="{{ route('productArrivedNotify2.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.ProductArrivedNotify2')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new ProductArrivedNotify2(@json($object), 'show');
    $scope.loading = {};
})
</script>
@endsection
