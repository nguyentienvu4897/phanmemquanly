<div class="row">
    <div class="col-md-12">
        <strong>Theo Phụ lục giảm</strong>
        <div class="table-responsive">
            <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                <tr>
                    <th style="width: 60px">STT</th>
                    <th style="width: 15%">Nhóm</th>
                    <th style="width: 10%">Thành tiền</th>
                    <th style="width: 10%">Doanh số vượt trội</th>
                    <th colspan="2" style="width: 20%">Giảm giá</th>
                    <th style="width: 15%">Thành tiền trước thuế</th>
                    <th style="width: 10%">Thuế VAT</th>
                    <th>Thành tiền sau thuế</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% form.total_product_cost | number %></td>
                    <td class="text-right"><% form.total_product_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.total_product_discount | number %></td>
                    <td class="text-right"><% form.total_product_before_vat | number %></td>
                    <td class="text-right"><% form.total_product_vat | number %></td>
                    <td class="text-right"><% form.total_product_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% form.total_revenue_cost | number %></td>
                    <td class="text-right"><% form.total_revenue_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.total_revenue_discount | number %></td>
                    <td class="text-right"><% form.total_revenue_before_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">III</td>
                    <td><strong>Chi phí</strong></td>
                    <td class="text-right"><% form.total_other_cost | number %></td>
                    <td class="text-right"><% form.total_other_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.total_other_discount | number %></td>
                    <td class="text-right"><% form.total_other_before_vat | number %></td>
                    <td class="text-right"><% form.total_other_vat | number %></td>
                    <td class="text-right"><% form.total_other_after_vat | number %></td>
                </tr>
                <tr class="">
                    <td class="text-center">IV</td>
                    <td class=""><strong>Vận chuyển</strong></td>
                    <td class="text-right"><% form.delivery_cost | number %></td>
                    <td class="text-right"><% form.delivery_extra | my_number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.delivery_discount | number %></td>
                    <td class="text-right"><% form.delivery_before_vat | number %></td>
                    <td class="text-right"><% form.delivery_vat | number %></td>
                    <td class="text-right"><% form.delivery_after_vat | number %></td>
                </tr>
                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% form.total_cost | number %></td>
                    <td class="text-right"><% form.total_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.total_discount | number %></td>
                    <td class="text-right"><% form.total_before_vat | number %></td>
                    <td class="text-right"><% form.total_vat | number %></td>
                    <td class="text-right"><% form.total_after_vat | number %></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Thưởng NVKD</td>
                    <td class="text-right text-bold"></td>
                    <td class="text-right text-bold"><% form.total_market_costs | number %></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-md-12">
        <strong>Tổng hợp theo hợp đồng</strong>
        <div class="table-responsive">
            <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                <tr>
                    <th style="width: 60px">STT</th>
                    <th style="width: 15%">Nhóm</th>
                    <th style="width: 10%">Thành tiền</th>
                    <th style="width: 10%">Doanh số vượt trội</th>
                    <th colspan="2" style="width: 20%">Giảm giá</th>
                    <th style="width: 15%">Thành tiền trước thuế</th>
                    <th style="width: 10%">Thuế VAT</th>
                    <th>Thành tiền sau thuế</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% form.parent_contract.total_product_cost - form.total_product_cost | number %></td>
                    <td class="text-right"><% form.parent_contract.total_product_extra - form.total_product_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.parent_contract.total_product_discount - form.total_product_discount | number %></td>
                    <td class="text-right"><% form.parent_contract.total_product_before_vat - form.total_product_before_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_product_vat - form.total_product_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_product_after_vat - form.total_product_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% form.parent_contract.total_revenue_cost - form.total_revenue_cost | number %></td>
                    <td class="text-right"><% form.parent_contract.total_revenue_extra - form.total_revenue_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.parent_contract.total_revenue_discount - form.total_revenue_discount | number %></td>
                    <td class="text-right"><% form.parent_contract.total_revenue_before_vat - form.total_revenue_before_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_revenue_vat - form.total_revenue_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_revenue_after_vat - form.total_revenue_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">III</td>
                    <td><strong>Chi phí</strong></td>
                    <td class="text-right"><% form.parent_contract.total_other_cost - form.total_other_cost | number %></td>
                    <td class="text-right"><% form.parent_contract.total_other_extra - form.total_other_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.parent_contract.total_other_discount - form.total_other_discount | number %></td>
                    <td class="text-right"><% form.parent_contract.total_other_before_vat - form.total_other_before_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_other_vat - form.total_other_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_other_after_vat - form.total_other_after_vat | number %></td>
                </tr>
                <tr class="">
                    <td class="text-center">IV</td>
                    <td class=""><strong>Vận chuyển</strong></td>
                    <td class="text-right"><% form.parent_contract.delivery_cost - form.delivery_cost | number %></td>
                    <td class="text-right"><% form.parent_contract.delivery_extra - form.delivery_extra | my_number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.parent_contract.delivery_discount - form.delivery_discount | number %></td>
                    <td class="text-right"><% form.parent_contract.delivery_before_vat - form.delivery_before_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.delivery_vat - form.delivery_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.delivery_after_vat - form.delivery_after_vat | number %></td>
                </tr>
                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% form.parent_contract.total_cost - form.total_cost | number %></td>
                    <td class="text-right"><% form.parent_contract.total_extra - form.total_extra | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% form.parent_contract.total_discount - form.total_discount | number %></td>
                    <td class="text-right"><% form.parent_contract.total_before_vat - form.total_before_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_vat - form.total_vat | number %></td>
                    <td class="text-right"><% form.parent_contract.total_after_vat - form.total_after_vat | number %></td>
                </tr>
                <tr>
                    <td colspan="5" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Thưởng NVKD</td>
                    <td class="text-right text-bold"></td>
                    <td class="text-right text-bold"><% form.parent_contract.total_market_costs - form.total_market_costs | number %></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
