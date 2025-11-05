<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <tbody>
        <tr class="font-weight-bold">
            <td>I</td>
            <td colspan="3">DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</td>
        </tr>
        <!-- Giá công ty công bố -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#price">
            <td class="text-center w-10">1</td>
            <td>
                Giá công bố <i class="fa fa-angle-double-down cursor-pointer"></i>
            </td>
            <td class="text-right w-125"></td>
            <td class="text-right w-125"><% form.price.total | number:0 %></td>
        </tr>
        <tr class="p-0">
            <td colspan="4" class="p-0">
                <div class="collapse" id="price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10 ">1.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">1.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.repair.product | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">1.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.product | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">1.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">1.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.price.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#extra">
            <td class="text-center w-10">2</td>
            <td>Doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.extra.percent | my_number %>%</td>
            <td class="text-right"><% form.extra.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">2.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">2.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">2.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">2.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.repair.product | number:0 %></td>
                        </tr>

                        <tr class=" font-weight-bold">
                            <td class="text-center w-10">2.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.product | number:0 %></td>
                        </tr>
                        <tr class=" font-weight-bold">
                            <td class="text-center w-10">2.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.other_cost | number:0 %></td>
                        </tr>
                        <tr class=" font-weight-bold">
                            <td class="text-center w-10">2.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.extra.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Sau Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#after_extra">
            <td class="text-center w-10">3</td>
            <td>Giá bán (=1+2) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.after_extra.percent | my_number %>%</td>
            <td class="text-right"><% form.after_extra.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="after_extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">3.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.repair.product | number:0 %></td>
                        </tr>

                        <tr class=" font-weight-bold">
                            <td class="text-center w-10">3.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.product | number:0 %></td>
                        </tr>
                        <tr class=" font-weight-bold">
                            <td class="text-center w-10">3.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.other_cost | number:0 %></td>
                        </tr>
                        <tr class=" font-weight-bold">
                            <td class="text-center w-10">3.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_extra.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount">
            <td class="text-center w-10">4</td>
            <td>Chiết khấu hàng TP sau doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.discount.percent | my_number %>%</td>
            <td class="text-right"><% form.discount.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">4.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.repair.total  | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">4.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.repair.work  | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">4.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">4.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount.repair.product  | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng sau chiết khấu TP -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#after_discount">
            <td class="text-center w-10">5</td>
            <td>Giá bán sau chiết khấu hàng TP<i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.after_discount.percent | my_number %>%</td>
            <td class="text-right"><% form.after_discount.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="after_discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">5.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">5.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">5.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">5.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.repair.product | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">5.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.product | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">5.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">5.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount_on_contract">
            <td class="text-center w-10">6</td>
            <td>Giảm giá trên hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% form.discount_on_contract.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount_on_contract">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">6.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_on_contract.repair | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">6.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_on_contract.product | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">6.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_on_contract.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">6.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_on_contract.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#before_vat">
            <td class="text-center w-10">7</td>
            <td>Giá trị hợp đồng trước thuế <br>(=5 - 6) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.before_vat.percent | my_number %>%</td>
            <td class="text-right"><% form.before_vat.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="before_vat">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0  font-weight-bold">
                            <td class="text-center w-10">7.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.repair | number:0 %></td>
                        </tr>
                        <tr class="p-0  font-weight-bold">
                            <td class="text-center w-10">7.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.product | number:0 %></td>
                        </tr>

                        <tr class="p-0  font-weight-bold">
                            <td class="text-center w-10">7.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.other_cost | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">7.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.before_vat.delivery_cost | number:0 %></td>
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
            <td class="text-right"><% form.total_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">9</td>
            <td>Giá trị hợp đồng sau thuế <br>(=7 + 8)</td>
            <td class="text-right"></td>
            <td class="text-right"><% form.total_after_vat | number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount2">
            <td class="text-center w-10">10</td>
            <td> Định mức đàm phán giá của hợp đồng  <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% form.quota_discount.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount2">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.1</td>
                            <td> Chiết khấu hàng TP theo giá công bố</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_by_price.total | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.1.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_by_price.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.1.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_by_price.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.1.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_by_price.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.1.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.discount_by_price.repair.product | number:0 %></td>
                        </tr>


                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2</td>
                            <td> Giá công bố sau chiết khấu hàng TP (=1-10.1)</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.total | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.2.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.2.2.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.2.2.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.repair.product | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.product | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.2.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.after_discount_price.delivery_cost | number:0 %></td>
                        </tr>


                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.3</td>
                            <td> Định mức đàm phán giá sau chiết khấu hàng TP</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.quota_discount.total | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">10.3.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.quota_discount.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.3.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.quota_discount.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.3.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.quota_discount.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">10.3.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.quota_discount.repair.product | number:0 %></td>
                        </tr>

                         <tr class="p-0 font-weight-bold">
                             <td class="text-center w-10">10.3.2</td>
                             <td>Hàng hóa</td>
                             <td class="text-right w-125"><% form.quota_discount.item_sale_percent | number %>%</td>
                             <td class="text-right w-125"><% form.quota_discount.product | number:0 %></td>
                         </tr>
                         <tr class="p-0 font-weight-bold">
                             <td class="text-center w-10">10.3.3</td>
                             <td>Chi phí khác</td>
                             <td class="text-right w-125"></td>
                             <td class="text-right w-125"><% form.quota_discount.other_cost | number:0 %></td>
                         </tr>

                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#net_price">
            <td class="text-center w-10">11</td>
            <td>Giá net (=10.2 - 10.3) <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% form.net_price.percent | my_number %>%</td>
            <td class="text-right"><% form.net_price.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="net_price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">11.1</td>
                            <td>Sửa chữa - bảo dưỡng</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.repair.total | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">11.1.1</td>
                            <td>Công</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.repair.work | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">11.1.2</td>
                            <td>Dịch vụ thuê ngoài</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.repair.service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">11.1.3</td>
                            <td>Vật tư</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.repair.product | number:0 %></td>
                        </tr>

                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">11.2</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.product | number:0 %></td>
                        </tr>
                        <tr class="p-0 font-weight-bold">
                            <td class="text-center w-10">11.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.net_price.other_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">12</td>
            <td>Thưởng NVKD</td>
            <td class="text-right"><% form.market_cost_percent | my_number %>%</td>
            <td class="text-right"><% form.market_cost | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">13</td>
            <td>Còn lại sau đàm phán theo ĐM (=10 - 6 - 12)</td>
            <td class="text-right"><% form.remaining_quota_percent | number %>%</td>
            <td class="text-right"><% form.remaining_quota | number:0 %></td>
        </tr>

        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#contract_performance_bonus">
            <td class="text-center w-10">14</td>
            <td>Thưởng thực hiện hợp đồng <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"></td>
            <td class="text-right"><% form._contract_performance_bonus_before_vat > 0 ? (form._contract_performance_bonus_before_vat | number:0) : 0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="contract_performance_bonus">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">14.1</td>
                            <td>Thưởng thực hiện hợp đồng trước thuế</td>
                            <td class="text-right w-125"></td>


                            <td class="text-right w-125">
                                <input class="form-control text-right" ng-class="{'color-red': check_bonus_contract_before_vat}"
                                       ng-model="form.contract_performance_bonus_before_vat" ng-disabled="(isPreview && !canEdit)" ng-change="changeBonusContract()"
                                       type="text">
                            </td>
                        </tr>

                        <tr>
                            <td class="text-center w-10">14.2</td>
                            <td>Thuế TNCN tạm tính</td>
                            <td class="text-right w-125"><% form.tncn_percent %></td>
                            <td class="text-right w-125"><% form.contract_performance_bonus.personal_income_tax > 0 ? (form.contract_performance_bonus.personal_income_tax | number:0) : 0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">14.3</td>
                            <td>Thưởng thực hiện hợp đồng sau thuế</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% form.contract_performance_bonus.after_vat > 0 ? (form.contract_performance_bonus.after_vat | number:0) : 0 %></td>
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
            <td class="text-right"><% form.business_expense | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td>Chi phí dự phòng</td>
            <td class="text-right w-125">
                <div class="input-group mb-0" style="width: 100px">
                    <input class="form-control text-right"
                           ng-disabled="isPreview && isShow"
                           only-number decimal-upto="2" max-value="100"
                           ng-model="form.contingency_expense_percent">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['contingency_expense_percent'][0] %></strong>
                </span>
            </td>
            <td class="text-right w-125"><% form.contingency_expense | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">17</td>
            <td>Tổng hợp đồng thu về <br>
                - Nếu 13 <= 0: thì 18 = (7.1 + 7.2 + 7.3) - 2 - 12 - 16 <br>
                - Nếu 13 >0: Thì 18  =(7.1 + 7.2 + 7.3) - 14 - 15 - 16
            </td>
            <td class="text-right"></td>
            <td class="text-right"><% form.total_contract_received | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">18</td>
            <td>Doanh số tiêu chuẩn <br>
            </td>
            <td class="text-right"></td>
            <td class="text-right"><% form.commission_sale | number:0 %></td>
        </tr>


        </tbody>
    </table>
</div>
