@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết báo giá hàng thúc đẩy bán
@endsection
@section('content')
    <div ng-controller="PurchaseOrderShow">
        <div id="showQuotation">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header d-flex">
                            <h4>Thông tin chung</h4>
                            <div class="ml-auto">
                                Ngày tạo: {{ \Carbon\Carbon::parse($quotation->created_at)->format("d/m/Y - H:i") }}
                            </div>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div class="col-md-6" ng-if="quotation.root">
                                    <div class="form-group">
                                        <label class="form-label">Báo giá gốc</label>
                                        <div class="form-control"><a
                                                href="/admin/quotations/<% quotation.root.id %>/showData"><% quotation.root.code
                                                %></a></div>
                                    </div>
                                </div>
                                <div ng-class="{'col-md-6': quotation.root, 'col-md-12': !quotation.root}">
                                    <div class="form-group">
                                        <label class="form-label">Số báo giá</label>
                                        <div class="form-control"><% quotation.code %></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Số ngày hiệu lực <span class="text-danger">(*)</span></label>
                                        <input class="form-control" type="number" ng-model="quotation.date_of_entering">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Giá áp dụng</label>
                                        <select class="form-control" ng-model="quotation.price_type" disabled>
                                            <option ng-repeat="p in price_types" ng-value="p.id"
                                                    ng-selected="quotation.price_type == p.id"><% p.name %>
                                            </option>
                                        </select>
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
                                        <input class="form-control" type="text" ng-model="quotation.customer_name">
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="quotation.customer_type != 1">
                                    <label class="form-label">Người liên hệ <span class="text-danger">(*)</span></label>
                                    <input type="text" class="form-control" ng-model="quotation.customer_contact_name">
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Địa chỉ</label>
                                        <input class="form-control" type="text" ng-model="quotation.customer_address">
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="quotation.customer_type != 1">
                                    <div class="form-group">
                                        <label class="form-label">Số điện thoại người liên hệ</label>
                                        <input class="form-control" type="text"
                                               ng-model="quotation.customer_contact_phone">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Số điện thoại</label>
                                        <input class="form-control" type="text" ng-model="quotation.customer_mobile">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Địa chỉ giao hàng</label>
                                        <input class="form-control" type="text" ng-model="quotation.delivery_place">
                                    </div>
                                </div>

                                <div class="col-md-6" ng-if="quotation.customer_type == 1">
                                    <div class="form-group">
                                        <label class="form-label">Tên gara</label>
                                        <input class="form-control" type="text" ng-model="quotation.gara_name">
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
                                    <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab"
                                       aria-expanded="true">
                                        Hàng hóa
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab"
                                       aria-expanded="true">
                                        Dịch vụ đi kèm
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab"
                                       aria-expanded="true">
                                        Chi phí
                                    </a>
                                </li>
                            </ul>
                            <div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="hang_hoa">
                                    <div class="row">
                                        <div class="col-md-12 p-b-15">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                <tr>
                                                    <th style="width: 60px">STT</th>
                                                    <th style="width: 350px">Tên hàng</th>
                                                    <th>Mã</th>
                                                    <th>Model</th>
                                                    <th>ĐVT</th>
                                                    <th style="width: 80px">Số lượng</th>
                                                    <th>Đơn giá</th>
                                                    <th>Thành tiền</th>
                                                    <th>Giảm giá</th>
                                                    <th>Thành tiền sau giảm giá</th>
                                                    <th>Ảnh</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="product in quotation.quotation_products">
                                                    <td class="text-center"><% $index + 1 %></td>
                                                    <td style="width: 350px; max-width: 350px">
                                                        <% product.product_name %>
                                                        <div ng-if="product.note"><i><% product.note %></i></div>
                                                        <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                        <div class="text-danger my-2" ng-if="product.promo_campaign">
                                                            <i class="mask mask-gift"></i> Đang áp dụng chương trình
                                                            <% product.promo_campaign.name %>
                                                        </div>
                                                        <div
                                                            ng-if="product.promo_campaign && product.calculated_promo.length">
                                                            <b>Được tặng:</b>
                                                            <div ng-repeat="g in product.calculated_promo">
                                                                - <% g.selected.qty | number %> <% g.selected.unit_name
                                                                %> <% g.selected.product_name %> - <% g.selected.code %>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td><% product.code %></td>
                                                    <td><% product.model_name %></td>
                                                    <td><% product.unit_name %></td>
                                                    <td class="text-right">
                                                        <% product.quantity %>
                                                    </td>
                                                    <td class="text-right no-wrap">
                                                        <% product.price_before_liquidation | number %>
                                                    </td>
                                                    <td class="text-right">
                                                        <% product.total_amount_before_liquidation | number %>
                                                    </td>
                                                    <td class="text-right"><% product.total_liquidation_sale | number
                                                        %>
                                                    </td>
                                                    <td class="text-right"><% product.total_amount | number %></td>
                                                    <td><img ng-src="<% product.avatar %>" alt=""
                                                             style="max-width: 50px">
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
                                            <td><% cost.note %></td>
                                        </tr>
                                        <tr ng-if="!form.revenue_costs.length">
                                            <td colspan="4">Không có dịch vụ đi kèm</td>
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
                                            <td><% cost.note %></td>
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
                                <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer"
                                   aria-expanded="true"></i>
                            </div>
                        </div>
                        <div class="card-block collapse show" id="footer">
                            <div class="form-group" ng-bind-html="trustAsHtml(quotation.footer)">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Thông tin thanh toán</h4>
                        </div>
                        <div class="card-block" ng-cloak>
                            <div class="row mb-2">
                                <div class="col-md-5 text-right">
                                    Chi phí vận chuyển
                                </div>
                                <div class="col-md-7">
                                    <input type="text" class="form-control text-right" ng-model="quotation.delivery_cost" >
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-5 text-right">
                                    Tổng tiền hàng hóa
                                </div>
                                <div class="col-md-7">
                                    <input class="form-control text-right" value="<% quotation.total_cost | number %>"
                                           type="text" disabled>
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
                                    Tổng tiền chi phí
                                </div>
                                <div class="col-md-7 p-b-10">
                                    <input class="form-control text-right" value="<% form.sum_cost | number %>" type="text"
                                           disabled>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-5 text-right">
                                    Tổng thành tiền
                                </div>
                                <div class="col-md-7">
                                    <input class="form-control text-right" value="<% quotation.cost_before_vat | number %>" type="text" disabled>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-md-5 text-right">
                                    VAT
                                </div>
                                <div class="col-md-7">
                                    <div class="input-group mb-0">
                                        <input class="form-control text-right" type="text" ng-model="quotation.vat_percent" disabled>
                                        <span class="input-group-addon">%</span>
                                        <input class="form-control text-right" type="text" value="<% quotation.vat_cost | number %>"
                                               disabled><span class="help-block"></span>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-5 text-right">
                                    Tổng thanh toán
                                </div>
                                <div class="col-md-7 p-b-10">
                                    <input class="form-control text-right" value="<% quotation.payed_cost | number %>"
                                           type="text" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-right">
            <button class="btn btn-info btn-cons" ng-click="preview()" type="button">
                <i class="fa fa-eye"></i> Xem mẫu in
            </button>
            <a href="{{ route('liquidationQuotationIndex') }}" class="btn btn-danger btn-cons">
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

                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template"
                                    ng-model="template_id"
                                    ng-change="change()"
                            >
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in templateOptions"
                                        ng-selected="template_id == t.id"
                                ><% t.name %>
                                </option>
                            </select>
                        </div>

                        <div id="printPreview">
                            <div ng-if="loadingPreview">
                                <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                            </div>
                            <div class="d-flex justify-content-center" ng-if="!loadingPreview && previewData">
                                <div class="preview-print" style="width: unset;">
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
    @include('partials.classes.sale.LiquidationQuotationProduct')
    @include('partials.classes.sale.LiquidationQuotation')
    <script>
        app.controller('PurchaseOrderShow', function ($scope, $http, $sce) {
            $scope.quotation = new LiquidationQuotation(@json($data), 'show');
            $scope.form = $scope.quotation;
            $scope.price_types = price_types;
            $scope.previewData = {};

            $scope.printTemplateOptions = {
                '128': '{{ route('liquidationQuotation.viewMerchandisePromoteSale', ['id' => 'quotationId', 'template_type' => 1]) }}',
                '129': '{{ route('liquidationQuotation.viewMerchandisePromoteSale', ['id' => 'quotationId', 'template_type' => 2]) }}',
            }
            $scope.template_id = '';
            $scope.templateOptions = @json($merchandiseTemplates);

            $scope.change = function () {
                if ($scope.template_id) {
                    let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', {{$quotation->id}});
                    url += `&template_id=${$scope.template_id}`;
                    $scope.loadingPreview = true;

                    ajaxPreview(url);
                } else {
                    $scope.previewData = null;
                }
            }

            $scope.preview = function () {
                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $scope.loadingPreview = true;
                $scope.template_id = 128;
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', {{$quotation->id}});
                url += `&template_id=${$scope.template_id}`;
                ajaxPreview(url);
            };

            function ajaxPreview(url) {
                $.ajax({
                    type: 'GET',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.previewData = response.data;
                        }
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function () {
                        $scope.loadingPreview = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.trustAsHtml = function (html) {
                return $sce.trustAsHtml(html);
            }

            $(document).ready(function () {
                $('#showQuotation').find('input, select, textarea').prop('disabled', true);
            })

        });
    </script>
@endsection
