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
    <div class="col-md-12">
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
                    <div class="<% form.business_type == 1 ? 'col-md-3' : 'col-md-6'%>">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại công tác</label>
                            <select class="form-control select2"  ng-model="form.business_type" disabled>
                                <option ng-repeat="b in business_types" ng-value="b.id"
                                        ng-selected="form.business_type == b.id">
                                    <% b.name %>
                                </option>
                            </select>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['business_type']">
                                <strong><% errors['business_type'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="<% form.business_type == 1 ? 'col-md-3' : 'col-md-6'%>" ng-if="form.business_type == 1">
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

                    <div class="col-md-6" ng-if="form.business_type == 2">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="is_contractor" ng-checked="form.is_contractor == 1" ng-model="form.is_contractor" disabled>
                                <label class="border-checkbox-label m-0" for="is_contractor">Khoán công tác</label>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3" ng-if="form.business_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Từ ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control datetime" type="text" ng-model="form.from_time" ng-change="changeTimeBusiness(form)" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['from_time']">
                                <strong><% errors['from_time'][0] %></strong>
                            </span>
                        </div>
                    </div >
                    <div class="col-md-3" ng-if="form.business_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Đến ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control datetime" type="text" ng-model="form.to_time" ng-change="changeTimeBusiness(form)" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['to_time']">
                                <strong><% errors['to_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3" ng-if="form.business_type == 1">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày giờ xuất phát</label>
                            <div class="input-group mb-0">
                                <input class="form-control datetime" type="text" ng-model="form.time_to_go" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['time_to_go']">
                                <strong><% errors['time_to_go'][0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>

                <div class="row" ng-if="form.business_type == 2">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer_code %> - <% form.customer_name %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" disabled ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['customer_id']">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Hợp đồng</label>

                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       value="<% form.contract_code %>" disabled>

                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" disabled ng-click="searchAllContract.open()" ng-disabled="!form.customer_id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['contract_id']">
                                <strong><% errors['contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="row" ng-if="form.business_type == 2">
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Nội dung công việc</label>
                            <input class="form-control" type="text" ng-model="form.job_note" disabled>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['job_note']">
                                <strong><% errors['job_note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note" disabled>
                        </div>
                    </div>
                </div>

                <div class="row" ng-if="form.business_type == 2">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Từ ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control datetime" type="text" ng-model="form.from_time" ng-change="changeTimeBusiness(form)" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['from_time']">
                                <strong><% errors['from_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Đến ngày</label>
                            <div class="input-group mb-0">
                                <input class="form-control datetime" type="text" ng-model="form.to_time" ng-change="changeTimeBusiness(form)" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['to_time']">
                                <strong><% errors['to_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ngày giờ xuất phát</label>
                            <div class="input-group mb-0">
                                <input class="form-control datetime" type="text" ng-model="form.time_to_go" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['time_to_go']">
                                <strong><% errors['time_to_go'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3" ng-if="form.business_type == 2">
                        <div class="form-group custom-group">
                            <label class="form-label">Giờ chấm công ngày đầu</label>
                            <div class="input-group mb-0">
                                <input class="form-control hourPicker" type="text" ng-model="form.timekeeping_begin_day" disabled>
                                <span class="input-group-addon">
                                  <i class="fa fa-calendar"></i>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['timekeeping_begin_day']">
                                <strong><% errors['timekeeping_begin_day'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.business_type == 2">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="full_timekeeper" ng-checked="form.full_timekeeper == 1" ng-model="form.full_timekeeper" disabled>
                                <label class="border-checkbox-label m-0" for="full_timekeeper">Đủ công ngày xuất phát</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.business_type == 2">
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="fixed_position" ng-checked="form.fixed_position == 1" ng-model="form.fixed_position" disabled>
                                <label class="border-checkbox-label m-0" for="fixed_position">Chấm công tại địa điểm cố định</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

{{--    <div class="col-md-4">--}}
{{--        <div class="card mb-3">--}}
{{--            <div class="card-header align-items-center">--}}
{{--                <div class="row" style="align-items: center">--}}
{{--                    <div class="col-md-3">--}}
{{--                        <h4>Thông tin chung</h4>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <div class="card-block">--}}
{{--                <div class="row">--}}
{{--                    <div class="col-md-12">--}}
{{--                        <div class="form-group custom-group">--}}
{{--                            <label class="form-label">Địa điểm đến</label>--}}
{{--                            <div class="input-group mb-0">--}}
{{--                                <input class="form-control" type="text" ng-model="form.place" disabled>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-12">--}}
{{--                        <div class="card-block">--}}
{{--                            <table class="table table-bordered no-more-tables table-head-border">--}}
{{--                                <thead>--}}
{{--                                <tr>--}}
{{--                                    <th class="space-normal">STT</th>--}}
{{--                                    <th class="space-normal">Địa điểm--}}
{{--                                    </th>--}}
{{--                                    <th></th>--}}
{{--                                </tr>--}}
{{--                                </thead>--}}
{{--                                <tbody>--}}
{{--                                <tr ng-repeat="item in form.places">--}}
{{--                                    <td class="text-center v-align-middle"><% $index + 1 %></td>--}}
{{--                                    <td class="v-align-middle">--}}
{{--                                        <% item.place %>--}}
{{--                                    </td>--}}
{{--                                    <td>--}}
{{--                                    </td>--}}
{{--                                </tr>--}}
{{--                                </tbody>--}}
{{--                            </table>--}}
{{--                            <span class="invalid-feedback d-block" role="alert">--}}
{{--                    <strong><% errors['places'][0] %></strong>--}}
{{--                </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                </div>--}}

{{--                <div class="row">--}}
{{--                    <div class="col-md-9">--}}
{{--                        <div class="form-group custom-group">--}}
{{--                            <label class="form-label">Giờ bắt đầu ca</label>--}}
{{--                            <div class="input-group mb-0">--}}
{{--                                <input class="form-control hourPicker" type="text" ng-model="form.start_at" disabled >--}}
{{--                                <span class="input-group-addon">--}}
{{--                                  <i class="fa fa-calendar"></i>--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                            <span class="invalid-feedback d-block" role="alert"--}}
{{--                                  ng-if="errors && errors['start_at']">--}}
{{--                                <strong><% errors['start_at'][0] %></strong>--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-3">--}}
{{--                        <div class="border-checkbox-section">--}}
{{--                            <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                <input class="border-checkbox" type="checkbox" id="has_time_check_in" ng-checked="form.has_time_check_in == 1" ng-model="form.has_time_check_in " disabled >--}}
{{--                                <label class="border-checkbox-label m-0" for="has_time_check_in">Chấm vào</label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--                <div class="row">--}}
{{--                    <div class="col-md-9">--}}
{{--                        <div class="form-group custom-group">--}}
{{--                            <label class="form-label">Giờ kết thúc ca</label>--}}
{{--                            <div class="input-group mb-0">--}}
{{--                                <input class="form-control hourPicker" type="text" ng-model="form.end_at" disabled>--}}
{{--                                <span class="input-group-addon">--}}
{{--                                  <i class="fa fa-calendar"></i>--}}
{{--                                </span>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}

{{--                    <div class="col-md-3">--}}
{{--                        <div class="border-checkbox-section">--}}
{{--                            <div class="border-checkbox-group border-checkbox-group-primary">--}}
{{--                                <input class="border-checkbox" type="checkbox" id="has_time_check_out" ng-checked="form.has_time_check_out == 1" ng-model="form.has_time_check_out " disabled>--}}
{{--                                <label class="border-checkbox-label m-0" for="has_time_check_out">Chấm vào</label>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                    <li class="nav-item" ng-if="form.business_type == 1 && form.jobassign_type == 1">
                        <a class="nav-link" ng-class="{'active': form.business_type == 1}" data-toggle="tab" href="#phieu_giao_viec"
                           role="tab" aria-expanded="false" >Phiếu giao việc
                        </a>
                    </li>

                    <li class="nav-item" ng-if="form.business_type == 1 && form.jobassign_type == 1">
                        <a class="nav-link" data-toggle="tab" href="#quyet_toan_cong"
                           role="tab" aria-expanded="false" >Quyến toán công hành chính thực nhận
                        </a>
                    </li>

                    <li class="nav-item" ng-if="form.business_type == 1 && form.jobassign_type == 2">
                        <a class="nav-link"  ng-class="{'active': form.business_type == 1}" data-toggle="tab" href="#phieu_de_xuat"
                           role="tab" aria-expanded="false" >Phiếu đề xuất công việc
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" ng-class="{'active': form.business_type == 2}" data-toggle="tab" href="#employees"
                           role="tab" aria-expanded="false" >Chi phí đi đường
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
                                <th>ĐM công</th>
                                <th>Hệ số</th>
                                <th>Công HC tối đa</th>
                                <th>Công HC thực tế</th>
                                <th>Công HC được tính</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="assignTask in form.assign_business_tasks track by $index">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% assignTask.wr_assign_task.code + ' - ' +  assignTask.wr_assign_task.customer_name %></td>
                                <td class="text-right"><% assignTask.wr_assign_task.sum_amount_rate_effort | number %></td>
                                <td class="text-right"><% assignTask.word_stand | number %></td>
                                <td class="text-right"><% assignTask.wr_assign_task.sum_amount_rate_effort * assignTask.word_stand | number %></td>
                                <td class="text-right">
                                    {{--                                         công hc thực tế --}}
                                    <% assignTask.coefficient_reality | number %>
                                </td>
                                <td class="text-right">
                                    {{--                                     công hc được tính --}}
                                    <% assignTask.coefficient_satisfy | number %>
                                </td>
                            </tr>
                            <tr>
                                <td></td>
                                <td class="text-center text-bold">Tổng cộng</td>
                                <td class="text-right text-bold"><% form.total_word_stand | number %></td>
                                <td></td>
                                <td class="text-right text-bold"><% form.total_word_stand_maximum | number %></td>
                                <td class="text-right text-bold"><% form.total_coefficient_reality | number %></td>
                                <td class="text-right text-bold"><% form.total_coefficient_satisfy | number %></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane p-0"  id="quyet_toan_cong" ng-if="form.business_type == 1 && form.jobassign_type == 1">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên nhân viên</th>
                                <th>Công HC thực tế</th>
                                <th>Tỉ lệ hưởng</th>
                                <th>Công HC được quyết toán</th>
                                <th>Công truy thu/truy lĩnh</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="(ek, emp) in form.employees track by $index">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% emp.employee_assign.info.fullname || emp.fullname %></td>
                                {{-- công hc thực tế --}}
                                <td class="text-right"><% emp.coefficient_reality | number %></td>
                                <td class="text-right"><% emp.benefit_rate | number %></td>
                                <td class="text-right"><% emp.work_settlement | number %></td>
                                <td class="text-right"><% emp.work_arrears | number %></td>
                            </tr>
                            <tr>
                                <td></td>
                                <td class="text-center text-bold">Tổng cộng</td>
                                <td class="text-right text-bold"><% form.total_coefficient_reality_employee ? form.total_coefficient_reality_employee.toFixed(2) : 0 %></td>
                                <td></td>
                                <td class="text-right text-bold"><% form.total_work_settlement_employee ? form.total_work_settlement_employee.toFixed(2) : 0 %></td>
                                <td class="text-right text-bold"><% form.total_work_arrears_employee ? form.total_work_arrears_employee.toFixed(2) : 0 %></td>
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
                        <table class="table table-responsive basic-table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th class="cost-cell" style="min-width: 350px">Tuyến đường</th>
                                <th class="cost-cell">Loại xe</th>
                                <th class="cost-cell">Phương tiện</th>
                                <th class="cost-cell">BSX</th>
                                <th class="cost-cell">Km</th>
                                <th class="cost-cell">ĐM xăng (Lít)</th>
                                <th class="cost-cell">Đơn giá xăng</th>
                                <th class="cost-cell">Tiền xăng</th>
                                <th class="cost-cell">Tiền xăng duyệt</th>
                                <th class="cost-cell">Giá vé định mức</th>
                                <th class="cost-cell">Giá vé thực tế</th>
                                <th class="cost-cell">Giá vé duyệt</th>
                                <th class="cost-cell">Tiền đi đường</th>
                                <th class="cost-cell">Có chiều về</th>
                                <th class="cost-cell">Ghi chú</th>
                                <th class="cost-cell"></th>
                                <th>

                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td></td>
                                <td class="text-left text-bold">Tổng cộng</td>
                                <td class="text-center text-bold" colspan="6"><% (form.sum_total_price_fuel + form.sum_reality_ticket_price) | numberOrHyphen %></td>

                                {{--                                <td class="text-bold text-right"><% form.sum_price_fuel | numberOrHyphen %></td>--}}
                                <td class="text-bold text-right"><% form.sum_total_price_fuel | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% form.sum_approved_total_price_fuel | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% form.sum_ticket_price | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% form.sum_reality_ticket_price | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% form.sum_approved_ticket_price | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% form.sum_cost_trip | numberOrHyphen %></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                            <tr ng-repeat-start="(ek, emp) in form.employees">
                                <td class="text-center text-bold"><% $index + 1 %></td>
                                <td colspan="4" class="text-bold"><% emp.employee_assign.info.fullname || emp.fullname %>
                                    <div class="checkbox-wrapper" ng-if="emp.isShow" disabled>
                                        <input class="border-checkbox" type="checkbox"
                                               ng-click="changeCheckbox(emp)"
                                               ng-checked="emp.is_leader" ng-model="emp.is_leader" disabled>

                                        <label class="checkbox-title">
                                            Trưởng nhóm
                                        </label>
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                {{--                                <td class="text-bold text-right"><% emp.sum_price_fuel | numberOrHyphen %></td>--}}
                                <td class="text-bold text-right"><% emp.sum_total_price_fuel | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% emp.sum_approved_total_price_fuel | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% emp.sum_ticket_price | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% emp.sum_reality_ticket_price | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% emp.sum_approved_ticket_price | numberOrHyphen %></td>
                                <td class="text-bold text-right"><% emp.sum_cost_trip | numberOrHyphen %></td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td class="text-center">
{{--                                    <i ng-click="form.removeEmployee($index)" class="fa fa-minus text-danger"></i>--}}
                                </td>
                                <td></td>
                            </tr>
                            <tr ng-repeat="(dk, detail) in emp.details">
                                <td class="text-right text-bold"><% $parent.$index + 1 %>.<% $index + 1 %></td>
                                <td>
                                    <select class="form-control select2" ng-if="! detail.is_road_enter" ng-model="detail.road_id" ng-change="changeRoad(detail)" disabled>
                                        <option value="">Tuyến đường</option>
                                        <option ng-repeat="road in form.roads" value="<% road.id %>" ng-selected="detail.road_id == road.id" >
                                            <% road.name %>
                                        </option>
                                    </select>

                                    <input class="form-control" ng-if="detail.is_road_enter" value="<% detail.road_name %>" ng-model="detail.road_name" disabled>

                                    <div>
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + ek + '.details.' + dk + '.road_id' ][0] %></strong>
                                    </span>

                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + ek + '.details.' + dk + '.road_name' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <select class="form-control select2" ng-model="detail.type_car" ng-change="changeTypeCar(detail)" disabled>
                                        <option value="">Loại xe</option>
                                        <option ng-repeat="type_car in types_car" value="<% type_car.id %>" ng-selected="detail.type_car == type_car.id">
                                            <% type_car.text %>
                                        </option>
                                    </select>

                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + ek + '.details.' + dk + '.type_car' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <select class="form-control select2" ng-model="detail.transport_type_id" ng-change="changeTransportType(detail)" disabled>
                                        <option value="">Phương tiện</option>
                                        <option ng-repeat="transportType in detail.transportTypes" value="<% transportType.id %>" ng-selected="detail.transport_type_id == transportType.id" >
                                            <% transportType.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['employees.' + ek + '.details.' + dk + '.transport_type_id' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <select class="form-control" ng-if="detail.type_car == 3" ng-model="detail.license_plate_id" ng-change="changeLicensePlates(detail)" disabled>
                                        <option value="">BSX</option>
                                        <option ng-repeat="l in form.licensePlates" value="<% l.id %>" ng-selected="detail.license_plate_id == l.id">
                                            <% l.name %>
                                        </option>
                                    </select>
                                    <input class="form-control" ng-if="detail.type_car == 1 || detail.type_car == 2" value="<% detail.license_plates %>" ng-model="detail.license_plates" disabled>
                                </td>
                                <td>
                                    <input type="number" class="form-control text-right" only-number ng-model="detail.km" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right" only-number ng-model="detail.norm_fuel" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right" ng-model="detail.price_fuel" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right" ng-model="detail.total_price_fuel" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right" ng-model="detail.approved_total_price_fuel" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right"  ng-model="detail.ticket_price" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right"  ng-model="detail.reality_ticket_price" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right"  ng-model="detail.approved_ticket_price" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control text-right"  ng-model="detail.cost_trip" disabled>
                                </td>
                                <td>
                                    <input class="border-checkbox" type="checkbox" ng-checked="detail.is_2_way == 1" ng-model="detail.is_2_way" ng-change="changeTwoWay(detail)" disabled>
                                </td>
                                <td>
                                    <input type="text" class="form-control"  ng-model="detail.note" disabled>
                                </td>
                                <td>
                                    <i ng-click="detail.removeRoad(ek, dk)" class="fa fa-minus text-danger" disabled></i>
                                </td>
                                <td></td>
                            </tr>

                            <tr>

                            </tr>

                            <tr ng-repeat-end></tr>
                            </tbody>
                        </table>

                        <div class="card-header">
                            <h4>Vé cầu đường</h4>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Số tiền</label>
                                    <input class="form-control text-right" type="text" ng-model="form.toll_cost" >
                                </div>
                            </div>

                            <div class="col-md-9">
                                <div class="form-group custom-group">
                                    <label class="form-label">File đính kèm: </label>

                                    <div class="d-flex">
                                        <div class="document-item" ng-repeat="d in form.toll_cost_documents">
                                            <a href="javascript:void(0)" class="remove">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                         <strong><% errors['attachments'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-header">
                            <h4>Tổng cộng chi phí đi đường: <% (form.sum_total_price_fuel + form.sum_reality_ticket_price + form._toll_cost) | numberOrHyphen %></h4>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="cong_tac_phi">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>Quy chế công tác phí</th>
                                <th>Số ngày công tác tối đa</th>
                                <th>Tiền công tác phí</th>
                                <th>Tiền công tác phí duyệt</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center">
                                    <input class="form-control text-right" ng-model="form.business_regulation_cost" type="text" disabled>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="form.business_max_day" type="number" disabled>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="form.business_cost" type="text" disabled>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="form.approved_business_cost" type="text" disabled>
                                </td>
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
                                <th>Tiền lưu trú duyệt</th>
                                <th>File đính kèm</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td class="text-center">
                                    <input class="form-control text-right" ng-model="form.number_night" type="number" disabled>
                                </td>
                                <td>
                                    <input class="border-checkbox" type="checkbox" ng-checked="form.has_invoice_stay == 1" ng-model="form.has_invoice_stay" disabled>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="form.cost_regulation_stay" type="text" disabled>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="form.cost_stay" type="text" disabled>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="form.approved_cost_stay" type="text" disabled>
                                </td>
                                <td>
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0"
                                             title="<% form.file_cost_stay_name ? form.file_cost_stay_name : 'Chọn file' %>">
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="cost_stay_document" ng-if="!form.file_cost_stay_name" title="Chọn file"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="cost_stay_document" ng-if="form.file_cost_stay_name" title="Chọn file"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="cost_stay_document"><% form.file_cost_stay_name ? form.file_cost_stay_name : 'Chọn file' %></label>
                                            <input class="d-none file_cost_stay_attachments" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="cost_stay_document">
                                        </div>
                                        <a href="<% form.cost_stay_attachments %>" target="_blank" ng-if="form.cost_stay_attachments && !form._file_cost_stay_name"><small>Xem file</small></a>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['inland_costs.' + $index + '.attachment']">
                                                <strong><% errors['inland_costs.' + $index + '.attachment'][0] %></strong>
                                    </span>

                                </td>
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
                                <th>Tiền dự kiến</th>
                                <th>Tiền thực tế</th>
                                <th>Chi phí thực tế duyệt</th>
                                <th>Diễn giải</th>
                                <th>File đính kèm</th>
                                <th>
                                    <i ng-click="form.addOtherCost()" class="fa fa-plus text-info"></i>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="otherCost in form.other_costs">
                                <td class="text-center"><% $index + 1 %></td>
                                <td>
                                    <input class="form-control text-right" ng-model="otherCost.cost_name" type="text" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['other_costs.' + $index +  '.cost_name' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="otherCost.value" type="text" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                         <strong><% errors['other_costs.' + $index +  '.value' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="otherCost.reality_value" type="text" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['other_costs.' + $index +  '.reality_value' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="otherCost.approved_value" type="text" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['other_costs.' + $index +  '.reality_value' ][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control text-right" ng-model="otherCost.note" type="text">
                                </td>
                                <td style="width: 150px">
                                    <div class="d-flex flex-column align-items-center">
                                        <div class="document-item m-0"
                                             title="<% otherCost.file_name ? otherCost.file_name : 'Chọn file' %>">
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="other_costs_document<% $index %>" ng-if="!otherCost.file_name" title="Chọn file"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="other_costs_document<% $index %>" ng-if="otherCost.file_name" title="Chọn file"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="other_costs_document<% $index %>"><% otherCost.file_name ? otherCost.file_name : 'Chọn file' %></label>
                                            <input class="d-none other_cost_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="other_costs_document<% $index %>">
                                        </div>
                                        <a href="<% otherCost.cost_others_attachments %>" target="_blank" ng-if="otherCost.cost_others_attachments && !otherCost._file_name"><small>Xem file</small></a>
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['other_costs.' + $index + '.attachment']">
                                                <strong><% errors['other_costs.' + $index + '.attachment'][0] %></strong>
                                            </span>
                                </td>
                                <td>
                                </td>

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
                        <th>Số tiền dự kiến</th>
                        <th>Số tiền thực tế</th>
                        <th>Số tiền duyệt</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center">1</td>
                        <td class="text-center">Đi đường</td>
                        <td>
                            <input class="form-control text-right" ng-model="form.total_cost_trip" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.reality_total_cost_trip" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.approved_total_cost_trip" type="text" disabled>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center">2</td>
                        <td class="text-center">Công tác phí</td>
                        <td>
                            <input class="form-control text-right" ng-model="form.total_cost_business" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.reality_total_cost_business" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.approved_total_cost_business" type="text" disabled>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center">3</td>
                        <td class="text-center">Lưu trú</td>
                        <td>
                            <input class="form-control text-right" ng-model="form.total_cost_stay" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.reality_total_cost_stay" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.approved_total_cost_stay" type="text" disabled>
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center">4</td>
                        <td class="text-center">Chi phí khác</td>
                        <td>
                            <input class="form-control text-right" ng-model="form.total_cost_other" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.reality_total_cost_other" type="text" disabled>
                        </td>
                        <td>
                            <input class="form-control text-right" ng-model="form.approved_total_cost_other" type="text" disabled>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Hạch toán</h4>
            </div>
            <div class="card-block collapse show" aria-expanded="true" id="footer">
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th class="v-align-middle">Tên tài khoản</th>
                        <th class="v-align-middle">Số tài khoản</th>
                        <th class="v-align-middle">Nợ</th>
                        <th class="v-align-middle">Có</th>
                        <th class="v-align-middle">Tên đối tượng</th>
                        <th class="v-align-middle">Hợp đồng</th>
                        <th class="v-align-middle">Mã phí</th>
                        <th class="v-align-middle">Nhân viên</th>
                        <th class="v-align-middle">Phòng ban</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="a in form.accounting track by $index">
                        <td class="text-left"><% a.account.name %></td>
                        <td class="text-left"><% a.account.identify_number %></td>
                        <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | number:0.0-0) : '' %></td>
                        <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | number:0.0-0)  : '' %></td>
                        <td class="text-left v-align-middle">
                            <span ng-if="a.created_by && a.type == 2"><% a.employee_created.info.code + ' - ' + a.employee_created.info.fullname%></span>
                        </td>
                        <td class="text-left v-align-middle">
                            <span ><% a.contractable.code %></span>
                        </td>
                        <td class="text-left v-align-middle" >
                            <span ng-if="a.cost_debt_id"><% a.cost_debt.code %></span>
                        </td>
                        <td class="text-left v-align-middle">
                            <span ng-if="a.contract_employee_create"><% a.contract_employee_create.info.code + ' - ' + a.contract_employee_create.info.fullname%></span>
                        </td>
                        <td class="text-left v-align-middle">
                            <span ng-if="a.department_id"><% a.department.code %> - <% a.department.name %></span>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<hr>


@include('partials.modals.searchCustomer')

