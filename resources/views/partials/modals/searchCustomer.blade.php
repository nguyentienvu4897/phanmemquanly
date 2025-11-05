<style>
    #search-customer-table_wrapper .row:first-child {
        display: none;
    }
    #search-customer-table tbody tr {
        cursor: pointer;
    }
    #search-customer-table-personal_wrapper .row:first-child {
        display: none;
    }
    #search-customer-table-personal tbody tr {
        cursor: pointer;
    }
</style>
<div class="modal fade customers" id="searchCustomer" tabindex="-1" role="dialog" aria-labelledby="searchCustomerLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="myModalLabel" class="semi-bold">Tìm kiếm khách hàng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active customer-tab" data-toggle="tab" href="#to_chuc" role="tab"
                            aria-expanded="true">Tổ chức</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link customer-tab" data-toggle="tab" href="#ca_nhan" role="tab"
                            aria-expanded="false" ng-click="submitSearchCustomerPersonal()">Cá nhân</a>
                    </li>
                    <li class="nav-item ml-auto">
                        <button type="button" class="btn btn-info" ng-click="showCustomerForm()" ng-if="!hideCreateCustomer">
                            <i class="fa fa-plus"></i> Thêm mới
                        </button>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="to_chuc">
                        <div class="row mb-2">
                            <div class="col-md-2">
                                <select class="select2-modal-search-customer form-control"
                                    ng-model="searchCustomer.nation_id"
                                    ng-change="getProvinces(searchCustomer.nation_id, searchCustomer, '#search_province')"
                                    ng-disabled="searchCustomer.disabled"
                                    >
                                    <option value="">Quốc gia</option>
                                    <option ng-repeat="nation in nations" value="<% nation.id %>" ng-selected="searchCustomer.nation_id == nation.id"><% nation.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="select2-modal-search-customer form-control"
                                    ng-model="searchCustomer.province_id" id="search_province" ng-disabled="searchCustomer.disabled">
                                    <option value="">Tỉnh/Thành phố</option>
                                    <option ng-repeat="province in provinces[searchCustomer.nation_id]" value="<% province.id %>" ng-selected="searchCustomer.province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <input class="form-control" placeholder="Tên, mã KH" type="text"
                                    ng-model="searchCustomer.keyword" ng-keyup="$event.keyCode === 13 && submitSearchCustomer()">
                            </div>
                            <div class="col-md-2">
                                <input class="form-control" placeholder="Tên viết tắt" type="text"
                                    ng-model="searchCustomer.short_name" ng-keyup="$event.keyCode === 13 && submitSearchCustomer()">
                            </div>
                            <div class="col-md-2">
                                <input class="form-control" placeholder="Mã số thuế" type="text"
                                    ng-model="searchCustomer.tax_code" ng-keyup="$event.keyCode === 13 && submitSearchCustomer()">
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-info h-100" ng-click="submitSearchCustomer()">
                                    <i class="fa fa-search"></i>
                                </button>
                                <button type="button" class="btn btn-success h-100" ng-click="resetSearchCustomer()">
                                    <i class="fa fa-refresh"></i>
                                </button>
                            </div>
                        </div>
                        <table class="table table-bordered no-more-tables table-head-border hover" id="search-customer-table">
                            <thead>
                                <tr>
                                    <th class="text-center v-align-middle">STT</th>
									<th class="text-center v-align-middle">Mã khách</th>
                                    <th class="text-center v-align-middle">Tên khách hàng</th>
                                    <th class="text-center v-align-middle">Tên viết tắt</th>
                                    <th class="text-center v-align-middle">Mã số thuế</th>
                                    <th class="text-center v-align-middle">Địa chỉ</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                    <div class="tab-pane p-0" id="ca_nhan">
                        <div class="row mb-2">
                            <div class="col-md-3">
                                <input class="form-control" placeholder="Số điện thoại" type="text"
                                    ng-model="searchCustomerPersonal.phone" ng-keyup="$event.keyCode === 13 && submitSearchCustomerPersonal()">
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-info h-100" ng-click="submitSearchCustomerPersonal()">
                                    <i class="fa fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <table class="table table-bordered no-more-tables table-head-border hover" id="search-customer-table-personal">
                            <thead>
                                <tr>
                                    <th class="text-center v-align-middle">STT</th>
									<th class="text-center v-align-middle">Mã khách</th>
                                    <th class="text-center v-align-middle">Tên khách hàng</th>
                                    <th class="text-center v-align-middle">Số điện thoại</th>
                                    <th class="text-center v-align-middle">Địa chỉ</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="createCustomer" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-full">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="myModalLabel" class="semi-bold">Thêm khách hàng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin khách hàng</h4>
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
                                            <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                                            <input class="form-control uppercase"
                                                ng-class="{'is-invalid': customer_errors && customer_errors.fullname}" type="text"
                                                ng-model="customer.fullname">
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="customer_errors && customer_errors.fullname">
                                                <strong><% customer_errors.fullname[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label class="form-label">Đối tượng <span class="text-danger">(*)</span></label>
                                            <select class="select2-modal-create-customer form-control"
                                                ng-class="{'is-invalid': customer_errors && customer_errors.customer_type}"
                                                ng-model="customer.customer_type">
                                                <option value="">Chọn đối tượng</option>
                                                <option value="1">Cá nhân</option>
                                                <option value="2">Tổ chức</option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="customer_errors && customer_errors.customer_type">
                                                <strong><% customer_errors.customer_type[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Hãng xe <span
                                                    class="text-danger" ng-if="customer.is_manufacturer">(*)</span></label>
                                            <div class="input-group mb-0">
                                                <select class="select2-modal-create-customer-multiple form-control" name="vehicle_manufact_id[]"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.vehicle_manufact_id}"
                                                    ng-model="customer.vehicle_manufacts" multiple>
                                                    @foreach(\App\Model\Common\VehicleManufact::getForSelect() as $vehicleManufact)
                                                    <option value="{{ $vehicleManufact->id }}">{{ $vehicleManufact->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="customer_errors && customer_errors.vehicle_manufacts">
                                                <strong><% customer_errors.vehicle_manufacts[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Nhóm khách hàng <span
                                                    class="text-danger">(*)</span></label>
                                            <div class="input-group mb-0">
                                                <select class="select2-modal-create-customer-multiple form-control" name="customer_group_id[]"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.customer_group_id}"
                                                    ng-model="customer.groups" multiple>
                                                    @foreach(\App\Model\Sale\CustomerGroup::getForSelect() as $group)
                                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="customer_errors && customer_errors.customer_group_id">
                                                <strong><% customer_errors.customer_group_id[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div ng-if="!customer.customer_type || customer.customer_type == 1">
                                    <div class="row">
                                        <!-- <div class="col-md-4">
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
                                        </div> -->
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label d-block">Căn cước công dân</label>
                                                <input class="form-control"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.identity_card_number}" type="text"
                                                    ng-model="customer.identity_card_number" />
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.identity_card_number">
                                                    <strong><% customer_errors.identity_card_number[0] %></strong>
                                                </span>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Ngày cấp</label>
                                                <div class="input-group mb-0">
                                                    <input class="form-control date-model date"
                                                           ng-class="{'is-invalid': customer_errors && customer_errors.date_of_birth}" type="text"
                                                           data-model="customer.grant_date" />
                                                    <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert" ng-if="customer_errors && customer_errors.grant_date">
                                        <strong><% customer_errors.grant_date[0] %></strong>
                                    </span>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Nơi cấp</label>
                                                <input class="form-control" ng-class="{'is-invalid': customer_errors && customer_errors.grant_location}" type="text" ng-model="customer.grant_location">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="customer_errors && customer_errors.grant_location">
                                        <strong><% customer_errors.grant_location[0] %></strong>
                                    </span>
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-label">Tên đơn vị</label>
                                                <span class="text-danger">(*)</span>
                                                <input class="form-control"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.gara_name}" type="text"
                                                    ng-model="customer.gara_name">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.gara_name">
                                                    <strong><% customer_errors.gara_name[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                                            <span class="invalid-feedback d-block" role="alert"
                                                ng-if="customer_errors && customer_errors.phones">
                                                <strong><% customer_errors.phones[0] %></strong>
                                            </span>
                                            <div class="row">
                                                <div class="col-md-4" ng-repeat="phone in customer.phones track by $index">
                                                    <div class="form-group">
                                                        <div class="input-group mb-0">
                                                            <input class="form-control telephone-input"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors['phones.' + $index]}"
                                                                type="text" ng-model="customer.phones[$index]">
                                                            <span class="input-group-btn">
                                                                <button class="btn btn-addon text-danger" type="button"
                                                                    ng-disabled="customer.phones.length == 1"
                                                                    ng-click="customer.removePhone($index)">
                                                                    <i class="fa fa-minus"></i>
                                                                </button>
                                                            </span>
                                                        </div>
                                                        <span class="invalid-feedback d-block" role="alert" ng-if="customer_errors && customer_errors['phones.' + $index][0]">
                                                            <strong><% customer_errors['phones.' + $index][0] %></strong>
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
                                                <input class="form-control" ng-class="{'is-invalid': customer_errors && customer_errors.email}"
                                                    type="text" ng-model="customer.email">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.email">
                                                    <strong><% customer_errors.email[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Website</label> <span class="help">VD:
                                                    "https://domain.com"</span>
                                                <input class="form-control" ng-class="{'is-invalid': customer_errors && customer_errors.website}"
                                                    type="text" ng-model="customer.website">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.website">
                                                    <strong><% customer_errors.website[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label d-block">Sinh nhật</label>
                                                <input class="form-control date-model date"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.date_of_birth}" type="text"
                                                    data-model="date_of_birth" />
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.date_of_birth">
                                                    <strong><% customer_errors.date_of_birth[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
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
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-change="getProvinces(customer.nation_id, customer, '#province_id')" name="nation_id"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.nation_id}"
                                                                ng-model="customer.nation_id">
                                                                <option value="">Chọn quốc gia</option>
                                                                <option ng-repeat="nation in nations" ng-value="nation.id"
                                                                    ng-selected="customer.nation_id == nation.id">
                                                                    <% nation.name %>
                                                                </option>
                                                            </select>
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors.nation_id">
                                                                <strong><% customer_errors.nation_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-change="getDistricts(customer.province_id, customer, '#district_id')" name="province_id"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.province_id}" id="province_id"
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
                                                                ng-if="customer_errors && customer_errors.province_id">
                                                                <strong><% customer_errors.province_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-change="getWards(customer.district_id, customer, '#ward_id')" name="district_id"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.district_id}" id="district_id"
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
                                                                ng-if="customer_errors && customer_errors.district_id">
                                                                <strong><% customer_errors.district_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control" name="ward_id"
                                                                ng-change="getHamlets(customer.ward_id, customer, '#hamlet_id')"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.ward_id}"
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
                                                                ng-if="customer_errors && customer_errors.ward_id">
                                                                <strong><% customer_errors.ward_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="input-group mb-0">
                                                                <select class="select2-dynamic-modal form-control" name="hamlet_id"
                                                                    ng-class="{'is-invalid': customer_errors && customer_errors.hamlet_id}"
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
                                                                ng-if="customer_errors && customer_errors.hamlet_id">
                                                                <strong><% customer_errors.hamlet_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.apartment_number}"
                                                                ng-model="customer.apartment_number">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors.apartment_number">
                                                                <strong><% customer_errors.apartment_number[0] %></strong>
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
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.account_number}" type="text"
                                                                ng-model="account.account_number">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.account_number']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.account_number'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control uppercase"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.account_name}" type="text"
                                                                ng-model="account.account_name">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.account_name']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.account_name'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control uppercase"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.bank_name}" type="text"
                                                                ng-model="account.bank_name">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.bank_name']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.bank_name'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.bank_province_id}"
                                                                ng-model="account.bank_province_id">
                                                                <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                                    phố</option>
                                                                <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                                    ng-selected="account.bank_province_id == province.id">
                                                                    <% province.name %>
                                                                </option>
                                                            </select>
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.bank_province_id']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.bank_province_id'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.bank_branch}" type="text"
                                                                ng-model="account.bank_branch">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.bank_branch']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.bank_branch'][0] %></strong>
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
                                                <select class="select2-modal-create-customer form-control" ng-model="customer.parent_id">
                                                    <option value="" ng-selected="!customer.parent_id">Chọn công ty mẹ</option>
                                                    <option ng-repeat="c in parents" value="<% c.id %>" ng-selected="c.id == customer.parent_id">
                                                        <% c.fullname %> - <% c.tax_code %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.parent_id">
                                                    <strong><% customer_errors.parent_id[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label d-block">Mã số thuế <span
                                                        class="text-danger" ng-if="!customer.parent_id">(*)</span></label>
                                                <input class="form-control" ng-class="{'is-invalid': errors && errors.tax_code}"
                                                    type="text" ng-model="customer.tax_code"/>
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.tax_code">
                                                    <strong><% customer_errors.tax_code[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">Email</label> <span class="help">VD:
                                                    "mail@domain.com"</span>
                                                <input class="form-control" ng-class="{'is-invalid': customer_errors && customer_errors.email}"
                                                    type="text" ng-model="customer.email">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.email">
                                                    <strong><% customer_errors.email[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">Số điện thoại bàn</label>
                                                <input class="form-control telephone-input"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.mobile}" type="text"
                                                    ng-model="customer.mobile">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.mobile">
                                                    <strong><% customer_errors.mobile[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label class="form-label">Website</label> <span class="help">VD:
                                                    "https://domain.com"</span>
                                                <input class="form-control" ng-class="{'is-invalid': customer_errors && customer_errors.website}"
                                                    type="text" ng-model="customer.website">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.website">
                                                    <strong><% customer_errors.website[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label d-block">Địa chỉ xuất hóa đơn <span
                                                        class="text-danger">(*)</span></label>
                                                <input class="form-control"
                                                    ng-class="{'is-invalid': customer_errors && customer_errors.invoice_export_address}"
                                                    type="text" ng-model="customer.invoice_export_address">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.invoice_export_address">
                                                    <strong><% customer_errors.invoice_export_address[0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        {{-- <div class="col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Fax</label>
                                                <input class="form-control" ng-class="{'is-invalid': customer_errors && customer_errors.fax}"
                                                    type="text" ng-model="customer.fax">
                                                <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="customer_errors && customer_errors.fax">
                                                    <strong><% customer_errors.fax[0] %></strong>
                                                </span>
                                            </div>
                                        </div> --}}
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <label class="form-label">Người đại diện <span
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
                                                                ng-class="{'is-invalid': customer_errors && customer_errors['deputies.' + $index + '.name']}"
                                                                type="text" ng-model="deputy.name">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['deputies.' + $index + '.name']">
                                                                <strong><% customer_errors['deputies.' + $index + '.name'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors['deputies.' + $index + '.role']}"
                                                                type="text" ng-model="deputy.role">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['deputies.' + $index + '.role']">
                                                                <strong><% customer_errors['deputies.' + $index + '.role'][0] %></strong>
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
                                                ng-if="customer_errors && customer_errors.deputies">
                                                <strong><% customer_errors.deputies[0] %></strong>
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
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-change="getProvinces(customer.nation_id, customer, '#province_id')" name="nation_id"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.nation_id}"
                                                                ng-model="customer.nation_id">
                                                                <option value="">Chọn quốc gia</option>
                                                                <option ng-repeat="nation in nations" ng-value="nation.id"
                                                                    ng-selected="customer.nation_id == nation.id">
                                                                    <% nation.name %>
                                                                </option>
                                                            </select>
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors.nation_id">
                                                                <strong><% customer_errors.nation_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-change="getDistricts(customer.province_id, customer, '#district_id')" name="province_id"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.province_id}" id="province_id"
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
                                                                ng-if="customer_errors && customer_errors.province_id">
                                                                <strong><% customer_errors.province_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-change="getWards(customer.district_id, customer, '#ward_id')" name="district_id"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.district_id}" id="district_id"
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
                                                                ng-if="customer_errors && customer_errors.district_id">
                                                                <strong><% customer_errors.district_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control" name="ward_id"
                                                                ng-change="getHamlets(customer.ward_id, customer, '#hamlet_id')"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.ward_id}"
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
                                                                ng-if="customer_errors && customer_errors.ward_id">
                                                                <strong><% customer_errors.ward_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="input-group mb-0">
                                                                <select class="select2-dynamic-modal form-control" name="hamlet_id"
                                                                    ng-class="{'is-invalid': customer_errors && customer_errors.hamlet_id}"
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
                                                                ng-if="customer_errors && customer_errors.hamlet_id">
                                                                <strong><% customer_errors.hamlet_id[0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input type="text" class="form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.apartment_number}"
                                                                ng-model="customer.apartment_number">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors.apartment_number">
                                                                <strong><% customer_errors.apartment_number[0] %></strong>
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
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.account_number}" type="text"
                                                                ng-model="account.account_number">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.account_number']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.account_number'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control uppercase"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.account_name}" type="text"
                                                                ng-model="account.account_name">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.account_name']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.account_name'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control uppercase"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.bank_name}" type="text"
                                                                ng-model="account.bank_name">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.bank_name']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.bank_name'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <select class="select2-dynamic-modal form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.bank_province_id}"
                                                                ng-model="account.bank_province_id">
                                                                <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                                    phố</option>
                                                                <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                                    ng-selected="account.bank_province_id == province.id">
                                                                    <% province.name %>
                                                                </option>
                                                            </select>
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.bank_province_id']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.bank_province_id'][0] %></strong>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control"
                                                                ng-class="{'is-invalid': customer_errors && customer_errors.bank_branch}" type="text"
                                                                ng-model="account.bank_branch">
                                                            <span class="invalid-feedback d-block" role="alert"
                                                                ng-if="customer_errors && customer_errors['customer_accounts.' + $index + '.bank_branch']">
                                                                <strong><% customer_errors['customer_accounts.' + $index + '.bank_branch'][0] %></strong>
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
                                            <span class="invalid-feedback d-block" role="alert" ng-if="customer_errors && customer_errors.note">
                                                <strong><% customer_errors.note[0] %></strong>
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
                                <span class="invalid-feedback d-block" role="alert" ng-if="customer_errors && customer_errors.contacts">
                                    <strong><% customer_errors.contacts[0] %></strong>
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
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.fullname']}"
                                                        type="text" ng-model="contact.fullname">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.fullname']">
                                                        <strong><% customer_errors['contacts.' + $index + '.fullname'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Chức vụ <span
                                                            class="text-danger">(*)</span></label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.role']}"
                                                        type="text" ng-model="contact.role">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.role']">
                                                        <strong><% customer_errors['contacts.' + $index + '.role'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Sinh nhật</label>
                                                    <input class="form-control date-model date"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.date_of_birth']}"
                                                        type="text" data-model="customer.contacts.<% $index %>.date_of_birth">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.date_of_birth']">
                                                        <strong><% customer_errors['contacts.' + $index + '.date_of_birth'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Email</label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.email']}"
                                                        type="text" ng-model="contact.email">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.email']">
                                                        <strong><% customer_errors['contacts.' + $index + '.email'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row" style="align-items: flex-end">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">CCCD/CMND</label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.identity_card_number']}"
                                                        type="text" ng-model="contact.identity_card_number">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.identity_card_number']">
                                                        <strong><% customer_errors['contacts.' + $index + '.identity_card_number'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3" ng-repeat="phone in contact.phones track by $index">
                                                <div class="form-group">
                                                    <label class="form-label" ng-if="$index == 0">Số điện thoại <span class="text-danger">(*)</span></label>
                                                    <span ng-if="$index == 0" class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.phones']">
                                                        <strong><% customer_errors['contacts.' + $index + '.phones'][0] %></strong>
                                                    </span>
                                                    <div class="input-group mb-0">
                                                        <input class="form-control telephone-input"
                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $parent.$index + '.phones.' + $index]}"
                                                            type="text" ng-model="contact.phones[$index]">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-addon text-danger" type="button"
                                                                ng-click="removePhone(contact, $index)">
                                                                <i class="fa fa-minus"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% customer_errors['contacts.' + $parent.$index + '.phones.' + $index][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button type="button" class="btn btn-primary" style="margin-bottom: 1.25em;" title="Thêm số điện thoại"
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
                                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_number']}" type="text"
                                                                            ng-model="account.account_number">
                                                                        <span class="invalid-feedback d-block" role="alert"
                                                                            ng-if="customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_number']">
                                                                            <strong><% customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_number'][0] %></strong>
                                                                        </span>
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control uppercase"
                                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_name']}" type="text"
                                                                            ng-model="account.account_name">
                                                                        <span class="invalid-feedback d-block" role="alert"
                                                                            ng-if="customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_name']">
                                                                            <strong><% customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.account_name'][0] %></strong>
                                                                        </span>
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control uppercase"
                                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name']}" type="text"
                                                                            ng-model="account.bank_name">
                                                                        <span class="invalid-feedback d-block" role="alert"
                                                                            ng-if="customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name']">
                                                                            <strong><% customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_name'][0] %></strong>
                                                                        </span>
                                                                    </td>
                                                                    <td>
                                                                        <select class="select2-dynamic-modal form-control"
                                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_province_id']}"
                                                                            ng-model="account.bank_province_id">
                                                                            <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                                                phố</option>
                                                                            <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                                                ng-selected="account.bank_province_id == province.id">
                                                                                <% province.name %>
                                                                            </option>
                                                                        </select>
                                                                        <span class="invalid-feedback d-block" role="alert"
                                                                            ng-if="customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_province_id']">
                                                                            <strong><% customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_province_id'][0] %></strong>
                                                                        </span>
                                                                    </td>
                                                                    <td>
                                                                        <input class="form-control"
                                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_branch']}" type="text"
                                                                            ng-model="account.bank_branch">
                                                                        <span class="invalid-feedback d-block" role="alert"
                                                                            ng-if="customer_errors && customer_errors['contacts.' + index + '.customer_accounts.' + accountIndex + '.bank_branch']">
                                                                            <strong><% customer_errors['contacts.' + $index + '.customer_accounts.' + accountIndex + '.bank_branch'][0] %></strong>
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
                            {{-- <div class="card-block">
                                <div ng-if="!customer.contacts || !customer.contacts.length" class="mb-2">
                                    Chưa có người liên hệ
                                </div>
                                <span class="invalid-feedback d-block" role="alert" ng-if="customer_errors && customer_errors.contacts">
                                    <strong><% customer_errors.contacts[0] %></strong>
                                </span>
                                <div ng-if="customer.contacts && customer.contacts.length">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                            <tr>
                                                <th class="text-center v-align-middle">Tên</th>
                                                <th class="text-center v-align-middle">Số điện thoại</th>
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
                                            </tr>
                                        </tbody>
                                    </table>
                                    <div class="border p-2 my-2" ng-repeat="contact in customer.contacts">
                                        <div class="d-flex">
                                            <label class="form-label mr-auto mb-0"><b>Người liên hệ <% $index + 1 %></b></label>
                                            <button class="btn btn-link text-danger" ng-if="customer.contacts.length > 1"
                                                ng-click="removeContact($index)"><i class="fa fa-times"></i></button>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Họ tên <span
                                                            class="text-danger">(*)</span></label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.fullname']}"
                                                        type="text" ng-model="contact.fullname">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.fullname']">
                                                        <strong><% customer_errors['contacts.' + $index + '.fullname'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">CMT</label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.identity_card_number']}"
                                                        type="text" ng-model="contact.identity_card_number">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.identity_card_number']">
                                                        <strong><% customer_errors['contacts.' + $index + '.identity_card_number'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Email</label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.email']}"
                                                        type="text" ng-model="contact.email">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.email']">
                                                        <strong><% customer_errors['contacts.' + $index + '.email'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Chức vụ <span
                                                            class="text-danger">(*)</span></label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.role']}"
                                                        type="text" ng-model="contact.role">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.role']">
                                                        <strong><% customer_errors['contacts.' + $index + '.role'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Sinh nhật</label>
                                                    <input class="form-control date-model date"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.date_of_birth']}"
                                                        type="text" data-model="contacts.<% $index %>.date_of_birth">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.date_of_birth']">
                                                        <strong><% customer_errors['contacts.' + $index + '.date_of_birth'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="customer_errors && customer_errors['contacts.' + $index + '.phones']">
                                            <strong><% customer_errors['contacts.' + $index + '.phones'][0] %></strong>
                                        </span>
                                        <div class="row">
                                            <div class="col-md-4" ng-repeat="phone in contact.phones track by $index">
                                                <div class="form-group">
                                                    <div class="input-group mb-0">
                                                        <input class="form-control telephone-input"
                                                            ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $parent.$index + '.phones.' + $index]}"
                                                            type="text" ng-model="contact.phones[$index]">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-addon text-danger" type="button"
                                                                ng-click="removePhone(contact, $index)">
                                                                <i class="fa fa-minus"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% customer_errors['contacts.' + $parent.$index + '.phones.' + $index][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button" class="btn btn-primary mb-2" title="Thêm số điện thoại"
                                                    ng-click="addPhone(contact)">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Số tài khoản cá nhân</label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.account_number']}"
                                                        type="text" ng-model="contact.account_number">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.account_number']">
                                                        <strong><% customer_errors['contacts.' + $index + '.account_number'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Chủ tài khoản</label>
                                                    <input class="form-control uppercase"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.account_name']}"
                                                        type="text" ng-model="contact.account_name">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.account_name']">
                                                        <strong><% customer_errors['contacts.' + $index + '.account_name'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label class="form-label">Ngân hàng</label>
                                                    <input class="form-control uppercase"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.bank_name']}"
                                                        type="text" ng-model="contact.bank_name">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.bank_name']">
                                                        <strong><% customer_errors['contacts.' + $index + '.bank_name'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Tỉnh/Thành phố</label>
                                                    <select class="select2-modal-create-customer form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.bank_province_id']}"
                                                        ng-model="contact.bank_province_id">
                                                        <option value="" ng-selected="!contact.bank_province_id">Chọn tỉnh/thành
                                                            phố</option>
                                                        <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                            ng-selected="contact.bank_province_id == province.id">
                                                            <% province.name %>
                                                        </option>
                                                    </select>
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.bank_province_id']">
                                                        <strong><% customer_errors['contacts.' + $index + '.bank_province_id'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Chi nhánh</label>
                                                    <input class="form-control"
                                                        ng-class="{'is-invalid': customer_errors && customer_errors['contacts.' + $index + '.bank_branch']}"
                                                        type="text" ng-model="contact.bank_branch">
                                                    <span class="invalid-feedback d-block" role="alert"
                                                        ng-if="customer_errors && customer_errors['contacts.' + $index + '.bank_branch']">
                                                        <strong><% customer_errors['contacts.' + $index + '.bank_branch'][0] %></strong>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="btn btn-primary btn-sm my-1" type="button" ng-click="addContact()">
                                    <i class="fa fa-plus"></i> Thêm người liên hệ
                                </button>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success btn-cons" ng-click="createCustomer()" ng-disabled="loadingCreateCustomer">
                    <i ng-if="!loadingCreateCustomer" class="fa fa-save"></i>
                    <i ng-if="loadingCreateCustomer" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button data-dismiss="modal" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Hủy
                </button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
