@php
    $form = $object_name ?? 'form';
    $data = $data ?? 'details';
    $mode = $mode ?? 'create';
@endphp
<style>
    .opacity-row {
        color: #e9e9e9 !important;
    }
    .opacity-row a{
        color: #e9e9e9 !important;
    }

    .opacity-row input{
        color: #e9e9e9 !important;
    }

    .bg-valid {
        background-color: #e8d1d1;
    }


</style>
<div class="row">
    <div class="col-md-12 p-b-15">
        <div class="form-group">
            <div class="table-responsive basic-table">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        @if ($mode == 'create')
                        <th rowspan="2">
                            <div class="border-checkbox-section" title="Cần thanh toán">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                </div>
                            </div>
                        </th>
                        @endif
                        <th rowspan="2">STT</th>
                        <th rowspan="2">Nhân viên</th>
                        <th colspan="7">Số dư</th>
                        <th colspan="7">Số tiền chi</th>
                    </tr>
                    <tr>
                        <th>Thưởng thực hiện hợp đồng</th>
                        <th>Thưởng năng suất tháng</th>
                        <th>Thưởng năng suất quý</th>
                        <th>Thưởng thêm</th>
                        <th>Tiền vận chuyển</th>
                        <th>Chi phí khác</th>
                        <th>Tổng cộng</th>
                        <th>Thưởng thực hiện hợp đồng</th>
                        <th>Thưởng năng suất tháng</th>
                        <th>Thưởng năng suất quý</th>
                        <th>Thưởng thêm</th>
                        <th>Tiền vận chuyển</th>
                        <th>Chi phí khác</th>
                        <th>Tổng cộng</th>
                    </tr>
                    <tr>
                        @if ($mode == 'create')
                        <th colspan="3" class="text-bold">Tổng cộng</th>
                        @else
                        <th colspan="2" class="text-bold">Tổng cộng</th>
                        @endif
                        <th class="text-bold text-right"><% form.total_diff_employee  %></th>
                        <th class="text-bold text-right"><% form.total_commission_month  %></th>
                        <th class="text-bold text-right"><% form.total_commission_quarter  %></th>
                        <th class="text-bold text-right"><% form.total_commission_bonus_quarter  %></th>
                        <th class="text-bold text-right"><% form.total_delivery_money  %></th>
                        <th class="text-bold text-right"><% form.total_other_cost  %></th>
                        <th class="text-bold text-right"><% form.total_payment %></th>
                        <th class="text-bold text-right"><% form.total_payment_diff_employee  %></th>
                        <th class="text-bold text-right"><% form.total_payment_commission_month  %></th>
                        <th class="text-bold text-right"><% form.total_payment_commission_quarter  %></th>
                        <th class="text-bold text-right"><% form.total_payment_commission_bonus_quarter  %></th>
                        <th class="text-bold text-right"><% form.total_payment_delivery_money  %></th>
                        <th class="text-bold text-right"><% form.total_payment_other_cost  %></th>
                        <th class="text-bold text-right"><% form.total_sum_payment  %></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-class="detail.class_validate" ng-repeat="detail in form.{{ $data }} track by $index">
                        @if ($mode == 'create')
                        <td class="text-center">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="detail.need_payment">
                                    <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                </div>
                            </div>
                        </td>
                        @endif
                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                        <td class="v-align-middle"><% detail.employee_code %> - <% detail.employee_name %></td>
                        <td class="text-right v-align-middle"><% detail.diff_employee | number:0 %></td>
                        <td class="text-right v-align-middle"><% detail.commission_month | number:0 %></td>
                        <td class="text-right v-align-middle"><% detail.commission_quarter | number:0 %></td>
                        <td class="text-right v-align-middle"><% detail.commission_bonus_quarter | number:0 %></td>
                        <td class="text-right v-align-middle"><% detail.delivery_money | number:0 %></td>
                        <td class="text-right v-align-middle"><% detail.other_cost | number:0 %></td>
                        <td class="text-right v-align-middle"><% (detail.diff_employee + detail.commission_month + detail.commission_quarter + detail.commission_bonus_quarter + detail.delivery_money + detail.other_cost) | number:0 %></td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input type="text" class="text-right form-control" ng-model="detail.payment_diff_employee" ng-disabled="!detail.need_payment || detail._payment_money_approve <= 0" />
                            @else
                                <% detail.payment_diff_employee %>
                            @endif
                        </td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input type="text" class="text-right form-control" ng-model="detail.payment_commission_month" ng-disabled="!detail.need_payment || detail._payment_money_approve <= 0"/>
                            @else
                                <% detail.payment_commission_month %>
                            @endif
                        </td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input type="text" class="text-right form-control" ng-model="detail.payment_commission_quarter" ng-disabled="!detail.need_payment || detail._payment_money_approve <= 0"/>
                            @else
                                <% detail.payment_commission_quarter %>
                            @endif
                        </td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input type="text" class="text-right form-control" ng-model="detail.payment_commission_bonus_quarter" ng-disabled="!detail.need_payment || detail._payment_money_approve <= 0"/>
                            @else
                                <% detail.payment_commission_bonus_quarter %>
                            @endif
                        </td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input type="text" class="text-right form-control" ng-model="detail.payment_delivery_money" ng-disabled="!detail.need_payment || detail._payment_money_approve <= 0"/>
                            @else
                                <% detail.payment_delivery_money %>
                            @endif
                        </td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input type="text" class="text-right form-control" ng-model="detail.payment_other_cost" ng-disabled="!detail.need_payment || detail._payment_money_approve <= 0"/>
                            @else
                                <% detail.payment_other_cost %>
                            @endif
                        </td>
                        <td class="text-right v-align-middle"><% detail.sum_payment | number:0 %></td>
                    </tr>
                    <tr ng-if="form.{{ $data }}.length == 0">
                        <td>Không có dữ liệu</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <span class="invalid-feedback d-block" role="alert">
                <strong><% errors.{{ $data }}[0] %></strong>
            </span>
        </div>
    </div>
</div>
