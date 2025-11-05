<div class="card-header">
    <h4>Thông tin chi tiết</h4>
</div>
<div class="card-block">
    <div class="row">
        <div class="col-md-12 p-b-15">
            <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                <li class="nav-item" ng-if="form.type == 1">
                    <a class="nav-link active" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                        Dịch vụ đi kèm
                    </a>
                </li>
            </ul>
            <div class="tab-content tab-custom">
                <!-- Dịch vụ sửa chữa -->
                <div class="tab-pane p-0 active" id="dich_vu_sua_chua" aria-expanded="true" ng-if="form.type == 1" ng-class="{'active': !form.items.length}">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Dịch vụ đi kèm</th>
                            <th>Phí bảo hiểm</th>
                            <th>Tổng thanh toán</th>
                            <th>Mã phí</th>
                            <th>Vụ việc</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="v-align-middle text-left">
                                        Bảo hiểm hàng hóa nhập khẩu
                                </td>
                                <td class="text-right"><% form.insurance_fee | my_number%></td>
                                <!-- <td class="text-right"><% form.deductible_level | my_number%></td> -->
                                <td class="text-right"><% form.total_insurance_number | my_number%></td>
                                <td class="v-align-middle">
                                    <select class="form-control select2" ng-model="form.cost_debt_id">
                                        <option value="">Chọn mã phí</option>
                                        <option ng-repeat="cd in cost_debts track by $index" ng-value="cd.id"
                                                ng-selected="cd.id == form.cost_debt_id">
                                                <% cd.code + '-' + cd.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['cost_debt_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="v-align-middle">
                                    <select class="form-control select2" ng-model="form.work_id">
                                        <option value="">Chọn mã vụ việc</option>
                                        <option ng-repeat="acc in works track by $index" ng-value="acc.id" ng-selected="acc.id == form.work_id">
                                            <% acc.code + '-' + acc.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['work_id'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="text-bold">
                                <td colspan="4" class="text-right">Tổng trước thuế</td>
                                <td colspan="2"><% form.total_before_tax %></td>
                            </tr>
                            <tr class="text-bold" ng-if="form.insurance_vat_percent">
                                <td colspan="4"class="text-right">VAT(<% form.insurance_vat_percent | my_number %>%)</td>
                                <td colspan="2"><% form.insurance_vat_money| my_number %></td>
                            </tr>
                            <tr class="text-bold">
                                <td colspan="4"class="text-right">Tổng sau thuế</td>
                                <td colspan="2"><% form.total_after_tax %></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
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