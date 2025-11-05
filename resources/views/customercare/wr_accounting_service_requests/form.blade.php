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
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chung">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">
                                        <span> Số hợp đồng</span>
                                    </label>
                                    <div class="form-control">
                                        <a href="/admin/customer-care/warranty_repair_contracts/<% form.wr_service_contract_id %>/show"
                                            target="_blank">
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
                                        ng-value="form.employee_create.info.fullname || form.wr_service_contract.employee_create.info.fullname" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Phòng ban</label>
                                    <input type="text" class="form-control" placeholder="Phòng ban..."
                                        ng-value="form.employee_create.info.department.name || form.wr_service_contract.employee_create.info.department.name" disabled>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">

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
                        <tr ng-repeat="cost in form.other_costs track by $index">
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

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" ng-model="form.comment" @if (isset($object) && !$object->canAccountingService()) disabled @endif rows="3"></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu và gửi duyệt
            </button>
            @if (isset($object) && $object->canAccountingService())
            <a href="{{ route('WrAccountingService.create') }}?wr_accounting_service_request_id={{ $object->id }}" class="btn btn-success btn-cons">
                <i class="fa fa-save"></i> Hạch toán chi phí
            </a>
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            @endif
            <a href="{{ route('WrAccountingServiceRequest.index') }}?type=all" class="btn btn-danger btn-cons">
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
