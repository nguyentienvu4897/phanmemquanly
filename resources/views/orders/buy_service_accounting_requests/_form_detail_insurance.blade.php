<div class="row">
    <div class="col-md-12 p-b-15">
        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
            <li class="nav-item active" ng-if="form.type == 1">
                <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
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
                        <th>Mức khấu trừ</th>
                        <th>Tổng thanh toán</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-left">
                                    Bảo hiểm hàng hóa nhập khẩu
                            </td>
                            <td class="text-right"><% form.insurance_fee | my_number%></td>
                            <td class="text-right"><% form.deductible_level | my_number%></td>
                            <td class="text-right"><% form.total_insurance_number | my_number%></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="text-bold">
                            <td colspan="4" class="text-right">Tổng trước thuế</td>
                            <td><% form.total_before_tax %></td>
                        </tr>
                        <tr class="text-bold" ng-if="form.insurance_vat_percent">
                            <td colspan="4"class="text-right">VAT(<% form.insurance_vat_percent | my_number %>%)</td>
                            <td><% form.insurance_vat_money| my_number %></td>
                        </tr>
                        <tr class="text-bold">
                            <td colspan="4"class="text-right">Tổng sau thuế</td>
                            <td><% form.total_after_tax %></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>