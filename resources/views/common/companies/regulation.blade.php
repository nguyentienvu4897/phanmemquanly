@extends('layouts.app')
@section('title')
    Thêm quy chế công ty {{ $company->name }}
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('companies') }}
@endsection

@section('content')
    <div ng-controller="CompanyRegulation">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Đơn giá công</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.work_price"
                                        ng-class="{'is-invalid': errors && errors.work_price}" allow-decimal="false" maxlength="15">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.work_price">
                                        <strong><% errors.work_price[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Công khoán</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.work_bond"
                                        ng-class="{'is-invalid': errors && errors.work_bond}" allow-decimal="false" maxlength="15">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.work_bond">
                                        <strong><% errors.work_bond[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Hệ số tính giá bán dịch vụ</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.coefficient_price_service"
                                        ng-class="{'is-invalid': errors && errors.coefficient_price_service}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.coefficient_price_service">
                                        <strong><% errors.coefficient_price_service[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Hệ số tính giá bán dịch vụ thuê ngoài</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        only-number decimal-upto="2"
                                        ng-model="company.coefficient_price_service_outsource"
                                        ng-class="{'is-invalid': errors && errors.coefficient_price_service_outsource}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.coefficient_price_service_outsource">
                                        <strong><% errors.coefficient_price_service_outsource[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tỷ lệ % Chiết khấu dịch vụ</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.per_discount_service"
                                        only-number max-value="100" decimal-upto="2"
                                        ng-class="{'is-invalid': errors && errors.per_discount_service}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.per_discount_service">
                                        <strong><% errors.per_discount_service[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tỷ lệ % chiết khấu hàng làm dịch vụ</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.per_discount_prod_service"
                                        only-number max-value="100" decimal-upto="2"
                                        ng-class="{'is-invalid': errors && errors.per_discount_prod_service}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.per_discount_prod_service">
                                        <strong><% errors.per_discount_prod_service[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số KM hỗ trợ vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.company_pay_km"
                                        allow-decimal="false" maxlength="15"
                                        ng-class="{'is-invalid': errors && errors.company_pay_km}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.company_pay_km">
                                        <strong><% errors.company_pay_km[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Giá trị đơn hàng hỗ trợ vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.pay_value_order"
                                        allow-decimal="false" maxlength="15"
                                        ng-class="{'is-invalid': errors && errors.pay_value_order}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.pay_value_order">
                                        <strong><% errors.pay_value_order[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tỷ lệ chia phòng thực hiện</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.department_main_commissions_percent"
                                        ng-class="{'is-invalid': errors && errors.department_main_commissions_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_main_commissions_percent">
                                        <strong><% errors.department_main_commissions_percent[0] %></strong>
                                    </span>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Tỷ lệ chia phòng hỗ trợ</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.departments_support_commissions_percent"
                                        ng-class="{'is-invalid': errors && errors.departments_support_commissions_percent}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.departments_support_commissions_percent">
                                        <strong><% errors.departments_support_commissions_percent[0] %></strong>
                                    </span>
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Hạn mức công nợ xuất hàng NV</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.limit_export_debt_employee"
                                        allow-decimal="false" maxlength="15"
                                        ng-class="{'is-invalid': errors && errors.limit_export_debt_employee}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.limit_export_debt_employee">
                                        <strong><% errors.limit_export_debt_employee[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số dư lẻ tối đa cho phép điều chỉnh</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.adjust_odd_balance"
                                        allow-decimal="false" maxlength="15"
                                        ng-class="{'is-invalid': errors && errors.adjust_odd_balance}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.adjust_odd_balance">
                                        <strong><% errors.adjust_odd_balance[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số ngày quá hạn tối đa được tính lãi  (Bán lẻ)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.overdue_date_max_customer"
                                        allow-decimal="false" max-value="31"
                                        ng-class="{'is-invalid': errors && errors.overdue_date_max_customer}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.overdue_date_max_customer">
                                        <strong><% errors.overdue_date_max_customer[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số ngày quá hạn tối đa được tính lãi  (Đại lý) </label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.overdue_date_max_agency"
                                        allow-decimal="false" max-value="31"
                                        ng-class="{'is-invalid': errors && errors.overdue_date_max_agency}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.overdue_date_max_agency">
                                        <strong><% errors.overdue_date_max_agency[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số ngày quá hạn tối đa được tính lãi  (Dịch vụ) </label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.overdue_date_max_service"
                                        allow-decimal="false" max-value="31"
                                        ng-class="{'is-invalid': errors && errors.overdue_date_max_service}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.overdue_date_max_service">
                                        <strong><% errors.overdue_date_max_service[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">% Hiệu quả HĐ tối thiểu</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.minimum_stipulation_effect_contract"  max-value="100"
                                        ng-class="{'is-invalid': errors && errors.minimum_stipulation_effect_contract}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.minimum_stipulation_effect_contract">
                                        <strong><% errors.minimum_stipulation_effect_contract[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Thời gian hiển thị cảnh báo thu nợ đến hạn</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.warning_due_date"
                                        ng-class="{'is-invalid': errors && errors.warning_due_date}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warning_due_date">
                                        <strong><% errors.warning_due_date[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Lãi suất %</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.interest_rate" only-number max-value="100" decimal-upto="2"
                                        ng-class="{'is-invalid': errors && errors.interest_rate}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.interest_rate">
                                        <strong><% errors.interest_rate[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Hạn xuất hàng nhập thẳng (Số ngày)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="text"
                                        ng-model="company.overdue_date_export_direct"
                                        allow-decimal="false" max-value="31"
                                        ng-class="{'is-invalid': errors && errors.overdue_date_export_direct}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.overdue_date_export_direct">
                                        <strong><% errors.overdue_date_export_direct[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số lượng hàng trong tờ khai hải quan</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.number_product_custom_declaration" only-number
                                        ng-class="{'is-invalid': errors && errors.number_product_custom_declaration}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.number_product_custom_declaration">
                                        <strong><% errors.number_product_custom_declaration[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Số ngày vượt quá thời gian cần giao</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control only-number-decimal" type="text"
                                        ng-model="company.warning_product_delivery" only-number
                                        ng-class="{'is-invalid': errors && errors.warning_product_delivery}">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.warning_product_delivery">
                                        <strong><% errors.warning_product_delivery[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Hệ số quy đổi loại giá <span class="text-danger">(*)</span></h4>
                    </div>
                    <div class="card-block">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Loại giá</th>
                                        <th>Hệ số <span class="text-danger">(*)</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="price in company.price_types track by $index">
                                        <td>
                                            <% price.name %>
                                        </td>
                                        <td>
                                            <input class="form-control only-number-decimal" allow-decimal="false" ng-model="price.coefficient" >
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                            <strong><% errors['price_types.' + $index + '.coefficient'][0] %></strong>
                                                        </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>% Đặt cọc <span class="text-danger">(*)</span></h4>
                    </div>
                    <div class="card-block">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Loại hợp đồng</th>
                                        <th>% đặt cọc <span class="text-danger">(*)</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="type in company.prepick_contract_types track by $index">
                                        <td>
                                            <% type.name %>
                                        </td>
                                        <td>
                                            <input class="form-control" allow-decimal="false" ng-model="type.percent" only-number max-value="100">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                <strong><% errors['prepick_contract_types.' + $index + '.percent'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Giá trị giữ hàng khác</label>
                            <input class="form-control" type="text"
                                ng-model="company.prepick_other_value"
                                ng-class="{'is-invalid': errors && errors.prepick_other_value}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.prepick_other_value">
                                <strong><% errors.prepick_other_value[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Giới hạn giá trị hàng mượn</label>
                            <input class="form-control" type="text"
                                ng-model="company.borrow_limit_value"
                                ng-class="{'is-invalid': errors && errors.borrow_limit_value}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.borrow_limit_value">
                                <strong><% errors.borrow_limit_value[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>


                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Thời gian theo dõi CSKH <span class="text-danger">(*)</span></h4>
                    </div>
                    <div class="card-block">
                        <div class="table-responsive">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Khoảng thời gian (tháng)</th>
                                    <th class="text-center v-align-middle">
                                        <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="company.addConfigIntervalCustomerCare()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="i in company.interval_customer_care">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td>
                                        <input class="form-control" ng-model="i.month">
                                        <span class="invalid-feedback d-block" role="alert">
											<strong><% errors['interval_customer_care.' + $index + '.month'][0] %></strong>
										</span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="company.removeConfigIntervalCustomerCare($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!company.interval_customer_care || !company.interval_customer_care.length">
                                    <td colspan="2">
                                        Không dữ liệu
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.interval_customer_care">
                                <strong><% errors.interval_customer_care[0] %></strong>
                            </span>
                    </div>
                </div>


            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Hệ số quy đổi theo tính chất hàng hóa <span class="text-danger">(*)</span></h4>
                    </div>
                    <div class="card-block">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Tính chất hàng hóa</th>
                                        <th>Hệ số quy đổi <span class="text-danger">(*)</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="type in company.product_types track by $index">
                                        <td>
                                            <% type.name %>
                                        </td>
                                        <td>
                                            <input class="form-control only-number-decimal" ng-model="type.coefficient">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                            <strong><% errors['product_types.' + $index + '.coefficient'][0] %></strong>
                                                        </span>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>Tỷ lệ chia DS theo quy chế phối hợp thực hiện <span class="text-danger">(*)</span></h4>
                    </div>
                    <div class="card-block">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>Số lượng phòng tham gia</th>
                                        <th>Địa chỉ giao hàng</th>
                                        <th>Địa chỉ KH</th>
                                        <th>Phòng thực hiện</th>
                                        <th>Phòng hỗ trợ số 1</th>
                                        <th>Phòng hỗ trợ số 2</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="rule in company.rule_commissions track by $index">
                                        <td class="text-center v-align-middle"><% rule.room_qty %></td>
                                        <td>
                                            <span ng-if="rule.delivery_address  == 1">Thuộc phòng thực hiện</span>
                                            <span ng-if="rule.delivery_address  == 2">Thuộc phòng hỗ trợ</span>
                                            <span ng-if="rule.delivery_address  == 3">Thuộc cả 2 phòng</span>
                                        </td>
                                        <td>
                                            <span ng-if="rule.customer_address  == 1">Thuộc phòng thực hiện</span>
                                            <span ng-if="rule.customer_address  == 2">Thuộc phòng hỗ trợ</span>
                                            <span ng-if="rule.customer_address  == 3">Thuộc cả 2 phòng</span>
                                        </td>
                                        <td>
                                            <input class="form-control only-number-decimal" max-value="100" only-number ng-model="rule.department_main_percent">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                <strong><% errors['rule_commissions.' + $index + '.department_main_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control only-number-decimal" max-value="100" only-number ng-model="rule.department_support_percent_1">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                <strong><% errors['rule_commissions.' + $index + '.department_support_percent_1'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control only-number-decimal" max-value="100" only-number ng-model="rule.department_support_percent_2" ng-if="rule.room_qty != 2">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors">
                                                <strong><% errors['rule_commissions.' + $index + '.department_support_percent_2'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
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
    </div>
@endsection

@section('script')
@include('partials.classes.common.CompanyRegulation')
@include('partials.classes.common.CompanyIntervalCustomerCare')
<script>
    app.controller('CompanyRegulation', function ($scope) {
        let service = {{$service}};
        $scope.price_types = price_types;
        $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
        $scope.price_types.push({id: service, name: 'Giá dịch vụ'});
        $scope.product_types.push({id: 'service', value: 'service', name: 'Dịch vụ'});
        $scope.company = new CompanyRegulation(@json($company), $scope.price_types, $scope.product_types);
        $scope.submit = function() {
            $scope.loading = true;
            let data = $scope.company.submit_data;
            $.ajax({
                type: 'POST',
                url: "{{ route('company.postRegulations', $company->id) }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('company.list') }}";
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
