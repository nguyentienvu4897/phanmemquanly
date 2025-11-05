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
                            <div class="input-group mb-0" ng-if="!form.isShow">
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       ng-model="form.parent_contract.code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="input-group mb-0" ng-if="form.isShow">
                                <a class="form-control" style="padding-top: 10px; color: #0056b3" ng-if="form.isPrincipleContract"
                                   href="{{ route("principleContract.show", $parent_contract->id) }}"
                                   target="_blank"><% form.parent_contract.code %></a>
                                <a class="form-control" style="padding-top: 10px; color: #0056b3" ng-if="!form.isPrincipleContract"
                                   href="{{ route("firmContract.show", $parent_contract->id) }}"
                                   target="_blank"><% form.parent_contract.code %></a>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['parent_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label  required-label">Báo giá</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Báo giá..."
                                       ng-model="form.firm_quotation_code" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="chooseQuotationModal.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['firm_quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Số phụ lục</label>
                            <input class="form-control" ng-model="form.code" type="text" ng-disabled="form.id">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.parent_contract.customer.code %> - <% form.parent_contract.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_mobile" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" ng-model="form.parent_contract.customer_address" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">CMND/MST</label>
                            <input class="form-control" ng-model="form.parent_contract.identity_card_number" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày cấp</label>
                            <input class="form-control" type="text" disabled
                                   value="<% form.parent_contract.identity_card_date ? (form.parent_contract.identity_card_date | toDate | date:'dd/MM/yyyy') : '' %>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Nơi cấp</label>
                            <select class="form-control" ng-model="form.parent_contract.identity_card_place" disabled>
                                <option value="" ng-selected="!form.parent_contract.identity_card_place">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces" ng-value="province.id"
                                        ng-selected="form.parent_contract.identity_card_place == province.id">
                                    <% province.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.parent_contract.customer_type == 2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Người đại diện</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Chức vụ</label>
                            <input class="form-control" type="text" ng-value="form.parent_contract.deputy_role" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Bảng giá</label>
                            <select class="form-control" ng-value="form.price_type" disabled>
                                <option ng-repeat="p in price_types" ng-value="p.id" ng-selected="form.price_type == p.id">
                                    <% p.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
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
                                <a class="nav-link active" data-toggle="tab" href="#tab1ListProduct"
                                role="tab" aria-expanded="true">Hàng hóa</a>
                            </li>

							<li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_di_kem" role="tab" aria-expanded="true">Dịch vụ đi kèm</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <div class="tab-pane p-0 active" id="tab1ListProduct">
                                <div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th style="width: 60px">STT</th>
                                                <th>Ảnh</th>
                                                <th style="min-width: 350px">Tên hàng</th>
                                                <th>Model</th>
                                                <th>Mã hàng</th>
                                                <th>ĐVT</th>
                                                <th>Số lượng</th>
                                                <th>Giá niêm yết</th>
                                                <th>Giá điều chỉnh</th>
                                                <th>Thành tiền</th>
                                                <th>Chênh lệch</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="product in form.tabs[0].products" ng-class="{'odd-row': $index % 2 == 0, 'invalid': !form.checkValidTabProduct(product)}">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td><img ng-src="<% product.avatar %>" alt="" style="max-width: 50px"></td>
                                                <td style="width: 350px">
                                                    <% product.product_name %>
                                                </td>
                                                <td><% product.code %></td>
                                                <td><% product.model_name %></td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.quantity %></td>
                                                <td class="text-right"><% product.price %></td>
                                                <td class="text-right">
                                                    <input style="min-width: 100px" class="form-control text-right only-number"
                                                           type="text" ng-model="product.allocated_price"
                                                           ng-disabled="form.isShow">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.allocated_price'][0] %></strong>
                                                    </span>
                                                </td>
                                                <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                <td class="text-right"><% product.diff_price | number:0 %></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane p-0" id="dich_vu_di_kem">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Tên dịch vụ</th>
                                            <th>Giá niêm yết</th>
                                            <th>Giá bán</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.revenue_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td><% cost.name %></td>
                                            <td  class="text-right"><% cost.price %></td>
                                            <td  class="text-right">
                                                <input class="form-control text-right only-number" type="text" ng-model="cost.allocated_price" ng-disabled="form.isShow">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['revenue_costs.' + $index + '.allocated_price'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="text-right"><% cost.note %></td>
                                        </tr>
                                        <tr ng-if="!form.revenue_costs.length">
                                            <td colspan="11">Không có dịch vụ đi kèm</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['revenue_costs'][0] %></strong>
                                </span>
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
                @include('sale.firm.contracts.principle.payment-info')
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
                            <input class="form-control" ng-model="form.parent_contract.account_number" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-model="form.parent_contract.account_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tỉnh/TP</label>
                            <select class="form-control" ng-model="form.parent_contract.bank_province_id" disabled>
                                <option value="" ng-selected="!form.parent_contract.bank_province_id">Chọn Tỉnh/TP</option>
                                <option ng-repeat="province in form.provinces track by $index"
                                        ng-selected="form.parent_contract.bank_province_id == province.id"
                                        ng-value="province.id"><% province.name %>
                                </option>
                            </select>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-model="form.parent_contract.bank_branch" type="text" disabled>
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
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Địa chỉ liên hệ</label>
                            <input class="form-control" ng-model="form.parent_contract.contact_address" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Điện thoại </label>
                            <input class="form-control" ng-model="form.parent_contract.customer_contact_phone" type="text" disabled>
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
                            <input class="form-control" ng-value="form.parent_contract.company_account_number" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Tên tài khoản</label>
                            <input class="form-control uppercase" ng-value="form.parent_contract.company_account_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Ngân hàng</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_name" type="text" disabled>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label">Chi nhánh</label>
                            <input class="form-control" ng-value="form.parent_contract.company_bank_branch" type="text" disabled>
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
                                       value="<% form.parent_contract.signer.name || form.parent_contract.signer.fullname || form.parent_contract.signer.info.fullname %>" disabled>
                            </div>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Chức vụ</label>
                            <select class="form-control select2-dynamic" disabled
                                    ng-model="form.parent_contract.signer_role_id">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in form.parent_contract.signer.roles"
                                        ng-value="role.id" ng-selected="form.parent_contract.signer_role_id == role.id">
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
    @if(isset($firm_contract) && $firm_contract->canApprove())
        <a href="{{ route('principleContract.supportAccounting', $firm_contract->id) }}" class="btn btn-success btn-cons">
            <i class="fa fa-check"></i> Duyệt
        </a>
    @else
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData()"
            ng-disabled="loading.submit" ng-if="!form.isShow">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & gửi duyệt
    </button>
    @endif

    @if(isset($data))
    <button type="button" class="btn btn-success btn-cons print-project-quotation" data-id="{{$data['id']}}"  ng-if="form.isShow">
        <i class="fa fa-print"></i>  In
    </button>
    @endif

    <a href="{{ route('firmContract.index', ['contract_type' => $contract_type]) }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

