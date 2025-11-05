@php
    $form = $object_name ?? 'form';
    $data = $data ?? 'details';
    $mode = $mode ?? 'create';
    $type = $type ?? 'bill_payment';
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
                        @if($mode == 'create')
                        <th>
                            <div class="border-checkbox-section" title="Cần thanh toán">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                </div>
                            </div>
                        </th>
                        @endif
                        <th>STT</th>
                        <th>Số tài khoản nợ</th>
                        <th>Tên tài khoản</th>
                        <th>Nhân viên</th>
                        <th>Số dư</th>
                        <th>Số tiền chi <span class="text-danger">(*)</span></th>
                        @if ($type == 'bill_payment_authorization')
                        <th>Tài khoản</th>
                        <th>Tên ngân hàng</th>
                        <th>Chi nhánh</th>
                        @endif
                    </tr>
                    <tr>
                        @if ($mode == 'create')
                        <th colspan="5" class="text-bold">Tổng cộng</th>
                        @else
                        <th colspan="4" class="text-bold">Tổng cộng</th>
                        @endif
                        <th class="text-bold text-right"><% form.total_payment_money_request %></th>
                        <th class="text-bold text-right"><% form.total_payment_money_approve %></th>
                        @if ($type == 'bill_payment_authorization')
                        <th></th>
                        <th></th>
                        <th></th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-class="detail.class_validate" ng-repeat="(dIndex, detail) in form.{{ $data }} track by $index">
                        @if($mode == 'create')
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
                        <td class="v-align-middle">
                            <select class="form-control select-account" ng-select2 ng-model="detail.account_dept" ng-change="detail.autoFill(dIndex);detail.fetchData(index);" @if ($mode == 'show') disabled @endif>
                                <option value="">Chọn tài khoản nợ</option>
                                <option ng-repeat="t in accounts track by $index" ng-value="t.id" ng-selected="t.id == detail.account_dept">
                                    <% t.identify_number %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['details.' + $index + '.account_dept'][0] %></strong>
                            </span>
                        </td>
                        <td class="v-align-middle"><% detail.account_name %></td>
                        <td class="v-align-middle"><% detail.employee_code %> - <% detail.employee_name %></td>
                        <td class="text-right v-align-middle">
                            <% detail.payment_money_request %>
                        </td>
                        <td class="text-right v-align-middle">
                            @if ($mode == 'create')
                            <input style="min-width: 100px" type="text" class="form-control text-right" ng-model="detail.payment_money_approve" ng-disabled="!detail.need_payment || detail._payment_money_request <= 0" />
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['details.' + $index + '.payment_money_approve'][0] %></strong>
                            </span>
                            @else
                                <% detail.payment_money_approve %>
                            @endif
                        </td>
                        @if($type == 'bill_payment_authorization')
                        <td class="text-left v-align-middle"><% detail.account_number %></td>
                        <td class="text-left v-align-middle"><% detail.bank_name %></td>
                        <td class="text-left v-align-middle"><% detail.bank_branch %></td>
                        @endif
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
