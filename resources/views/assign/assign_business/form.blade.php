<style>
    #search-product-table_wrapper .row:first-child {
        display: none;
    }
    #search-product-table tbody .product-name {
        color: #007bff;
        text-decoration: underline;
        background-color: transparent;
        cursor: pointer;
    }
    .group-table {
        max-height: 1000px;
    }
    .group-table thead tr:nth-child(1) th {
        position: sticky;
        top: 0;
    }
    .group-table thead tr:nth-child(2) th {
        position: sticky;
        top: 44px;
    }
</style>
<div class="row">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-header align-items-center">
                <div class="row" style="align-items: center">
                    <div class="col-md-3">
                        <h4>Thông tin chung</h4>
                    </div>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại công tác</label>
                            <select class="form-control" disabled>
                                <option ng-repeat="b in business_types" ng-value="b.id"
                                        ng-selected="form.business_type == b.id">
                                    <% b.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.business_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại phiếu giao việc</label>
                            <select class="form-control" disabled>
                                <option ng-repeat="j in jobassign_types" ng-value="j.id"
                                        ng-selected="form.jobassign_type == j.id">
                                    <% j.name %>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row" ng-if="form.business_type == 2">
                    <div class="col-md-6">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="fixed_position" ng-checked="form.is_contractor == 1" disabled>
                                <label class="border-checkbox-label m-0" for="fixed_position">Khoán công tác</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <input class="form-control" value="<% form.customer_code + ' - ' + form.customer_name %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng</label>
                            <input class="form-control" value="<% form.contract_code %>" type="text" disabled>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Nội dung công việc</label>
                            <input class="form-control" value="<% form.job_note %>" type="text" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" value="<% form.note %>" type="text" disabled>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Từ ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.from_time" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Đến ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.to_time" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày giờ xuất phát</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.time_to_go" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Giờ chấm công ngày đầu</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.timekeeping_begin_day" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="full_timekeeper" ng-checked="form.full_timekeeper == 1">
                                <label class="border-checkbox-label m-0" for="full_timekeeper">Đủ công ngày xuất phát</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="fixed_position" ng-checked="form.fixed_position == 1" >
                                <label class="border-checkbox-label m-0" for="fixed_position">Chấm công tại địa điểm cố định</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header align-items-center">
                <div class="row" style="align-items: center">
                    <div class="col-md-3">
                        <h4>Thông tin chung</h4>
                    </div>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <label class="form-label">Địa điểm đến</label>
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" value="<% form.place %>" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group custom-group">
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" value="" disabled>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12" ng-repeat="item in form.places">
                        <div class="form-group custom-group">
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" ng-model="item.place" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label">Giờ bắt đầu ca</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.start_at" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="has_time_check_in" ng-checked="form.has_time_check_in == 1" disabled>
                                <label class="border-checkbox-label m-0" for="has_time_check_in">Chấm vào</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-9">
                        <div class="form-group custom-group">
                            <label class="form-label">Giờ kết thúc ca</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form.end_at" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="has_time_check_out" ng-checked="form.has_time_check_out == 1" disabled>
                                <label class="border-checkbox-label m-0" for="has_time_check_out">Chấm vào</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                    <li class="nav-item" ng-if="form.business_type == 1 && form.jobassign_type == 1">
                        <a class="nav-link"  ng-class="{'active': form.business_type == 1}" data-toggle="tab" href="#phieu_giao_viec"
                           role="tab" aria-expanded="false" >Phiếu giao việc
                        </a>
                    </li><li class="nav-item" ng-if="form.business_type == 1 && form.jobassign_type == 2">
                        <a class="nav-link"  ng-class="{'active': form.business_type == 1}" data-toggle="tab" href="#phieu_de_xuat"
                           role="tab" aria-expanded="false" >Phiếu đề xuất công việc
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"  ng-class="{'active': form.business_type == 2}" data-toggle="tab" href="#employees"
                           role="tab" aria-expanded="false" >Nhân sự nhận việc
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#cong_tac_phi"
                           role="tab" aria-expanded="false" >Công tác phí
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#luu_tru"
                           role="tab" aria-expanded="false" >Lưu trú
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi_khac"
                           role="tab" aria-expanded="false" >Chi phí khác
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <div class="tab-pane p-0" ng-class="{'active': form.business_type == 1}" id="phieu_giao_viec" ng-if="form.business_type == 1 && form.jobassign_type == 1">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Phiếu giao việc</th>
                                <th>ĐM công khoán</th>
                                <th>Địa điểm chấm công</th>
                                <th>Thời gian dự kiến</th>
                                <th>Hệ số khoán tối đa</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="assignTask in form.assign_business_tasks track by $index">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% assignTask.wr_assign_task.code + ' - ' +  assignTask.wr_assign_task.customer_name%></td>
                                <td><% assignTask.wr_assign_task.sum_amount_rate_effort | number %></td>
                                <td ng-bind-html="trustAsHtml(assignTask.places)"></td>
                                <td><% getDate(assignTask.wr_assign_task.expected_start_time) | date: 'dd/MM/yyyy'%> - <%getDate(assignTask.wr_assign_task.expected_end_time) | date: 'dd/MM/yyyy' %></td>
                                <td><% assignTask.word_stand | number %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane p-0" ng-class="{'active': form.business_type == 1}" id="phieu_de_xuat" ng-if="form.business_type == 1 && form.jobassign_type == 2">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Phiếu đề xuất công việc</th>
                                <th>Công việc chi tiết</th>
                                <th>Kết quả</th>
                                <th>Công khoán được giao</th>
                                <th>Công khoán đề xuất</th>
                                <th>Công khoán duyệt</th>
                                <th>Ghi chú</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat-start="jobRequest in form.assign_business_job_requests track by $index">
                                <td class="text-center v-align-middle" rowspan="<% jobRequest.details.length + 1 %>"><% $index + 1 %></td>
                                <td class="text-center v-align-middle" rowspan="<% jobRequest.details.length + 1%>"><% jobRequest.job_request.code %></td>
                            </tr>
                            <tr ng-repeat="d in jobRequest.details">
                                <td class="text-center"><% d.name %></td>
                                <td class="text-center"><% getResultStatus(d.status_result) %></td>
                                <td class="text-center"><% d.sum_amount_rate_effort %></td>
                                <td class="text-center"><% d.sum_amount_rate_effort_suggest %></td>
                                <td class="text-center"><% d.sum_amount_rate_effort_approve %></td>
                                <td class="text-center"><% d.approve_note %></td>
                            </tr>
                            <tr ng-repeat-end class="p-0 border-none"></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane p-0"  ng-class="{'active': form.business_type == 2}" id="employees">
                        <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">STT</th>
                                    <th rowspan="2">Nhân viên</th>
                                    <th rowspan="2" ng-if="form.business_type == 1">Hệ số công</th>
                                    <th colspan="<% form.business_type == 1 ? 12 : 11 %>">Chi tiết</th>
                                </tr>
                                <tr>
                                    <th class="cost-cell" style="min-width: 350px">Tuyến đường</th>
                                    <th class="cost-cell">Loại xe</th>
                                    <th class="cost-cell">Phương tiện</th>
                                    <th class="cost-cell">BSX</th>
                                    <th class="cost-cell">Km</th>
                                    <th class="cost-cell">ĐM xăng (Lít)</th>
                                    <th class="cost-cell" ng-if="form.business_type == 1">ĐM công đi đường</th>
                                    <th class="cost-cell">Giá vé định mức</th>
                                    <th class="cost-cell">Tiền đi đường</th>
                                    <th class="cost-cell">Có chiều về</th>
                                    <th class="cost-cell">Ghi chú</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat-start="emp in form.employees">
                                    <td class="text-center" rowspan="<% emp.rowspan %>"><% $index + 1 %></td>
                                    <td rowspan="<% emp.rowspan %>"><% emp.employee_assign.info.fullname %>
                                        <span ng-if="emp.is_leader"> - Trưởng nhóm</span>
                                    </td>
                                    <td class="text-center" rowspan="<% emp.rowspan %>" ng-if="form.business_type == 1"><% emp.work_coefficient | number %></td>
                                </tr>
                                <tr ng-repeat="d in emp.details">
                                    <td>
                                        <select class="form-control" disabled ng-if="! d.is_road_enter">
                                            <option value="">Tuyến đường</option>
                                            <option ng-repeat="road in form.roads_default" value="<% road.id %>" ng-selected="d.road_id == road.id">
                                                <% road.name %>
                                            </option>
                                        </select>

                                        <input class="form-control" ng-if="d.is_road_enter" value="<% d.road_name %>" disabled>
                                    </td>
                                    <td><% getTypeCar(d.type_car) %></td>
                                    <td>
                                        <select class="form-control" disabled>
                                            <option value="">Phương tiện</option>
                                            <option ng-repeat="transportType in form.transportTypes" value="<% transportType.id %>" ng-selected="d.transport_type_id == transportType.id">
                                                <%transportType.name %>
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <select class="form-control" disabled ng-if="d.type_car == 3">
                                            <option value="">BSX</option>
                                            <option ng-repeat="l in form.licensePlates" value="<% l.id %>" ng-selected="d.license_plate_id == l.id">
                                                <% l.name %>
                                            </option>
                                        </select>

                                        <input class="form-control" ng-if="d.type_car == 1 || d.type_car == 2" value="<% d.license_plates %>" disabled>
                                    </td>
                                    <td><% d.km | number %></td>
                                    <td><% d.norm_fuel | number %></td>
                                    <td ng-if="form.business_type == 1"><% d.road_travel_allowance | number %></td>
                                    <td><% d.ticket_price  %></td>
                                    <td><% d.cost_trip  %></td>
                                    <td>
                                        <input class="border-checkbox" type="checkbox" ng-checked="d.is_2_way == 1" disabled>
                                    </td>
                                    <td><% d.note %></td>
                                </tr>

                                <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                    </div>

                    <div class="tab-pane p-0" id="cong_tac_phi">
                        <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>Quy chế công tác phí</th>
                                    <th ng-if="form.business_type == 1">ĐM công khoán</th>
                                    <th ng-if="form.business_type == 1">ĐM công đi đường</th>
                                    <th>Số ngày công tác tối đa</th>
                                    <th>Tiền công tác phí</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="text-center"><% form.business_regulation_cost  %></td>
                                    <td class="text-center" ng-if="form.business_type == 1"><% form.total_word_stand  %></td>
                                    <td class="text-center" ng-if="form.business_type == 1"><% form.total_road_travel_allowance  %></td>
                                    <td><% form.business_max_day %></td>
                                    <td><% form.business_cost  %></td>
                                </tr>
                                </tbody>
                            </table>
                    </div>

                    <div class="tab-pane p-0" id="luu_tru">
                        <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>Số đêm</th>
                                    <th>Có hóa đơn</th>
                                    <th>Quy chế lưu trú (vnd/phòng/đêm)</th>
                                    <th>Tiền lưu trú</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td class="text-center"><% form.number_night | number %></td>
                                    <td>
                                        <input class="border-checkbox" type="checkbox" ng-checked="form.has_invoice_stay == 1" disabled>
                                    </td>
                                    <td><% form.cost_regulation_stay  %></td>
                                    <td><% form.cost_stay %></td>
                                </tr>
                                </tbody>
                            </table>
                    </div>

                    <div class="tab-pane p-0" id="chi_phi_khac">
                        <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Tên chi phí</th>
                                    <th>Số tiền</th>
                                    <th>Diễn giải</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="otherCost in form.other_costs">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% otherCost.cost_name %></td>
                                    <td><% otherCost.value %></td>
                                    <td><% otherCost.note %></td>
                                </tr>
                                </tbody>
                            </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Chế độ được thanh toán</h4>
            </div>
            <div class="card-block collapse show" aria-expanded="true" id="footer">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                    <tr>
                        <th>STT</th>
                        <th>Hạng mục thanh toán</th>
                        <th>Số tiền</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td class="text-center">Đi đường</td>
                        <td><% form.total_cost_trip  %></td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td class="text-center">Công tác phí</td>
                        <td><% form.total_cost_business  %></td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td class="text-center">Lưu trú</td>
                        <td><% form.total_cost_stay  %></td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td class="text-center">Chi phí khác</td>
                        <td><% form.total_cost_other  %></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<hr>



<div class="text-right">
{{--    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"  ng-if="!form.isShow"--}}
{{--            ng-disabled="loading.submit || !form.checkValid()">--}}
{{--        <i ng-if="!loading.submit" class="fa fa-save"></i>--}}
{{--        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>--}}
{{--        Duyệt--}}
{{--    </button>--}}
{{--    <a href="{{ route('firmQuotation.index', ['quotation_type' => $quotation_type]) }}" class="btn btn-danger btn-cons">--}}
{{--        <i class="fa fa-remove"></i> Hủy--}}
{{--    </a>--}}
</div>
