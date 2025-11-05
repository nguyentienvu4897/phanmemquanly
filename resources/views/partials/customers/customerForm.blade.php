<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin khách hàng </h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="is_supplier" ng-model="customer.is_supplier">
                                    <label class="border-checkbox-label m-0" for="is_supplier">Là nhà cung cấp</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="is_manufacturer" ng-model="customer.is_manufacturer">
                                    <label class="border-checkbox-label m-0" for="is_manufacturer">Là khách hãng</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Tên khách hàng <span class="text-danger">(*)</span></label>
                            <input class="form-control uppercase"
                                ng-class="{'is-invalid': errors && errors.fullname}" type="text"
                                ng-model="customer.fullname">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.fullname">
                                <strong><% errors.fullname[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label class="form-label">Đối tượng <span class="text-danger">(*)</span></label>
                            <select class="select2-dynamic form-control"
                                ng-class="{'is-invalid': errors && errors.customer_type}"
                                ng-model="customer.customer_type">
                                <option value="">Chọn đối tượng</option>
                                <option value="1">Cá nhân</option>
                                <option value="2">Tổ chức</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.customer_type">
                                <strong><% errors.customer_type[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Hãng xe <span
                                    class="text-danger" ng-if="customer.is_manufacturer">(*)</span></label>
                            <div class="input-group mb-0">
                                <select class="select2 form-control" name="vehicle_manufact_id[]"
                                    ng-class="{'is-invalid': errors && errors.vehicle_manufact_id}"
                                    ng-model="customer.vehicle_manufacts" multiple>
                                    @foreach($vehicleManufacts as $vehicleManufact)
                                    <option value="{{ $vehicleManufact->id }}">{{ $vehicleManufact->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.vehicle_manufacts">
                                <strong><% errors.vehicle_manufacts[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Nhóm khách hàng <span
                                    class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <select class="select2 form-control" name="customer_group_id[]"
                                    ng-class="{'is-invalid': errors && errors.customer_group_id}"
                                    ng-model="customer.groups" multiple>
                                    @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                    @endforeach
                                </select>
                                @if (Auth::user()->can('Nhóm khách hàng'))
                                <span class="input-group-btn">
                                    <button class="btn btn-addon" type="button" data-toggle="modal"
                                        data-target="#createCustomerGroup"><i class="fa fa-plus"></i></button>
                                </span>
                                @endIf
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.groups">
                                <strong><% errors.groups[0] %></strong>
                            </span>
                        </div>
                    </div>

                </div>
                {{-- <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Cách tính lãi </label>
                            <select class="select2-dynamic form-control" ng-class="{'is-invalid': errors && errors.type_calculate_interest}"
                                    ng-model="customer.type_calculate_interest">
                                <option value="">Chọn cách tính lãi</option>
                                <option ng-repeat="type in type_calculate_interests" ng-value="type.id" ng-selected="customer.type_calculate_interest == type.id">
                                    <% type.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type_calculate_interest">
                                <strong><% errors.type_calculate_interest[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hạn mức công nợ tính lãi</label>
                            <input type="text" class="form-control" ng-model="customer.limit_interest_bearing_debt" />
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.limit_interest_bearing_debt">
                                <strong><% errors.limit_interest_bearing_debt[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Hạn mức công nợ xuất hàng </label>
                            <input type="text" class="form-control" ng-model="customer.limit_export_debt" />
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.limit_export_debt">
                                <strong><% errors.limit_export_debt[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div> --}}
                <div ng-if="!customer.customer_type || customer.customer_type == 1">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label d-block">Căn cước công dân</label>
                                <input class="form-control"
                                    ng-class="{'is-invalid': errors && errors.identity_card_number}" type="text"
                                    ng-model="customer.identity_card_number" />
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.identity_card_number">
                                    <strong><% errors.identity_card_number[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Ngày cấp</label>
                                <div class="input-group mb-0">
                                    <input class="form-control date-model date"
                                           ng-class="{'is-invalid': errors && errors.grant_date}" type="text"
                                           data-model="customer.grant_date" />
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
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.grant_location}" type="text" ng-model="customer.grant_location">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.grant_location">
                                        <strong><% errors.grant_location[0] %></strong>
                                    </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Tên đơn vị</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control"
                                       ng-class="{'is-invalid': errors && errors.gara_name}" type="text"
                                       ng-model="customer.gara_name">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors.gara_name">
                                    <strong><% errors.gara_name[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.phones">
                                <strong><% errors.phones[0] %></strong>
                            </span>
                            <div class="row">
                                <div class="col-md-4" ng-repeat="phone in customer.phones track by $index">
                                    <div class="form-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control telephone-input"
                                                ng-class="{'is-invalid': errors && errors['phones.' + $index]}"
                                                type="text" ng-model="customer.phones[$index]">
                                            <span class="input-group-btn">
                                                <button class="btn btn-addon text-danger" type="button"
                                                    ng-disabled="customer.phones.length == 1"
                                                    ng-click="customer.removePhone($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['phones.' + $index][0]">
                                            <strong><% errors['phones.' + $index][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <button type="button" class="btn btn-primary mb-2" title="Thêm số điện thoại"
                                        ng-click="customer.addPhone()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Email</label> <span class="help">VD:
                                    "mail@domain.com"</span>
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.email}"
                                    type="text" ng-model="customer.email">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.email">
                                    <strong><% errors.email[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Website</label>
                                <span class="help">VD: "https://domain.com"</span>
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.website}"
                                    type="text" ng-model="customer.website">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.website">
                                    <strong><% errors.website[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label d-block">Sinh nhật</label>
                                <input class="form-control date-model date"
                                    ng-class="{'is-invalid': errors && errors.date_of_birth}" type="text"
                                    data-model="customer.date_of_birth" />
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.date_of_birth">
                                    <strong><% errors.date_of_birth[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4" ng-if="edit">
                            <div class="form-group">
                                <label class="form-label">Nhân viên phụ trách đại lý</label>
                                <select class="form-control select2" ng-class="{'is-invalid': errors && errors.employee_agent_id}" ng-model="customer.employee_agent_id">
                                    <option ng-selected="!customer.employee_agent_id">Chọn nhân viên</option>
                                    <option ng-value="e.id" ng-repeat="e in employees" ng-selected="customer.employee_agent_id == e.id">
                                        <% e.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.employee_agent_id">
                                    <strong><% errors.employee_agent_id[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-4" ng-if="edit">
                            <div class="form-group">
                                <label class="form-label">Cấp đại lý</label>
                                <select class="form-control select2" ng-class="{'is-invalid': errors && errors.level_agent}" ng-model="customer.level_agent">
                                    <option ng-selected="!customer.level_agent">Chọn cấp</option>
                                    <option ng-value="1" ng-selected="customer.level_agent == 1">Cấp 1</option>
                                    <option ng-value="2" ng-selected="customer.level_agent == 2">Cấp 2</option>
                                    <option ng-value="3" ng-selected="customer.level_agent == 3">Cấp 3</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.level_agent">
                                    <strong><% errors.level_agent[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label"><b>Địa chỉ khách hàng</b></label>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="text-center v-align-middle w-200">Quốc gia <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Tỉnh/Thành phố <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Phường/Xã/Thị trấn <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Đường phố/ Thôn/ Xóm/ Tổ</th>
                                        <th class="text-center v-align-middle">Số nhà</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-change="getProvinces(customer.nation_id, customer, '#province_id')" name="nation_id"
                                                ng-class="{'is-invalid': errors && errors.nation_id}"
                                                ng-model="customer.nation_id">
                                                <option value="">Chọn quốc gia</option>
                                                <option ng-repeat="nation in nations" ng-value="nation.id"
                                                    ng-selected="customer.nation_id == nation.id">
                                                    <% nation.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors.nation_id">
                                                <strong><% errors.nation_id[0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-change="getDistricts(customer.province_id, customer, '#district_id')" name="province_id"
                                                ng-class="{'is-invalid': errors && errors.province_id}" id="province_id"
                                                ng-model="customer.province_id">
                                                <option value="">Chọn tỉnh/thành phố</option>
                                                <option ng-repeat="province in provinces[customer.nation_id]"
                                                    ng-value="province.id"
                                                    ng-selected="customer.province_id == province.id">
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
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-change="getWards(customer.district_id, customer, '#ward_id')" name="district_id"
                                                ng-class="{'is-invalid': errors && errors.district_id}" id="district_id"
                                                ng-model="customer.district_id">
                                                <option value="">Chọn quận/huyện</option>
                                                <option ng-repeat="district in districts[customer.province_id]"
                                                    ng-value="district.id"
                                                    ng-selected="customer.district_id == district.id">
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
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control" name="ward_id"
                                                ng-change="getHamlets(customer.ward_id, customer, '#hamlet_id')"
                                                ng-class="{'is-invalid': errors && errors.ward_id}"
                                                ng-model="customer.ward_id" id="ward_id">
                                                <option value="">Chọn phường/xã/thị trấn</option>
                                                <option ng-repeat="ward in wards[customer.district_id]" ng-value="ward.id"
                                                    ng-selected="customer.ward_id == ward.id">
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
                                        </td>
                                        <td>
                                            <div class="input-group mb-0">
                                                <select class="select2-dynamic form-control" name="hamlet_id"
                                                    ng-class="{'is-invalid': errors && errors.hamlet_id}"
                                                    ng-model="customer.hamlet_id" id="hamlet_id">
                                                    <option value="">Chọn đường phố/thôn/xóm/tổ</option>
                                                    <option ng-repeat="hamlet in hamlets[customer.ward_id]"
                                                        ng-value="hamlet.id" ng-selected="customer.hamlet_id == hamlet.id">
                                                        <% hamlet.name %>
                                                    </option>
                                                    <option ng-if="data_loading.hamlet" disabled>
                                                        Đang tải...
                                                    </option>
                                                </select>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-addon" type="button"
                                                        ng-click="createHamletModal(customer)" ng-disabled="!canCreateHamlet(customer)"><i
                                                            class="fa fa-plus"></i></button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors.hamlet_id">
                                                <strong><% errors.hamlet_id[0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control"
                                                ng-class="{'is-invalid': errors && errors.apartment_number}"
                                                ng-model="customer.apartment_number">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors.apartment_number">
                                                <strong><% errors.apartment_number[0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label"><b>Tài khoản cá nhân</b></label>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">Số tài khoản</th>
                                        <th class="text-center v-align-middle">Chủ tài khoản</th>
                                        <th class="text-center v-align-middle form-group">Ngân hàng <span class="help">VD: "Ngân hàng
                                            TMCP Ngoại thương Việt Nam"</span></th>
                                        <th class="text-center v-align-middle">Tỉnh/Thành phố</th>
                                        <th class="text-center v-align-middle form-group">Chi nhánh <span class="help">VD: "Cầu
                                            Giấy"</span></th>
                                        <th class="text-center v-align-middle">
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="addCustomerAccount()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="account in customer.customer_accounts track by $index">
                                        <td>
                                            <input class="form-control"
                                                ng-class="{'is-invalid': errors && errors.account_number}" type="text"
                                                ng-model="account.account_number">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.account_number']">
                                                <strong><% errors['customer_accounts.' + $index + '.account_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control uppercase"
                                                ng-class="{'is-invalid': errors && errors.account_name}" type="text"
                                                ng-model="account.account_name">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.account_name']">
                                                <strong><% errors['customer_accounts.' + $index + '.account_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            {{-- <input class="form-control uppercase"
                                                ng-class="{'is-invalid': errors && errors.bank_name}" type="text"
                                                ng-model="account.bank_name"> --}}
                                            <select class="select2-dynamic form-control"
                                                ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name']}"
                                                ng-model="account.bank_id" ng-change="getBankBranches(account)">
                                                <option value="" ng-selected="!account.bank_id">Chọn ngân hàng</option>
                                                <option ng-repeat="bank in banks" ng-value="bank.id"
                                                    ng-selected="account.bank_id == bank.id">
                                                    <% bank.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.bank_name']">
                                                <strong><% errors['customer_accounts.' + $index + '.bank_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                                ng-model="account.bank_province_id" ng-change="getBankBranches(account)">
                                                <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                    phố</option>
                                                <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                    ng-selected="account.bank_province_id == province.id">
                                                    <% province.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.bank_province_id']">
                                                <strong><% errors['customer_accounts.' + $index + '.bank_province_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            {{-- <input class="form-control"
                                                ng-class="{'is-invalid': errors && errors.bank_branch}" type="text"
                                                ng-model="account.bank_branch"> --}}
                                            <select class="select2-dynamic form-control bank-branch-select"
                                                ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_branch']}"
                                                ng-model="account.bank_branch_id" ng-change="getBankBranches(account)">
                                                <option value="" ng-selected="!account.bank_branch_id">Chọn chi nhánh</option>
                                                <option ng-repeat="bank in account.bank_branches" ng-value="bank.id"
                                                    ng-selected="account.bank_branch_id == bank.id">
                                                    <% bank.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.bank_branch']">
                                                <strong><% errors['customer_accounts.' + $index + '.bank_branch'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-link text-danger" type="button"
                                                ng-click="removeCustomerAccount($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!customer.customer_accounts || !customer.customer_accounts.length">
                                        <td class="p-2" colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>


                <div ng-if="customer.customer_type == 2">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label d-block">Tên viết tắt</label>
                                <input class="form-control"
                                    ng-class="{'is-invalid': errors && errors.short_name}" type="text"
                                    ng-model="customer.short_name" />
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.short_name">
                                    <strong><% errors.short_name[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label d-block">Công ty mẹ </label>
                                <select class="select2-dynamic form-control" ng-model="customer.parent_id">
                                    <option value="" ng-selected="!customer.parent_id">Chọn công ty mẹ</option>
                                    <option ng-repeat="c in parents" value="<% c.id %>" ng-selected="c.id == customer.parent_id">
                                        <% c.fullname %> - <% c.tax_code %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.parent_id">
                                    <strong><% errors.parent_id[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label d-block">Mã số thuế <span
                                        class="text-danger" ng-if="!customer.parent_id">(*)</span></label>
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.tax_code}"
                                    type="text" ng-model="customer.tax_code"/>
                                <!-- <input class="form-control" disabled type="text"
                                    ng-value="getTaxCode(customer)" ng-if="customer.parent_id"/> -->
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.tax_code">
                                    <strong><% errors.tax_code[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Email</label> <span class="help">VD:
                                    "mail@domain.com"</span>
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.email}"
                                    type="text" ng-model="customer.email">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.email">
                                    <strong><% errors.email[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại bàn</label>
                                <input class="form-control telephone-input"
                                    ng-class="{'is-invalid': errors && errors.mobile}" type="text"
                                    ng-model="customer.mobile">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.mobile">
                                    <strong><% errors.mobile[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="form-label">Website</label> <span class="help">VD:
                                    "https://domain.com"</span>
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.website}"
                                    type="text" ng-model="customer.website">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.website">
                                    <strong><% errors.website[0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label d-block">Địa chỉ xuất hóa đơn <span
                                        class="text-danger">(*)</span></label>
                                <input class="form-control"
                                    ng-class="{'is-invalid': errors && errors.invoice_export_address}"
                                    type="text" ng-model="customer.invoice_export_address">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.invoice_export_address">
                                    <strong><% errors.invoice_export_address[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="edit">
                            <div class="form-group">
                                <label class="form-label">Nhân viên phụ trách đại lý</label>
                                <select class="form-control select2" ng-class="{'is-invalid': errors && errors.employee_agent_id}" ng-model="customer.employee_agent_id">
                                    <option ng-selected="!customer.employee_agent_id">Chọn nhân viên</option>
                                    <option ng-value="e.id" ng-repeat="e in employees" ng-selected="customer.employee_agent_id == e.id">
                                        <% e.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.employee_agent_id">
                                    <strong><% errors.employee_agent_id[0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3" ng-if="edit">
                            <div class="form-group">
                                <label class="form-label">Cấp đại lý</label>
                                <select class="form-control select2" ng-class="{'is-invalid': errors && errors.level_agent}" ng-model="customer.level_agent">
                                    <option ng-selected="!customer.level_agent">Chọn cấp</option>
                                    <option ng-value="1" ng-selected="customer.level_agent == 1">Cấp 1</option>
                                    <option ng-value="2" ng-selected="customer.level_agent == 2">Cấp 2</option>
                                    <option ng-value="3" ng-selected="customer.level_agent == 3">Cấp 3</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.level_agent">
                                    <strong><% errors.level_agent[0] %></strong>
                                </span>
                            </div>
                        </div>

                        {{-- <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Fax</label>
                                <input class="form-control" ng-class="{'is-invalid': errors && errors.fax}"
                                    type="text" ng-model="customer.fax">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.fax">
                                    <strong><% errors.fax[0] %></strong>
                                </span>
                            </div>
                        </div> --}}
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label"><b>Người đại diện </b> <span
                                    class="text-danger">(*)</span></label>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">Tên người đại diện</th>
                                        <th class="text-center v-align-middle">Chức vụ</th>
                                        <th class="text-center v-align-middle">
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="addDeputy()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="deputy in customer.deputies track by $index">
                                        <td>
                                            <input class="form-control uppercase"
                                                ng-class="{'is-invalid': errors && errors['deputies.' + $index + '.name']}"
                                                type="text" ng-model="deputy.name">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['deputies.' + $index + '.name']">
                                                <strong><% errors['deputies.' + $index + '.name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control"
                                                ng-class="{'is-invalid': errors && errors['deputies.' + $index + '.role']}"
                                                type="text" ng-model="deputy.role">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['deputies.' + $index + '.role']">
                                                <strong><% errors['deputies.' + $index + '.role'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-link text-danger" type="button"
                                                ng-click="removeDeputy($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!customer.deputies || !customer.deputies.length">
                                        <td class="p-2" colspan="3">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.deputies">
                                <strong><% errors.deputies[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label"><b>Địa chỉ công ty</b></label>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="text-center v-align-middle w-200">Quốc gia <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Tỉnh/Thành phố <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Phường/Xã/Thị trấn <span class="text-danger">(*)</span></th>
                                        <th class="text-center v-align-middle w-200">Đường phố/ Thôn/ Xóm/ Tổ</th>
                                        <th class="text-center v-align-middle">Số nhà</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-change="getProvinces(customer.nation_id, customer, '#province_id')" name="nation_id"
                                                ng-class="{'is-invalid': errors && errors.nation_id}"
                                                ng-model="customer.nation_id">
                                                <option value="">Chọn quốc gia</option>
                                                <option ng-repeat="nation in nations" ng-value="nation.id"
                                                    ng-selected="customer.nation_id == nation.id">
                                                    <% nation.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors.nation_id">
                                                <strong><% errors.nation_id[0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-change="getDistricts(customer.province_id, customer, '#district_id')" name="province_id"
                                                ng-class="{'is-invalid': errors && errors.province_id}" id="province_id"
                                                ng-model="customer.province_id">
                                                <option value="">Chọn tỉnh/thành phố</option>
                                                <option ng-repeat="province in provinces[customer.nation_id]"
                                                    ng-value="province.id"
                                                    ng-selected="customer.province_id == province.id">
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
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-change="getWards(customer.district_id, customer, '#ward_id')" name="district_id"
                                                ng-class="{'is-invalid': errors && errors.district_id}" id="district_id"
                                                ng-model="customer.district_id">
                                                <option value="">Chọn quận/huyện</option>
                                                <option ng-repeat="district in districts[customer.province_id]"
                                                    ng-value="district.id"
                                                    ng-selected="customer.district_id == district.id">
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
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control" name="ward_id"
                                                ng-change="getHamlets(customer.ward_id, customer, '#hamlet_id')"
                                                ng-class="{'is-invalid': errors && errors.ward_id}"
                                                ng-model="customer.ward_id" id="ward_id">
                                                <option value="">Chọn phường/xã/thị trấn</option>
                                                <option ng-repeat="ward in wards[customer.district_id]" ng-value="ward.id"
                                                    ng-selected="customer.ward_id == ward.id">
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
                                        </td>
                                        <td>
                                            <div class="input-group mb-0">
                                                <select class="select2-dynamic form-control" name="hamlet_id"
                                                    ng-class="{'is-invalid': errors && errors.hamlet_id}"
                                                    ng-model="customer.hamlet_id" id="hamlet_id">
                                                    <option value="">Chọn đường phố/thôn/xóm/tổ</option>
                                                    <option ng-repeat="hamlet in hamlets[customer.ward_id]"
                                                        ng-value="hamlet.id" ng-selected="customer.hamlet_id == hamlet.id">
                                                        <% hamlet.name %>
                                                    </option>
                                                    <option ng-if="data_loading.hamlet" disabled>
                                                        Đang tải...
                                                    </option>
                                                </select>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-addon" type="button"
                                                        ng-click="createHamletModal(customer)" ng-disabled="!canCreateHamlet(customer)"><i
                                                            class="fa fa-plus"></i></button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors.hamlet_id">
                                                <strong><% errors.hamlet_id[0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control"
                                                ng-class="{'is-invalid': errors && errors.apartment_number}"
                                                ng-model="customer.apartment_number">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors.apartment_number">
                                                <strong><% errors.apartment_number[0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label"><b>Tài khoản công ty</b></label>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">Số tài khoản công ty</th>
                                        <th class="text-center v-align-middle">Chủ tài khoản</th>
                                        <th class="text-center v-align-middle form-group">Ngân hàng <span class="help">VD: "Ngân hàng
                                            TMCP Ngoại thương Việt Nam"</span></th>
                                        <th class="text-center v-align-middle">Tỉnh/Thành phố</th>
                                        <th class="text-center v-align-middle form-group">Chi nhánh <span class="help">VD: "Cầu
                                            Giấy"</span></th>
                                        <th class="text-center v-align-middle">
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="addCustomerAccount()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="account in customer.customer_accounts track by $index">
                                        <td>
                                            <input class="form-control"
                                                ng-class="{'is-invalid': errors && errors.account_number}" type="text"
                                                ng-model="account.account_number">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.account_number']">
                                                <strong><% errors['customer_accounts.' + $index + '.account_number'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control uppercase"
                                                ng-class="{'is-invalid': errors && errors.account_name}" type="text"
                                                ng-model="account.account_name">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.account_name']">
                                                <strong><% errors['customer_accounts.' + $index + '.account_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            {{-- <input class="form-control uppercase"
                                                ng-class="{'is-invalid': errors && errors.bank_name}" type="text"
                                                ng-model="account.bank_name" ng-if="account.bank_name && !account.bank_id"> --}}
                                            <select class="select2-dynamic form-control"
                                                ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name']}"
                                                ng-model="account.bank_id" ng-change="getBankBranches(account)">
                                                <option value="" ng-selected="!account.bank_id">Chọn ngân hàng</option>
                                                <option ng-repeat="bank in banks" ng-value="bank.id"
                                                    ng-selected="account.bank_id == bank.id">
                                                    <% bank.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.bank_name']">
                                                <strong><% errors['customer_accounts.' + $index + '.bank_name'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <select class="select2-dynamic form-control"
                                                ng-class="{'is-invalid': errors && errors.bank_province_id}"
                                                ng-model="account.bank_province_id" ng-change="getBankBranches(account)">
                                                <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                    phố</option>
                                                <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                    ng-selected="account.bank_province_id == province.id">
                                                    <% province.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.bank_province_id']">
                                                <strong><% errors['customer_accounts.' + $index + '.bank_province_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            {{-- <input class="form-control"
                                                ng-class="{'is-invalid': errors && errors.bank_branch}" type="text"
                                                ng-model="account.bank_branch"> --}}
                                            <select class="select2-dynamic form-control bank-branch-select"
                                                ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_branch']}"
                                                ng-model="account.bank_branch_id" ng-change="getBankBranches(account)">
                                                <option value="" ng-selected="!account.bank_branch_id">Chọn chi nhánh</option>
                                                <option ng-repeat="bank in account.bank_branches" ng-value="bank.id"
                                                    ng-selected="account.bank_branch_id == bank.id">
                                                    <% bank.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['customer_accounts.' + $index + '.bank_branch']">
                                                <strong><% errors['customer_accounts.' + $index + '.bank_branch'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-link text-danger" type="button"
                                                ng-click="removeCustomerAccount($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-if="!customer.customer_accounts || !customer.customer_accounts.length">
                                        <td class="p-2" colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" rows="5" ng-model="customer.note"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="customer.customer_type == 2">
            <div class="card-header">
                <h4>Người liên hệ <span class="text-danger">(*)</span></h4>
            </div>

            <div class="card-block">
                <div ng-if="!customer.contacts || !customer.contacts.length" class="mb-2">
                    Chưa có người liên hệ
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.contacts">
                    <strong><% errors.contacts[0] %></strong>
                </span>
                <div ng-if="customer.contacts && customer.contacts.length">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">Tên</th>
                                <th class="text-center v-align-middle">Số điện thoại</th>
                                <th class="text-center v-align-middle">Chức vụ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="contact in customer.contacts track by $index">
                                <td>
                                    <% contact.fullname %>
                                </td>
                                <td>
                                    <% contact.phones.join(", ") %>
                                </td>
                                <td>
                                    <% contact.role %>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="border p-2 my-2" ng-repeat="(index, contact) in customer.contacts">
                        <div class="d-flex">
                            <label class="form-label mr-auto mb-0"><b>Người liên hệ <% $index + 1 %></b></label>
                            <button class="btn btn-link text-danger" ng-if="customer.contacts.length > 1"
                                ng-click="removeContact($index)"><i class="fa fa-times"></i></button>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Họ tên <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.fullname']}"
                                        type="text" ng-model="contact.fullname">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.fullname']">
                                        <strong><% errors['contacts.' + $index + '.fullname'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Chức vụ <span
                                            class="text-danger">(*)</span></label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.role']}"
                                        type="text" ng-model="contact.role">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.role']">
                                        <strong><% errors['contacts.' + $index + '.role'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Sinh nhật</label>
                                    <input class="form-control date-model date"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.date_of_birth']}"
                                        type="text" data-model="customer.contacts.<% $index %>.date_of_birth">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.date_of_birth']">
                                        <strong><% errors['contacts.' + $index + '.date_of_birth'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.email']}"
                                        type="text" ng-model="contact.email">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.email']">
                                        <strong><% errors['contacts.' + $index + '.email'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="row" style="align-items: flex-end">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">CCCD/CMND</label>
                                    <input class="form-control"
                                        ng-class="{'is-invalid': errors && errors['contacts.' + $index + '.identity_card_number']}"
                                        type="text" ng-model="contact.identity_card_number">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.identity_card_number']">
                                        <strong><% errors['contacts.' + $index + '.identity_card_number'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-repeat="phone in contact.phones track by $index">
                                <div class="form-group">
                                    <label class="form-label" ng-if="$index == 0">Số điện thoại <span class="text-danger">(*)</span></label>
                                    <span ng-if="$index == 0" class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['contacts.' + $index + '.phones']">
                                        <strong><% errors['contacts.' + $index + '.phones'][0] %></strong>
                                    </span>
                                    <div class="input-group mb-0">
                                        <input class="form-control telephone-input"
                                            ng-class="{'is-invalid': errors && errors['contacts.' + $parent.$index + '.phones.' + $index]}"
                                            type="text" ng-model="contact.phones[$index]">
                                        <span class="input-group-btn">
                                            <button class="btn btn-addon text-danger" type="button"
                                                ng-click="removePhone(contact, $index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['contacts.' + $parent.$index + '.phones.' + $index][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-primary" style="margin-bottom: 1.25em" title="Thêm số điện thoại"
                                    ng-click="addPhone(contact)">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="form-label"><b>Tài khoản cá nhân</b></label>
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                                <tr>
                                                    <th class="text-center v-align-middle">Số tài khoản</th>
                                                    <th class="text-center v-align-middle">Chủ tài khoản</th>
                                                    <th class="text-center v-align-middle">Ngân hàng </th>
                                                    <th class="text-center v-align-middle">Tỉnh/Thành phố</th>
                                                    <th class="text-center v-align-middle">Chi nhánh</th>
                                                    <th class="text-center v-align-middle">
                                                        <button class="btn btn-link text-success p-0" type="button"
                                                            ng-click="addContactCustomerAccount(contact)">
                                                            <i class="fa fa-plus"></i>
                                                        </button>
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr ng-repeat="(accountIndex, account) in contact.customer_contact_accounts">
                                                    <td>
                                                        <input class="form-control"
                                                            ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_number']}" type="text"
                                                            ng-model="account.account_number">
                                                        <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_number']">
                                                            <strong><% errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_number'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input class="form-control uppercase"
                                                            ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_name']}" type="text"
                                                            ng-model="account.account_name">
                                                        <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_name']">
                                                            <strong><% errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_name'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input class="form-control uppercase"
                                                            ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name']}" type="text"
                                                            ng-model="account.bank_name">
                                                        <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name']">
                                                            <strong><% errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <select class="select2-dynamic form-control"
                                                            ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_province_id']}"
                                                            ng-model="account.bank_province_id">
                                                            <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                                phố</option>
                                                            <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                                ng-selected="account.bank_province_id == province.id">
                                                                <% province.name %>
                                                            </option>
                                                        </select>
                                                        <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_province_id']">
                                                            <strong><% errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_province_id'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <input class="form-control"
                                                            ng-class="{'is-invalid': errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_branch']}" type="text"
                                                            ng-model="account.bank_branch">
                                                        <span class="invalid-feedback d-block" role="alert"
                                                            ng-if="errors && errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_branch']">
                                                            <strong><% errors['contacts.' + $index + '.customer_accounts.' + accountIndex + '.bank_branch'][0] %></strong>
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <button class="btn btn-link text-danger" type="button"
                                                            ng-click="removeContactCustomerAccount(index, accountIndex)">
                                                            <i class="fa fa-minus"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                <tr ng-if="!contact.customer_contact_accounts || !contact.customer_contact_accounts.length">
                                                    <td class="p-2" colspan="6">Chưa có dữ liệu</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button class="btn btn-primary btn-sm my-1" type="button" ng-click="addContact()">
                    <i class="fa fa-plus"></i> Thêm người liên hệ
                </button>
            </div>
        </div>

        <div class="card" ng-if="customer.id">
            <div class="card-header">
                <h4>Địa chỉ giao hàng <span class="text-danger"></span></h4>
            </div>

            <div class="card-block">
                <div ng-if="!customer.delivery_places || !customer.delivery_places.length" class="mb-2">
                    Chưa có địa chỉ giao hàng
                </div>
                <div ng-if="customer.delivery_places && customer.delivery_places.length">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle">Địa chỉ</th>
                                <th class="text-center v-align-middle">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="place in customer.delivery_places track by $index">
                                <td class="text-center">
                                    <% $index + 1 %>
                                </td>
                                <td>
                                    <% place.address %>
                                </td>
                                <td>
                                <a href="javascript:void(0)" title="Sửa địa chỉ"
                                    ng-click="editDeliveryPlaceModal(customer, place, null)" class="btn btn-mini btn-primary">
                                    <i class="fa fa-pencil"></i>
                                </a>
                                <a href="javascript:void(0)" title="Xóa địa chỉ"
                                    ng-click="removeDeliveryPlace(customer, place)" class="btn btn-mini btn-danger">
                                    <i class="fa fa-trash"></i>
                                </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <button class="btn btn-primary btn-sm my-1" type="button" ng-click="createDeliveryPlaceModal(customer, null)">
                    <i class="fa fa-plus"></i> Thêm địa chỉ giao hàng
                </button>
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
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(true)" ng-disabled="loading">
        <i ng-if="!loading" class="fa fa-save"></i>
        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        Lưu và Làm tiếp
    </button>
    <a href="{{ route('customerIndex') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
@include('partials.modals.deliveryPlace')
@include('partials.customers.createHamletModal.modal')
<script>
	var table;
</script>
