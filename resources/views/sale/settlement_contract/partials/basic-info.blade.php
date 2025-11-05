<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <thead>
        <tr>
            <th class="w-10" style="min-width: 60px"></th>
            <th  style="min-width: 180px">NỘI DUNG</th>
            <th class="w-125" colspan="2">DỰ TOÁN</th>
            <th class="w-125">PHỤ LỤC GIẢM</th>
            <th class="w-125">XUẤT HÀNG</th>
            <th class="w-125" colspan="2">QUYẾT TOÁN</th>
            <th class="w-125">CHÊNH LỆCH</th>
        </tr>
        <tr>
            <th></th>
            <th></th>
            <th class="text-center w-125">%</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-80">%</th>
            <th class="text-center w-125">Số tiền</th>
            <th class="text-center w-125"></th>
        </tr>
        </thead>
        <tbody>
        <!-- Giá công ty công bố -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>price">
            <td class="text-center w-10">1</td>
            <td>
                Giá công ty công bố <i class="fa fa-angle-double-down cursor-pointer"></i>
            </td>
            <td class="text-right w-125"></td>
            <td class="text-right w-125"><% {{ $support_accounting }}.price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.price_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.price_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.price_total - {{ $support_accounting }}.price_total + str2Number({{ $annex }}.price_total) )| number:0 %></td>
        </tr>
        <tr class="p-0">
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_repair_total - {{ $support_accounting }}.price_repair_total + str2Number({{ $annex }}.price_repair_total) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_repair_work - {{ $support_accounting }}.price_repair_work + str2Number({{ $annex }}.price_repair_work) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_repair_service - {{ $support_accounting }}.price_repair_service + str2Number({{ $annex }}.price_repair_service) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_repair_product - {{ $support_accounting }}.price_repair_product + str2Number({{ $annex }}.price_repair_product) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_product - {{ $support_accounting }}.price_product + str2Number({{ $annex }}.price_product) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_other_cost - {{ $support_accounting }}.price_other_cost + str2Number({{ $annex }}.price_other_cost) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.price_delivery_cost - {{ $support_accounting }}.price_delivery_cost + str2Number({{ $annex }}.price_delivery_cost) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>extra">
            <td class="text-center w-10">2</td>
            <td>Doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $support_accounting }}.extra_total / {{ $support_accounting }}.price_total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.extra_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.extra_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.extra_total - {{ $support_accounting }}.extra_total + str2Number({{ $annex }}.extra_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">2.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_repair_total - {{ $support_accounting }}.extra_repair_total + str2Number({{ $annex }}.extra_repair_total) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_repair_work - {{ $support_accounting }}.extra_repair_work + str2Number({{ $annex }}.extra_repair_work) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_repair_service - {{ $support_accounting }}.extra_repair_service + str2Number({{ $annex }}.extra_repair_service) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_repair_product - {{ $support_accounting }}.extra_repair_product + str2Number({{ $annex }}.extra_repair_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_product - {{ $support_accounting }}.extra_product + str2Number({{ $annex }}.extra_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_other_cost - {{ $support_accounting }}.extra_other_cost + str2Number({{ $annex }}.extra_other_cost) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">2.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.extra_delivery_cost - {{ $support_accounting }}.extra_delivery_cost + str2Number({{ $annex }}.extra_delivery_cost) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>after_extra">
            <td class="text-center w-10">3</td>
            <td>Giá bán (=1+2) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right w-125"><% ({{ $support_accounting }}.after_extra_total / {{ $support_accounting }}.price_total * 100) | my_number %>%</td>
            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.after_extra_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.after_extra_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.after_extra_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.after_extra_total - {{ $support_accounting }}.after_extra_total + str2Number({{ $annex }}.after_extra_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>after_extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">3.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_repair_total - {{ $support_accounting }}.after_extra_repair_total + str2Number({{ $annex }}.after_extra_repair_total) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_repair_work - {{ $support_accounting }}.after_extra_repair_work + str2Number({{ $annex }}.after_extra_repair_work) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_repair_service - {{ $support_accounting }}.after_extra_repair_service + str2Number({{ $annex }}.after_extra_repair_service) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_repair_product - {{ $support_accounting }}.after_extra_repair_product + str2Number({{ $annex }}.after_extra_repair_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_product - {{ $support_accounting }}.after_extra_product + str2Number({{ $annex }}.after_extra_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_other_cost - {{ $support_accounting }}.after_extra_other_cost + str2Number({{ $annex }}.after_extra_other_cost) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">3.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_delivery_cost - {{ $support_accounting }}.after_extra_delivery_cost + str2Number({{ $annex }}.after_extra_delivery_cost) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>discount">
            <td class="text-center w-10">4</td>
            <td>Chiết khấu hàng TP sau doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $support_accounting }}.discount_repair_total / {{ $support_accounting }}.price_total * 100) | my_number %>%</td>
            <td class="text-right w-125"><% {{ $support_accounting }}.discount_repair_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.discount_repair_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.discount_repair_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.discount_repair_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.discount_repair_total - {{ $support_accounting }}.discount_repair_total + str2Number({{ $annex }}.discount_repair_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">4.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_repair_total - {{ $support_accounting }}.discount_repair_total + str2Number({{ $annex }}.discount_repair_total) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_repair_work - {{ $support_accounting }}.discount_repair_work + str2Number({{ $annex }}.discount_repair_work) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_repair_service - {{ $support_accounting }}.discount_repair_service + str2Number({{ $annex }}.discount_repair_service) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_repair_product - {{ $support_accounting }}.discount_repair_product + str2Number({{ $annex }}.discount_repair_product) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng sau chiết khấu TP -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>after_discount">
            <td class="text-center w-10">5</td>
            <td>Giá bán sau chiết khấu hàng TP <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right w-125"><% (str2Number({{ $support_accounting }}.after_discount_total) / (str2Number({{ $support_accounting }}.price_total)) * 100) | my_number %>%</td>
            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.after_discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.after_discount_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.after_discount_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.after_discount_total - {{ $support_accounting }}.after_discount_total + str2Number({{ $annex }}.after_discount_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>after_discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">5.1</td>
                            <td >Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_repair_total - {{ $support_accounting }}.after_discount_repair_total + str2Number({{ $annex }}.after_discount_repair_total) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_repair_work - {{ $support_accounting }}.after_discount_repair_work + str2Number({{ $annex }}.after_discount_repair_work) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_repair_service - {{ $support_accounting }}.after_discount_repair_service + str2Number({{ $annex }}.after_discount_repair_service) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_repair_product - {{ $support_accounting }}.after_discount_repair_product + str2Number({{ $annex }}.after_discount_repair_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_product - {{ $support_accounting }}.after_discount_product + str2Number({{ $annex }}.after_discount_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_other_cost - {{ $support_accounting }}.after_discount_other_cost + str2Number({{ $annex }}.after_discount_other_cost) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_extra_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_extra_delivery_cost - {{ $support_accounting }}.after_extra_delivery_cost + str2Number({{ $annex }}.after_extra_delivery_cost) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá trên hợp đồng -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>discount_on_contract">
            <td class="text-center w-10">6</td>
            <td>Giảm giá trên hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right w-125"><% (str2Number({{ $support_accounting }}.discount_on_contract_total) / (str2Number({{ $support_accounting }}.price_total)) * 100) | my_number %>%</td>
            <td class="text-right w-125"><% {{ $support_accounting }}.discount_on_contract_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.discount_on_contract_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.discount_on_contract_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.discount_on_contract_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.discount_on_contract_total - {{ $support_accounting }}.discount_on_contract_total + str2Number({{ $annex }}.discount_on_contract_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>discount_on_contract">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">6.1</td>
                            <td >Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_on_contract_repair | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_on_contract_repair | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_on_contract_repair | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_on_contract_repair | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_on_contract_repair - {{ $support_accounting }}.discount_on_contract_repair + str2Number({{ $annex }}.discount_on_contract_repair) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_on_contract_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_on_contract_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_on_contract_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_on_contract_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_on_contract_product - {{ $support_accounting }}.discount_on_contract_product + str2Number({{ $annex }}.discount_on_contract_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_on_contract_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_on_contract_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_on_contract_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_on_contract_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_on_contract_other_cost - {{ $support_accounting }}.discount_on_contract_other_cost + str2Number({{ $annex }}.discount_on_contract_other_cost) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_on_contract_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_on_contract_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_on_contract_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_on_contract_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_on_contract_delivery_cost - {{ $support_accounting }}.discount_on_contract_delivery_cost + str2Number({{ $annex }}.discount_on_contract_delivery_cost) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng trước thuế -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>before_vat">
            <td class="text-center w-10">7</td>
            <td> Giá trị hợp đồng trước thuế <br>(=5-6) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right w-125"><% (str2Number({{ $support_accounting }}.before_vat_total) / (str2Number({{ $support_accounting }}.price_total)) * 100) | my_number %>%</td>
            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.before_vat_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.before_vat_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.before_vat_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.before_vat_total - {{ $support_accounting }}.before_vat_total + str2Number({{ $annex }}.before_vat_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>before_vat">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">7.1</td>
                            <td >Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_repair | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_repair | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_repair | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_repair | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.before_vat_repair - {{ $support_accounting }}.before_vat_repair + str2Number({{ $annex }}.before_vat_repair) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.before_vat_product - {{ $support_accounting }}.before_vat_product + str2Number({{ $annex }}.before_vat_product) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.before_vat_other_cost - {{ $support_accounting }}.before_vat_other_cost + str2Number({{ $annex }}.before_vat_other_cost) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">7.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.before_vat_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.before_vat_delivery_cost - {{ $support_accounting }}.before_vat_delivery_cost + str2Number({{ $annex }}.before_vat_delivery_cost) )| number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">8</td>
            <td> Thuế VAT </td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.total_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_vat | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.total_vat | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.total_vat - {{ $support_accounting }}.total_vat + str2Number({{ $annex }}.total_vat) )| number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">9</td>
            <td> Giá trị hợp đồng sau thuế <br>(=7 + 8) </td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.total_after_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_after_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_after_vat | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.total_after_vat | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.total_after_vat - {{ $support_accounting }}.total_after_vat + str2Number({{ $annex }}.total_after_vat) )| number:0 %></td>
        </tr>

        <!-- Định mức đàm phán giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>discount2">
            <td class="text-center w-10">10</td>
            <td> Định mức đàm phán giá của hợp đồng  <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.quota_discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.quota_discount_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.quota_discount_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.quota_discount_total - {{ $support_accounting }}.quota_discount_total + str2Number({{ $annex }}.quota_discount_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>discount2">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.1</td>
                            <td> Chiết khấu hàng TP theo giá công bố</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_by_price_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_by_price_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_by_price_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_by_price_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_by_price_total - {{ $support_accounting }}.discount_by_price_total + str2Number({{ $annex }}.discount_by_price_total) )| number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.1.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_by_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_by_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_by_price_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_by_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_by_price_repair_total - {{ $support_accounting }}.discount_by_price_repair_total + str2Number({{ $annex }}.discount_by_price_repair_total) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.1.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_by_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_by_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_by_price_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_by_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_by_price_repair_work - {{ $support_accounting }}.discount_by_price_repair_work + str2Number({{ $annex }}.discount_by_price_repair_work) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.1.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_by_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_by_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_by_price_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_by_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_by_price_repair_service - {{ $support_accounting }}.discount_by_price_repair_service + str2Number({{ $annex }}.discount_by_price_repair_service) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.1.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.discount_by_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.discount_by_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.discount_by_price_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.discount_by_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.discount_by_price_repair_product - {{ $support_accounting }}.discount_by_price_repair_product + str2Number({{ $annex }}.discount_by_price_repair_product) )| number:0 %></td>
                        </tr>


                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2</td>
                            <td> Giá công bố sau chiết khấu hàng TP (=1-10.1)</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_total - {{ $support_accounting }}.after_discount_price_total + str2Number({{ $annex }}.after_discount_price_total) )| number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_repair_total - {{ $support_accounting }}.after_discount_price_repair_total + str2Number({{ $annex }}.after_discount_price_repair_total) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.2.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_repair_work - {{ $support_accounting }}.after_discount_price_repair_work + str2Number({{ $annex }}.after_discount_price_repair_work) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.2.2.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_repair_service - {{ $support_accounting }}.after_discount_price_repair_service + str2Number({{ $annex }}.after_discount_price_repair_service) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.2.2.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_repair_product - {{ $support_accounting }}.after_discount_price_repair_product + str2Number({{ $annex }}.after_discount_price_repair_product) )| number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_product - {{ $support_accounting }}.after_discount_price_product + str2Number({{ $annex }}.after_discount_price_product) )| number:0 %></td>

                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_other_cost - {{ $support_accounting }}.after_discount_price_other_cost + str2Number({{ $annex }}.after_discount_price_other_cost) )| number:0 %></td>

                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.after_discount_price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.after_discount_price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.after_discount_price_delivery_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.after_discount_price_delivery_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.after_discount_price_delivery_cost - {{ $support_accounting }}.after_discount_price_delivery_cost + str2Number({{ $annex }}.after_discount_price_delivery_cost) )| number:0 %></td>

                        </tr>


                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.3</td>
                            <td> Định mức đàm phán giá sau chiết khấu hàng TP</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_total - {{ $support_accounting }}.quota_discount_total + str2Number({{ $annex }}.quota_discount_total) )| number:0 %></td>

                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.3.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_repair_total - {{ $support_accounting }}.quota_discount_repair_total + str2Number({{ $annex }}.quota_discount_repair_total) )| number:0 %></td>

                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.3.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_repair_work - {{ $support_accounting }}.quota_discount_repair_work + str2Number({{ $annex }}.quota_discount_repair_work) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.3.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_repair_service - {{ $support_accounting }}.quota_discount_repair_service + str2Number({{ $annex }}.quota_discount_repair_service) )| number:0 %></td>

                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.3.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_repair_product - {{ $support_accounting }}.quota_discount_repair_product + str2Number({{ $annex }}.quota_discount_repair_product) )| number:0 %></td>

                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.3.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_product - {{ $support_accounting }}.quota_discount_product + str2Number({{ $annex }}.quota_discount_product) )| number:0 %></td>

                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.3.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>

                            <td class="text-right w-125"><% {{ $support_accounting }}.quota_discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.quota_discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.quota_discount_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.quota_discount_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.quota_discount_other_cost - {{ $support_accounting }}.quota_discount_other_cost + str2Number({{ $annex }}.quota_discount_other_cost) )| number:0 %></td>

                        </tr>

                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>net_price">
            <td class="text-center w-10">11</td>
            <td>Giá net (=10.2 - 10.3) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right w-125"></td>

            <td class="text-right w-125"><% {{ $support_accounting }}.net_price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.net_price_total | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.net_price_total | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.net_price_total | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.net_price_total - {{ $support_accounting }}.net_price_total + str2Number({{ $annex }}.net_price_total) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>net_price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">11.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.net_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_repair_total | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_repair_total | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.net_price_repair_total - {{ $support_accounting }}.net_price_repair_total + str2Number({{ $annex }}.net_price_repair_total) )| number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">11.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% {{ $support_accounting }}.net_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_repair_work | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_repair_work | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.net_price_repair_work - {{ $support_accounting }}.net_price_repair_work + str2Number({{ $annex }}.net_price_repair_work) )| number:0 %></td>

                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">11.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>

                            <td class="text-right"><% {{ $support_accounting }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_repair_service | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.net_price_repair_service - {{ $support_accounting }}.net_price_repair_service + str2Number({{ $annex }}.net_price_repair_service) )| number:0 %></td>

                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">11.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% {{ $support_accounting }}.net_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_repair_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_repair_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.net_price_repair_product - {{ $support_accounting }}.net_price_repair_product + str2Number({{ $annex }}.net_price_repair_product) )| number:0 %></td>

                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">11.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>

                            <td class="text-right"><% {{ $support_accounting }}.net_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_product | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_product | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_product | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.net_price_product - {{ $support_accounting }}.net_price_product + str2Number({{ $annex }}.net_price_product) )| number:0 %></td>

                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">11.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% {{ $support_accounting }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.net_price_other_cost | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.net_price_other_cost - {{ $support_accounting }}.net_price_other_cost + str2Number({{ $annex }}.net_price_other_cost) )| number:0 %></td>

                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>


        <tr class="font-weight-bold">
            <td class="text-center w-10">12</td>
            <td>Thưởng NVKD</td>
            <td class="text-right"><% {{ $support_accounting }}.market_cost_percent | my_number %>%</td>
            <td class="text-right"><% {{ $support_accounting }}.market_cost | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.market_cost | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.market_cost | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.market_cost | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.market_cost - {{ $support_accounting }}.market_cost + str2Number({{ $annex }}.market_cost) )| number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">13</td>
            <td>Còn lại sau đàm phán theo ĐM (=10 - 6 - 12)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.remaining_quota | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.remaining_quota | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.remaining_quota | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.remaining_quota | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.remaining_quota - {{ $support_accounting }}.remaining_quota + str2Number({{ $annex }}.remaining_quota) )| number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#<% {{ $index }} %>contract_performance_bonus">
            <td class="text-center w-10">14</td>
            <td>Thưởng thực hiện hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $support_accounting }}.contract_performance_bonus_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.contract_performance_bonus_before_vat | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.contract_performance_bonus_before_vat | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.contract_performance_bonus_before_vat | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.contract_performance_bonus_before_vat - {{ $support_accounting }}.contract_performance_bonus_before_vat + str2Number({{ $annex }}.contract_performance_bonus_before_vat) )| number:0 %></td>
        </tr>
        <tr>
            <td colspan="9" class="p-0">
                <div class="collapse" id="<% {{ $index }} %>contract_performance_bonus">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">14.1</td>
                            <td>Thưởng thực hiện hợp đồng trước thuế</td>
                            <td class="text-right w-125"></td>

                            <td class="text-right"><% {{ $support_accounting }}.contract_performance_bonus_before_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.contract_performance_bonus_before_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.contract_performance_bonus_before_vat | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.contract_performance_bonus_before_vat | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.contract_performance_bonus_before_vat - {{ $support_accounting }}.contract_performance_bonus_before_vat + str2Number({{ $annex }}.contract_performance_bonus_before_vat) )| number:0 %></td>

                        </tr>

                        <tr>
                            <td class="text-center w-10">14.2</td>
                            <td>Thuế TNCN tạm tính</td>
                            <td class="text-right w-125"><% {{ $support_accounting }}.tncn_config_percent %></td>

                            <td class="text-right"><% {{ $support_accounting }}.personal_income_tax | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.personal_income_tax | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.personal_income_tax | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.personal_income_tax | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.personal_income_tax - {{ $support_accounting }}.personal_income_tax + str2Number({{ $annex }}.personal_income_tax) )| number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">14.3</td>
                            <td>Thưởng thực hiện hợp đồng sau thuế</td>
                            <td class="text-right w-125"></td>

                            <td class="text-right"><% {{ $support_accounting }}.contract_performance_bonus_after_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $annex }}.contract_performance_bonus_after_vat | number:0 %></td>
                            <td class="text-right w-125"><% {{ $export }}.contract_performance_bonus_after_vat | number:0 %></td>
                            <td class="text-right w-80"></td>
                            <td class="text-right w-125"><% {{ $settlement }}.contract_performance_bonus_after_vat | number:0 %></td>
                            <td class="text-right w-125"><% ({{ $export }}.contract_performance_bonus_after_vat - {{ $support_accounting }}.contract_performance_bonus_after_vat + str2Number({{ $annex }}.contract_performance_bonus_after_vat) )| number:0 %></td>

                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">15</td>
            <td>Chi phí phát sinh thực hiện hợp đồng <br>
                - Nếu 13 >=0 thì 15  = 2 - 2.4 + 12 + 13 - 14.1 <br>
                - Nếu 13 < 0 thì 15  = 2 - 2.4 + 12 - 14.1 <br>
            </td>
            <td class="text-right"></td>

            <td class="text-right"><% {{ $support_accounting }}.business_expense | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.business_expense | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.business_expense | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.business_expense | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.business_expense - {{ $support_accounting }}.business_expense + str2Number({{ $annex }}.business_expense) )| number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td>Chi phí dự phòng</td>
            <td class="text-right w-125"><% {{ $support_accounting }}.contingency_expense_percent | number %></td>

            <td class="text-right"><% {{ $support_accounting }}.contingency_expense | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.contingency_expense | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.contingency_expense | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.contingency_expense | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.contingency_expense - {{ $support_accounting }}.contingency_expense + str2Number({{ $annex }}.contingency_expense) )| number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">17</td>
            <td>Tổng hợp đồng thu về <br>
                - Nếu 13 <= 0: thì 18 = (7.1 + 7.2 + 7.3) - 2 - 12 - 16 <br>
                - Nếu 13 >0: Thì 18  =(7.1 + 7.2 + 7.3) - 14 - 15 - 16
            </td>
            <td class="text-right"></td>

            <td class="text-right"><% {{ $support_accounting }}.total_contract_received | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.total_contract_received | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.total_contract_received | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.total_contract_received | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.total_contract_received - {{ $support_accounting }}.total_contract_received + str2Number({{ $annex }}.total_contract_received) )| number:0 %></td>

        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">18</td>
            <td>Doanh số tiêu chuẩn <br>
            </td>
            <td class="text-right"></td>

            <td class="text-right"><% {{ $support_accounting }}.commission_sale | number:0 %></td>
            <td class="text-right w-125"><% {{ $annex }}.commission_sale | number:0 %></td>
            <td class="text-right w-125"><% {{ $export }}.commission_sale | number:0 %></td>
            <td class="text-right w-80"></td>
            <td class="text-right w-125"><% {{ $settlement }}.commission_sale | number:0 %></td>
            <td class="text-right w-125"><% ({{ $export }}.commission_sale - {{ $support_accounting }}.commission_sale + str2Number({{ $annex }}.commission_sale) )| number:0 %></td>
        </tr>
        </tbody>
    </table>
</div>
