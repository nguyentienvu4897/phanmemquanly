<div class="card-header">
    <h4>Thông tin chi tiết</h4>
</div>
<div class="card-block">
    <div class="row">
        <div class="col-md-12 p-b-15">
            <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                        Dịch vụ đi kèm
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                    Hạch toán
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
                                        <th>Mã vụ việc</th>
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
                                            <td class="v-align-middle" >
                                                <% form.cost_debt.name %>
                                            </td>
                                            <td class="v-align-middle" >
                                                <% form.work.code %> - <% form.work.name %>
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
                            <th class="v-align-middle">Mã phí</th>
                            <th class="v-align-middle">Mã vụ việc</th>
                            <th class="v-align-middle">Tên vụ việc</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="a in form.accounting track by $index">
                            <td class="text-left"><% a.account.name %></td>
                            <td class="text-left"><% a.account.identify_number %></td>
                            <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | number:0.0-0) : '' %></td>
                            <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | number:0.0-0)  : '' %></td>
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
                                <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                            </td>
                            <td class="text-left v-align-middle" >
                                <span ng-if="a.cost_debt_id"><% a.cost_debt.code %></span>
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