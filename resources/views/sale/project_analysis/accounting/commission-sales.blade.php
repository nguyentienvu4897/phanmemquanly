<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border support-account-table">
        <thead>
        <tr>
            <th>STT</th>
            <th>Chỉ tiêu</th>
            <th>%</th>
            <th>Số tiền</th>
        </tr>
        <tr class="font-weight-bold">
            <th class="text-center w-10">14</th>
            <th class="text-left">Doanh số tính hoa hồng cho nhân viên dự án (=I.6-I.12-I.13)</th>
            <th class="text-right"></th>
            <th class="text-right"><% {{ $form }}.sale_commission | number:0 %></th>
        </tr>
        </thead>
        <tbody>
        <tr ng-if="isPreview || !{{ $form }}.departments_support.length" class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">14.1</td>
            <td class="align-middle font-weight-bold"><% {{ $form }}.department_main.objectable_name %></td>
            <td class="text-right"><% ({{ $form }}.department_main_value.commission_sale_percent) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.department_main_value.commission_sale | number:0 %></td>
        </tr>
        <tr class="p-0" ng-if="!isPreview && {{ $form }}.departments_support.length">
            <td colspan="4" class="p-0">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">14.1</td>
                        <td class="align-middle font-weight-bold"><% {{ $form }}.department_main.objectable_name %></td>
                        <td class="text-right w-50 align-middle"><% {{ $form }}.department_main.commissions_percent | my_number %>%</td>
                        <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                            <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.commission_sale_percent | my_number %>%</span>
                            <input class="form-control text-right" ng-if="{{ $form }}.status != 1" style="padding: .5rem;"
                                   ng-model="{{ $form }}.department_request.commission_sale_percent"
                                   ng-class="{'input-error': errors && errors.department_request && errors.commission_sale_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-50 align-middle" style="padding: .75rem 5px;" ng-if="{{ $form }}.status == 1">
                            <input class="form-control text-right" style="padding: .5rem;"
                                   ng-model="{{ $form }}.department_approved.commission_sale_percent"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.commission_sale | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>

        <tr ng-repeat="e in {{ $form }}.department_main.employees">
            <td class="text-center w-10">14.1.<% $index+1 %></td>
            <td><% e.employee_name %></td>
            <td class="text-right"><% e.contribution_rate | my_number %>%</td>
            <td class="text-right"><% (e.contribution_rate * {{ $form }}.department_main_value.commission_sale / 100) | number:0 %></td>
        </tr>

        <tr ng-repeat-start="ds in {{ $form }}.departments_support track by $index" class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">14.<% $index+2 %></td>
            <td class="align-middle font-weight-bold"><% ds.objectable_name || ds.department_name %></td>
            <td class="text-right"><% ds.commission_sale_percent | my_number %>%</td>
            <td class="text-right align-middle w-125"><% ds.commission_sale | number:0 %></td>
        </tr>

        <tr ng-repeat-end ng-repeat="e in ds.employees">
            <td class="text-center w-10">14.<% $parent.$index+2 %>.<% $index+1 %></td>
            <td><% e.employee_name %></td>
            <td class="text-right"><% e.contribution_rate | my_number %>%</td>
            <td class="text-right"><% (e.contribution_rate * ds.commission_sale / 100) | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td colspan="4" class="p-0">
            <table class="table no-more-tables table-head-border mb-0">
                <thead>
                <th class="text-center" style="width: 71px !important;">15</th>
                <th class="text-left">Hoa hồng nhân viên dự án (=%*I.14)</th>
                <th class="text-right w-50"></th>
                <th class="text-right w-125"><% ({{ $form }}.total_month_amount + {{ $form }}.total_after_settlement_amount)  | number:0 %></th>
                </thead>
            </table>
            </td>
        </tr>

        <tr class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 60px !important;">15.1</td>
            <td class="align-middle font-weight-bold">Theo tháng</td>
            <td class="text-right w-50 align-middle"></td>
            <td class="text-right align-middle w-125"><% {{ $form }}.total_month_amount | number:0 %></td>
        </tr>

        <tr ng-if="isPreview" class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.1.1</td>
            <td class="align-middle"><% {{ $form }}.department_main.objectable_name %></td>
            <td class="text-right"><% ({{ $form }}.department_main_value.month_percent) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.department_main_value.month_amount | number:0 %></td>
        </tr>

        <tr class="font-weight-bold" ng-if="!isPreview">
            <td colspan="4" class="p-0">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.1.1</td>
                        <td class="align-middle"><% {{ $form }}.department_main.objectable_name %></td>
                        <td class="text-right w-50 align-middle"><% {{ $form }}.department_main_regulation.month_percent | my_number %>%</td>
                        <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                            <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.month_percent | my_number %>%</span>
                            <input class="form-control text-right" ng-if="{{ $form }}.status != 1" style="padding: .5rem;"
                                   ng-model="{{ $form }}.department_request.month_percent"
                                   ng-class="{'input-error': errors && errors.department_request && errors.department_request.month_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-50 align-middle" ng-if="{{ $form }}.status == 1" style="padding: .75rem 5px;">
                            <input class="form-control text-right" style="padding: .5rem;"
                                   ng-model="{{ $form }}.department_approved.month_percent"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.month_amount | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>

        <tr ng-repeat="e in {{ $form }}.department_main.employees">
            <td class="text-center w-10">15.1.1.<% $index+1 %></td>
            <td><% e.employee_name %></td>
            <td class="text-right"><% e.contribution_rate | my_number %>%</td>
            <td class="text-right"><% (e.contribution_rate * {{ $form }}.department_main_value.month_amount / 100) | number:0 %></td>
        </tr>

        <tr ng-repeat-start="ds in {{ $form }}.departments_support track by $index" class="font-weight-bold">
            <td ng-if="isPreview" class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.1.<% $index+2 %></td>
            <td ng-if="isPreview" class="align-middle"><% ds.objectable_name || ds.department_name %></td>
            <td ng-if="isPreview" class="text-right w-50 align-middle"><% ds.month_percent_approved | my_number %>%</td>
            <td ng-if="isPreview" class="text-right w-50 align-middle"><% ds.month_amount | number:0 %></td>

            <td colspan="4" class="p-0" ng-if="!isPreview">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.1.<% $index+2 %></td>
                        <td class="align-middle"><% ds.objectable_name || ds.department_name %></td>
                        <td class="text-right w-50 align-middle"><% ds.month_percent | my_number %>%</td>
                        <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                            <span ng-if="{{ $form }}.status == 1"><% ds.month_percent_request | my_number %>%</span>
                            <input class="form-control text-right" ng-if="{{ $form }}.status != 1"
                                   ng-model="ds.month_percent_request"  style="padding: .5rem;"
                                   ng-class="{'input-error': errors && errors.department_request && errors.department_request.month_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-50 align-middle" ng-if="{{ $form }}.status == 1" style="padding: .75rem 5px;">
                            <input class="form-control text-right" style="padding: .5rem;"
                                   ng-model="ds.month_percent_approved"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right align-middle w-125"><% ds.month_amount | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>

        <tr ng-repeat-end ng-repeat="e in ds.employees">
            <td class="text-center w-10">15.1.<% $parent.$index+2 %>.<% $index+1 %></td>
            <td><% e.employee_name %></td>
            <td class="text-right"><% e.contribution_rate | my_number %>%</td>
            <td class="text-right"><% (e.contribution_rate * ds.month_amount / 100) | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 60px !important;">15.2</td>
            <td class="align-middle font-weight-bold">Theo quý</td>
            <td class="text-right w-50 align-middle"></td>
            <td class="text-right align-middle w-125"><% {{ $form }}.total_after_settlement_amount | number:0 %></td>
        </tr>

        <tr ng-if="isPreview" class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.2.1</td>
            <td class="align-middle"><% {{ $form }}.department_main.objectable_name %></td>
            <td class="text-right"><% ({{ $form }}.department_main_value.after_commission_percent) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.department_main_value.after_settlement_amount | number:0 %></td>
        </tr>

        <tr ng-if="!isPreview" class="font-weight-bold">
            <td colspan="4" class="p-0">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.2.1</td>
                        <td class="align-middle"><% {{ $form }}.department_main.objectable_name %></td>
                        <td class="text-right w-50 align-middle"><% {{ $form }}.department_main_regulation.after_commission_percent | my_number %>%</td>
                        <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                            <span ng-if="{{ $form }}.status == 1"><% {{ $form }}.department_request.after_commission_percent | my_number %>%</span>
                            <input class="form-control text-right" ng-if="{{ $form }}.status != 1" style="padding: .5rem;"
                                   ng-model="{{ $form }}.department_request.after_commission_percent"
                                   ng-class="{'input-error': errors && errors.department_request && errors.department_request.after_commission_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-50 align-middle" ng-if="{{ $form }}.status == 1" style="padding: .75rem 5px;">
                            <input class="form-control text-right" style="padding: .5rem;"
                                   ng-model="{{ $form }}.department_approved.after_commission_percent"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right align-middle w-125"><% {{ $form }}.department_main_value.after_settlement_amount | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>

        <tr ng-repeat="e in {{ $form }}.department_main.employees">
            <td class="text-center w-10">15.2.1.<% $index+1 %></td>
            <td><% e.employee_name %></td>
            <td class="text-right"><% e.contribution_rate | my_number %>%</td>
            <td class="text-right"><% (e.contribution_rate * {{ $form }}.department_main_value.after_settlement_amount / 100) | number:0 %></td>
        </tr>

        <tr ng-repeat-start="ds in {{ $form }}.departments_support track by $index" class="font-weight-bold">
            <td ng-if="isPreview" class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.1.<% $index+2 %></td>
            <td ng-if="isPreview" class="align-middle"><% ds.objectable_name || ds.department_name %></td>
            <td ng-if="isPreview" class="text-right w-50 align-middle"><% ds.after_commission_percent_approved | my_number %>%</td>
            <td ng-if="isPreview" class="text-right w-50 align-middle"><% ds.after_settlement_amount | number:0 %></td>

            <td ng-if="!isPreview" colspan="4" class="p-0">
                <table class="table no-more-tables table-head-border mb-0">
                    <tbody>
                    <tr>
                        <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">15.2.<% $index+2 %></td>
                        <td class="align-middle"><% ds.objectable_name || ds.department_name %></td>
                        <td class="text-right w-50 align-middle"><% ds.after_commission_percent | my_number %>%</td>
                        <td class="text-right align-middle w-50" style="padding: .75rem 5px;">
                            <span ng-if="{{ $form }}.status == 1"><% ds.after_commission_percent_request | my_number %>%</span>
                            <input class="form-control text-right" ng-if="{{ $form }}.status != 1"
                                   ng-model="ds.after_commission_percent_request"  style="padding: .5rem;"
                                   ng-class="{'input-error': errors && errors.department_request && errors.department_request.after_commission_percent}"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right w-50 align-middle" ng-if="{{ $form }}.status == 1" style="padding: .75rem 5px;">
                            <input class="form-control text-right" style="padding: .5rem;"
                                   ng-model="ds.after_commission_percent_approved"
                                   only-number decimal-upto="2" max-value="100">
                        </td>
                        <td class="text-right align-middle w-125"><% ds.after_settlement_amount | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
            </td>
        </tr>

        <tr ng-repeat-end ng-repeat="e in ds.employees">
            <td class="text-center w-10">15.2.<% $parent.$index+2 %>.<% $index+1 %></td>
            <td><% e.employee_name %></td>
            <td class="text-right"><% e.contribution_rate | my_number %>%</td>
            <td class="text-right"><% (e.contribution_rate * ds.after_settlement_amount / 100) | number:0 %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">16</td>
            <td class="font-weight-bold">Quỹ trích trước lợi nhuận phòng khi xuất hàng</td>
            <td class="text-right"><% {{ $form }}.department_main_value.pre_deposit_fund_before_export_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.total_pre_deposit_fund_before_export | number:0 %></td>
        </tr>
        <tr>
            <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">16.1</td>
            <td class="align-middle font-weight-bold"><% {{ $form }}.department_main.objectable_name %></td>
            <td class="text-right"><% {{ $form }}.department_main_value.pre_deposit_fund_before_export_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.department_main_value.pre_deposit_fund_before_export_amount | number:0 %></td>
        </tr>
        <tr ng-repeat="ds in {{ $form }}.departments_support track by $index" class="font-weight-bold">
            <td class="align-middle text-center font-weight-bold" style="width: 71px !important;">16.<% $index+2 %></td>
            <td class="align-middle font-weight-bold"><% ds.objectable_name || ds.department_name %></td>
            <td class="text-right"><% ds.pre_deposit_fund_before_export_percent | my_number %>%</td>
            <td class="text-right align-middle w-125"><% ds.pre_deposit_fund_before_export_amount | number:0 %></td>
        </tr>
    </table>

</div>
