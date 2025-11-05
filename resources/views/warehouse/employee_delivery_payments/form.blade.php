<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nhân viên</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.employee_id">
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="t in form.employees" ng-selected="form.employee_id == t.id" value="<% t.id %>">
                                    <% t.department_code %> - <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.employee_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Từ ngày</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control date" ng-model="form.from_date" ng-change="getDetails()">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['from_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Đến ngày</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control date" ng-model="form.to_date" ng-change="getDetails()">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['to_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>File đính kèm (PDF): </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                    title="<% d.name ? d.name : 'Chọn file' %>"
                                    ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                            class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                        for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                        for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file"
                                        accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="text-right">
                    <button class="btn btn-primary" ng-click="getDetails()" ng-disabled="loading.search">
                        <i ng-if="!loading.search" class="fa fa-filter"></i>
                        <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                        Lọc
                    </button>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-condensed table-bordered table-head-border">
                    <thead class="sticky-thead">
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">
                                <div class="border-checkbox-section" title="Cần thanh toán">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                    </div>
                                </div>
                            </th>
                            <th rowspan="2">Ngày</th>
                            <th rowspan="2">Phiếu</th>
                            <th rowspan="2">Hợp đồng</th>
                            <th rowspan="2">Khách hàng</th>
                            <th rowspan="2">Phí kinh doanh</th>
                            <th rowspan="2">Phí công ty</th>
                            <th colspan="5">Chi tiết</th>
                        </tr>
                        <tr>
                            <th>Chuyến</th>
                            <th>Lái xe</th>
                            <th>Tuyến đường</th>
                            <th>Phí kinh doanh</th>
                            <th>Phí công ty</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-if="loading.search">
                            <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.search && (!form.details || !form.details.length)">
                            <td colspan="13">Chưa có dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat-start="d in form.details" ng-class="{'disabled': !d.need_payment}">
                            <td rowspan="<% d.rowspan %>" class="text-center"><% $index + 1 %></td>
                            <td rowspan="<% d.rowspan %>" class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.need_payment">
                                        <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td rowspan="<% d.rowspan %>"><% d.approved_time | toDate | date:'dd/MM/yyyy' %></td>
                            <td rowspan="<% d.rowspan %>"><% d.activity_code %></td>
                            <td rowspan="<% d.rowspan %>"><% d.contract_code %></td>
                            <td rowspan="<% d.rowspan %>"><% d.customer_name %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.payer_employee_amount | my_number %></td>
                            <td rowspan="<% d.rowspan %>" class="text-right"><% d.payer_company_amount | my_number %></td>
                            <td colspan="5" class="p-0"></td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat="td in d.trip_details">
                            <td><% td.trip.name %></td>
                            <td><% td.trip.road.name %></td>
                            <td><% td.driver_name %></td>
                            <td class="text-right"><% td.payer_employee_amount | my_number %></td>
                            <td class="text-right"><% td.payer_company_amount | my_number %></td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        <tr ng-if="!loading.search && form.details && form.details.length">
                            <th colspan="6" class="text-center"><b>Tổng cộng</b></th>
                            <th class="text-right"><b><% form.payer_employee_amount | my_number %></b></th>
                            <th class="text-right"><b><% form.payer_company_amount | my_number %></b></th>
                            <th colspan="3"></th>
                            <th class="text-right"><b><% form.payer_employee_amount | my_number %></b></th>
                            <th class="text-right"><b><% form.payer_company_amount | my_number %></b></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
