@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<style>
    .tmp-approved {
        background-color: #d4ffd4;
    }
    .tmp-not-approved {
        background-color: #ecc8c8;
    }
</style>
@endsection

@section('title')
    Làm lại báo giá
@endsection
@section('content')
    <div ng-controller="PurchaseOrderShow">
        <div id="showQuotation">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header d-flex">
                            <h4>Thông tin chung</h4>
                        </div>
                        <div class="card-block">
                            <div class="row">
                                <div ng-class="{'col-md-6': quotation.child, 'col-md-12': !quotation.child}">
                                    <div class="form-group">
                                        <label class="form-label">Báo giá gốc</label>
                                        <div class="form-control"><% quotation.code %></div>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="quotation.child">
                                    <div class="form-group">
                                        <label class="form-label">Đã được tạo lại thành báo giá</label>
                                        <div class="form-control"><a href="/admin/quotations/<% quotation.child.id %>/showData"><% quotation.child.code %></a></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Số ngày hiệu lực <span class="text-danger">(*)</span></label>
                                        <input class="form-control" type="number" ng-value="quotation.date_of_entering" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Giá áp dụng</label>
                                        <select class="form-control" ng-model="quotation.price_type" disabled>
                                            <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="quotation.price_type == p.id"><% p.name %></option>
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
                                        <input class="form-control" type="text" ng-value="quotation.customer_name" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="quotation.customer_type != 1">
                                    <label class="form-label">Người liên hệ <span class="text-danger">(*)</span></label>
                                    <input type="text" class="form-control" ng-value="quotation.customer_contact_name" disabled>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Địa chỉ</label>
                                        <input class="form-control" type="text" ng-value="quotation.customer_address" disabled>
                                    </span>
                                    </div>
                                </div>
                                <div class="col-md-6" ng-if="quotation.customer_type != 1">
                                    <div class="form-group">
                                        <label class="form-label">Số điện thoại người liên hệ</label>
                                        <input class="form-control" type="text" ng-value="quotation.customer_contact_phone" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Số điện thoại</label>
                                        <input class="form-control" type="text" ng-value="quotation.customer_mobile" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Địa chỉ giao hàng</label>
                                        <input class="form-control" type="text" ng-value="quotation.delivery_place" disabled>
                                    </div>
                                </div>

                                <div class="col-md-6" ng-if="quotation.customer_type == 1">
                                    <div class="form-group">
                                        <label class="form-label">Tên gara</label>
                                        <input class="form-control" type="text" ng-value="quotation.gara_name" disabled>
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
                            <div class="row">
                                <div class="col-md-12 p-b-15">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                                <th class="text-center v-align-middle" style="width: 350px">Tên hàng</th>
                                                <th class="text-center v-align-middle">Model</th>
                                                <th class="text-center v-align-middle">ĐVT</th>
                                                <th class="text-center v-align-middle" style="width: 80px">Số lượng</th>
                                                <th class="text-center v-align-middle">Đơn giá</th>
                                                <th class="text-center v-align-middle">Thành tiền</th>
                                                <th class="text-center v-align-middle">Ảnh</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr ng-repeat="product in quotation.quotation_products"
                                                ng-class="{'tmp-approved': product.root_tmp_product, 'tmp-not-approved': product.tmp_product_id && !product.root_tmp_product}"
                                                ng-attr-title="<% (product.tmp_product_id && !product.root_tmp_product) ? 'Hàng tạm chưa được duyệt' : (product.root_tmp_product ? 'Hàng tạm đã được duyệt' : '') %>">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td style="width: 350px; max-width: 350px">
                                                    <% product.product_name %>
                                                    <div ng-if="product.note"><i><% product.note %></i></div>
                                                    <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                    <a href="javascript:void(0)" ng-click="showDiffProduct(product)" ng-if="product.root_tmp_product">
                                                        <small><i>Chi tiết duyệt hàng tạm</i></small>
                                                    </a>
                                                </td>
                                                <td><% product.model.name %></td>
                                                <td ng-if="!product.root_tmp_product"><% product.unit.name %></td>
                                                <td ng-if="product.root_tmp_product">
                                                    <select class="form-control select2-dynamic" ng-model="product.unit_id">
                                                        <option value="">Chọn đơn vị</option>
                                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="errors && errors['quotation_products.' + $index + '.unit_id']">
                                                        <strong><% errors['quotation_products.' + $index + '.unit_id'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <% product.quantity %>
                                                </td>
                                                <td class="text-right no-wrap">
                                                    <% product.price | number %>
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="errors && errors['quotation_products.' + $index + '.price']">
                                                        <strong><% errors['quotation_products.' + $index + '.price'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-right"><% product.total_amount | number %></td>
                                                <td class="text-center"><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="no-item text-center">
                                        <div ng-if="quotation.quotation_products.length == 0">
                                            <img src="{{ asset('images/no-product.svg') }}">
                                            <p>Chưa có hàng hóa nào</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Thông tin thanh toán</h4>
                        </div>
                        <div class="card-block" ng-cloak>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-3 text-right">
                                    Chi phí vận chuyển
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control text-right" ng-value="quotation.delivery_cost" disabled>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-3 text-right">
                                    Tổng thành tiền
                                </div>
                                <div class="col-md-3">
                                    <input class="form-control text-right" value="<% quotation.total_cost | number %>"
                                        type="text" disabled>
                                </div>
                            </div>

							<div class="row mb-2" ng-repeat="cost in quotation.costs">
								<div class="offset-md-6 col-md-3 text-right">
									<% cost.name %>
								</div>
								<div class="col-md-3">
									<input class="form-control text-right" value="<% cost.value %>" type="text"
										disabled>
								</div>
							</div>

                            <div class="row mb-2">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-3 text-right">
                                    Tổng trước thuế
                                </div>
                                <div class="col-md-3">
                                    <input class="form-control text-right" value="<% quotation.cost_before_vat | number %>"
                                        type="text" disabled>
                                </div>
                            </div>
                            <div class="row mb-2">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-3 text-right">
                                    VAT
                                </div>
                                <div class="col-md-3">
                                    <div class="input-group mb-0">
                                        <input class="form-control text-right" type="text" ng-value="quotation.vat_percent" disabled>
                                        <span class="input-group-addon">
                                            %
                                        </span>
                                        <input class="form-control text-right" type="text" value="<% quotation.vat_cost | number %>"
                                            disabled><span class="help-block"></span>
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                </div>
                                <div class="col-md-3 text-right">
                                    Tổng thanh toán
                                </div>
                                <div class="col-md-3 p-b-10">
                                    <input class="form-control text-right" value="<% quotation.payed_cost | number %>"
                                        type="text" disabled>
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
                            <h4>Điều khoản báo giá</h4>
                            <div class="card-header-right">
                                <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                            </div>
                        </div>
                        <div class="card-block collapse show" id="footer">
                            <div class="form-group" ng-bind-html="trustAsHtml(quotation.footer)">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="diffProduct" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-large">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 class="semi-bold">Chi tiết duyệt hàng tạm</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body modal-body-large">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th class="text-center v-align-middle"></th>
                                    <th class="text-center v-align-middle">Tên hàng</th>
                                    <th class="text-center v-align-middle">Model</th>
                                    <th class="text-center v-align-middle">ĐVT</th>
                                    <th class="text-center v-align-middle">Đơn giá</th>
                                    <th class="text-center v-align-middle">Ảnh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">Hàng tạm</td>
                                    <td style="width: 350px; max-width: 350px">
                                        <% diff.tmp_product.product_name %>
                                        <div ng-bind-html="trustAsHtml(diff.tmp_product.getAttribute())"></div>
                                    </td>
                                    <td><% diff.tmp_product.model.name %></td>
                                    <td><% diff.tmp_product.tmp_unit.name %></td>
                                    <td class="text-right no-wrap">
                                        <% diff.tmp_product.tmp_price | number %>
                                    </td>
                                    <td class="text-center"><img ng-src="<% diff.tmp_product.avatar %>" alt="" style="max-width: 50px">
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center">Hàng đã duyệt</td>
                                    <td style="width: 350px; max-width: 350px">
                                        <span ng-class="{'text-danger': diff.product.product_name != diff.tmp_product.product_name}">
                                            <% diff.product.product_name %>
                                        </span>
                                        <div>
                                            <b>Thương hiệu:</b>
                                            <span ng-class="{'text-danger': diff.product.brand.name != diff.tmp_product.brand.name}">
                                                <% diff.product.brand.name %>
                                            </span>
                                        </div>
                                        <div>
                                            <b>Xuất xứ:</b>
                                            <span ng-class="{'text-danger': diff.product.origin.name != diff.tmp_product.origin.name}">
                                                <% diff.product.origin.name %>
                                            </span>
                                        </div>
                                        <div ng-class="{'text-danger': diff.product.attributes != diff.tmp_product.attributes}"
                                            ng-bind-html="trustAsHtml(diff.product.attributes)">
                                        </div>
                                    </td>
                                    <td ng-class="{'text-danger': diff.product.model.name != diff.tmp_product.model.name}"><% diff.product.model.name %></td>
                                    <td ng-class="{'text-danger': diff.product.unit.name != diff.tmp_product.tmp_unit.name}"><% diff.product.unit.name %></td>
                                    <td ng-class="{'text-danger': diff.product.price != diff.tmp_product.tmp_price}" class="text-right no-wrap">
                                        <% diff.product.price | number %>
                                    </td>
                                    <td class="text-center"><img ng-src="<% diff.product.avatar %>" alt="" style="max-width: 50px">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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

        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submitData()" ng-disabled="loading || quotation.child">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <a href="{{ route('quotationIndex') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.QuotationProductPromoGroupOption')
@include('partials.classes.sale.QuotationProductPromoGroup')
@include('partials.classes.sale.QuotationProduct')
@include('partials.classes.sale.Quotation')
<script>
    app.controller('PurchaseOrderShow', function($scope, $http, $sce) {
        $scope.quotation = new Quotation(@json($data), 'edit');
        $scope.price_types = price_types;
        $scope.submitData = function () {
            if (checkRemainTmpProduct($scope.quotation)) {
                swal({
                    title: "Lưu thất bại",
                    text: "Báo giá vẫn còn hàng tạm chưa được duyệt!",
                    type: "error",
                });
                return;
            }
            $scope.loading = true;

            $.ajax({
                type: 'POST',
                url: "{{ route('quotation.tmpProductChangeStore', $quotation->id) }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.quotation.submit_data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('quotationIndex') }}";
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $scope.trustAsHtml = function(html) {
            return $sce.trustAsHtml(html);
        }

        $scope.showDiffProduct = function(product) {
            if (!product.root_tmp_product) return;
            $('#diffProduct').modal('show');
            $scope.diff = {
                product: new QuotationProduct(product, new Quotation({price_type: $scope.quotation.price_type})),
                tmp_product: new QuotationProduct({...product.root_tmp_product}, new Quotation({price_type: $scope.quotation.price_type}))
            }
        }

        function checkRemainTmpProduct(quotation) {
            for (let i = 0; i < quotation.quotation_products.length; i++) {
                let product = quotation.quotation_products[i];
                if (product.tmp_product_id && !product.root_tmp_product) {
                    return true;
                }
            }
            return false;
        }
    });
</script>
@endsection
