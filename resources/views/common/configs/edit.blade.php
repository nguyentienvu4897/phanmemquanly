@extends('layouts.app')
@section('title')
    Cấu hình hệ thống
@endsection
@section('content')
<div class="" ng-controller="Config">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Cài đặt cấu hình</div>
                <div class="card-body">

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label text-md-right">Logo <span class="text-danger">(*)</span></label>
                                <div class="col-md-9">
                                    <label for="upload-logo" title="Click để chọn ảnh" class="employee-image profile-avatar cursor-pointer">
                                        <img ng-src="<% config.logo %>" class="w-100">
                                    </label>
                                    <input class="form-control d-none" type="file" id="upload-logo" accept="image/*">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.logo">
                                        <strong><% errors.logo[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label text-md-right">Tiêu đề <span class="text-danger">(*)</span></label>

                                <div class="col-md-9">
                                    <input type="text" class="form-control"
                                        ng-class="{'is-invalid': errors && errors.title}" ng-model="config.title">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.title">
                                        <strong><% errors.title[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label text-md-right">Mô tả <span class="text-danger">(*)</span></label>

                                <div class="col-md-9">
                                    <textarea rows="3" class="form-control"
                                        ng-class="{'is-invalid': errors && errors.description}" ng-model="config.description"></textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.description">
                                        <strong><% errors.description[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <hr>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label text-md-right">Thời gian đăng ký khách hàng <span class="text-danger">(*)</span></label>

                                <div class="col-md-9">
                                    <input type="number" class="form-control" min="0" step="1"
                                        ng-class="{'is-invalid': errors && errors.customer_register_expiry}" ng-model="config.customer_register_expiry">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.customer_register_expiry">
                                        <strong><% errors.customer_register_expiry[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label text-md-right">Điều khoản báo giá mặc định <span class="text-danger">(*)</span></label>

                                <div class="col-md-9">
                                    <textarea class="form-control" rows="3" ck-editor
                                        ng-class="{'is-invalid': errors && errors.quotation_footer}" ng-model="config.quotation_footer"></textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.quotation_footer">
                                        <strong><% errors.quotation_footer[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label text-md-right">Điều khoản báo giá dịch vụ mặc định <span class="text-danger">(*)</span></label>

                                <div class="col-md-9">
                                    <textarea class="form-control" rows="3" ck-editor
                                        ng-model="config.service_quotation_footer"></textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.service_quotation_footer">
                                        <strong><% errors.service_quotation_footer[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Hoa hồng âm tối đa <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <div class="input-group mb-0">
                                        <input type="number" class="form-control text-right" step="1"
                                            ng-class="{'is-invalid': errors && errors.min_commission}" ng-model="config.min_commission">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.min_commission">
                                        <strong><% errors.min_commission[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Thuế TNCN tạm tính <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <div class="input-group mb-0">
                                        <input type="number" class="form-control text-right" step="1"
                                            ng-class="{'is-invalid': errors && errors.tndn}" ng-model="config.tndn">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.tndn[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Thuế TNCN <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <div class="input-group mb-0">
                                        <input type="number" class="form-control text-right" step="1"
                                            ng-class="{'is-invalid': errors && errors.tncn}" ng-model="config.tncn">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors.tncn[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Thuế Doanh số vượt trội <span class="text-danger"></span></label>

                                <div class="col-md-6">
                                    <div class="input-group mb-0">
                                        <input type="number" class="form-control text-right" step="1"
                                                ng-model="config.vat_extra_cost">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Thuế vận tải <span class="text-danger"></span></label>

                                <div class="col-md-6">
                                    <div class="input-group mb-0">
                                        <input type="number" class="form-control text-right" step="1"
                                               ng-model="config.vat_delivery_trip_percent">
                                        <span class="input-group-addon">%</span>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày mượn tối đa <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" step="1"
                                        ng-class="{'is-invalid': errors && errors.max_borrow_date}" ng-model="config.max_borrow_date">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.max_borrow_date">
                                        <strong><% errors.max_borrow_date[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày giữ tối đa <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" step="1"
                                        ng-class="{'is-invalid': errors && errors.max_prepick_date}" ng-model="config.max_prepick_date">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.max_prepick_date">
                                        <strong><% errors.max_prepick_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày giữ tối đa của hàng gửi <span class="text-danger">(*)</span></label>
                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" min="1" step="1"
                                        ng-class="{'is-invalid': errors && errors.consignment_holding_time}" ng-model="config.consignment_holding_time">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.consignment_holding_time">
                                        <strong><% errors.consignment_holding_time[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày giữ tối đa - HĐDA <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" step="1"
                                           ng-class="{'is-invalid': errors && errors.max_prepick_date_project_contract}" ng-model="config.max_prepick_date_project_contract">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.max_prepick_date_project_contract">
                                        <strong><% errors.max_prepick_date_project_contract[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày cảnh báo (mượn/giữ hàng) <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" step="1"
                                        ng-class="{'is-invalid': errors && errors.warning_day}" ng-model="config.warning_day">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warning_day">
                                        <strong><% errors.warning_day[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Hệ số thuế bảo vệ môi trường <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="text" class="form-control text-right"
                                        ng-class="{'is-invalid': errors && errors.environment_tax}" ng-model="config.environment_tax">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.environment_tax">
                                        <strong><% errors.environment_tax[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Khách hàng đang theo dõi <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="text" class="form-control text-right" step="1"  placeholder="Nhập số tháng"
                                        ng-class="{'is-invalid': errors && errors.customer_is_following}" ng-model="config.customer_is_following">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.customer_is_following">
                                        <strong><% errors.customer_is_following[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Khách hàng được chăm sóc <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="text" class="form-control text-right" step="1" placeholder="Nhập số tháng"
                                        ng-class="{'is-invalid': errors && errors.customer_taken_care}" ng-model="config.customer_taken_care">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.customer_taken_care">
                                        <strong><% errors.customer_taken_care[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày hiệu lực báo giá <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" step="1"
                                        ng-class="{'is-invalid': errors && errors.quotation_valid_days}" ng-model="config.quotation_valid_days">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.quotation_valid_days">
                                        <strong><% errors.quotation_valid_days[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Số ngày hiệu lực báo giá dự án<span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="number" class="form-control text-right" step="1"
                                           ng-class="{'is-invalid': errors && errors.project_quotation_valid}" ng-model="config.project_quotation_valid_days">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.project_quotation_valid_days">
                                        <strong><% errors.project_quotation_valid_days[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Hệ số tính giá vốn dịch vụ <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="text" class="form-control text-right"
                                           ng-class="{'is-invalid': errors && errors.coefficient_cost_price_service}" ng-model="config.coefficient_cost_price_service">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.coefficient_cost_price_service">
                                        <strong><% errors.coefficient_cost_price_service[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-6 col-form-label text-md-right">Ngày khai báo công nợ đầu kỳ <span class="text-danger">(*)</span></label>

                                <div class="col-md-6">
                                    <input type="text" class="form-control text-right" date-form
                                           ng-class="{'is-invalid': errors && errors.debt_calculation_date}" ng-model="config.debt_calculation_date">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.debt_calculation_date">
                                        <strong><% errors.debt_calculation_date[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label class="col-form-label text-md-right">Tính chất hàng hóa <span
                                            class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" name="product_types[]"
                                            ng-class="{'is-invalid': errors && errors.product_types}"
                                            ng-model="config.product_types" multiple>
                                            <option ng-repeat="type in product_types" ng-value="type.value" ng-selected="config.config_product_types.includes(type.value)"><% type.name %></option>
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.product_types">
                                        <strong><% errors.product_types[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label class="col-form-label text-md-right">Nhóm khách hàng không ràng buộc HĐ thị trường</label>
                                    <div class="input-group mb-0">
                                        <select class="select2 form-control" name="customer_groups[]"
                                            ng-class="{'is-invalid': errors && errors.customer_groups}"
                                            ng-model="config.customer_groups" multiple>
                                            <option ng-repeat="c in customer_groups" ng-value="c.id" ng-selected="arrayInclude(config.config_customer_groups, c.id)"><% c.name %></option>
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.customer_groups">
                                        <strong><% errors.customer_groups[0] %></strong>
                                    </span>
                                </div>
                            </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label text-md-right">Ràng buộc lập HĐ theo thị trường</label>
                        <div class="col-md-7">
                            <div class="border-checkbox-section mb-2">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox ng-untouched ng-valid ng-dirty ng-valid-parse" type="checkbox" id="is_equipment" ng-model="config.is_equipment" ng-checked="config.is_equipment == 1" checked="checked">
                                    <label class="border-checkbox-label m-0" for="is_equipment">HĐ bán hàng</label>
                                </div>
                            </div>
                            <div class="border-checkbox-section mb-2">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox ng-untouched ng-valid ng-dirty ng-valid-parse" type="checkbox" id="is_repair" ng-model="config.is_repair" ng-checked="config.is_repair == 1" checked="checked">
                                    <label class="border-checkbox-label m-0" for="is_repair">HĐ dịch vụ</label>
                                </div>
                            </div>
                            <div class="border-checkbox-section mb-2">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox ng-untouched ng-valid ng-dirty ng-valid-parse" type="checkbox" id="is_project" ng-model="config.is_project" ng-checked="config.is_project == 1" checked="checked">
                                    <label class="border-checkbox-label m-0" for="is_project">HĐ dự án</label>
                                </div>
                            </div>

                            <div class="border-checkbox-section mb-2">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox ng-untouched ng-valid ng-dirty ng-valid-parse" type="checkbox" id="is_principle" ng-model="config.is_principle" ng-checked="config.is_principle == 1" checked="checked">
                                    <label class="border-checkbox-label m-0" for="is_principle">HĐ nguyên tắc</label>
                                </div>
                            </div>
                            <div class="border-checkbox-section mb-2">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox ng-untouched ng-valid ng-dirty ng-valid-parse" type="checkbox" id="is_dental_principle" ng-model="config.is_dental_principle" ng-checked="config.is_dental_principle == 1" checked="checked">
                                    <label class="border-checkbox-label m-0" for="is_dental_principle">HĐ nguyên tắc nha khoa</label>
                                </div>
                            </div>

                        </div>
                    </div>

                    <hr>


                    <div class="form-group row mb-0">
                        <div class="col-md-9 text-right offset-md-3">
                            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                                <i ng-if="!loading" class="fa fa-save"></i>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                            <a href="/" class="btn btn-danger btn-cons">
                                <i class="fa fa-remove"></i> Hủy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script>
    class Config {
        constructor(object) {
        	this.no_set = [];
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get max_prepick_date() {
            return this._max_prepick_date;
        }

        set max_prepick_date(value) {
            this._max_prepick_date = Number(value);
        }

        get consignment_holding_time() {
            return this._consignment_holding_time;
        }

        set consignment_holding_time(value) {
            this._consignment_holding_time = Number(value);
        }

        get max_prepick_date_project_contract () {
            return this._max_prepick_date_project_contract;
        }

        set max_prepick_date_project_contract(value) {
            this._max_prepick_date_project_contract = Number(value);
        }

        get max_borrow_date() {
            return this._max_borrow_date;
        }

        set max_borrow_date(value) {
            this._max_borrow_date = Number(value);
        }

        get company_pay_km() {
            return this._company_pay_km;
        }

        set company_pay_km(value) {
            this._company_pay_km = Number(value);
        }

		get commission_get_percent() {
            return this._commission_get_percent;
        }

        set commission_get_percent(value) {
            this._commission_get_percent = Number(value);
        }

		get tndn() {
            return this._tndn;
        }

        set tndn(value) {
            this._tndn = Number(value);
        }

        get tncn() {
            return this._tncn;
        }

        set tncn(value) {
            this._tncn = Number(value);
        }


        get vat_extra_cost() {
            return this._vat_extra_cost;
        }

        set vat_extra_cost(value) {
            this._vat_extra_cost = Number(value);
        }

        get vat_delivery_trip_percent() {
            return this._vat_delivery_trip_percent;
        }

        set vat_delivery_trip_percent(value) {
            this._vat_delivery_trip_percent = Number(value);
        }

        get quotation_valid_days() {
            return this._quotation_valid_days;
        }

        set quotation_valid_days(value) {
            this._quotation_valid_days = Number(value);
        }

        get environment_tax() {
            return this._environment_tax ? this._environment_tax.toLocaleString('en') : 0;
        }

        set environment_tax(value) {
            this._environment_tax = parseNumberString(value);
        }

        get work_price() {
            return this._work_price ? this._work_price.toLocaleString('en') : 0;
        }

        set work_price(value) {
            this._work_price = parseNumberString(value);
        }

        get customer_taken_care() {
            return this._customer_taken_care;
        }
        set customer_taken_care(value) {
            this._customer_taken_care = Number(value);
        }
        get customer_is_following() {
            return this._customer_is_following;
        }
        set customer_is_following(value) {
            this._customer_is_following = Number(value);
        }

        get is_equipment() {
            return this._is_equipment;
        }

        set is_equipment(value) {
            this._is_equipment = !!value;
        }

        get is_repair() {
            return this._is_repair;
        }

        set is_repair(value) {
            this._is_repair = !!value;
        }

        get is_project() {
            return this._is_project;
        }

        set is_project(value) {
            this._is_project = !!value;
        }

        get config_product_types() {
            return this.product_types && !Array.isArray(this.product_types) ? this.product_types.split(',') : this.product_types || [];
        }

        get config_customer_groups () {
            return this.customer_groups && !Array.isArray(this.customer_groups) ? this.customer_groups.split(',') : this.customer_groups || [];
        }

        get is_principle() {
            return this._is_principle;
        }

        set is_principle(value) {
            this._is_principle = !!value;
        }

        get is_dental_principle() {
            return this._is_dental_principle;
        }

        set is_dental_principle(value) {
            this._is_dental_principle = !!value;
        }

        get submit_data() {
            return {
                ...this,
                environment_tax: this._environment_tax || 0,
                work_price: this._work_price || 0,
                max_prepick_date: this._max_prepick_date,
                max_prepick_date_project_contract: this._max_prepick_date_project_contract,
                consignment_holding_time: this._consignment_holding_time,
                max_borrow_date: this._max_borrow_date,
                company_pay_km: this._company_pay_km,
				commission_get_percent: this._commission_get_percent,
				tndn: this.tndn,
                tncn: this.tncn,
                vat_extra_cost: this.vat_extra_cost,
                vat_delivery_trip_percent: this.vat_delivery_trip_percent,
                customer_is_following: this.customer_is_following,
                customer_taken_care: this.customer_taken_care,
				quotation_valid_days: this.quotation_valid_days,
                is_equipment: this.is_equipment ? 1 : 0,
                is_repair: this.is_repair ? 1 : 0,
                is_project: this.is_project ? 1 : 0,
                product_types: this.config_product_types,
                customer_groups: this.config_customer_groups,
                is_principle: this.is_principle ? 1 : 0,
                is_dental_principle: this.is_dental_principle ? 1 : 0,
            }
        }
    }
</script>
<script>
    app.controller('Config', function ($scope) {
        $scope.config = new Config(@json($config));
        $scope.product_types = PRODUCT_TYPES;
        $scope.customer_groups = @json(\App\Model\Sale\CustomerGroup::getForSelect());
        $(document).on('change', "#upload-logo", function() {
            if (this.files && this.files[0]) {
                var url = "{{ route('uploadImg') }}";
                var data = new FormData();
                data.append('_token', CSRF_TOKEN);
                data.append('file[]', this.files[0]);
                $scope.image_loading = true;
                $.ajax({
                    url: url,
                    dataType: 'text',
                    cache: false,
                    contentType: false,
                    processData: false,
                    data: data,
                    type: 'post',
                    success: function (res) {
                        res = JSON.parse(res);
                        if (res.success) $scope.config.logo = res.data.pop();
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }
        })

        $scope.submit = function() {
            $scope.loading = true;
            $.ajax({
                type: 'POST',
                url: "{{ route('configs.update') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.config.submit_data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = '/';
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }
    });
</script>
@endsection
