<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <thead>
        <tr>
            <th>STT</th>
            <th>Chỉ tiêu</th>
            <th>%</th>
            <th>Số tiền</th>
        </tr>
        </thead>
        <tbody>
        <tr class="font-weight-bold">
            <td class="text-center">I</td>
            <td colspan="3">DỰ TOÁN THỰC HIỆN HỢP ĐỒNG</td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">1</td>
            <td>Nguồn vốn <span class="text-danger">(*)</span></td>
            <td class="text-right" colspan="2">
                <select class="form-control select2-dynamic" ng-model="{{ $form }}.source_of_capital" ng-disabled="isPreview">
                    <option value="">Chọn nguồn vốn</option>
                    <option ng-repeat="source_of_capital in {{ $form }}.source_of_capitals" ng-value="source_of_capital.id"
                            ng-selected="{{ $form }}.source_of_capital == source_of_capital.id">
                        <% source_of_capital.name %>
                    </option>
                </select>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['source_of_capital'][0] %></strong>
                </span>
            </td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">2</td>
            <td class="font-weight-bold">Hiệu quả quy định tối thiểu của HĐ <span class="text-danger">(*)</span>
            </td>
            <td class="text-right ">
                <% {{ $form }}.expected_effect_percent %>%
            </td>
            <td class="text-right"></td>
        </tr>

        <!-- Giá công ty công bố -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#price">
            <td class="text-center w-10">3</td>
            <td>
                Giá công ty công bố <i class="fa fa-angle-double-down cursor-pointer"></i>
            </td>
            <td class="text-right w-125"></td>
            <td class="text-right w-125"><% {{ $form }}.price.total | number:0 %></td>
        </tr>
        <tr class="p-0">
            <td colspan="4" class="p-0">
                <div class="collapse" id="price">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr class="p-0">
                            <td class="text-center w-10">3.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.product | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.2</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.repair_service | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.other_cost | number:0 %></td>
                        </tr>
                        <tr class="p-0">
                            <td class="text-center w-10">3.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.price.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Doanh số vượt trội -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#extra">
            <td class="text-center w-10">4</td>
            <td>Doanh số vượt trội <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $form }}.extra.total / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.extra.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="extra">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">4.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.2</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">4.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.extra.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giảm giá -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#discount">
            <td class="text-center w-10">5</td>
            <td>Giảm giá <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% ({{ $form }}.discount.total / ({{ $form }}.price.total + {{ $form }}.extra.total) * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.discount.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="discount">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>
                        <tr>
                            <td class="text-center w-10">5.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right"><% {{ $form }}.discount.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.2</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">5.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.discount.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <!-- Giá trị hợp đồng trước thuế -->
        <tr class="font-weight-bold accordion-toggle" data-toggle="collapse" data-target="#before_vat">
            <td class="text-center w-10">6</td>
            <td>Giá trị hợp đồng trước thuế <i class="fa fa-angle-double-down cursor-pointer"></i></td>
            <td class="text-right"><% {{ $form }}.before_vat.percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.before_vat.total | number:0 %></td>
        </tr>
        <tr>
            <td colspan="4" class="p-0">
                <div class="collapse" id="before_vat">
                    <table class="table no-more-tables table-head-border mb-0">
                        <tbody>

                        <tr>
                            <td class="text-center w-10">6.1</td>
                            <td>Hàng hóa</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.product | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.2</td>
                            <td>Dịch vụ đi kèm</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.repair_service | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.3</td>
                            <td>Chi phí khác</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.other_cost | number:0 %></td>
                        </tr>
                        <tr>
                            <td class="text-center w-10">6.4</td>
                            <td>Vận chuyển</td>
                            <td class="text-right w-125"></td>
                            <td class="text-right w-125"><% {{ $form }}.before_vat.delivery_cost | number:0 %></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">7</td>
            <td>Thuế VAT (trên giá bán)</td>
            <td class="text-right"></td>
            <td class="text-right">
                <% form.project_quotation.total_vat_cost | number:0 %>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">8</td>
            <td>Giá trị hợp đồng sau thuế</td>
            <td class="text-right"></td>
            <td class="text-right">
                <% (str2Number({{ $form }}.before_vat.total) + str2Number(form.project_quotation.total_vat_cost)) | number:0 %>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">9</td>
            <td>Thưởng NVKD</td>
            <td class="text-right"><% {{ $form }}.commission_cost_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.commission_cost | number:0 %></td>
        </tr>

        <tr ng-repeat="market_cost in {{ $form }}.market_costs track by $index">
            <td class="align-middle text-center w-10">9.<% $index+1 %></td>
            <td class="align-middle">Thưởng NVKD <% $index+1 %></td>
            <td class="align-middle text-right"><% (market_cost._amount / ({{ $form }}.before_vat.product + {{ $form }}.before_vat.repair_service)) * 100 | my_number %>%</td>
            <td class="text-right"><% market_cost.amount %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">10</td>
            <td>Các khoản phải thu phần Doanh số vượt trội</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.take_from_extra | number:0 %></td>
        </tr>
        <tr>
            <td class="text-center w-10">10.1</td>
            <td>Thuế TNCN tạm tính</td>
            <td class="text-right"><% {{ $form }}.vat_extra_cost_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.vat_extra_cost | number:0 %></td>
        </tr>
        <tr>
            <td class="text-center w-10">10.2</td>
            <td>Thưởng NVKD khấu trừ Doanh số vượt trội</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.commission_cost_reduce | number:0 %></td>
        </tr>
        <tr>
            <td class="text-center w-10">11</td>
            <td>Thưởng NVKD do Doanh số vượt trội (=I.4-I.10)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.customer_extra_cost | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">12</td>
            <td>Tổng Thưởng NVKD cho kinh doanh (=I.9+I.11)</td>
            <td class="text-right"><% ({{ $form }}.customer_cost / {{ $form }}.price.total * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.customer_cost | number:0 %></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">13</td>
            <td>Thưởng NVKD phát sinh thêm<span class="text-danger">(*)</span></td>
            <td class="text-right ">
                <div class="input-group mb-0 w-85">
                    <input class="form-control text-right"
                           only-number decimal-upto="2"
                           ng-disabled="isPreview"
                           ng-keypress="{{ $form }}.setInputType('market_development_percent')"
                           ng-model="{{ $form }}._market_development_percent">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['market_development_percent'][0] %></strong>
                </span>
            </td>
            <td class="text-right">
                <input class="form-control text-right" type="text"
                       ng-disabled="isPreview"
                       ng-keypress="{{ $form }}.setInputType('market_development_cost')"
                       ng-model="{{ $form }}.market_development_cost">
            </td>
        </tr>
        </tbody>
    </table>

</div>
