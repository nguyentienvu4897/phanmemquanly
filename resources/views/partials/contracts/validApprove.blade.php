@php
    $form = $object_name ?? 'form';
    $no_comment = $no_comment ?? false;
@endphp

<div class="col-md-12">
    <hr>
    <strong>Hạch toán</strong>
</div>
<div class="col-md-6">
    <div class="table-responsive">
        <table class="table table-bordered no-more-tables table-head-border">
            <tbody>
            <tr class="font-weight-bold">
                <td class="text-center w-10">1</td>
                <td>Giá công ty công bố</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.total_price | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.total_cost | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.2</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_revenue_cost_before_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.3</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_cost_before_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">1.4</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.delivery_cost_before_discount | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">2</td>
                <td>Giảm giá</td>
                <td class="text-right"><% ({{ $form }}.total_discount / {{ $form }}.total_price * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.total_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sale_invoice | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.2</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_revenue_cost_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.3</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_cost_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">2.4</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.delivery_cost_discount | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">3</td>
                <td>Giá trị hợp đồng sau giảm giá (=1-2)</td>
                <td class="text-right"><% ({{ $form }}.total_after_discount / {{ $form }}.total_price * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.total_after_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.cost_after_sale | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.2</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_revenue_cost_after_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.3</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_cost_after_discount | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">3.4</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.delivery_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">4</td>
                <td>Giá trị hợp đồng trước thuế</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.cost_before_vat | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">5</td>
                <td>ĐM đàm phán giá</td>
                <td class="text-right"><% ({{ $form }}.sale_quota / {{ $form }}.total_price * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.sale_quota | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.product_sale_quota | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.2</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_revenue_cost_discount_rate | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.3</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.sum_cost_discount_rate | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">5.4</td>
                <td>Vận chuyển</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.delivery_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">6</td>
                <td>Giá net thu về</td>
                <td class="text-right"><% ({{ $form }}.net_price / {{ $form }}.total_price * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.net_price | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.1</td>
                <td>Hàng hóa</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.product_net_price | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.2</td>
                <td>Dịch vụ đi kèm</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.revenue_cost_net_price | my_number %></td>
            </tr>
            <tr>
                <td class="text-center w-10">6.3</td>
                <td>Chi phí khác</td>
                <td class="text-right"></td>
                <td class="text-right"><% {{ $form }}.cost_net_price | my_number %></td>
            </tr>
            <tr class="font-weight-bold">
                <td class="text-center w-10">7</td>
                <td>Thưởng NVKD</td>
                <td class="text-right"><% {{ $form }}.commission_cost_percent | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.commission_cost | my_number %></td>
            </tr>

            <tr class="font-weight-bold">
                <td class="text-center w-10">8</td>
                <td>Doanh số vượt trội</td>
                <td class="text-right"><% ({{ $form }}._total_extra_cost / {{ $form }}.total_price * 100) | my_number %>%</td>
                <td class="text-right"><% {{ $form }}.total_extra_cost | my_number %></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>

<div class="col-md-6">
    <table class="table table-bordered no-more-tables table-head-border">
        <tbody>
        <tr class="font-weight-bold">
            <td class="text-center w-10">9</td>
            <td>Các khoản thu phần Doanh số vượt trội</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.take_from_extra | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">9.1</td>
            <td>Thuế Doanh số vượt trội (=2 x %)</td>
            <td class="text-right"><% {{ $form }}.vat_extra_cost_percent | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.vat_extra_cost | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">9.2</td>
            <td>Hoa hồng khấu trừ phần gửi (=2 x %hoa hồng)</td>
            <td class="text-right"><% ({{ $form }}.commission_cost_reduce / {{ $form }}._total_extra_cost * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.commission_cost_reduce | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">10</td>
            <td>Trả Doanh số vượt trội (=8-9)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.customer_extra_cost | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">11</td>
            <td>Tổng KD phải trả khách hàng (=7+10)</td>
            <td class="text-right"><% ({{ $form }}.customer_cost / {{ $form }}._cost_before_vat * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.customer_cost | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">12</td>
            <td>Chi phí phát triển thị trường<span class="text-danger">(*)</span></td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right" type="number" step=".01" ng-model="{{ $form }}._market_development_percent">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['market_development_percent'][0] %></strong>
                </span>
            </td>
            <td class="text-right">
                <input class="form-control text-right" type="text" ng-model="{{ $form }}.market_development_cost">
            </td>
        </tr>

        <tr>
            <td class="text-center w-10">13</td>
            <td>Thuế Thưởng NVKD</td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right" type="number" ng-model="{{ $form }}.cptt_tax">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['cptt_tax'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.market_development_tax  | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">14</td>
            <td>Chi phí NVKD được hưởng (=4-6-7-8-12)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.employee_get_before_tndn | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">15</td>
            <td>Thuế TNCN tạm tính (=%*14)</td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right" type="number" ng-model="{{ $form }}.tndn_tax" ng-disabled="!{{ $form }}.enable_tndn">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['tndn_tax'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.tndn  | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">16</td>
            <td>Thưởng định mức (=14-15)</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.employee_get | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">17</td>
            <td>
                Tổng hợp đồng thu về<br>
                - Nếu 16 < 0: = 4-11-12<br>
                - Nếu 16 >= 0: = 4-11-12-16
            </td>
            <td class="text-right"><% ({{ $form }}.gain_from_contract / {{ $form }}.total_price * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.gain_from_contract | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">18</td>
            <td>Doanh số tính Thưởng năng suất</td>
            <td class="text-right"><% ({{ $form }}.sale_commission / {{ $form }}.net_price * 100) | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.sale_commission | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">19</td>
            <td>Thưởng năng suất (=%*18) (<% {{ $form }}.price_name %>) <span class="text-danger">(*)</span></td>
            <td class="text-right">
                <div class="input-group mb-0">
                    <input class="form-control text-right"  type="number" step=".01" ng-model="{{ $form }}._commission_get_percent">
                    <span class="input-group-addon">%</span>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['commission_get_percent'][0] %></strong>
                </span>
            </td>
            <td class="text-right"><% {{ $form }}.commission_get  | my_number %></td>
        </tr>

        <tr class="font-weight-bold">
            <td class="text-center w-10">20</td>
            <td>Phân chia tỷ lệ thưởng</td>
            <td class="text-right"></td>
            <td class="text-right"></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">20.1</td>
            <td>Chênh lệch</td>
            <td class="text-right"></td>
            <td class="text-right"><% ({{ $form }}.diff_employee_amount + {{ $form }}.diff_department_lead_amount + {{ $form }}.diff_department_lead_amount)  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.1.1</td>
            <td>- Nhân viên</td>
            <td class="text-right">
                <% {{ $form }}.diff_employee_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.diff_employee_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.1.2</td>
            <td>- Trưởng phòng</td>
            <td class="text-right">
                <% {{ $form }}.diff_department_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.diff_department_lead_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.1.3</td>
            <td>- Trưởng bộ phận</td>
            <td class="text-right">
                <% {{ $form }}.diff_part_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.diff_part_lead_amount  | my_number %></td>
        </tr>
        <tr class="font-weight-bold">
            <td class="text-center w-10">20.2</td>
            <td>Hoa hồng</td>
            <td class="text-right"></td>
            <td class="text-right"><% ({{ $form }}.commission_employee_amount + {{ $form }}.commission_department_lead_amount + {{ $form }}.commission_part_lead_amount)  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.2.1</td>
            <td>- Nhân viên</td>
            <td class="text-right">
                <% {{ $form }}.commission_employee_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.commission_employee_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.2.2</td>
            <td>- Trưởng phòng</td>
            <td class="text-right">
                <% {{ $form }}.commission_department_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.commission_department_lead_amount  | my_number %></td>
        </tr>
        <tr>
            <td class="text-center w-10">20.2.3</td>
            <td>- Trưởng bộ phận</td>
            <td class="text-right">
                <% {{ $form }}.commission_part_lead_percent  | my_number %>%
            </td>
            <td class="text-right"><% {{ $form }}.commission_part_lead_amount  | my_number %></td>
        </tr>

        <tr>
            <td class="text-center w-10">21</td>
            <td>Quỹ thưởng cuối năm (=%*18)</td>
            <td class="text-right"><% {{ $form }}.risk_fund  | my_number %>%</td>
            <td class="text-right"><% {{ $form }}.risk_fund_amount  | my_number %></td>
        </tr>
        @if(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc'))
        <tr>
            <td class="text-center w-10">22</td>
            <td>Lợi nhuận gộp XĐKQKD</td>
            <td class="text-right"></td>
            <td class="text-right"><% {{ $form }}.gross_profit  | my_number %></td>
        </tr>
        @endif
        </tbody>
    </table>
</div>
{{--<div class="col-md-12">--}}
{{--	<hr>--}}
{{--	<div class="form-group">--}}
{{--		<label class="form-label"><b>Người liên hệ</b></label>--}}
{{--		<table class="table table-bordered no-more-tables table-head-border">--}}
{{--			<thead>--}}
{{--			<tr>--}}
{{--				<th>STT</th>--}}
{{--				<th>Tên</th>--}}
{{--				<th>Số điện thoại</th>--}}
{{--			</tr>--}}
{{--			</thead>--}}
{{--			<tbody>--}}
{{--				<tr ng-repeat="c in {{ $form }}.contacts">--}}
{{--					<td class="text-center"><% $index + 1 %></td>--}}
{{--					<td><% c.name %></td>--}}
{{--					<td><% c.phone %></td>--}}
{{--				</tr>--}}
{{--				<tr ng-if="!{{ $form }}.contacts.length">--}}
{{--					<td colspan="3">Chưa có dữ liệu</td>--}}
{{--				</tr>--}}
{{--			</tbody>--}}
{{--		</table>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-12 mb-1">--}}
{{--	<b>1. Khảo sát thiết kế mặt bằng</b>--}}
{{--</div>--}}
{{--<div class="col-md-6">--}}
{{--	<div class="form-group">--}}
{{--		<label class="form-label">Số buổi</label>--}}
{{--		<input class="form-control" type="text" ng-model="{{ $form }}.ground_design_time_amount" disabled>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-6">--}}
{{--	<div class="form-group">--}}
{{--		<label class="form-label">Thời gian dự kiến</label>--}}
{{--		<div class="input-group mb-0">--}}
{{--			<input class="form-control" type="text" date-form ng-model="{{ $form }}.ground_design_date" disabled>--}}
{{--			<span class="input-group-addon">--}}
{{--				<i class="fa fa-calendar"></i>--}}
{{--			</span>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-12 mb-1">--}}
{{--	<b>2. Giám sát thi công nền móng</b>--}}
{{--</div>--}}
{{--<div class="col-md-6">--}}
{{--	<div class="form-group">--}}
{{--		<label class="form-label">Số buổi</label>--}}
{{--		<input class="form-control" type="text" ng-model="{{ $form }}.construction_supervision_time_amount" disabled>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-6">--}}
{{--	<div class="form-group">--}}
{{--		<label class="form-label">Thời gian dự kiến</label>--}}
{{--		<div class="input-group mb-0">--}}
{{--			<input class="form-control" type="text" date-form ng-model="{{ $form }}.construction_supervision_date" disabled>--}}
{{--			<span class="input-group-addon">--}}
{{--				<i class="fa fa-calendar"></i>--}}
{{--			</span>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-12">--}}
{{--	<b>3. Lắp đặt</b>--}}
{{--</div>--}}
{{--<div class="col-md-6 d-flex align-items-center">--}}
{{--	<div class="form-group">--}}
{{--		<div class="border-checkbox-section">--}}
{{--			<div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--				<input class="border-checkbox" type="checkbox" id="need_install" ng-model="{{ $form }}.need_install" disabled>--}}
{{--				<label class="border-checkbox-label m-0" for="need_install">Cần lắp đặt</label>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-6">--}}
{{--	<div class="form-group" ng-if="{{ $form }}.need_install">--}}
{{--		<label class="form-label required-label">Thời gian dự kiến</label>--}}
{{--		<div class="input-group mb-0">--}}
{{--			<input class="form-control" type="text" date-form ng-model="{{ $form }}.expect_install_date" disabled>--}}
{{--			<span class="input-group-addon">--}}
{{--				<i class="fa fa-calendar"></i>--}}
{{--			</span>--}}
{{--		</div>--}}
{{--	</div>--}}
{{--</div>--}}
{{--<div class="col-md-12">--}}
{{--	<div class="form-group">--}}
{{--		<label class="form-label">Ghi chú</label>--}}
{{--		<input class="form-control" ng-model="{{ $form }}.valid_note" disabled>--}}
{{--	</div>--}}
{{--</div>--}}
@if (!$no_comment)
    <div class="col-md-12">
        <hr>
        <div class="form-group" ng-if="{{ $form }}.valid_approve_document">
            <label class="form-label">File đính kèm (PDF)</label>
            <span class="text-danger">(*)</span>
            <div class="form-control"><a href="<% {{ $form }}.valid_approve_document %>" target="_blank"><i class="fa fa-file-pdf-o"></i> <% getFileName({{ $form }}.valid_approve_document) %></a></div>
        </div>
        <div class="form-group" ng-if="{{ $form }}.change_valid_approver_note">
            <label class="form-label">Ghi chú chuyển duyệt hiệu lực</label>
            <textarea rows="3" class="form-control" ng-model="{{ $form }}.change_valid_approver_note" disabled=""></textarea>
        </div>
        <div class="form-group">
            <label class="form-label">Ghi chú duyệt</label>
            <span class="text-danger">(*)</span>
            <textarea rows="3" class="form-control" ng-model="{{ $form }}.valid_comment"></textarea>
            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_comment']">
			<strong><% errors['valid_comment'][0] %></strong>
		</span>
        </div>
    </div>
@endIf
