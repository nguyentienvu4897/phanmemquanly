<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Tên nhân viên</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Nguyễn Văn A"</span>
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.fullname}" type="text" ng-model="employee.fullname">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.fullname">
                                <strong><% errors.fullname[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "nv1@tanphat.com"</span>
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.email}" type="text" ng-model="employee.email">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.email">
                                <strong><% errors.email[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ảnh đại diện</label>
                            <span class="text-danger">(*)</span>

                            <input class="form-control" ng-class="{'is-invalid': errors && errors.image}"
                                type="file" id="upload-avatar" accept="image/*">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.image">
                                <strong><% errors.image[0] %></strong>
                            </span>
                            <img ng-if="employee.image" ng-src="<% employee.image %>" width="150" height="150">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trường học</label>
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.school}" type="text" ng-model="employee.school">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.school">
                                <strong><% errors.school[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Loại hình đào tạo</label>
                            <input class="form-control" ng-class="{'is-invalid': errors && errors.type_of_education}" type="text" ng-model="employee.type_of_education">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type_of_education">
                                <strong><% errors.type_of_education[0] %></strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Năm tốt ngiệp</label>
                            <input type="number" step="1" class="form-control"  ng-class="{'is-invalid': errors && errors.graduation_year}" ng-model="employee.graduation_year">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.graduation_year">
                                <strong><% errors.graduation_year[0] %></strong>
                            </span>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <span class="text-danger">(*)</span>
                            <select ng-model="employee.company_id" class="select2 form-control"
                                    ng-change="changeCompany()" ng-disabled="!is_big_boss">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="company in companies" ng-value="company.id"
                                        ng-selected="employee.company_id == company.id">
                                    <% company.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.company_id">
                                <strong><% errors.company_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phòng ban</label>
                            <span class="text-danger">(*)</span>
                            <select ng-model="employee.department_id" class="select2 form-control" ng-change="changeDepartment()">
                                <option value="">Chọn phòng ban</option>
                                <option ng-repeat="department in availabeDepartments()" ng-value="department.id" ng-selected="employee.department_id == department.id"><% department.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_id">
                                <strong><% errors.department_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bộ phận</label>
                            <select ng-model="employee.part_id" class="select2 form-control" ng-change="changePart()">
                                <option value="">Chọn bộ phận</option>
                                <option ng-repeat="part in availabeParts()" ng-value="part.id" ng-selected="employee.part_id == part.id"><% part.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.part_id">
                                <strong><% errors.part_id[0] %></strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tổ</label>
                            <select ng-model="employee.team_id" class="select2 form-control">
                                <option value="">Chọn tổ</option>
                                <option ng-repeat="team in availabeTeams()" ng-value="team.id" ng-selected="employee.team_id == team.id"><% team.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.team_id">
                                <strong><% errors.team_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trình độ học vấn</label>
                            <span class="text-danger">(*)</span>
                            <select ng-model="employee.academic_level" class="select2 form-control" data-model="academic_level">
                                <option value="">Chọn trình độ</option>
                                <option value="thcs">THCS</option>
                                <option value="thpt">THPT</option>
                                <option value="trung_cap">Trung cấp</option>
                                <option value="cao_dang">Cao đẳng</option>
                                <option value="dai_hoc">Đại học</option>
                                <option value="cao_hoc">Cao học</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.academic_level">
                                <strong><% errors.academic_level[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label mb-1">Chuyên ngành</label>
                            <div class="input-group mb-0 ">
                                <select ng-model="employee.major_id" id="select2_major_id" class="select2 form-control col-10" data-model="major_id">
                                    <option value="">Chọn chuyên ngành</option>
                                    <option ng-repeat="major in majors" ng-value="major.id" ng-selected="employee.major_id == major.id"><% major.name %></option>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-outline-info btn_quick_major" type="button">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.major_id">
                                <strong><% errors.major_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <select ng-model="employee.employee_role_id" class="select2 form-control" ng-change="changeEmployeePosition()">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="employee_position in employee_positions" ng-value="employee_position.id" ng-selected="employee.employee_role_id == employee_position.id"><% employee_position.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.employee_role_id">
                                <strong><% errors.employee_role_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vị trí công việc</label>
                            <select ng-model="employee.employee_work_position_id" class="select2 form-control">
                                <option value="">Chọn vị trí công việc</option>
                                <option ng-repeat="work_position in work_positions" ng-value="work_position.id" ng-selected="employee.employee_work_position_id == work_position.id"><% work_position.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.employee_work_position_id">
                                <strong><% errors.employee_work_position_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vị trí kiêm nhiệm</label>
                            <select ng-model="employee.employee_concurrently_position_id" class="select2 form-control">
                                <option value="">Chọn vị trí kiêm nhiệm</option>
                                <option ng-repeat="work_position in work_positions" ng-value="work_position.id" ng-selected="employee.employee_concurrently_position_id == work_position.id"><% work_position.name %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.employee_concurrently_position_id">
                                <strong><% errors.employee_concurrently_position_id[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết   <span class="text-danger"></span></h4>
                <div class="tools">
                    <a href="javascript:;" class="collapse"></a>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tabHoso" role="tab">Thông tin nhân viên</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabThanhvienGiaDinh" role="tab">Thành viên gia đình</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabTaiKhoan" role="tab">Thông tin tài khoản ngân hàng</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabThuNhap" role="tab">Thông tin thu nhập</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabHosoDinhKem" role="tab">Hồ sơ đính kèm</a>
                        <div class="slide"></div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tabKhac" role="tab">Thông tin khác</a>
                        <div class="slide"></div>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane px-0 py-3 active" id="tabHoso">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Hộ khẩu thường trú</label>
                                    <span class="help">VD: "144 Xuân Thủy, Cầu Giấy, Hà Nội"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.permanent_residence}" type="text" ng-model="employee.permanent_residence" disabled>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.permanent_residence">
                                        <strong><% errors.permanent_residence[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nơi ở hiện tại</label>
                                    <span class="help">VD: "144 Xuân Thủy, Cầu Giấy, Hà Nội"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.address}" type="text" ng-model="employee.address" disabled>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.address">
                                        <strong><% errors.address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>


                        <div class="row">
{{--                            hộ khẩu thường trú--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                            ng-change="getDistrictsResidence(employee.province_id_residence, employee, '#district_id')"
                                            name="province_id_residence"
                                            ng-class="{'is-invalid': errors && errors.province_id_residence}" id="province_id"
                                            ng-model="employee.province_id_residence">
                                        <option value="">Chọn tỉnh/thành phố</option>
                                        <option ng-repeat="province in VNProvinces"
                                                ng-value="province.id"
                                                ng-selected="employee.province_id_residence == province.id">
                                            <% province.name %>
                                        </option>
                                        <option ng-if="data_loading.province_residence" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.province_id_residence">
                                        <strong><% errors.province_id_residence[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Quận/Huyện/Thị xã <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                            ng-change="getWardsResidence(employee.district_id_residence, employee, '#ward_id')"
                                            name="district_id_residence"
                                            ng-class="{'is-invalid': errors && errors.district_id_residence}" id="district_id"
                                            ng-model="employee.district_id_residence">
                                        <option value="">Chọn quận/huyện</option>
                                        <option ng-repeat="district in districts_residence[employee.province_id_residence]"
                                                ng-value="district.id"
                                                ng-selected="employee.district_id_residence == district.id">
                                            <% district.name %>
                                        </option>
                                        <option ng-if="data_loading.district_residence" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.district_id_residence">
                                        <strong><% errors.district_id_residence[0] %></strong>
                                    </span>
                                </div>
                            </div>

{{--                            địa chỉ thường trú--}}
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                            ng-change="getDistrictsAddress(employee.province_id_address, employee, '#district_id_address')"
                                            name="province_id_address"
                                            ng-class="{'is-invalid': errors && errors.province_id_address}" id="province_id_address"
                                            ng-model="employee.province_id_address">
                                        <option value="">Chọn tỉnh/thành phố</option>
                                        <option ng-repeat="province in VNProvinces"
                                                ng-value="province.id"
                                                ng-selected="employee.province_id_address == province.id">
                                            <% province.name %>
                                        </option>
                                        <option ng-if="data_loading.province_address" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.province_id_address">
                                        <strong><% errors.province_id_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Quận/Huyện/Thị xã <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                            ng-change="getWardsAddress(employee.district_id_address, employee, '#ward_id_address')"
                                            name="district_id_address"
                                            ng-class="{'is-invalid': errors && errors.district_id}" id="district_id_address"
                                            ng-model="employee.district_id_address">
                                        <option value="">Chọn quận/huyện</option>
                                        <option ng-repeat="district in districts_address[employee.province_id_address]"
                                                ng-value="district.id"
                                                ng-selected="employee.district_id_address == district.id">
                                            <% district.name %>
                                        </option>
                                        <option ng-if="data_loading.district_address" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.district_id_address">
                                        <strong><% errors.district_id_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Phường/Xã/Thị trấn <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control" name="ward_id"
                                            ng-class="{'is-invalid': errors && errors.ward_id_residence}"
                                            ng-model="employee.ward_id_residence" id="ward_id">
                                        <option value="">Chọn phường/xã/thị trấn</option>
                                        <option ng-repeat="ward in wards_residence[employee.district_id_residence]" ng-value="ward.id"
                                                ng-selected="employee.ward_id_residence == ward.id">
                                            <% ward.name %>
                                        </option>
                                        <option ng-if="data_loading.ward_residence" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.ward_id_residence">
                                        <strong><% errors.ward_id_residence[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số nhà, đường/xóm</label>
                                    <span class="text-danger">(*)</span>
                                    <span class="help"></span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.hamlet_residence}" type="text" ng-model="employee.hamlet_residence">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.hamlet_residence">
                                        <strong><% errors.hamlet_residence[0] %></strong>
                                    </span>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Phường/Xã/Thị trấn <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control" name="ward_id_address"
                                            ng-class="{'is-invalid': errors && errors.ward_id_address}"
                                            ng-model="employee.ward_id_address" id="ward_id_address">
                                        <option value="">Chọn phường/xã/thị trấn</option>
                                        <option ng-repeat="ward in wards_address[employee.district_id_address]" ng-value="ward.id"
                                                ng-selected="employee.ward_id_address == ward.id">
                                            <% ward.name %>
                                        </option>
                                        <option ng-if="data_loading.ward_address" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.ward_id_address">
                                        <strong><% errors.ward_id_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số nhà, đường/xóm</label>
                                    <span class="text-danger">(*)</span>
                                    <span class="help"></span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.hamlet_address}" type="text" ng-model="employee.hamlet_address">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.hamlet_address">
                                        <strong><% errors.hamlet_address[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <span class="text-danger">(*)</span>
                                    <span class="help">VD: "0986785654"</span>
                                    <input class="form-control telephone-input" ng-class="{'is-invalid': errors && errors.telephone}" type="text" ng-model="employee.telephone">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                        <strong><% errors.telephone[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày sinh</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="birthday">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.birthday">
                                        <strong><% errors.birthday[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">MST</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.tax_code}" type="text" ng-model="employee.tax_code">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.tax_code">
                                        <strong><% errors.tax_code[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày cấp MST</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="date_issuance_tax">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.date_issuance_tax">
                                        <strong><% errors.date_issuance_tax[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">CMND</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.id_card}" type="text" ng-model="employee.id_card">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.id_card">
                                        <strong><% errors.id_card[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Ngày cấp</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="grant_date">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.grant_date">
                                        <strong><% errors.grant_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Nơi cấp</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.grant_location}" type="text" ng-model="employee.grant_location">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.grant_location">
                                        <strong><% errors.grant_location[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Giới tính</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.gender" value="1">
                                                <i class="helper"></i>Nam
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.gender" value="0">
                                                <i class="helper"></i>Nữ
                                            </label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.gender">
                                        <strong><% errors.gender[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tình trạng hôn nhân</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.marital_status" value="doc_than">
                                                <i class="helper"></i>Độc thân
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.marital_status" value="ket_hon">
                                                <i class="helper"></i>Kết hôn
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.marital_status" value="khac">
                                                <i class="helper"></i>Khác
                                            </label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.marital_status">
                                        <strong><% errors.marital_status[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Thanh toán điện thoại theo công ty</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.phone_payment_by_company" value="1">
                                                <i class="helper"></i>Có
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.phone_payment_by_company" value="0">
                                                <i class="helper"></i>Không
                                            </label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.phone_payment_by_company">
                                        <strong><% errors.phone_payment_by_company[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày vào công ty</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="enter_date">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.enter_date">
                                        <strong><% errors.enter_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Trạng thái</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2" ng-model="employee.status">
                                        <option value="">Chọn trạng thái</option>
                                        <option value="1">Đang làm</option>
                                        <option value="0">Đã nghỉ</option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                        <strong><% errors.status[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày bắt đầu nghỉ</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="leave_date" ng-disabled="employee.status == 1 || mode=='create'">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.leave_date">
                                        <strong><% errors.leave_date[0] %></strong>
                                    </span>
                                </div>

                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày quay lại làm</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="return_date" ng-disabled="(employee.status == 0) || mode=='create'">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.return_date" >
                                        <strong><% errors.return_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Dân tộc</label>
                                    <span class="text-danger">(*)</span>
                                    <span class="help">VD: "Kinh"</span>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.national}" type="text" ng-model="employee.national">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.national">
                                        <strong><% errors.national[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tôn giáo</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.religion}" type="text" ng-model="employee.religion">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.religion">
                                        <strong><% errors.religion[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Mã bảo hiểm xã hội</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.social_insurance_code}" type="text" ng-model="employee.social_insurance_code">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.social_insurance_code">
                                        <strong><% errors.social_insurance_code[0] %></strong>
                                    </span>
                                </div>
                            </div>

                        </div>
                        <div class="form-group">
                            <label class="form-label">Quá trình công tác</label>
                            <textarea rows="5" class="form-control" type="text" ng-model="employee.working_process"></textarea>

                        </div>

                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea rows="5" class="form-control" type="text" ng-model="employee.description"></textarea>
                        </div>
                    </div>
                    <div class="tab-pane px-0 py-3" id="tabThanhvienGiaDinh">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Thành viên gia đình</label>
                                <table class="table table-bordered no-more-tables table-head-border" id="incomes-list">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">Tên</th>
                                        <th class="text-center v-align-middle">Ngày sinh</th>
                                        <th class="text-center v-align-middle">CMT</th>
                                        <th class="text-center v-align-middle">Nghề nghiệp</th>
                                        <th class="text-center v-align-middle">SĐT</th>
                                        <th class="text-center v-align-middle">Địa chỉ thường trú</th>
                                        <th class="text-center v-align-middle">Quan hệ</th>
                                        <th class="text-center v-align-middle">
                                            <button class="btn btn-link text-success" style="padding: 0!important" type="button" ng-click="addMember()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="member in employee.family_members track by $index">
                                        <td>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.name']}"
                                                   type="text" ng-model="member.name">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.name']">
                                                <strong><% errors['family_members.' + $index + '.name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control date" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.birthday']}"
                                                   type="text" data-model="family_members.<% $index %>.birthday">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.birthday']">
                                                <strong><% errors['family_members.' + $index + '.birthday'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.identification_number']}"
                                                   type="text" ng-model="member.identification_number">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.identification_number']">
                                                <strong><% errors['family_members.' + $index + '.identification_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.job']}"
                                                   type="text" ng-model="member.job">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.job']">
                                                <strong><% errors['family_members.' + $index + '.job'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.phone_number']}"
                                                   type="text" ng-model="member.phone_number">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.phone_number']">
                                                <strong><% errors['family_members.' + $index + '.phone_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.address']}"
                                                   type="text" ng-model="member.address">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.address']">
                                                <strong><% errors['family_members.' + $index + '.address'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors['family_members.' + $index + '.relation']}"
                                                   type="text" ng-model="member.relation">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['family_members.' + $index + '.relation']">
                                                <strong><% errors['family_members.' + $index + '.relation'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-link text-danger" type="button" ng-click="removeMember($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!employee.family_members || !employee.family_members.length">
                                        <td class="p-2" colspan="3">Chưa có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane px-0 py-3" id="tabTaiKhoan">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số tài khoản</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.account_number}" type="text" ng-model="employee.account_number">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.account_number">
                                        <strong><% errors.account_number[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tên ngân hàng</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.bank_name}" type="text" ng-model="employee.bank_name">

                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.bank_name">
                                        <strong><% errors.bank_name[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố</label>
                                    <select class="form-control select2" data-model="bank_province">
                                        <option value="">Chọn tỉnh/Thành phố</option>
                                        @foreach($provinces as $province)
                                        <option value="{{$province->id}}">{{$province->name}}</option>
                                        @endforeach
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.bank_province">
                                        <strong><% errors.bank_province[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Chi nhánh</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.bank_branch}" type="text" ng-model="employee.bank_branch">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.bank_branch">
                                        <strong><% errors.bank_branch[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane px-0 py-3" id="tabThuNhap">
                        <table class="table table-bordered no-more-tables table-head-border" id="incomes-list">
                            <thead>
                                <tr>
                                    <th class="text-center v-align-middle" colspan="2">Thời gian</th>
                                    <th class="text-center v-align-middle" rowspan="2">Loại hợp đồng</th>
                                    <th class="text-center v-align-middle" rowspan="2">Hệ số lương</th>
                                    <th class="text-center v-align-middle" rowspan="2">Mức tối thiểu vùng</th>
                                    <th class="text-center v-align-middle" rowspan="2">Lương cơ bản</th>
                                    <th class="text-center v-align-middle" rowspan="2">Tạm ứng tiền thưởng</th>
                                    <th class="text-center v-align-middle" colspan="6">Phụ cấp</th>
                                    <th class="text-center v-align-middle" rowspan="2">Chi phí phòng</th>
                                    <th class="text-center v-align-middle" rowspan="2">Chi phí công ty</th>
                                    <th class="text-center v-align-middle" rowspan="2">Tổng thu nhập định mức</th>
                                    <th class="text-center v-align-middle" rowspan="2">
                                        <button class="btn btn-link text-success" type="button" ng-click="addIncome()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                <tr>
                                    <th class="text-center v-align-middle">Từ ngày</th>
                                    <th class="text-center v-align-middle">Đến ngày</th>
                                    <th class="text-center v-align-middle">PC xăng xe</th>
                                    <th class="text-center v-align-middle">PC điện thoại</th>
                                    <th class="text-center v-align-middle">PC độc hại</th>
                                    <th class="text-center v-align-middle">PC nhà ở</th>
                                    <th class="text-center v-align-middle">PC ngoại ngữ</th>
                                    <th class="text-center v-align-middle">PC khác</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="income in employee.incomes track by $index">
                                <td>
                                    <input class="form-control date" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.start_date']}"
                                        type="text" data-model="incomes.<% $index %>.start_date">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.start_date']">
                                        <strong><% errors['incomes.' + $index + '.start_date'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control date" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.end_date']}"
                                        type="text" data-model="incomes.<% $index %>.end_date">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.end_date']">
                                        <strong><% errors['incomes.' + $index + '.end_date'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <select class="form-control" ng-model="income.contract_type"
                                        ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.contract_type']}">
                                        <option value="">Chọn loại hợp đồng</option>
                                        <option value="0">Thực tập</option>
                                        <option value="1">Thử việc</option>
                                        <option value="2">Chính thức</option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.contract_type']">
                                        <strong><% errors['incomes.' + $index + '.contract_type'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.salary_coefficient']}"
                                        type="number" ng-model="income.salary_coefficient" ng-change="calculateSalary(income)" lang="en" step="0.01" placeholder="1.2">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.salary_coefficient']">
                                        <strong><% errors['incomes.' + $index + '.salary_coefficient'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.regional_minimum']}"
                                        type="text" ng-model="income.regional_minimum" ng-change="calculateSalary(income)">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.regional_minimum']">
                                        <strong><% errors['incomes.' + $index + '.regional_minimum'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input ng-if="income.salary_coefficient && income.regional_minimum" ng-model="income.base_salary"
                                        class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.base_salary']}" type="text" disabled>
                                    <input ng-if="!income.salary_coefficient || !income.regional_minimum"
                                        class="form-control number" ng-class="{'is-invalid': errors && errors.base_salary}" type="text" ng-model="income.base_salary">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.base_salary']" >
                                        <strong><% errors['incomes.' + $index + '.base_salary'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid':errors && errors['incomes.' + $index + '.advance_bonus']}" type="text" ng-model="income.advance_bonus">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.advance_bonus']">
                                        <strong><% errors['incomes.' + $index + '.advance_bonus'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.fuel_allowance']}" type="text" ng-model="income.fuel_allowance">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.fuel_allowance']">
                                        <strong><% errors['incomes.' + $index + '.fuel_allowance'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.phone_allowance']}" type="text" ng-model="income.phone_allowance">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.phone_allowance']">
                                        <strong><% errors['incomes.' + $index + '.phone_allowance'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.toxic_allowance']}" type="text" ng-model="income.toxic_allowance">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.toxic_allowance']">
                                        <strong><% errors['incomes.' + $index + '.toxic_allowance'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.house_allowance']}" type="text" ng-model="income.house_allowance">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.house_allowance']">
                                        <strong><% errors['incomes.' + $index + '.house_allowance'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.foreign_language_allowance']}" type="text" ng-model="income.foreign_language_allowance">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.foreign_language_allowance']">
                                        <strong><% errors['incomes.' + $index + '.foreign_language_allowance'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" ng-class="{'is-invalid': errors && errors['incomes.' + $index + '.other_allowance']}" type="text" ng-model="income.other_allowance">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['incomes.' + $index + '.other_allowance']">
                                        <strong><% errors['incomes.' + $index + '.other_allowance'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control number" type="text" ng-model="income.advance_bonus" disabled>
                                </td>
                                <td>
                                    <input class="form-control number" type="text" ng-value="calculateCompanyCost(income)" disabled>
                                </td>
                                <td>
                                    <input class="form-control number" type="text" ng-value="calculateTotalCost(income)" disabled>
                                </td>
                                <td>
                                    <button class="btn btn-link text-danger" type="button" ng-click="removeIncome($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!employee.incomes || !employee.incomes.length">
                                <td class="p-3" colspan="17">Chưa có dữ liệu</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane px-0 py-3" id="tabHosoDinhKem">
                        <div class="form-group">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Đơn xin việc</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="job_application_file">
                                        <div class="document-item" ng-if="employee.job_application_file">
                                            <a href="<% employee.job_application_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.job_application_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['job_application_file'][0] %></strong>
                                            </span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Sơ yếu lý lịch</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="curriculum_vitae_file">
                                        <div class="document-item" ng-if="employee.curriculum_vitae_file">
                                            <a href="<% employee.curriculum_vitae_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.curriculum_vitae_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['curriculum_vitae_file'][0] %></strong>
                                            </span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Bản sao giấy khai sinh</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="birth_certificate_file">
                                        <div class="document-item" ng-if="employee.birth_certificate_file">
                                            <a href="<% employee.birth_certificate_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.birth_certificate_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['birth_certificate_file'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Giấy khám sức khỏe</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="health_certification_file">
                                        <div class="document-item" ng-if="employee.health_certification_file">
                                            <a href="<% employee.health_certification_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.health_certification_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['health_certification_file'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Bản sao văn bằng chứng chỉ</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="diplomas_file">
                                        <div class="document-item" ng-if="employee.diplomas_file">
                                            <a href="<% employee.diplomas_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.diplomas_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['diplomas_file'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Bản sao cmnd/hộ chiếu</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="identity_card_file">
                                        <div class="document-item" ng-if="employee.identity_card_file">
                                            <a href="<% employee.identity_card_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.identity_card_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['identity_card_file'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Bản sao sổ hộ khẩu</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="registration_book_file">
                                        <div class="document-item" ng-if="employee.registration_book_file">
                                            <a href="<% employee.registration_book_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.registration_book_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['registration_book_file'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label class="form-label">Giấy xác nhận không có tiền án tiền sự</label>
                                        <input class="form-control" type="file" accept=".jpg,.png,.jpeg,.pdf,.zip,.rar" id="certificate_of_no_criminal_record_file">
                                        <div class="document-item" ng-if="employee.certificate_of_no_criminal_record_file">
                                            <a href="<% employee.certificate_of_no_criminal_record_file %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% employee.certificate_of_no_criminal_record_file %>" target="_blank" class="mt-1">File</a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['certificate_of_no_criminal_record_file'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="tab-pane px-0 py-3" id="tabKhac">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Mã chấm công</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.deposit}" type="text" ng-model="employee.ssn">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.ssn">
                                        <strong><% errors.ssn[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày bắt đầu tính thâm niên</label>

                                    <select class="select2-in-modal form-control" ng-model="employee.seniority_start_date_type" ng-change="reloadVacationStartDate(employee)">
                                        <option value="1" ng-selected="employee.seniority_start_date_type == 1">Nhập ngày tháng</option>
                                        <option value="2" ng-selected="employee.seniority_start_date_type == 2">Ngày bắt đầu vào công ty</option>
                                        <option value="3" ng-selected="employee.seniority_start_date_type == 3">Ngày bắt đầu ký hợp đồng chính thức</option>
                                        <option value="4" ng-selected="employee.seniority_start_date_type == 4">Ngày bắt đầu ký hợp đồng thử việc</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="employee.seniority_start_date_type == 1">
                                <div class="form-group">
                                    <label class="form-label">Nhập ngày bắt đầu tính thâm niên
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="seniority_start_date">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.seniority_start_date">
                                        <strong><% errors.seniority_start_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày bắt đầu đóng bảo hiểm</label>
                                    <select class="select2-in-modal form-control" ng-model="employee.insurance_start_date_type" ng-change="reloadInsuranceStartDateType(employee)">
                                        <option value="1" ng-selected="employee.insurance_start_date_type == 1">Nhập ngày tháng</option>
                                        <option value="2" ng-selected="employee.insurance_start_date_type == 2">Ngày bắt đầu ký hợp đồng chính thức</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="employee.insurance_start_date_type == 1">
                                <div class="form-group">
                                    <label class="form-label">Nhập ngày bắt đầu đóng bảo hiểm
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="insurance_start_date">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.insurance_start_date">
                                        <strong><% errors.insurance_start_date[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày bắt đầu tính nghỉ phép</label>

                                    <select class="select2-in-modal form-control" ng-model="employee.vacation_start_date_type" ng-change="reloadVacationStartDate(employee)">
                                        <option value="1" ng-selected="employee.vacation_start_date_type == 1">Nhập ngày tháng</option>
                                        <option value="2" ng-selected="employee.vacation_start_date_type == 2">Ngày bắt đầu vào công ty</option>
                                        <option value="3" ng-selected="employee.vacation_start_date_type == 3">Ngày bắt đầu ký hợp đồng chính thức</option>
                                        <option value="4" ng-selected="employee.vacation_start_date_type == 4">Ngày bắt đầu ký hợp đồng thử việc</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="employee.vacation_start_date_type == 1">
                                <div class="form-group">
                                    <label class="form-label">Nhập ngày bắt đầu tính nghỉ phép
                                        <span class="text-danger">(*)</span>
                                    </label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" data-model="vacation_start_date">
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.vacation_start_date">
                                        <strong><% errors.vacation_start_date[0] %></strong>
                                    </span>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tiền ký quỹ</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.deposit}" type="text" ng-model="employee.deposit">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.deposit">
                                        <strong><% errors.deposit[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Thời gian trích quỹ</label>
                                    <input class="form-control" type="text" ng-class="{'is-invalid': errors && errors.deposit_time}" ng-model="employee.deposit_time">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.deposit_time">
                                        <strong><% errors.deposit[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tiền ký quỹ hàng tháng</label>
                                    <input class="form-control" ng-class="{'is-invalid': errors && errors.deposit_per_month}" type="text" ng-model="employee.deposit_per_month">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.deposit_per_month">
                                        <strong><% errors.deposit_per_month[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Giữ bằng</label>
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.keep_degree" value="1">
                                                <i class="helper"></i>Có
                                            </label>
                                        </div>
                                        <div class="radio radio-inline radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="employee.keep_degree" value="0">
                                                <i class="helper"></i>Không
                                            </label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.keep_degree">
                                        <strong><% errors.keep_degree[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="is_trial" ng-model="employee.is_trial">
                                        <label class="border-checkbox-label m-0" for="is_trial">Nhân viên thử việc</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="employee.is_trial">
                                <div class="form-group">
                                    <label class="form-label">Ngày bắt đầu thử việc</label>
                                    <span class="text-danger">(*)</span>
{{--                                    <input class="form-control date" type="text" data-model="trial_start_date">--}}
                                    <input class="form-control" date-form type="text" ng-model="employee.trial_start_date">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.trial_start_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="employee.is_trial">
                                <div class="form-group">
                                    <label class="form-label">Ngày kết thúc thử việc</label>
                                    <span class="text-danger">(*)</span>
{{--                                    <input class="form-control date"--}}
{{--                                           type="text"--}}
{{--                                           data-model="trial_end_date">--}}
                                    <input class="form-control" date-form type="text" ng-model="employee.trial_end_date">

                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.trial_end_date[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Ngày ký hợp đồng chính thức</label>
{{--                                    <input class="form-control date" type="text" data-model="sign_official_contract_date">--}}
                                    <input class="form-control" date-form type="text" ng-model="employee.sign_official_contract_date"/>

                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.sign_official_contract_date[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Số tháng phạt kỷ luật</label>
                                    <input class="form-control" type="number" min="0" ng-model="employee.month_punish_discipline">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.month_punish_discipline[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="is_contract" ng-model="employee.is_contract">
                                        <label class="border-checkbox-label m-0" for="is_contract">Nhân viên công khoán</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="margin-top: 15px">
                            <div class="col-md-3">
                                <div class="form-group">
{{--                                    <label class="form-label">Thời gian làm tại công ty: <% month_worked_company(employee.trial_start_date, employee.sign_official_contract_date,  employee.is_trial) %> tháng</label>--}}
                                    <label class="form-label">Thời gian làm tại công ty: <% month_worked_company %> tháng</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Thời gian làm việc chính thức: <% month_worked_real(employee.sign_official_contract_date) %> tháng</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Thâm niên tính lương: <% seniority_caculate_salary(employee.sign_official_contract_date, employee.month_punish_discipline) %> tháng</label>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Các quyết định trong quá trình làm việc</label>
                                    <table class="table table-bordered no-more-tables table-head-border" id="work-progress-list">
                                        <thead>
                                        <tr>
                                            <th class="text-center v-align-middle" colspan="2">TV, HV</th>
                                            <th class="text-center v-align-middle" colspan="2">Tiếp nhận</th>
                                            <th class="text-center v-align-middle" colspan="2">Điều chuyển</th>
                                            <th class="text-center v-align-middle" colspan="2">Bổ nhiệm</th>
                                            <th class="text-center v-align-middle" colspan="2">Miễn nhiệm</th>
                                            <th class="text-center v-align-middle" rowspan="2">Khen thưởng</th>
                                            <th class="text-center v-align-middle" rowspan="2">Kỷ luật</th>
                                            <th class="text-center v-align-middle" rowspan="2">Điều chỉnh lương</th>
                                            <th class="text-center v-align-middle" rowspan="2">
                                                <button class="btn btn-link text-success" type="button" ng-click="addWorkProgress()">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="text-center v-align-middle">Vị trí</th>
                                            <th class="text-center v-align-middle">Ngày ký</th>
                                            <th class="text-center v-align-middle">Vị trí</th>
                                            <th class="text-center v-align-middle">Ngày ký</th>
                                            <th class="text-center v-align-middle">Vị trí</th>
                                            <th class="text-center v-align-middle">Ngày ký</th>
                                            <th class="text-center v-align-middle">Vị trí</th>
                                            <th class="text-center v-align-middle">Ngày ký</th>
                                            <th class="text-center v-align-middle">Vị trí</th>
                                            <th class="text-center v-align-middle">Ngày ký</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="w in employee.workProgress track by $index">
                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.tv_position']}"
                                                       type="text" ng-model="w.tv_position">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['workProgress.' + $index + '.tv_position']">
                                                <strong><% errors['workProgress.' + $index + '.tv_position'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control date" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.tv_sign_day']}"
                                                       type="text" data-model="workProgress.<% $index %>.tv_sign_day">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['workProgress.' + $index + '.tv_sign_day']">
                                                <strong><% errors['workProgress.' + $index + '.tv_sign_day'][0] %></strong>
                                                </span>
                                            </td>

                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.receive_position']}"
                                                       type="text" ng-model="w.receive_position">
                                            </td>
                                            <td>
                                                <input class="form-control date" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.receive_sign_day']}"
                                                       type="text" data-model="workProgress.<% $index %>.receive_sign_day">
                                            </td>

                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.transfer_position']}"
                                                       type="text" ng-model="w.transfer_position">
                                            </td>
                                            <td>
                                                <input class="form-control date" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.transfer_sign_day']}"
                                                       type="text" data-model="workProgress.<% $index %>.transfer_sign_day">
                                            </td>

                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.appoint_position']}"
                                                       type="text" ng-model="w.appoint_position">
                                            </td>
                                            <td>
                                                <input class="form-control date" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.appoint_sign_day']}"
                                                       type="text" data-model="workProgress.<% $index %>.appoint_sign_day">
                                            </td>


                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.dismissed_position']}"
                                                       type="text" ng-model="w.dismissed_position">
                                            </td>
                                            <td>
                                                <input class="form-control date" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.dismissed_sign_day']}"
                                                       type="text" data-model="workProgress.<% $index %>.dismissed_sign_day">
                                            </td>

                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.remunerative']}"
                                                       type="text" ng-model="w.remunerative">
                                            </td>

                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.discipline']}"
                                                       type="text" ng-model="w.discipline">
                                            </td>

                                            <td>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors['workProgress.' + $index + '.salary_adjustments']}"
                                                       type="text" ng-model="w.salary_adjustments">
                                            </td>

                                            <td>
                                                <button class="btn btn-link text-danger" type="button" ng-click="removeWorkProgress($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!employee.incomes || !employee.incomes.length">
                                            <td class="p-3" colspan="17">Chưa có dữ liệu</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right" >
    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading" ng-if="mode != 'show'">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <a href="{{ route('employeeInfoIndex') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
