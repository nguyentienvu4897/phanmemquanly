@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
@endsection
@section('title')
    Chi tiết Phụ lục giảm: {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="ContractShow">
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin Hợp đồng - Khách hàng</h4>
                        <div class="ml-auto">
                            Ngày tạo: <% form.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row" ng-cloak>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Hợp đồng</label>
                                    <div class="input-group mb-0">
                                        <a class="form-control" style="padding-top: 10px; color: #0056b3"
                                            href="{{ route("firmContract.show", $firm_contract->parent_contract_id) }}"
                                           target="_blank"><% form.parent_contract.code %></a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Số phụ lục</label>
                                    <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control" value="<% form.customer_name %>" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Điện thoại</label>
                                    <input class="form-control" ng-model="form.customer_mobile" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control" ng-model="form.customer_address" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">CMND/MST</label>
                                    <input class="form-control" ng-model="form.identity_card_number" type="text" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngày cấp</label>
                                    <input class="form-control" type="text" disabled
                                           value="<% form.identity_card_date ? (form.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="form-label">Nơi cấp</label>
                                    <select class="form-control" ng-model="form.identity_card_place" disabled>
                                        <option value="" ng-selected="!form.identity_card_place">Chọn Tỉnh/TP</option>
                                        <option ng-repeat="province in form.provinces" ng-value="province.id"
                                                ng-selected="form.identity_card_place == province.id">
                                            <% province.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.customer_type == 2">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người đại diện</label>
                                    <input class="form-control" type="text" ng-value="form.deputy_name" disabled>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.customer_type == 2">
                                <div class="form-group custom-group">
                                    <label class="form-label">Chức vụ</label>
                                    <input class="form-control" type="text" ng-value="form.deputy_role" disabled>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.customer_type == 2">
                                <div class="form-group custom-group">
                                    <label class="form-label">Bảng giá</label>
                                    <select class="form-control" ng-value="form.price_type" disabled>
                                        <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                            <% p.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.customer_type == 2">
                                <div class="form-group custom-group">
                                    <label class="form-label">Diễn giải </label>
                                    <input class="form-control" ng-model="form.note" type="text">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin hàng hóa</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <ul class="nav nav-tabs  tabs nav-quotation nav-quotation-detail" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                                           role="tab" aria-expanded="true"> Hàng hóa </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#dich_vu_dinh_kem"
                                           role="tab" aria-expanded="false">Dịch vụ đính kèm</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#chi_phi"
                                           role="tab" aria-expanded="false">Chi phí</a>
                                    </li>
                                    <li class="nav-item" ng-if="form.allowDiscountDelivery">
                                        <a class="nav-link" data-toggle="tab" href="#van_chuyen"
                                           role="tab" aria-expanded="false">Vận chuyển</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#template"
                                           role="tab" aria-expanded="false" >
                                            Mẫu in
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0 active" id="hang_hoa">
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2">Ảnh</th>
                                                <th rowspan="2">Tên hàng</th>
                                                <th rowspan="2">Mã hàng</th>
                                                <th rowspan="2">ĐVT</th>
                                                <th colspan="2">Số lượng</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Thành tiền</th>
                                                <th rowspan="2">Doanh số vượt trội</th>
                                                <th rowspan="2">Đơn giá bán</th>
                                                <th rowspan="2">Thành tiền bán</th>
                                            </tr>
                                            <tr>
                                                <th>Trên hợp đồng</th>
                                                <th>Giảm</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="product in form.products" ng-class="{'disabled': product.quantity == 0, 'invalid': form.warehouse_liquidation_id && product.in_stock < product._quantity}">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                                <td><% product.product_name %></td>
                                                <td><% product.code %></td>
                                                <td class="text-center">
                                                    <span><% product.unit_name %></span>
                                                </td>
                                                <td class="text-center">
                                                    <span><% product.contract_quantity | number %></span>
                                                </td>
                                                <td class="text-center">
                                                    <span><% product.quantity | number %></span>
                                                </td>
                                                <td class="text-right no-wrap"><% product.price | number %></td>
                                                <td class="text-right no-wrap"><% product.total_cost | number %></td>
                                                <td class="text-right no-wrap"><% product.price_extra | number %></td>
                                                <td class="text-right"><% product.price_with_extra | number %></td>
                                                <td class="text-right"><% product.total_cost_with_extra | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="no-item text-center" ng-if="form.products.length == 0">
                                            <img src="{{ asset('images/no-product.svg') }}">
                                            <p>Chưa có hàng hóa nào</p>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
									<strong><% errors['products'][0] %></strong>
								</span>
                                    </div>

                                    <div class="tab-pane p-0" id="dich_vu_dinh_kem">
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2">Tên dịch vụ</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Doanh số vượt trội</th>
                                                <th rowspan="2">TT sau điều chỉnh</th>
                                                <th rowspan="2">Giảm giá</th>
                                                <th rowspan="2">Giá trị trước VAT</th>
                                                <th colspan="2">VAT</th>
                                                <th rowspan="2">Giá trị sau VAT</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="cost in form.revenue_costs track by $index" >
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td class="text-right"><% cost.price | number %></td>
                                                <td class="text-right"><% cost.value_extra | number %></td>
                                                <td class="text-right"><% cost.price_with_extra | number %></td>
                                                <td class="text-right"><% cost.value_discount | number %></td>
                                                <td class="text-right"><% cost.value_before_vat | number %></td>
                                                <td class="text-right"><% cost.vat_percent | my_number %></td>
                                                <td class="text-right"><% cost.vat_cost | number %></td>
                                                <td class="text-right"><% cost.value_after_vat | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="no-item text-center" ng-if="form.revenue_costs.length == 0">
                                            <p>Chưa có dịch vụ đính kèm nào</p>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="chi_phi">
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th rowspan="2">STT</th>
                                                <th rowspan="2">Tên chi phí</th>
                                                <th rowspan="2">Đơn giá</th>
                                                <th rowspan="2">Doanh số vượt trội</th>
                                                <th rowspan="2">TT sau điều chỉnh</th>
                                                <th rowspan="2">Giảm giá</th>
                                                <th rowspan="2">Giá trị trước VAT</th>
                                                <th colspan="2">VAT</th>
                                                <th rowspan="2">Giá trị sau VAT</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="cost in form.costs track by $index" >
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><% cost.name %></td>
                                                <td class="text-right"><% cost.price | number %></td>
                                                <td class="text-right"><% cost.value_extra | number %></td>
                                                <td class="text-right"><% cost.price_with_extra | number %></td>
                                                <td class="text-right"><% cost.value_discount | number %></td>
                                                <td class="text-right"><% cost.value_before_vat | number %></td>
                                                <td class="text-right"><% cost.vat_percent | my_number %></td>
                                                <td class="text-right"><% cost.vat_cost | number %></td>
                                                <td class="text-right"><% cost.value_after_vat | number %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="no-item text-center" ng-if="form.costs.length == 0">
                                            <p>Chưa có chi phí nào</p>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="van_chuyen" ng-if="form.allowDiscountDelivery">
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Tên dịch vụ</th>
                                                <th>Giá trị trên HĐ</th>
                                                <th>Giá trị giảm</th>
                                                <th>VAT</th>
                                                <th>Giá trị sau VAT</th>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr>
                                                <td class=" v-align-middle">1</td>
                                                <td class=" v-align-middle">Chi phí vận chuyển</td>
                                                <td class="text-right v-align-middle"><% form.contract_delivery_cost | number:0 %></td>
                                                <td class="text-right"><% form.delivery_decrease_annex %></td>
                                                <td class="text-right v-align-middle"><% form.delivery_vat | number:0 %></td>
                                                <td class="text-right v-align-middle"><% form.delivery_after_vat | number:0 %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="tab-pane p-0" id="template">
                                        <div class="form-group" ng-if="form.template_id">
                                            <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                                        </div>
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
                        @include('sale.firm.zt_annexes.payment-info')
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-header">
                        <h4>Tài khoản ngân hàng</h4>
                    </div>
                    <div class="card-block">
                        <div class="row" ng-cloak>
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số tài khoản</label>
                                    <input class="form-control" ng-model="form.account_number" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên tài khoản</label>
                                    <input class="form-control uppercase" ng-model="form.account_name" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngân hàng</label>
                                    <input class="form-control" ng-model="form.bank_name" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Tỉnh/TP</label>
                                    <select class="form-control" ng-model="form.bank_province_id" disabled>
                                        <option ng-repeat="province in form.provinces track by $index"
                                                ng-selected="form.bank_province_id == province.id"
                                                ng-value="province.id"><% province.name %>
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Chi nhánh</label>
                                    <input class="form-control" ng-model="form.bank_branch" type="text" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Liên hệ</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên liên hệ</label>
                                    <input class="form-control" ng-model="form.customer_contact_name" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Địa chỉ liên hệ</label>
                                    <input class="form-control" ng-model="form.contact_address" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Điện thoại </label>
                                    <input class="form-control" ng-model="form.customer_contact_phone" type="text" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Tài khoản công ty</h4>
                    </div>
                    <div class="card-block">
                        <div class="row" ng-cloak>
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số tài khoản</label>
                                    <input class="form-control" ng-value="form.company_account_number" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Tên tài khoản</label>
                                    <input class="form-control uppercase" ng-value="form.company_account_name" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Ngân hàng</label>
                                    <input class="form-control" ng-value="form.company_bank_name" type="text" disabled>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label">Chi nhánh</label>
                                    <input class="form-control" ng-value="form.company_bank_branch" type="text" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Ký hợp đồng</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Ký duyệt</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" disabled
                                               placeholder="Người ký hợp đồng..."
                                               value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                    </div>
                                </div>
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Chức vụ</label>
                                    <select class="form-control select2-dynamic" disabled
                                            ng-model="form.signer_role_id">
                                        <option value="">Chọn chức vụ</option>
                                        <option ng-repeat="role in form.signer.roles"
                                                ng-value="role.id" ng-selected="form.signer_role_id == role.id">
                                            <% role.display_name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-right">
            @if($firm_contract->canApprove())
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)"
                    ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-check"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submit(4)"
                    ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-times"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endif
            <a href="{{ route('zt.firmContractAnnexes.index', ['contract_type' => $firm_contract->type]) }}" class="btn btn-danger btn-cons">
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
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.firm.contract.FirmContractAnnex')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new FirmContractAnnex(@json($data), {mode: 'show', scope: $scope});
            $scope.form.isShow = true;
            $scope.loading = {};
            $scope.openContractLink = function (url) {
                console.log(url)
            };

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                $scope.errors = {};

                let dataSubmit = {
                    status: status
                };

                let url = "{{ route('zt.firmContractAnnexes.approve', $firm_contract->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    data: dataSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('zt.firmContractAnnexes.index') }}?type=approve&contract_type={{$firm_contract->type}}";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra!');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$apply();
                    }
                });
            }
        });
    </script>
@endsection
