<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <thead>
        <tr>
            <th class="w-10" style="min-width: 60px">STT</th>
            <th  style="min-width: 180px">CHỈ TIÊU</th>
            <th class="w-125" colspan="2">DỰ TOÁN</th>
            <th class="w-125">PHỤ LỤC GIẢM</th>
            <th class="w-125">XUẤT HÀNG</th>
            <th class="w-125" colspan="2">QUYẾT TOÁN</th>
            <th class="w-125">CHÊNH LỆCH</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th class="text-center w-80">%</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-80">%</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-125"></th>
        </tr>
        </thead>
        <tbody>
        <tr class="font-weight-bold">
            <td class="text-center">I</td>
            <td>DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">1</td>
            <td>Nguồn vốn</td>
            <td colspan="2"></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">2</td>
            <td class="font-weight-bold">Hiệu quả quy định tối thiểu của HĐ</td>
            <td class="text-right "><% {{ $support_accounting }}.minimum_effective_performance_of_contract %>%</td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <!-- Giá công ty công bố -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>price">
            <td class="text-center w-10">3</td>
            <td>
                Giá công bố <i class="fa fa-angle-double-down cursor-pointer"></i>
            </td>
            <td class="text-right w-125"></td>
            <td class="text-right w-125"><% {{ $support_accounting }}.price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.price_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.price_total | number:0 %></td>
        </tr>
        <tr class="p-0">
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0">
                            <td class="text-center w-10">3.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.price_product | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.price_repair_service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.price_other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.price_delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>extra">
            <td class="text-center w-10">4</td>
            <td>Doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $support_accounting }}.extra_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.extra_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.extra_total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">4.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.extra_product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.extra_repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.extra_other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.extra_delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Sau Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>after_extra">
            <td class="text-center w-10">5</td>
            <td>Giá bán (=3+4) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $support_accounting }}.after_extra_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.after_extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.after_extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.after_extra_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.after_extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.after_extra_total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>after_extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">4.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.after_extra_product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.after_extra_repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.after_extra_other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.after_extra_delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>discount">
            <td class="text-center w-10">6</td>
            <td>Giảm giá trên hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $support_accounting }}.discount_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.discount_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.discount_total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">6.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% {{ $support_accounting }}.discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>

                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng trước thuế -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>before_vat">
            <td class="text-center w-10">7</td>
            <td>Giá trị hợp đồng trước thuế (=5 - 6) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $support_accounting }}.before_vat_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.before_vat_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.before_vat_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.before_vat_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.before_vat_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.before_vat_total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>before_vat">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">7.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.before_vat_product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.before_vat_repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.before_vat_other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.before_vat_delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">8</td>
            <td>Thuế VAT </td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.total_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_vat | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.total_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.total_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">9</td>
            <td>Giá trị hợp đồng sau thuế (=7 + 8)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.total_after_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_after_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_after_vat | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.total_after_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.total_after_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>discount_rate">
            <td class="text-center w-10">10</td>
            <td>ĐM đàm phán giá <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.discount_rate_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.discount_rate_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.discount_rate_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.discount_rate_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.discount_rate_total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>discount_rate">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">10.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_rate_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_rate_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_rate_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_rate_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_rate_product| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">10.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_rate_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_rate_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_rate_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_rate_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_rate_repair_service| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">10.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_rate_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_rate_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_rate_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_rate_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.discount_rate_other_cost| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>net_price">
            <td class="text-center w-10">11</td>
            <td>Giá net thu về (=3-10 - 10.4) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $support_accounting }}.net_price_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.net_price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.net_price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.net_price_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.net_price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.net_price_total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>net_price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">11.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.net_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.net_price_product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">11.2</td>
                            <td>Dịch vụ sửa chữa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.net_price_repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">11.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.net_price_other_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">12</td>
            <td>Thưởng NVKD</td>
            <td class="text-right"><% {{ $support_accounting }}.market_costs_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.total_market_costs | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_market_costs | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_market_costs | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.total_market_costs | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.total_market_costs | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">13</td>
            <td>Còn lại sau đàm phán theo ĐM (=10 - (6.1+6.2+6.3) - 12)</td>
            <td class="text-right"><% {{ $support_accounting }}.discount_rate_before_vat_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.discount_rate_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.discount_rate_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.discount_rate_before_vat | number:0 %></td>
            <td class="text-right w-80"><% {{ $settlement }}.discount_rate_before_vat_percent | my_number %>%</td>
            <td class="text-right w-125"><% {{ $settlement }}.discount_rate_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.discount_rate_before_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>extra_price_final">
            <td class="text-center w-10">14</td>
            <td>Thưởng thực hiện hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.bonus_contract_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.bonus_contract_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.bonus_contract_before_vat | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.bonus_contract_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.bonus_contract_before_vat | number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>extra_price_final">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">14.1</td>
                            <td>Thưởng thực hiện hợp đồng trước thuế</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.bonus_contract_before_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.bonus_contract_before_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.bonus_contract_before_vat | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.bonus_contract_before_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.bonus_contract_before_vat | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">14.2</td>
                            <td>Thuế TNCN tạm tính</td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_tndn_percent | my_number %>%</td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.tndn_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.tndn_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.tndn_vat | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.tndn_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.tndn_vat | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">14.3</td>
                            <td>Thưởng thưc hiện hợp đồng sau thuế</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.bonus_contract_after_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.bonus_contract_after_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.bonus_contract_after_vat | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.bonus_contract_after_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $diff }}.bonus_contract_after_vat | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>


        <tr class="font-weight-bold">
            <td class="text-center w-10">15</td>
            <td>Chi phí phát sinh thực hiện hợp đồng (Ngoài định mức) (= 4 - 4.4 + 12 + 13 - 14.1)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.additional_cost_contract | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.additional_cost_contract | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.additional_cost_contract | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.additional_cost_contract | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.additional_cost_contract | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td>Chi phí dự phòng</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.redundancy_cost | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.redundancy_cost | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.redundancy_cost | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.redundancy_cost | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.redundancy_cost | number:0 %></td>

        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">17</td>
            <td>
                Tổng hợp đồng thu về<br>
                <span ng-if="{{ $support_accounting }}.discount_rate_before_vat <= 0">= (7.1 + 7.2 + 7.3) - 4- 12 - 16</span>
                <span ng-if="{{ $support_accounting }}.discount_rate_before_vat > 0">= (7.1 + 7.2 + 7.3) - 14 - 15 - 16</span>
            </td>
            <td class="text-right" style="width: 100px">
                <% ({{ $support_accounting }}.total_contract_received / {{ $support_accounting }}.price_total * 100) | my_number %>%
            </td>
            <td class="text-right"><% {{ $support_accounting }}.total_contract_received | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_contract_received | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_contract_received | number:0 %></td>
            <td class="text-right w-80">
                <% ({{ $settlement }}.total_contract_received / {{ $settlement }}.price_total * 100) | my_number %>%
            </td>
            <td class="text-right w-125"><% {{ $settlement }}.total_contract_received | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.total_contract_received | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">18</td>
            <td>
                Doanh số tiêu chuẩn
            </td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.commission_sale | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.commission_sale | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.commission_sale | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.commission_sale | number:0 %></td>
            <td class="text-right w-125"><% {{ $diff }}.commission_sale | number:0 %></td>
        </tr>
        </tbody>
    </table>
</div>
