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
                            <label>Loại NCC</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_type" ng-change="form.details = []; form.tanphat_type = ''">
                                <option value="">Chọn Loại NCC</option>
                                <option value="1">Tân Phát</option>
                                <option value="2">NCC ngoài</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>NCC</label>
                            <span ng-if="form.supplier_type == 2" class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_id" ng-disabled="!form.supplier_type || form.supplier_type != 2" ng-change="form.company_id = '';getDetails()">
                                <option value="">Chọn NCC</option>
                                <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="form.supplier_id == s.id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Công ty</label>
                            <span ng-if="form.supplier_type == 1" class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.company_id" ng-disabled="!form.supplier_type || form.supplier_type != 1" ng-change="form.supplier_id = '';getDetails()">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="c in form.companies" value="<% c.id %>" ng-selected="form.company_id == c.id">
                                    <% c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['company_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Từ ngày</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control date" ng-model="form.from_date" ng-change="getDetails()">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['from_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Đến ngày</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control date" ng-model="form.to_date" ng-change="getDetails()">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['to_date'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.supplier_type == 1">
                        <div class="form-group">
                            <label class="form-label">Phân loại lái xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.driver_type" ng-change="form.driver_id = ''; form.company_driver_id = ''">
                                <option value="">Chọn phân loại</option>
                                <option ng-repeat="t in form.driver_types" ng-selected="form.driver_type == t.id" value="<% t.id %>">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.driver_type">
                                <strong><% errors.driver_type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6" ng-if="form.supplier_type == 1 && form.driver_type">
                        <div class="form-group">
                            <label>Lái xe</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="form.driver_id" ng-change="getDetails()" ng-if="form.driver_type == 1">
                                <option value="">Chọn lái xe</option>
                                <option ng-repeat="c in form.drivers" value="<% c.id %>" ng-selected="form.driver_id == c.id">
                                    <% c.name %>
                                </option>
                            </select>
                            <select class="form-control select2-dynamic" ng-model="form.company_driver_id" ng-change="getDetails()" ng-if="form.driver_type == 2">
                                <option value="">Chọn lái xe</option>
                                <option ng-repeat="c in form.company_drivers" value="<% c.id %>" ng-selected="form.company_driver_id == c.id">
                                    <% c.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['company_driver_id'][0] || errors['driver_id'][0] %></strong>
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
                <table class="table table-condensed table-bordered table-head-border" ng-if="form.supplier_type == 2">
                    <thead class="sticky-thead">
                        <tr>
                            <th>STT</th>
                            <th>
                                <div class="border-checkbox-section" title="Cần thanh toán">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                    </div>
                                </div>
                            </th>
                            <th>Chuyến xe</th>
                            <th>NCC vận chuyển</th>
                            <th>Xe</th>
                            <th>Lái xe</th>
                            <th>Ngày vận chuyển</th>
                            <th>Số Km</th>
                            <th>Cước</th>
                            <th>Thuế</th>
                            <th>Nội dung vận chuyển</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-if="loading.search">
                            <td colspan="11"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.search && (!form.details || !form.details.length)">
                            <td colspan="11">Chưa có dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat="d in form.details" ng-class="{'disabled': !d.need_payment}">
                            <td class="text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.need_payment">
                                        <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td><% d.name %></td>
                            <td><% d.vehicle_supplier %></td>
                            <td><% d.license_plate %></td>
                            <td><% d.driver_name %></td>
                            <td><% d.transition_date | toDate | date:'dd/MM/yyyy' %></td>
                            <td class="text-center"><% d.km | my_number %></td>
                            <td class="text-right"><% d.total_cost_transition | my_number %></td>
                            <td class="text-right"><% d.tax | my_number %></td>
                            <td><% d.transition_note %></td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length">
                            <th colspan="7" class="text-center"><b>Tổng cộng</b></th>
                            <th class="text-center"><b><% form.km | my_number %></b></th>
                            <th class="text-right"><b><% form.total_cost_transition | my_number %></b></th>
                            <th class="text-right"><b><% form.tax | my_number %></b></th>
                            <th></th>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-condensed table-bordered table-head-border" ng-if="form.supplier_type == 1">
                    <thead class="sticky-thead">
                        <tr>
                            <th>STT</th>
                            <th>
                                <div class="border-checkbox-section" title="Cần thanh toán">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all">
                                        <label class="border-checkbox-label m-0" for="checkAll"></label>
                                    </div>
                                </div>
                            </th>
                            <th>Ngày vận chuyển</th>
                            <th>Chuyến xe</th>
                            <th>Tuyến đường</th>
                            <th>Xe</th>
                            <th>Số Km</th>
                            <th>Cước</th>
                            <th>Chi phí lái xe</th>
                            <th>Hao mòn</th>
                            <th>Nội dung vận chuyển</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-if="loading.search">
                            <td colspan="12"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.search && (!form.details || !form.details.length)">
                            <td colspan="12">Chưa có dữ liệu</td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length" ng-repeat="d in form.details" ng-class="{'disabled': !d.need_payment}">
                            <td class="text-center"><% $index + 1 %></td>
                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="detail<% $index %>" ng-model="d.need_payment">
                                        <label class="border-checkbox-label m-0" for="detail<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                            <td><% d.transition_date | toDate | date:'dd/MM/yyyy' %></td>
                            <td><% d.name %>
                            <td><% d.road_id ? d.road.name : (d.start_point +' - '+  d.end_point) %></td>
                            <td><% d.license_plate %></td>
                            <td class="text-center"><% d.km | my_number %></td>
                            <td class="text-right"><% d.total_cost_transition | my_number %></td>
                            <td class="text-right"><% d.driver_cost | my_number %></td>
                            <td class="text-right"><% d.depreciation | my_number %></td>
                            <td><% d.transition_note %></td>
                            <td>
                                <input class="form-control" ng-model="d.note">
                            </td>
                        </tr>
                        <tr ng-if="!loading.search && form.details && form.details.length">
                            <th colspan="6" class="text-center"><b>Tổng cộng</b></th>
                            <th class="text-center"><b><% form.km | my_number %></b></th>
                            <th class="text-right"><b><% form.total_cost_transition | my_number %></b></th>
                            <th class="text-right"><b><% form.driver_cost | my_number %></b></th>
                            <th class="text-right"><b><% form.depreciation | my_number %></b></th>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
