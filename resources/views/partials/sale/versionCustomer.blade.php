<div class="row" ng-controller="VersionCustomer">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                            <input class="form-control" type="text" ng-model="customer.fullname">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Đối tượng <span class="text-danger">(*)</span></label>
                            <select class="select2-dynamic form-control" ng-model="customer.customer_type">
                                <option value="">Chọn đối tượng</option>
                                <option value="1">Cá nhân</option>
                                <option value="2">Tổ chức</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Nhóm khách hàng <span class="text-danger">(*)</span></label>
                            <select class="select2-dynamic form-control" ng-model="customer.customer_group_id">
                                <option value="">Chọn nhóm khách hàng</option>
                                @foreach($groups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div ng-if="!customer.customer_type || customer.customer_type == 1">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label d-block">Chứng minh thư</label>
                                <input class="form-control" type="text" ng-model="customer.identity_card_number"/>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tên đơn vị</label>
                                <input class="form-control" type="text" ng-model="customer.gara_name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                                <input class="form-control" type="text" ng-model="customer.mobile">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Email</label> <span class="help">VD: "mail@domain.com"</span>
                                <input class="form-control" type="text" ng-model="customer.email">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label d-block">Sinh nhật</label>
                                <input class="form-control date-model" type="date" data-model="date_of_birth"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-model="customer.nation_id">
                                    <option value="">Chọn quốc gia</option>
                                    <option ng-repeat="nation in nations" ng-value="nation.id" ng-selected="customer.nation_id == nation.id">
                                        <% nation.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Tỉnh/Thành phố <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-model="customer.province_id">
                                    <option value="">Chọn tỉnh/thành phố</option>
                                    <option ng-repeat="province in provinces[customer.nation_id]" ng-value="province.id" ng-selected="customer.province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-model="customer.district_id">
                                    <option value="">Chọn quận/huyện</option>
                                    <option ng-repeat="district in districts[customer.province_id]" ng-value="district.id" ng-selected="customer.district_id == district.id">
                                        <% district.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Phường/Xã/Thị trấn <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-model="customer.ward_id">
                                    <option value="">Chọn phường/xã/thị trấn</option>
                                    <option ng-repeat="ward in wards[customer.district_id]" ng-value="ward.id" ng-selected="customer.ward_id == ward.id">
                                        <% ward.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Thôn/Xóm/Tổ <span class="text-danger">(*)</span></label>
                                <div class="input-group mb-0">
                                    <select class="select2-dynamic form-control" ng-model="customer.hamlet_id">
                                        <option value="">Chọn thôn/xóm/tổ</option>
                                        <option ng-repeat="hamlet in hamlets[customer.ward_id]" ng-value="hamlet.id" ng-selected="customer.hamlet_id == hamlet.id">
                                            <% hamlet.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số nhà</label>
                                <input type="text" class="form-control" ng-model="customer.apartment_number">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Website</label> <span class="help">VD: "https://domain.com"</span>
                                <input class="form-control" type="text" ng-model="customer.website">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Số tài khoản cá nhân</label>
                                <input class="form-control" type="text" ng-model="customer.account_number">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Ngân hàng</label> <span class="help">VD: "Ngân hàng TMCP Ngoại thương Việt Nam"</span>
                                <input class="form-control" type="text" ng-model="customer.bank_name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tỉnh/Thành phố</label>
                                <select class="select2-dynamic form-control" ng-model="customer.bank_province_id">
                                    <option value="">Chọn tỉnh/thành phố</option>
                                    <option ng-repeat="province in VNProvinces" ng-value="province.id" ng-selected="customer.bank_province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Chi nhánh</label> <span class="help">VD: "Cầu Giấy"</span>
                                <input class="form-control" type="text" ng-model="customer.bank_branch">
                            </div>
                        </div>
                    </div>
                </div>

                <div ng-if="customer.customer_type == 2">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label d-block">Mã số thuế <span class="text-danger">(*)</span></label>
                                <input class="form-control" type="text" ng-model="customer.tax_code"/>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">Người đại diện <span class="text-danger">(*)</span></label>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="text-center v-align-middle">Tên người đại diện</th>
                                        <th class="text-center v-align-middle">Chức vụ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="deputy in customer.deputies track by $index">
                                    <td>
                                        <input class="form-control" type="text" ng-model="deputy.name">
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="deputy.role">
                                    </td>
                                </tr>
                                <tr ng-if="!customer.deputies || !customer.deputies.length">
                                    <td class="p-2" colspan="3">Chưa có dữ liệu</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Số tài khoản công ty</label>
                                <input class="form-control" type="text" ng-model="customer.account_number">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Ngân hàng</label> <span class="help">VD: "Ngân hàng TMCP Ngoại thương Việt Nam"</span>
                                <input class="form-control" type="text" ng-model="customer.bank_name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tỉnh/Thành phố</label>
                                <select class="select2-dynamic form-control"
                                        ng-model="customer.bank_province_id">
                                    <option value="">Chọn tỉnh/thành phố</option>
                                    <option ng-repeat="province in VNProvinces" ng-value="province.id" ng-selected="customer.bank_province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Chi nhánh</label> <span class="help">VD: "Cầu Giấy"</span>
                                <input class="form-control" type="text" ng-model="customer.bank_branch">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label d-block">Địa chỉ xuất hóa đơn <span class="text-danger">(*)</span></label>
                                <input class="form-control" type="text" ng-model="customer.invoice_export_address">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <label class="form-label"><b>Địa chỉ giao hàng</b></label>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-change="getProvinces(customer.nation_id)"
                                        ng-model="customer.nation_id">
                                    <option value="">Chọn quốc gia</option>
                                    <option ng-repeat="nation in nations" ng-value="nation.id" ng-selected="customer.nation_id == nation.id">
                                        <% nation.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Tỉnh/Thành phố <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-change="getDistricts(customer.province_id)"
                                        ng-model="customer.province_id">
                                    <option value="">Chọn tỉnh/thành phố</option>
                                    <option ng-repeat="province in provinces[customer.nation_id]" ng-value="province.id" ng-selected="customer.province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-change="getWards(customer.district_id)"
                                        ng-model="customer.district_id">
                                    <option value="">Chọn quận/huyện</option>
                                    <option ng-repeat="district in districts[customer.province_id]" ng-value="district.id" ng-selected="customer.district_id == district.id">
                                        <% district.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Phường/Xã/Thị trấn <span class="text-danger">(*)</span></label>
                                <select class="select2-dynamic form-control" ng-model="customer.ward_id">
                                    <option value="">Chọn phường/xã/thị trấn</option>
                                    <option ng-repeat="ward in wards[customer.district_id]" ng-value="ward.id" ng-selected="customer.ward_id == ward.id">
                                        <% ward.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Thôn/Xóm/Tổ <span class="text-danger">(*)</span></label>
                                <div class="input-group mb-0">
                                    <select class="select2-dynamic form-control" ng-model="customer.hamlet_id">
                                        <option value="">Chọn thôn/xóm/tổ</option>
                                        <option ng-repeat="hamlet in hamlets[customer.ward_id]" ng-value="hamlet.id" ng-selected="customer.hamlet_id == hamlet.id">
                                            <% hamlet.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số nhà</label>
                                <input type="text" class="form-control" ng-model="customer.apartment_number">
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Website</label> <span class="help">VD: "https://domain.com"</span>
                                <input class="form-control" type="text" ng-model="customer.website">
                            </div>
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
                <div ng-if="customer.contacts && customer.contacts.length">
                    <div class="border p-2 my-1" ng-repeat="contact in customer.contacts">
                        <div class="d-flex">
                            <label class="form-label mr-auto mb-0"><b>Người liên hệ <% $index + 1 %></b></label>
                            <button class="btn btn-link text-danger" ng-click="removeContact($index)"><i class="fa fa-times"></i></button>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Họ tên <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="text" ng-model="contact.fullname">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">CMT <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="text" ng-model="contact.identity_card_number">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Email <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="text" ng-model="contact.email">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Chức vụ <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="text" ng-model="contact.role">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Sinh nhật <span class="text-danger">(*)</span></label>
                                    <input class="form-control date-model" type="date" data-model="contacts.<% $index %>.date_of_birth">
                                </div>
                            </div>
                        </div>
                        <label class="form-label">Số điện thoại <span class="text-danger">(*)</span></label>
                        <div class="row">
                            <div class="col-md-4" ng-repeat="phone in contact.phones track by $index">
                                <div class="form-group">
                                    <div class="input-group mb-0">
                                        <input class="form-control" type="text" ng-model="contact.phones[$index]">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số tài khoản cá nhân</label>
                                    <input class="form-control" type="text" ng-model="contact.account_number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Ngân hàng</label>
                                    <input class="form-control" type="text" ng-model="contact.bank_name">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Tỉnh/Thành phố</label>
                                    <select class="select2-dynamic form-control" ng-model="contact.bank_province_id">
                                        <option value="">Chọn tỉnh/thành phố</option>
                                        <option ng-repeat="province in VNProvinces" ng-value="province.id" ng-selected="contact.bank_province_id == province.id">
                                            <% province.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Chi nhánh</label>
                                    <input class="form-control" type="text" ng-model="contact.bank_branch">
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
