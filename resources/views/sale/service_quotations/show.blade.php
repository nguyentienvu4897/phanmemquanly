@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết báo giá dịch vụ bảo dưỡng - sửa chữa
@endsection
@section('content')
    <div ng-controller="Sale">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin chung</h4>
                        <div class="ml-auto">
                            Ngày tạo: {{ \Carbon\Carbon::parse($object->created_at)->format("d/m/Y - H:i") }}
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Số báo giá</label>
                                    <div class="form-control"><% form.code %></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số ngày hiệu lực</label>
                                    <input class="form-control" type="number" ng-model="form.date_of_entering" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Giá áp dụng</label>
                                    <select class="form-control" ng-model="form.price_type" disabled>
                                        <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id"><% p.name %></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Ghi chú</label>
                                    <input class="form-control" type="text" ng-model="form.note" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin khách hàng</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control" type="text" value="<% form.customer.code %> - <% form.customer_name %>" disabled>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type != 1">
                                <label class="form-label">Người liên hệ</label>
                                <input type="text" class="form-control" ng-model="form.customer_contact_name" disabled>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control" type="text" ng-model="form.customer_address" disabled>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type != 1">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại người liên hệ</label>
                                    <input class="form-control" type="text" ng-model="form.customer_contact_phone" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input class="form-control" type="text" ng-model="form.customer_mobile" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Địa chỉ giao hàng</label>
                                    <input class="form-control" type="text" ng-model="form.delivery_place" disabled>
                                </div>
                            </div>

                            <div class="col-md-6" ng-if="form.customer_type == 1">
                                <div class="form-group">
                                    <label class="form-label">Tên gara</label>
                                    <input class="form-control" type="text" ng-model="form.gara_name" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#goi_dich_vu" role="tab" aria-expanded="true">
                                    Gói dịch vụ
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                    Hàng hóa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                                    Dịch vụ đi kèm
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="true">
                                    Chi phí
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="goi_dich_vu">
                                <div class="row">
                                    <div class="col-md-12 p-b-15">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                                <tr>
                                                    <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                                    <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên thiết bị, dịch vụ</th>
                                                    <th class="text-center v-align-middle">Cấp bảo dưỡng</th>
                                                    <th class="text-center v-align-middle">Hàng hoá áp dụng</th>
                                                    <th class="text-center v-align-middle">ĐVT</th>
                                                    <th class="text-center v-align-middle">Số lượng</th>
                                                    <th class="text-center v-align-middle">Đơn giá</th>
                                                    <th class="text-center v-align-middle">Thành tiền</th>
                                                    <th class="text-center v-align-middle">Giảm giá</th>
                                                    <th class="text-center v-align-middle">Thành tiền sau giảm giá</th>
                                                    <th class="text-center v-align-middle">Ảnh</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat-start="i in form.items" class="odd-row">
                                                    <td class="text-center"><b><% convertToRoman($index + 1) %></b></td>
                                                    <td>
                                                        <b><% i.name %></b>
                                                        <div ng-if="i.note"><b>Ghi chú:</b> <% i.note %></div>
                                                    </td>
                                                    <td><% i.service_level_name %></td>
                                                    <td><% i.product_code %> - <% i.product_name %></td>
                                                    <td>Gói</td>
                                                    <td class="text-center"><% i.qty %></td>
                                                    <td class="text-right"><% i.origin_price | number %></td>
                                                    <td class="text-right"><% i.total_price_before_discount | number %></td>
                                                    <td class="text-right"><% i.discount | number %></td>
                                                    <td class="text-right"><% i.total_price | number %></td>
                                                    <td class="text-center v-align-middle">
                                                    </td>
                                                </tr>
                                                <tr ng-repeat="product in i.products">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td>
                                                        <% product.product_name %>
                                                        <div ng-if="product.note"><b>Ghi chú:</b> <% product.note %></div>
                                                        <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                    </td>
                                                    <td></td>
                                                    <td></td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-center"><% product.qty %></td>
                                                    <td class="text-right no-wrap"><% product.origin_price | number %></td>
                                                    <td class="text-right"><% product.total_price_before_discount | number %></td>
                                                    <td class="text-right"><% product.discount | number %></td>
                                                    <td class="text-right"><% product.total_price | number %></td>
                                                    <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)">
                                                    </td>
                                                </tr>
                                                <tr ng-repeat-end>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="hang_hoa">
                                <div class="row">
                                    <div class="col-md-12 p-b-15">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                                <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên hàng</th>
                                                <th class="text-center v-align-middle">Mã hàng hóa</th>
                                                <th class="text-center v-align-middle">Model</th>
                                                <th class="text-center v-align-middle">ĐVT</th>
                                                <th class="text-center v-align-middle">Số lượng</th>
                                                <th class="text-center v-align-middle">Đơn giá</th>
                                                <th class="text-center v-align-middle">Thành tiền</th>
                                                <th class="text-center v-align-middle">Ảnh</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="product in form.quotation_products">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td>
                                                    <% product.product_name %>
                                                    <div ng-if="product.note"><b>Ghi chú:</b> <% product.note %></div>
                                                    <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                </td>
                                                <td><% product.code %></td>
                                                <td><% product.model.name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.qty %></td>
                                                <td class="text-right no-wrap"><% product.price | number %></td>
                                                <td class="text-right"><% product.total_price | number %></td>
                                                <td class="product-fancy text-center" ng-bind-html="trustAsHtml(product.fancy_gallery)">
                                                </td>
                                            </tr>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Dịch vụ đi kèm</th>
                                        <th>Giá trị</th>
                                        <th>Ghi chú</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="cost in form.revenue_costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td class="text-right"><% cost.value %></td>
                                        <th><% cost.note %></th>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane p-0" id="chi_phi">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Chi phí</th>
                                            <th>Giá trị</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td class="text-right"><% cost.value %></td>
                                            <th><% cost.note %></th>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="4">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Điều khoản báo giá</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="footer">
                        <div class="form-group" ng-bind-html="trustAsHtml(form.footer)">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin thanh toán</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Chi phí vận chuyển
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input type="text" class="form-control text-right" ng-value="form.delivery_cost" disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền gói dịch vụ
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.work_price | number %>" type="text"
                                       disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền hàng hóa
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.product_price | number %>" type="text"
                                       disabled>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng tiền dịch vụ đi kèm
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.total_revenue_cost | number %>" type="text"
                                       disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng chi phí
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.total_cost | number %>" type="text"
                                       disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng thành tiền
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.total_price | number %>"
                                       type="text" disabled>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5 text-right">
                                VAT
                            </div>
                            <div class="col-md-7 p-b-10">
                                <div class="input-group mb-0">
                                    <input class="form-control text-right" type="text" ng-model="form.vat_percent" disabled>
                                    <span class="input-group-addon">%</span>
                                    <input class="form-control text-right" type="text" value="<% form.vat_cost | number %>"
                                           disabled>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-5 text-right">
                                Tổng thanh toán
                            </div>
                            <div class="col-md-7 p-b-10">
                                <input class="form-control text-right" value="<% form.payed_cost | number %>"
                                       type="text" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-right">
        <a href="{{ route('serviceQuotation.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Đóng
        </a>
    </div>

    <div class="modal fade" id="previewPrint" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-large">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 class="semi-bold">Xem mẫu in báo giá</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body modal-body-large">

                    <div id="printPreview">
                        <div ng-if="loadingPreview">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div class="d-flex justify-content-center" ng-if="!loadingPreview && previewData">
                            <div class="preview-print">
                                <div class="w-100" ng-bind-html="trustAsHtml(previewData)"></div>
                            </div>
                        </div>
                        <div ng-if="!loadingPreview && !previewData">
                            Không có dữ liệu
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                        <i class="fa fa-remove"></i> Đóng
                    </button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.sale.ServiceQuotationItemProduct')
    @include('partials.classes.sale.ServiceQuotationItem')
    @include('partials.classes.sale.ServiceQuotationCost')
    @include('partials.classes.sale.ServiceQuotation')
    @include('partials.classes.sale.Product')
    <script>
        app.controller('Sale', function($scope, $http, $sce) {
            $scope.form = new ServiceQuotation(@json($data), 'show');
            $scope.price_types = price_types;
            $scope.previewData = {};
            $scope.convertToRoman = convertToRoman;
            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }
        });
    </script>
@endsection
