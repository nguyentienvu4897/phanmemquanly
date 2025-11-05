@php
    $project_quotation = $object_name ?? 'form';
    $is_create_quotation = $is_create_quotation ?? false;
    $is_show = $is_show ?? true;
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                <tr>
                    <th rowspan="2" style="width: 60px">STT</th>
                    <th rowspan="2">Nhóm</th>
                    <th rowspan="2">Thành tiền</th>
                    <th rowspan="2">Doanh số vượt trội</th>
                    <th colspan="2" style="width: 250px">Giảm giá</th>
                    <th rowspan="2">Thành tiền sau giảm giá</th>
                    <th rowspan="2">Thành tiền trước thuế</th>
                    <th rowspan="2" style="width: 250px">Thuế VAT</th>
                    <th rowspan="2" style="width: 250px">Thành tiền sau thuế</th>
                </tr>
                <tr>
                    <th style="width: 50px">%</th>
                    <th style="width: 150px">Số tiền</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_cost | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_extra_cost | number %></td>
                    <td class="text-right"><% form.product_discount_percent | my_number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.sale_invoice | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.cost_after_sale | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.cost_before_vat | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.vat_cost | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.cost_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% form.total_revenue_cost | number %></td>
                    <td class="text-right"><% form.total_revenue_cost_extra | number %></td>
                    <td class="text-right"><% (form.total_revenue_cost_discount / (form.total_revenue_cost + form.total_revenue_cost_extra) * 100) | my_number %></td>
                    <td class="text-right"><% form.total_revenue_cost_discount | number %></td>
                    <td class="text-right"><% form.total_revenue_cost_after_discount | number %></td>
                    <td class="text-right"><% form.total_revenue_cost_after_discount | number %></td>
                    <td class="text-right"><% form.total_revenue_cost_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_cost_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">III</td>
                    <td><strong>Chi phí</strong></td>
                    <td class="text-right"><% form.total_other_cost | number %></td>
                    <td class="text-right"><% form.total_other_cost_extra | number %></td>
                    <td class="text-right"><% (form.total_other_cost_discount / (form.total_other_cost + form.total_other_cost_extra) * 100) | my_number %></td>
                    <td class="text-right"><% form.total_other_cost_discount | number %></td>
                    <td class="text-right"><% form.total_other_cost_after_discount | number %></td>
                    <td class="text-right"><% form.total_other_cost_after_discount | number %></td>
                    <td class="text-right"><% form.total_other_cost_vat | number %></td>
                    <td class="text-right"><% form.total_other_cost_after_vat | number %></td>
                </tr>
                @if($is_create_quotation)
                    <tr class="align-middle">
                        <td class="text-center align-middle">IV</td>
                        <td class="align-middle"><strong>Vận chuyển</strong></td>
                        <td class="text-right ">
                            <input class="form-control text-right" ng-model="form.delivery_cost" type="text">
                            <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['delivery_cost'][0] %></strong>
                        </span>
                        </td>
                        <td class="text-right">
                            <input class="form-control text-right" ng-model="form.delivery_cost_extra" type="text">
                        </td>
                        <td class="text-right" colspan="2">
                            <input-group-percent percent="form.delivery_cost_discount_percent"
                                                 value="form._delivery_cost + form._delivery_cost_extra"
                                                 disabled="form.mode == 'show'"
                                                 amount="form.delivery_cost_discount"></input-group-percent>
                        </td>
                        <td class="text-right align-middle"><% {{ $project_quotation }}.delivery_cost_after_discount | number %></td>
                        <td class="text-right align-middle"><% {{ $project_quotation }}.delivery_cost_after_discount | number %></td>
                        <td class="text-right">
                            <input-group-percent percent="form.delivery_vat_percent"
                                                 value="form.delivery_cost_after_discount"
                                                 disabled="form.mode == 'show'"
                                                 amount="form.delivery_vat_cost"></input-group-percent>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['delivery_vat_percent'][0] %></strong>
                            </span>
                        </td>
                        <td class="text-right align-middle"><% {{ $project_quotation }}.delivery_cost_after_vat | number %></td>
                    </tr>
                @else
                    <tr>
                        <td class="text-center">IV</td>
                        <td><strong>Vận chuyển</strong></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost | my_number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost_extra | my_number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost_discount_percent | my_number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost_discount | number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost_after_discount | number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost_after_discount | number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_vat_cost | number %></td>
                        <td class="text-right"><% {{ $project_quotation }}.delivery_cost_after_vat | number %></td>
                    </tr>
                @endif
                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_cost_all | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_extra_price | number %></td>
                    <td class="text-right"></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_discount_price | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_cost_all_after_discount | number %></td>
                    <td class="text-right"><% {{ $project_quotation }}.total_cost_all_after_discount | number %></td>
                    <td class="text-right"><% form.total_vat_cost | number %></td>
                    <td class="text-right"><% form.amount_after_vat | number %></td>
                </tr>
                <tr ng-if="{{ $project_quotation }}.total_extra_price">
                    <td colspan="7" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Thuế TNCN tạm tính</td>
                    <td class="text-right text-bold">
                        @if(!$is_create_quotation)
                        <span>(<% {{ $project_quotation }}.vat_extra_cost_percent | my_number %>%) <% {{ $project_quotation }}.vat_extra_cost | number %></span>
                        @else
                        <input-group-percent percent="form.vat_extra_cost_percent"
                                             value="form.total_extra_price"
                                             amount="form.vat_extra_cost"></input-group-percent>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td colspan="6" class="text-center"></td>
                    <td colspan="2" class="text-center text-bold">Thưởng NVKD</td>
                    <td class="text-right"><% {{ $project_quotation }}.total_market_costs_percent | my_number %>%</td>
                    <td class="text-right"><% {{ $project_quotation }}.total_market_costs | number %></td>
                </tr>
                <tr ng-repeat="market_cost in {{ $project_quotation }}.market_costs track by $index">
                    <td colspan="6" class="text-center"></td>
                    <td colspan="2">Thưởng NVKD <% $index+1 %></td>
                    <td class="text-right"><% (market_cost._amount ? market_cost._amount : market_cost.amount) / {{ $project_quotation }}.cost_for_commission * 100 | my_number %>%</td>
                    <td class="text-right">
                        @if($is_show)
                            <% market_cost.amount %>
                        @else
                            <input class="form-control text-right" type="text"
                                   ng-model="market_cost.amount">
                        @endif
                    </td>
                </tr>
                @if(!$is_show)
                <tr>
                    <td colspan="6" class="text-center"></td>
                    <td colspan="4" class="text-right" ng-click="{{ $project_quotation }}.addMarketCost()"><button class="btn btn-sm btn-primary"><i class="fa fa-plus-circle"></i></button></td>
                </tr>
                @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
