<style>
    .quotation-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .quotation-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chung"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('chung')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('chung')" title="Vui lòng kiểm tra lại mục này"></i> Thông tin chung <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                            Hạch toán
                        </a>
                    </li>
                    <div class="ml-auto mr-2">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chung">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">
                                        <span ng-if="form.type == 1 || form.type == 3"> Số hợp đồng</span>
                                        <span ng-if="form.type == 2"> Số phiếu bảo hành</span>

                                    </label>
                                    <div class="form-control">
                                        <a href="/admin/customer-care/warranty_repair_contracts/<% form.wr_service_contract_id %>/show"
                                           target="_blank" ng-if="form.type == 1 || form.type == 3">
                                            <% form.wr_service_contract_code %>
                                        </a>

                                        <a href="/admin/customer-care/wr_warrantys/<% form.wr_service_contract_id %>/show"
                                           target="_blank" ng-if="form.type == 2">
                                            <% form.wr_service_contract_code %>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Khách hàng</label>
                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                        ng-value="form.customer_name" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Người yêu cầu</label>
                                    <input type="text" class="form-control" placeholder="Người yêu cầu..."
                                        ng-value="form.wr_service_contract.employee_create.info.fullname" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Phòng ban</label>
                                    <input type="text" class="form-control" placeholder="Phòng ban..."
                                        ng-value="form.wr_service_contract.employee_create.info.department.name" disabled>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="form.type_accounting == 'service'">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Số phiếu kết quả giao việc</label>
                                    <div class="form-control">
                                        <a href="/admin/customer-care/wr_approve_results/<% form.wr_approve_result_id %>/show"
                                            target="_blank">
                                            <% form.wr_approve_result_code %>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hach_toan">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th class="v-align-middle">Tên tài khoản</th>
                                    <th class="v-align-middle">Số tài khoản</th>
                                    <th class="v-align-middle">Nợ</th>
                                    <th class="v-align-middle">Có</th>
                                    <th class="v-align-middle">Mã đối tượng</th>
                                    <th class="v-align-middle">Tên đối tượng</th>
                                    <th class="v-align-middle">Mã vụ việc</th>
                                    <th class="v-align-middle">Tên vụ việc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="a in form.accounting track by $index">
                                    <td class="text-left"><% a.account.name %></td>
                                    <td class="text-left"><% a.account.identify_number %></td>
                                    <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | number:0) : '' %></td>
                                    <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | number:0)  : '' %></td>

                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                                        <span ng-if="a.product_id"><% a.product.code %></span>
                                        <span ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.customer_id && a.customer.fullname"><% a.customer.fullname %></span>
                                        <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                                        <span ng-if="a.product_id"><% a.product.name %></span>
                                        <span ng-if="a.customer_id && !a.customer.fullname"><% a.supplier.fullname %></span>
                                        <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                                        <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                                        <span ng-if="a.service_name"><% a.service_name %></span>
                                    </td>

                                    <td class="text-left v-align-middle" >
                                        <span ng-if="a.work_id"><% a.work.code %></span>
                                    </td>
                                    <td class="text-left v-align-middle">
                                        <span ng-if="a.work_id"><% a.work.name %></span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card" ng-if="form.total_service.amount_after_discount > 0 || (form.total_service.amount_after_discount == 0 && form.wr_approve_result_id != null)">
            <div class="card-header d-flex align-items-center">
                <h4>Dịch vụ</h4>
            </div>
            <div class="card-block"  >
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Tên dịch vụ</th>
                        <th class="space-normal">SL</th>
                        <th class="space-normal">Đơn giá</th>
                        <th class="space-normal">Thành tiền</th>
                        <th class="space-normal">Doanh số vượt trội</th>
                        <th class="space-normal">Đơn giá sau điều chỉnh</th>
                        <th class="space-normal">Thành tiền sau điều chỉnh</th>
                        <th class="space-normal">Tiền chiết khấu</th>
                        <th class="space-normal">Thành tiền sau chiết khấu</th>
                        <th class="space-normal">Giảm giá</th>
                        <th class="space-normal">Thành tiền vốn</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="service in form.services track by $index">
                            <td class="text-center v-align-middle "><% $index + 1 %></td>
                            <td class="v-align-middle"><% service.service_name %></td>
                            <td class="v-align-middle"><% service.qty %></td>
                            <td class="v-align-middle"><% service.price | number:0 %></td>
                            <td class="v-align-middle"><% service.amount | number:0 %></td>
                            <td class="v-align-middle"><% service.price_extra | number:0 %></td>
                            <td class="v-align-middle"><% service.price_after_extra | number:0 %></td>
                            <td class="v-align-middle"><% service.amount_after_extra | number:0 %></td>
                            <td class="v-align-middle"><% service.rebate_price | number:0 %></td>
                            <td class="v-align-middle"><% service.amount_after_discount | number:0 %></td>
                            <td class="v-align-middle"><% service.discount_price | number:0 %></td>
                            <td class="v-align-middle"><% service.amount_cost_price | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="3">Tổng cộng</td>
                            <td><% form.total_service.price | number:0 %></td>
                            <td><% form.total_service.amount | number:0 %></td>
                            <td><% form.total_service.price_extra | number:0 %></td>
                            <td><% form.total_service.price_after_extra | number:0 %></td>
                            <td><% form.total_service.amount_after_extra | number:0 %></td>
                            <td><% form.total_service.rebate_price | number:0 %></td>
                            <td><% form.total_service.amount_after_discount | number:0 %></td>
                            <td><% form.total_service.discount_price | number:0 %></td>
                            <td><% form.total_service.amount_cost_price | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="7">VAT</td>
                            <td><% form.total_service.vat_cost | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="7">Tổng thanh toán</td>
                            <td><% form.total_service.amount_after_vat | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="7">Tổng chiết khấu</td>
                            <td><% form.total_service.rebate_price | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="7">Tổng giảm giá</td>
                            <td><% form.total_service.amount_discount | number:0 %></td>
                        </tr>
                        <tr ng-if="form.services.length == 0">
                            <td colspan="12">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" ng-if="form.total_cost.other_cost.price_after_discount > 0">
            <div class="card-header d-flex align-items-center">
                <h4>Chí phí khác</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Tên chí phí</th>
                        <th class="space-normal">Giá niêm yết</th>
                        <th class="space-normal">Doanh số vượt trội</th>
                        <th class="space-normal">Giá trị sau điều chỉnh</th>
                        <th class="space-normal">Giảm giá</th>
                        <th class="space-normal">Giá trị sau giảm giá</th>
                    </tr>
                    </thead>
                    <tbody>
                        @php
                            $stt = 1;
                        @endphp
                        <tr ng-repeat="cost in form.other_costs track by $index" ng-if="cost.price != 0 || cost.price_extra != 0 || cost.price_after_extra != 0 || cost.discount_value != 0 || cost.price_after_discount != 0">
                            <td class="text-center v-align-middle">{{ $stt }}</td>
                            <td class="v-align-middle"><% cost.cost_name %></td>
                            <td class="v-align-middle"><% cost.price | number:0 %></td>
                            <td class="v-align-middle"><% cost.price_extra | number:0 %></td>
                            <td class="v-align-middle"><% cost.price_after_extra | number:0 %></td>
                            <td class="v-align-middle"><% cost.discount_value | number:0 %></td>
                            <td class="v-align-middle"><% cost.price_after_discount | number:0 %></td>
                            @php
                                $stt += 1;
                            @endphp
                        </tr>
                        <tr class="text-bold">
                            <td colspan="2">Tổng cộng</td>
                            <td><% form.total_cost.other_cost.price | number:0 %></td>
                            <td><% form.total_cost.other_cost.price_extra | number:0 %></td>
                            <td><% form.total_cost.other_cost.price_after_extra | number:0 %></td>
                            <td><% form.total_cost.other_cost.discount | number:0 %></td>
                            <td><% form.total_cost.other_cost.price_after_discount | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4">VAT</td>
                            <td><% form.total_cost.other_cost.vat_cost | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4">Tổng thanh toán</td>
                            <td><% form.total_cost.other_cost.price_after_vat | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4">Tổng giảm giá</td>
                            <td><% form.total_cost.other_cost.discount | number:0 %></td>
                        </tr>
                        <tr ng-if="form.other_costs.length == 0">
                            <td colspan="8">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>


        </div>

        <div class="card" ng-if="form.total_cost.delivery_cost.price_after_discount > 0">
            <div class="card-header d-flex align-items-center">
                <h4>Vận chuyển</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th class="space-normal">STT</th>
                        <th class="space-normal">Tên chí phí</th>
                        <th class="space-normal">Giá niêm yết</th>
                        <th class="space-normal">Doanh số vượt trội</th>
                        <th class="space-normal">Giá trị sau điều chỉnh</th>
                        <th class="space-normal">Giảm giá</th>
                        <th class="space-normal">Giá trị sau giảm giá</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="cost in form.delivery_costs track by $index">
                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                            <td class="v-align-middle"><% cost.cost_name %></td>
                            <td class="v-align-middle"><% cost.price | number:0 %></td>
                            <td class="v-align-middle"><% cost.price_extra | number:0 %></td>
                            <td class="v-align-middle"><% cost.price_after_extra | number:0 %></td>
                            <td class="v-align-middle"><% cost.discount_value | number:0 %></td>
                            <td class="v-align-middle"><% cost.price_after_discount | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="2">Tổng cộng</td>
                            <td><% form.total_cost.delivery_cost.price | number:0 %></td>
                            <td><% form.total_cost.delivery_cost.price_extra | number:0 %></td>
                            <td><% form.total_cost.delivery_cost.price_after_extra | number:0 %></td>
                            <td><% form.total_cost.delivery_cost.discount | number:0 %></td>
                            <td><% form.total_cost.delivery_cost.price_after_discount | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4">VAT</td>
                            <td><% form.total_cost.delivery_cost.vat_cost | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4">Tổng thanh toán</td>
                            <td><% form.total_cost.delivery_cost.price_after_vat | number:0 %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4">Tổng giảm giá</td>
                            <td><% form.total_cost.delivery_cost.discount | number:0 %></td>
                        </tr>
                        <tr ng-if="form.delivery_costs.length == 0">
                            <td colspan="8">
                                Không có dữ liệu
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>


        </div>

    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Duyệt
            </button>

            <a href="{{ route('WrAccountingService.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchEmployee')
