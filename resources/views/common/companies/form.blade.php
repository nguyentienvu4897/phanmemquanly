<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label>Header <span class="text-danger">(*)</span></label>
                    <div>
                        <label for="upload-header" title="Click để chọn ảnh"
                               class="employee-image profile-avatar cursor-pointer">
                            <img style="max-height: 100px; max-width: 100%"
                                 ng-src="<% company.header || '/images/noimage.png' %>">
                        </label>
                        <input class="form-control d-none upload-image" data-field="header" type="file"
                               id="upload-header" accept="image/*">
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.header">
                        <strong><% errors.header[0] %></strong>
                    </span>
                </div>

                <div class="form-group">
                    <label class="form-label">Công ty mẹ</label>
                    <select class="form-control select2" ng-model="company.parent_id">
                        <option value="" ng-selected="!company.parent_id">Chọn công ty mẹ</option>
                        <option ng-repeat="c in companies" ng-value="c.id" ng-selected="c.id == company.parent_id">
                            <% c.name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.parent_id">
                        <strong><% errors.parent_id[0] %></strong>
                    </span>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <label><b>Tiếng Việt</b></label>
                        <div class="form-group">
                            <label class="form-label">Tên công ty</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control uppercase" type="text"
                                   ng-model="company.name"
                                   ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong><% errors.name[0] %></strong>
                            </span>
                        </div>
                        <div class="row">
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                        ng-change="getProvinces(company.nation_id, company, '#province_id')" name="nation_id"
                                        ng-class="{'is-invalid': errors && errors.nation_id}"
                                        ng-model="company.nation_id">
                                        <option value="">Chọn quốc gia</option>
                                        <option ng-repeat="nation in nations" ng-value="nation.id"
                                            ng-selected="company.nation_id == nation.id">
                                            <% nation.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.nation_id">
                                        <strong><% errors.nation_id[0] %></strong>
                                    </span>
                                </div>
                            </div> --}}
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                            ng-change="getDistricts(company.province_id, company, '#district_id')"
                                            name="province_id"
                                            ng-class="{'is-invalid': errors && errors.province_id}" id="province_id"
                                            ng-model="company.province_id">
                                        <option value="">Chọn tỉnh/thành phố</option>
                                        <option ng-repeat="province in provinces[company.nation_id]"
                                                ng-value="province.id"
                                                ng-selected="company.province_id == province.id">
                                            <% province.name %>
                                        </option>
                                        <option ng-if="data_loading.province" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.province_id">
                                        <strong><% errors.province_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Quận/Huyện/Thị xã <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control"
                                            ng-change="getWards(company.district_id, company, '#ward_id')"
                                            name="district_id"
                                            ng-class="{'is-invalid': errors && errors.district_id}" id="district_id"
                                            ng-model="company.district_id">
                                        <option value="">Chọn quận/huyện</option>
                                        <option ng-repeat="district in districts[company.province_id]"
                                                ng-value="district.id"
                                                ng-selected="company.district_id == district.id">
                                            <% district.name %>
                                        </option>
                                        <option ng-if="data_loading.district" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.district_id">
                                        <strong><% errors.district_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Phường/Xã/Thị trấn <span
                                            class="text-danger">(*)</span></label>
                                    <select class="select2-dynamic form-control" name="ward_id"
                                            ng-change="getHamlets(company.ward_id, company, '#hamlet_id')"
                                            ng-class="{'is-invalid': errors && errors.ward_id}"
                                            ng-model="company.ward_id" id="ward_id">
                                        <option value="">Chọn phường/xã/thị trấn</option>
                                        <option ng-repeat="ward in wards[company.district_id]" ng-value="ward.id"
                                                ng-selected="company.ward_id == ward.id">
                                            <% ward.name %>
                                        </option>
                                        <option ng-if="data_loading.ward" disabled>
                                            Đang tải...
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.ward_id">
                                        <strong><% errors.ward_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Đường phố/ Thôn/ Xóm/ Tổ<span
                                            class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select class="select2-dynamic form-control" name="hamlet_id"
                                                ng-class="{'is-invalid': errors && errors.hamlet_id}"
                                                ng-model="company.hamlet_id" id="hamlet_id">
                                            <option value="">Chọn đường phố/thôn/xóm/tổ</option>
                                            <option ng-repeat="hamlet in hamlets[company.ward_id]"
                                                    ng-value="hamlet.id" ng-selected="company.hamlet_id == hamlet.id">
                                                <% hamlet.name %>
                                            </option>
                                            <option ng-if="data_loading.hamlet" disabled>
                                                Đang tải...
                                            </option>
                                        </select>
                                        <span class="input-group-btn">
                                            <button class="btn btn-addon" type="button"
                                                    ng-click="createHamletModal(company)"
                                                    ng-disabled="!canCreateHamlet(company)"><i
                                                    class="fa fa-plus"></i></button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors.hamlet_id">
                                        <strong><% errors.hamlet_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số nhà</label>
                                    <input type="text" class="form-control"
                                           ng-model="company.apartment_number">
                                </div>
                            </div>
                        </div>

                        <div class="form-group" ng-if="isEdit">
                            <label class="form-label">Địa chỉ</label>
                            <input class="form-control" type="text" disabled ng-value="company.address"/>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label><b>Tiếng Anh</b></label>
                        <div class="form-group">
                            <label class="form-label">Company name</label>
                            <input class="form-control uppercase" type="text"
                                   ng-model="company.english_name"
                                   ng-class="{'is-invalid': errors && errors.english_name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.english_name">
                                <strong><% errors.english_name[0] %></strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Address</label>
                            <input class="form-control" type="text"
                                   ng-model="company.english_address"
                                   ng-class="{'is-invalid': errors && errors.english_address}">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.english_address">
                                <strong><% errors.english_address[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Người đại diện</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text"
                                   ng-model="company.deputy_name"
                                   ng-class="{'is-invalid': errors && errors.deputy_name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.deputy_name">
                                <strong><% errors.deputy_name[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-dynamic" ng-model="company.deputy_role">
                                <option value="">Chọn chức vụ</option>
                                <option ng-repeat="role in roles" ng-value="role.id"
                                        ng-selected="company.deputy_role == role.id"><% role.display_name || role.name
                                    %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.deputy_role">
                                <strong><% errors.deputy_role[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Mô tả công việc</label>
                    <span class="text-danger">(*)</span>
                    <textarea class="form-control" ck-editor
                              ng-model="company.job_descriptions"
                              ng-class="{'is-invalid': errors && errors.job_descriptions}"></textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.job_descriptions">
                        <strong><% errors.job_descriptions[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label>Logo <span class="text-danger">(*)</span></label>
                    <div>
                        <label for="upload-logo" title="Click để chọn ảnh"
                               class="employee-image profile-avatar cursor-pointer">
                            <img style="max-height: 100px; max-width: 100%"
                                 ng-src="<% company.logo || '/images/noimage.png' %>">
                        </label>
                        <input class="form-control d-none upload-image" data-field="logo" type="file" id="upload-logo"
                               accept="image/*">
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.logo">
                        <strong><% errors.logo[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label>Mã</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" type="text"
                           ng-model="company.code"
                           ng-class="{'is-invalid': errors && errors.phone}">
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.code[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Điện thoại</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control telephone-input" type="text"
                           ng-model="company.phone"
                           ng-class="{'is-invalid': errors && errors.phone}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.phone">
                        <strong><% errors.phone[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Fax</label>
                    <input class="form-control telephone-input" type="text"
                           ng-model="company.fax"
                           ng-class="{'is-invalid': errors && errors.fax}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.fax">
                        <strong><% errors.fax[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Mã số thuế</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" type="text"
                           ng-model="company.tax_code"
                           ng-class="{'is-invalid': errors && errors.tax_code}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.tax_code">
                        <strong><% errors.tax_code[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" type="text"
                           ng-model="company.email"
                           ng-class="{'is-invalid': errors && errors.email}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.email">
                        <strong><% errors.email[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Website</label>
                    <input class="form-control" type="text"
                           ng-model="company.website"
                           ng-class="{'is-invalid': errors && errors.website}">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.website">
                        <strong><% errors.website[0] %></strong>
                    </span>
                </div>
                <div class="form-group" ng-if="company.id">
                    <label class="form-label">Kho hàng khuyến mại</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" multiple ng-model="company.promo_warehouse_ids" data-placeholder="Chọn kho khuyến mại">
                        <option ng-repeat="w in warehouses" value="<% w.id %>"
                                ng-selected="arrayInclude(company.promo_warehouse_ids, w.id)">
                            <% w.full_name %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.promo_warehouse_ids">
                        <strong><% errors.promo_warehouse_ids[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Đơn giá công </label>
                    <span class="text-danger">(*)</span>
                    <input type="text" class="form-control text-right" ng-model="company.work_price">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.work_price">
                        <strong><% errors.work_price[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Hệ số tính giá bán dịch vụ </label>
                    <input type="text" class="form-control text-right" ng-model="company.coefficient_price_service">
                </div>
                <div class="form-group">
                    <label class="form-label">Hệ số tính giá bán dịch vụ thuê ngoài</label>
                    <input type="text" class="form-control text-right" ng-model="company.coefficient_price_service_outsource">
                </div>
                <div class="form-group">
                    <label class="form-label">Số km công ty hỗ trợ <span class="text-danger">(*)</span></label>
                    <input type="number" class="form-control text-right" step="1"
                           ng-class="{'is-invalid': errors && errors.company_pay_km}" ng-model="company.company_pay_km">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.company_pay_km">
                                <strong><% errors.company_pay_km[0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Giá trị đơn hàng được hỗ trợ vận chuyển</label>
                    <input type="text" class="form-control text-right" ng-class="{'is-invalid': errors && errors.pay_value_order}" ng-model="company.pay_value_order">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.pay_value_order">
                                <strong><% errors.pay_value_order[0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Hệ số tính giá vận chuyển </label>
                    <input type="text" class="form-control text-right" only-number ng-model="company.coefficient_price_delivery">
                </div>
                <div class="form-group">
                    <label class="form-label">Hạn mức công nợ xuất hàng nhân viên </label>
                    <input type="text" class="form-control text-right" ng-model="company.limit_export_debt_employee">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.limit_export_debt_employee">
                        <strong><% errors.limit_export_debt_employee[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Tỷ lệ % được giảm giá dịch vụ đối với sản phẩm Tân Phá</label>
                    <input type="text" class="form-control text-right"
                           only-number decimal-upto="2" max-value="100"
                           ng-model="company.old_customer_discount_percent">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.old_customer_discount_percent">
                        <strong><% errors.old_customer_discount_percent[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Tỷ lệ % được giảm giá vật tư đối với sản phẩm Tân Phát</label>
                    <input type="text" class="form-control text-right"
                           only-number decimal-upto="2" max-value="100"
                           ng-model="company.old_customer_discount_supplies_percent">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.old_customer_discount_supplies_percent">
                        <strong><% errors.old_customer_discount_supplies_percent[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Tỷ lệ % hưởng hoa hồng phòng thực hiện <span class="text-danger">*</span> </label>
                    <input type="text" class="form-control text-right"
                           only-number decimal-upto="2" max-value="100"
                           ng-model="company.department_main_commissions_percent">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_main_commissions_percent">
                        <strong><% errors.department_main_commissions_percent[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Tỷ lệ % hưởng hoa hồng các phòng hỗ trợ <span class="text-danger">*</span> </label>
                    <input type="text" class="form-control text-right"
                           only-number decimal-upto="2" max-value="100"
                           ng-model="company.departments_support_commissions_percent">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.departments_support_commissions_percent">
                        <strong><% errors.departments_support_commissions_percent[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Tỷ lệ % đặt cọc xuất hàng <span class="text-danger">*</span> </label>
                    <input type="text" class="form-control text-right" only-number decimal-upto="2" max-value="100"
                           ng-model="company.deposit_percent">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.deposit_percent">
                        <strong><% errors.deposit_percent[0] %></strong>
                    </span>
                </div>

                <div class="form-group">
                    <label class="form-label">Số ngày quá hạn không được vượt quá (đối với bán lẻ)  </label>
                    <input type="text" class="form-control text-right"
                           only-number
                           ng-model="company.overdue_date_max_customer">
                </div>

                <div class="form-group">
                    <label class="form-label">Số ngày quá hạn không được vượt quá (đối với đại lý)  </label>
                    <input type="text" class="form-control text-right"
                           only-number
                           ng-model="company.overdue_date_max_agency">
                </div>

                <div class="form-group">
                    <label class="form-label">Số ngày quá hạn không được vượt quá (đối với dịch vụ)  </label>
                    <input type="text" class="form-control text-right"
                           only-number
                           ng-model="company.overdue_date_max_service">
                </div>

                <div class="form-group">
                    <label class="form-label">Số dư lẻ cho phép điều chỉnh </label>
                    <input type="text" class="form-control text-right" ng-model="company.adjust_odd_balance">
                </div>

                <div class="form-group">
                    <label class="form-label">% hiệu quả tối thiểu của HĐ </label>
                    <input type="text" class="form-control text-right" ng-model="company.minimum_stipulation_effect_contract">
                </div>

                <div class="form-group">
                    <label class="form-label">% Thưởng NVKD tối đa </label>
                    <input type="text" class="form-control text-right" ng-model="company.maximum_market_cost_percent">
                </div>

                <div class="form-group">
                    <label class="form-label">% Thuế thực hiện hợp đồng </label>
                    <input type="text" class="form-control text-right" ng-model="company.contract_performance_bonus_percent">
                </div>

                <div class="form-group">
                    <label class="form-label"> % quỹ trích trước lợi nhuận phòng khi xuất hàng </label>
                    <input type="text" class="form-control text-right" ng-model="company.pre_deposit_fund_before_export">
                    <label class="form-label">Nhóm cảng đến</label>
                    <select class="form-control" ng-model="company.group_end_port">
                        <option value="0">Chọn nhóm cảng đến</option>
                        <option ng-repeat="group in group_end_ports" ng-value="group.id" ng-selected="group.id == company.group_end_port">
                            <% group.name %>
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">% Doanh thu tính thưởng năng suất </label>
                    <input type="text" class="form-control text-right" ng-model="company.revenue_calculates_productivity_bonus">
                </div>

                <div class="form-group">
                    <label class="form-label">Nhóm cảng đến</label>
                    <select class="form-control" ng-model="company.group_end_port">
                        <option value="0">Chọn nhóm cảng đến</option>
                        <option ng-repeat="group in group_end_ports" ng-value="group.id" ng-selected="group.id == company.group_end_port">
                            <% group.name %>
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Mã chương</label>
                    <input class="form-control" type="text"
                           ng-model="company.chapter_code">
                </div>

                <div class="form-group">
                    <label>Mã ngành</label>
                    <input class="form-control" type="text"
                           ng-model="company.industry_code">
                </div>

                <div class="form-group">
                    <label class="form-label">Trạng thái</label>
                    <span class="text-danger">(*)</span>
                    <select class="form-control select2" ng-model="company.status">
                        <option value="">Trạng thái</option>
                        <option value="1">Hoạt động</option>
                        <option value="0">Khóa</option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                        <strong><% errors.status[0] %></strong>
                    </span>
                </div>

                <div class="form-group">
                    <label>Bộ hồ sơ đi đường (PDF): </label>
                    <div class="d-flex">
                        <div class="document-item m-0" ng-if="company.attachment_passport">
                            <a href="javascript:void(0)" class="remove" ng-click="deleteFile()">
                                <i class="fa fa-times"></i>
                            </a>
                            <a href="<% company.attachment_passport %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                            <a href="<% company.attachment_passport %>" target="_blank" class="mt-1 text-ellipsis" title='file'>File</a>
                        </div>

                        <div class="document-item m-0" title="<% company.file_name_passport ? company.file_name_passport : 'Chọn file' %>" ng-if="!company.attachment_passport">
                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="wr_document" ng-if="!company.file_name_passport"
                                title="Chọn file"></label>
                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                for="wr_document" ng-if="company.file_name_passport"
                                title="Chọn file"></label>
                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                for="wr_document"><% company.file_name_passport ? company.file_name_passport : 'Chọn file' %></label>
                            <input class="d-none wr_attachments" data-index="<% $index %>" type="file"
                                accept=".pdf"
                                id="wr_document">
                        </div>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachment_passport']">
                        <strong><% errors['attachment_passport'][0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <a href="{{ route('company.list') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
