@extends('layouts.app')

@section('css')
    <link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>

    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">

    <style>
        #quotation-list_filter {
            display: none;
        }

        .select2-dropdown {
            z-index: 99999;
        }
    </style>

@endsection

@section('title')
    {{$customer->fullname}}
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('showCustomer') }}
@endsection

@section('content')

    <div ng-controller="CustomerManager">
        <!--profile cover start-->
        <!--profile cover end-->
        <div class="row">
            <div class="col-lg-12">
                <!-- tab header start -->
                <div class="tab-header">
                    <ul class="nav nav-tabs md-tabs tab-timeline nav-customer" role="tablist" id="mytab">
                        <li class="nav-item">
                            <a class="nav-link active text-bold" data-toggle="tab" data-href="thongtinchung" href="#thongtinchung"
                               role="tab">Thông tin chung</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-bold" data-toggle="tab" data-href="thongtinlienhe" href="#thongtinlienhe"
                               role="tab">Thông tin liên hệ</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-bold" data-toggle="tab" data-href="quotations" href="#quotations"
                               role="tab">Báo giá</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-bold" data-toggle="tab" data-href="contracts" href="#contracts" role="tab">Hợp
                                đồng</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-bold" data-toggle="tab" data-href="products" href="#products" role="tab">Danh
                                sách trang thiết bị</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-bold" data-toggle="tab" data-href="thongtinkhac" href="#thongtinkhac"
                               role="tab">Thông tin khác</a>
                            <div class="slide"></div>
                        </li>
                    </ul>
                </div>
                <!-- tab header end -->
                <!-- tab content start -->
                <div class="tab-content">
                    <div class="tab-pane active" id="thongtinchung" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Thông tin chung</h4>
                                    </div>
                                    <div class="card-body">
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
                                                                        ng-class="{'is-invalid': errors && errors['customer_accounts.' + $index + '.bank_name']}"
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
                                                                        ng-model="account.bank_name"> --}}
                                                                    <select class="select2-dynamic form-control"
                                                                        ng-class="{'is-invalid': errors && errors['customer_accounts.' + $index + '.bank_name']}"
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
                                                                        ng-class="{'is-invalid': errors && errors['customer_accounts.' + $index + '.bank_branch']}"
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
                                <div class="card" ng-if="customer.id">
                                    <div class="card-header">
                                        <h4>Địa chỉ giao hàng <span class="text-danger"></span></h4>
                                    </div>

                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12">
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
                            </div>
                        </div>
                        <hr>
                        <div class="text-right">
                            <button type="button" class="btn btn-success btn-cons" ng-click="submitFormCustomer()" ng-disabled="loading">
                                <i ng-if="!loading" class="fa fa-save"></i>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane" id="thongtinlienhe" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card" ng-if="customer.customer_type == 2">
                                    <div class="card-header d-flex" style="justify-content: space-between; align-items: center;">
                                        <h4>Người liên hệ <span class="text-danger">(*)</span></h4>
                                        <button type="button" class="btn btn-info h-100 float-right" ng-click="showContactForm()">
                                            <i class="fa fa-plus"></i> Thêm mới
                                        </button>
                                    </div>
                                    <div class="modal fade" id="searchContact" tabindex="-1" role="dialog" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-large">
                                            <div class="modal-content modal-content-large">
                                                <div class="modal-header">
                                                    <h4 class="semi-bold">Thêm liên hệ</h4>
                                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                </div>
                                                <div class="modal-body modal-body-large">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">Họ tên <span class="text-danger">(*)</span></label>
                                                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.fullname}" type="text" ng-model="contactToAdd.fullname">
                                                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.fullname">
                                                                    <strong><% contact_errors.fullname[0] %></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">Chức vụ <span class="text-danger">(*)</span></label>
                                                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.role}" type="text" ng-model="contactToAdd.role">
                                                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.role">
                                                                    <strong><% contact_errors.role[0] %></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">Sinh nhật</label>
                                                                <input class="form-control date-model date" ng-class="{'is-invalid': contact_errors && contact_errors.date_of_birth}" type="text" data-model="contactToAdd.date_of_birth">
                                                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.date_of_birth">
                                                                    <strong><% contact_errors.date_of_birth[0] %></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">Email</label>
                                                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.email}" type="text" ng-model="contactToAdd.email">
                                                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.email">
                                                                    <strong><% contact_errors.email[0] %></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row" style="align-items: flex-end;">
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label class="form-label">CCCD/CMND</label>
                                                                <input class="form-control" ng-class="{'is-invalid': contact_errors && contact_errors.identity_card_number}" type="text" ng-model="contactToAdd.identity_card_number">
                                                                <span class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.identity_card_number">
                                                                    <strong><% contact_errors.identity_card_number[0] %></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3" ng-repeat="phone in contactToAdd.phones track by $index">
                                                            <div class="form-group">
                                                                <label class="form-label" ng-if="$index == 0">Số điện thoại <span class="text-danger">(*)</span></label>
                                                                <span ng-if="$index == 0" class="invalid-feedback d-block" role="alert" ng-if="contact_errors && contact_errors.phones">
                                                                    <strong><% contact_errors.phones[0] %></strong>
                                                                </span>
                                                                <div class="input-group mb-0">
                                                                    <input class="form-control telephone-input" ng-class="{'is-invalid': contact_errors && contact_errors['phones.' + $index]}" type="text" ng-model="contactToAdd.phones[$index]">
                                                                    <span class="input-group-btn">
                                                                        <button class="btn btn-addon text-danger" type="button" ng-click="removePhone(contactToAdd, $index)">
                                                                            <i class="fa fa-minus"></i>
                                                                        </button>
                                                                    </span>
                                                                </div>
                                                                <span class="invalid-feedback d-block" role="alert" >
                                                                    <strong><% contact_errors['phones.' + $index][0] %></strong>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <button type="button" class="btn btn-primary" style="margin-bottom: 1.25em;" title="Thêm số điện thoại" ng-click="addPhone(contactToAdd)">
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
                                                                                        ng-click="addContactCustomerAccount(contactToAdd)">
                                                                                        <i class="fa fa-plus"></i>
                                                                                    </button>
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            <tr ng-repeat="(accountIndex, account) in contactToAdd.customer_contact_accounts">
                                                                                <td>
                                                                                    <input class="form-control"
                                                                                        ng-class="{'is-invalid': contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.account_number']}" type="text"
                                                                                        ng-model="account.account_number">
                                                                                    <span class="invalid-feedback d-block" role="alert"
                                                                                        ng-if="contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.account_number']">
                                                                                        <strong><% contact_errors['customer_contact_accounts.' + accountIndex + '.account_number'][0] %></strong>
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <input class="form-control uppercase"
                                                                                        ng-class="{'is-invalid': contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.account_name']}" type="text"
                                                                                        ng-model="account.account_name">
                                                                                    <span class="invalid-feedback d-block" role="alert"
                                                                                        ng-if="contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.account_name']">
                                                                                        <strong><% contact_errors['customer_contact_accounts.' + accountIndex + '.account_name'][0] %></strong>
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <input class="form-control uppercase"
                                                                                        ng-class="{'is-invalid': contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.bank_name']}" type="text"
                                                                                        ng-model="account.bank_name">
                                                                                    <span class="invalid-feedback d-block" role="alert"
                                                                                        ng-if="contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.bank_name']">
                                                                                        <strong><% contact_errors['customer_contact_accounts.' + accountIndex + '.bank_name'][0] %></strong>
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <select class="select2-dynamic form-control"
                                                                                        ng-class="{'is-invalid': contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.bank_province_id']}"
                                                                                        ng-model="account.bank_province_id">
                                                                                        <option value="" ng-selected="!account.bank_province_id">Chọn tỉnh/thành
                                                                                            phố</option>
                                                                                        <option ng-repeat="province in VNProvinces" ng-value="province.id"
                                                                                            ng-selected="account.bank_province_id == province.id">
                                                                                            <% province.name %>
                                                                                        </option>
                                                                                    </select>
                                                                                    <span class="invalid-feedback d-block" role="alert"
                                                                                        ng-if="contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.bank_province_id']">
                                                                                        <strong><% contact_errors['customer_contact_accounts.' + accountIndex + '.bank_province_id'][0] %></strong>
                                                                                    </span>
                                                                                </td>
                                                                                <td>
                                                                                    <input class="form-control"
                                                                                        ng-class="{'is-invalid': contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.bank_branch']}" type="text"
                                                                                        ng-model="account.bank_branch">
                                                                                    <span class="invalid-feedback d-block" role="alert"
                                                                                        ng-if="contact_errors && contact_errors['customer_contact_accounts.' + accountIndex + '.bank_branch']">
                                                                                        <strong><% contact_errors['customer_contact_accounts.' + accountIndex + '.bank_branch'][0] %></strong>
                                                                                    </span>
                                                                                </td>
                                                                                <td class="text-center">
                                                                                    <button class="btn btn-link text-danger" type="button"
                                                                                        ng-click="removeContactCustomerAccountToModal(contactToAdd, accountIndex)">
                                                                                        <i class="fa fa-minus"></i>
                                                                                    </button>
                                                                                </td>
                                                                            </tr>
                                                                            <tr ng-if="!contactToAdd.customer_contact_accounts || !contactToAdd.customer_contact_accounts.length">
                                                                                <td class="p-2" colspan="6">Chưa có dữ liệu</td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="text-right">
                                                        <button type="button" class="btn btn-success" ng-click="submitContact()" ng-disabled="loadingSubmitContact">
                                                            <i ng-if="!loadingSubmitContact" class="fa fa-save"></i>
                                                            <i ng-if="loadingSubmitContact" class="fa fa-spin fa-spinner"></i>
                                                            Lưu
                                                        </button>
                                                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                                                            Đóng</button>
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- /.modal-content -->
                                        </div>
                                        <!-- /.modal-dialog -->
                                    </div>
                                    <div class="card-body">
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
                                                    <th class="text-center v-align-middle">Chức vụ</th>
                                                    <th class="text-center v-align-middle">Số điện thoại</th>
                                                    <th class="text-center v-align-middle">NVKD</th>
                                                    <th class="text-center v-align-middle">Phòng ban</th>
                                                    <th class="text-center v-align-middle">Hàng động</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr ng-repeat="contact in customer.contacts track by $index">
                                                    <td>
                                                        <% contact.fullname %>
                                                    </td>
                                                    <td>
                                                        <% contact.role %>
                                                    </td>
                                                    <td>
                                                        <% contact.phones %>
                                                    </td>
                                                    <td>
                                                        <% contact.nvkd %>
                                                    </td>
                                                    <td>
                                                        <% contact.phongban_nvkd %>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-info btn-sm" type="button" ng-click="editCustomerContact(contact)">
                                                            <i class = "fa fa-pencil"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="quotations" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Bảng báo giá hàng hóa</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Từ ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchQuotation.startDate"
                                                            >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Đến ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchQuotation.endDate"
                                                            >
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Nhân viên</label>
                                                    <select class="form-control select2 select2-quotation" ng-model="formSearchQuotation.employee_id">
                                                        <option value="">Chọn nhân viên</option>
                                                        <option ng-repeat="acc in employees track by $index" ng-value="acc.id">
                                                            <% acc.name %>
                                                        </option>
                                                    </select>

                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="required-label">Phòng ban</label>
                                                    <select class="form-control select2 select2-quotation"
                                                            ng-model="formSearchQuotation.department_id"
                                                            ng-disabled="show">
                                                        <option value="">Chọn phòng ban</option>
                                                        <option ng-repeat="t in departments track by $index"
                                                                ng-value="t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <button class="btn btn-info"
                                                        ng-click="getQuotationData(1)">
                                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                                    <i class="fa fa-spinner fa-spin"
                                                        ng-if="loading.search"></i>
                                                    Lọc
                                                </button>
                                                <button class="btn btn-primary print-button-quotations" data-href="{{route('customerCareReport.getQuotationDataCustomerCarePrint')}}">
                                                    <i class ="fa fa-print"></i>
                                                    In
                                                </button>
                                                <button class="btn btn-primary export-button-quotations"
                                                        data-href="{{route('customerCareReport.getQuotationDataCustomerCareExport')}}">
                                                    <i class="fa fa-file-excel-o"></i>
                                                    Xuất excel
                                                </button>
                                                <button class="btn btn-success refresh-button mr-1"
                                                        ng-click="onClear('quotation')"><i
                                                        class="fa fa-refresh"></i></button>
                                            </div>
                                        </div>
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Ngày lập</th>
                                                <th>Số báo giá</th>
                                                <th>Tổng thanh toán</th>
                                                <th>Người tạo</th>
                                                <th>Phòng ban</th>
                                            </tr>
                                            <tr class="text-bold">
                                                <td></td>
                                                <td class="text-center" colspan="2">Tổng cộng</td>
                                                <td class="text-right"><% sum_total_quotation_money %></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="rowQuotation in rowQuotations track by $index">
                                                <td><% $index + 1 %></td>
                                                <td>
                                                    <% rowQuotation.created_at ? (rowQuotation.created_at | toDate | date:'dd/MM/yyyy') : ''
                                                    %>
                                                </td>
                                                <td>
                                                    <% rowQuotation.code %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowQuotation.total_after_vat | number:0 %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowQuotation.employee_create.info.fullname %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowQuotation.employee_create.info.department.name %>
                                                </td>
                                            </tr>
                                            <tr ng-if="!rowQuotations || !rowQuotations.length">
                                                <td colspan="3">Chưa có dữ liệu</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-end" ng-if="rowQuotations.length">
                                            <ul uib-pagination ng-change="pageChangedQuotationList()"
                                                total-items="total_quotation_items" ng-model="current.page"
                                                max-size="10"
                                                class="pagination-sm" boundary-links="true"
                                                items-per-page="per_page" previous-text="‹"
                                                next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h4>Bảng báo giá dịch vụ</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Từ ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchWrQuotation.startDate"
                                                            >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Đến ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchWrQuotation.endDate"
                                                            >
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Nhân viên</label>
                                                    <select id="select-employee" class="form-control select2 select2-wr-quotation" ng-model="formSearchWrQuotation.employee_id">
                                                        <option value="">Chọn nhân viên</option>
                                                        <option ng-repeat="acc in employees track by $index" ng-value="acc.id">
                                                            <% acc.name %>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="required-label">Phòng ban</label>
                                                    <select class="form-control select2 select2-wr-quotation"
                                                            ng-model="formSearchWrQuotation.department_id"
                                                            ng-disabled="show">
                                                        <option value="">Chọn phòng ban</option>
                                                        <option ng-repeat="t in departments track by $index"
                                                                ng-value="t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>

                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <button class="btn btn-info"
                                                        ng-click="getWrQuotationData(1)">
                                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                                    <i class="fa fa-spinner fa-spin"
                                                        ng-if="loading.search"></i>
                                                    Lọc
                                                </button>
                                                <button class="btn btn-primary print-button-wrquotations" data-href="{{route('customerCareReport.getWrQuotationDataCustomerCarePrint')}}">
                                                    <i class ="fa fa-print"></i>
                                                    In
                                                </button>
                                                <button class="btn btn-primary export-button-wrquotations"
                                                        data-href="{{route('customerCareReport.getWrQuotationDataCustomerCareExport')}}">
                                                    <i class="fa fa-file-excel-o"></i>
                                                    Xuất excel
                                                </button>
                                                <button class="btn btn-success refresh-button mr-1"
                                                        ng-click="onClear('wr-quotation')"><i
                                                        class="fa fa-refresh"></i></button>
                                            </div>

                                        </div>
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Ngày lập</th>
                                                <th>Số báo giá</th>
                                                <th>Tổng thanh toán</th>
                                                <th>Người tạo</th>
                                                <th>Phòng ban</th>
                                            </tr>
                                            <tr class="text-bold">
                                                <td></td>
                                                <td class="text-center" colspan="2">Tổng cộng</td>
                                                <td class="text-right"><% sum_total_wr_quotation_money %></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="rowWrQuotation in rowWrQuotations track by $index">
                                                <td><% $index + 1 %></td>
                                                <td>
                                                    <% rowWrQuotation.created_at ? (rowWrQuotation.created_at | toDate | date:'dd/MM/yyyy') : ''
                                                    %>
                                                </td>
                                                <td>
                                                    <% rowWrQuotation.code %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrQuotation.total_after_vat | number:0 %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrQuotation.employee_create.info.fullname %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrQuotation.employee_create.info.department.name %>
                                                </td>
                                            </tr>
                                            <tr ng-if="!rowQuotations || !rowQuotations.length">
                                                <td colspan="3">Chưa có dữ liệu</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-end" ng-if="rowWrQuotations.length">
                                            <ul uib-pagination ng-change="pageChangedWrQuotationList()"
                                                total-items="total_wr_quotation_items" ng-model="current.page"
                                                max-size="10"
                                                class="pagination-sm" boundary-links="true"
                                                items-per-page="per_page" previous-text="‹"
                                                next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="contracts" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h4>Bảng hợp đồng hàng hóa</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Từ ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchContract.startDate"
                                                    >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Đến ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchContract.endDate"
                                                    >
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Nhân viên</label>
                                                    <select id="select-employee" class="form-control select2 select2-contract" ng-model="formSearchContract.employee_id">
                                                        <option value="">Chọn nhân viên</option>
                                                        <option ng-repeat="acc in employees track by $index" ng-value="acc.id">
                                                            <% acc.name %>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="required-label">Phòng ban</label>
                                                    <select class="form-control select2 select2-contract"
                                                            ng-model="formSearchContract.department_id"
                                                            ng-disabled="show">
                                                        <option value="">Chọn phòng ban</option>
                                                        <option ng-repeat="t in departments track by $index"
                                                                ng-value="t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>

                                                </div>

                                            </div>

                                            <div class="col-md-3">
                                                <button class="btn btn-info"
                                                        ng-click="getContractsData(1)">
                                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                                    <i class="fa fa-spinner fa-spin"
                                                        ng-if="loading.search"></i>
                                                    Lọc
                                                </button>
                                                <button class="btn btn-primary print-button-contracts" data-href="{{route('customerCareReport.getContractsDataCustomerCarePrint')}}">
                                                    <i class ="fa fa-print"></i>
                                                    In
                                                </button>
                                                <button class="btn btn-primary export-button-contracts"
                                                        data-href="{{route('customerCareReport.getContractsDataCustomerCareExport')}}">
                                                    <i class="fa fa-file-excel-o"></i>
                                                    Xuất excel
                                                </button>
                                                <button class="btn btn-success refresh-button mr-1"
                                                        ng-click="onClear('contract')"><i
                                                        class="fa fa-refresh"></i></button>
                                            </div>

                                        </div>

                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Ngày lập</th>
                                                <th>Số hợp đồng</th>
                                                <th>Tổng thanh toán</th>
                                                <th>Ngày hiệu lực</th>
                                                <th>Người tạo</th>
                                                <th>Phòng ban</th>
                                            </tr>
                                            <tr class="text-bold">
                                                <td></td>
                                                <td class="text-center" colspan="2">Tổng cộng</td>
                                                <td class="text-right"><% sum_total_money %></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="rowContract in rowContracts track by $index">
                                                <td><% $index + 1 %></td>
                                                <td>
                                                    <% rowContract.created_at ? (rowContract.created_at | toDate | date:'dd/MM/yyyy') : ''
                                                    %>
                                                </td>
                                                <td>
                                                    <% rowContract.code %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowContract.total_after_vat | number:0 %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowContract.approved_time ? (rowContract.approved_time | toDate | date:'dd/MM/yyyy') : ''
                                                    %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowContract.employee_create.info.fullname %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowContract.employee_create.info.department.name %>
                                                </td>
                                            </tr>
                                            <tr ng-if="!rowContracts || !rowContracts.length">
                                                <td colspan="3">Chưa có dữ liệu</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-end" ng-if="rowContracts.length">
                                            <ul uib-pagination ng-change="pageChangedContractList()"
                                                total-items="total_contract_items" ng-model="current.page"
                                                max-size="10"
                                                class="pagination-sm" boundary-links="true"
                                                items-per-page="per_page" previous-text="‹"
                                                next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <h4>Bảng hợp đồng dịch vụ</h4>
                                    </div>
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Từ ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchWrContract.startDate"
                                                    >
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Đến ngày</label>
                                                    <input class="form-control" date-form
                                                            ng-model="formSearchWrContract.endDate"
                                                    >
                                                </div>
                                            </div>


                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Nhân viên</label>
                                                    <select id="select-employee" class="form-control select2 select2-wr-contract" ng-model="formSearchWrContract.employee_id">
                                                        <option value="">Chọn nhân viên</option>
                                                        <option ng-repeat="acc in employees track by $index" ng-value="acc.id">
                                                            <% acc.name %>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label class="required-label">Phòng ban</label>
                                                    <select class="form-control select2 select2-wr-contract"
                                                            ng-model="formSearchWrContract.department_id"
                                                            ng-disabled="show">
                                                        <option value="">Chọn phòng ban</option>
                                                        <option ng-repeat="t in departments track by $index"
                                                                ng-value="t.id">
                                                            <% t.name %>
                                                        </option>
                                                    </select>

                                                </div>

                                            </div>
                                            <div class="col-md-3">
                                                <button class="btn btn-info"
                                                        ng-click="getWrContractsData(1)">
                                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                                    <i class="fa fa-spinner fa-spin"
                                                        ng-if="loading.search"></i>
                                                    Lọc
                                                </button>
                                                <button class="btn btn-primary print-button-wrcontracts" data-href="{{route('customerCareReport.getWrContractsDataCustomerCarePrint')}}">
                                                    <i class ="fa fa-print"></i>
                                                    In
                                                </button>
                                                <button class="btn btn-primary export-button-wrcontracts"
                                                        data-href="{{route('customerCareReport.getWrContractsDataCustomerCareExport')}}">
                                                    <i class="fa fa-file-excel-o"></i>
                                                    Xuất excel
                                                </button>
                                                <button class="btn btn-success refresh-button mr-1"
                                                        ng-click="onClear('wr-contract')"><i
                                                        class="fa fa-refresh"></i></button>
                                            </div>

                                        </div>
                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Ngày lập</th>
                                                <th>Số hợp đồng</th>
                                                <th>Tổng thanh toán</th>
                                                <th>Ngày hiệu lực</th>
                                                <th>Người tạo</th>
                                                <th>Phòng ban</th>
                                            </tr>
                                            <tr class="text-bold">
                                                <td></td>
                                                <td class="text-center" colspan="2">Tổng cộng</td>
                                                <td class="text-right"><% sum_total_wr_contract_money%>
                                                </td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat="rowWrContract in rowWrContracts track by $index">
                                                <td><% $index + 1 %></td>
                                                <td>
                                                    <% rowWrContract.created_at ? (rowWrContract.created_at | toDate | date:'dd/MM/yyyy') : ''
                                                    %>
                                                </td>
                                                <td>
                                                    <% rowWrContract.code %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrContract.total_after_vat | number:0 %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrContract.approved_time ? (rowWrContract.approved_time | toDate | date:'dd/MM/yyyy') : ''
                                                    %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrContract.employee_create.info.fullname %>
                                                </td>
                                                <td class="text-right">
                                                    <% rowWrContract.employee_create.info.department.name %>
                                                </td>
                                            </tr>
                                            <tr ng-if="!rowContracts || !rowContracts.length">
                                                <td colspan="3">Chưa có dữ liệu</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-end" ng-if="rowWrContracts.length">
                                            <ul uib-pagination ng-change="pageChangedWrContractList()"
                                                total-items="total_wr_contract_items"
                                                ng-model="current.page"
                                                max-size="10"
                                                class="pagination-sm" boundary-links="true"
                                                items-per-page="per_page" previous-text="‹"
                                                next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>


                        </div>
                    </div>

                    <div class="tab-pane" id="products" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card"   >
                                    <div class="card-body">
                                        <div class="row mb-2">
                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Nhà cung cấp thiết bị</label>
                                                    <select class="form-control select2 select2-product" ng-model="formSearchProduct.type_supplier">
                                                        <option value="">Chọn nhà cung cấp</option>
                                                        <option value="tp">Tân Phát</option>
                                                        <option value="ncck">NCC khác</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Nhóm hàng hóa</label>
                                                    <select class="form-control select2 select2-product" ng-model="formSearchProduct.group_id">
                                                        <option value="">Chọn nhóm hàng hóa</option>
                                                        <option ng-repeat="g in groups" ng-value="g.id" ng-selected="from.group_id == g.id">
                                                            <% g.name %>
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <div class="form-group custom-group">
                                                    <label>Mã/ Tên hàng hóa</label>
                                                    <input class="form-control" type="text" ng-model="formSearchProduct.product_name">
                                                </div>
                                            </div>

                                            <div class="col-md-3">
                                                <button class="btn btn-info"
                                                        ng-click="getProductData(1)">
                                                    <i ng-if="!loading.search" class="fa fa-filter"></i>
                                                    <i class="fa fa-spinner fa-spin"
                                                        ng-if="loading.search"></i>
                                                    Lọc
                                                </button>
                                                <button class="btn btn-primary print-button-group-products" data-href="{{route('customerCareReport.getProductDataCustomerCarePrint')}}">
                                                    <i class ="fa fa-print"></i>
                                                    In
                                                </button>
                                                <button class="btn btn-primary export-button-group-products"
                                                        data-href="{{route('customerCareReport.getProductDataCustomerCareExport')}}">
                                                    <i class="fa fa-file-excel-o"></i>
                                                    Xuất excel
                                                </button>
                                                <button class="btn btn-success refresh-button mr-1"
                                                        ng-click="onClear('product')"><i
                                                        class="fa fa-refresh"></i></button>
                                            </div>

                                        </div>

                                        <div class="button-tool pb-2 text-right">
                                            <button type="button" class="btn btn-info" ng-click="addOldEquipment();"><i class="fa fa-plus"></i> Thêm thiết bị cũ</button>

                                            <button type="button" class="btn btn-info" ng-click="addExternalEquipment()"><i class="fa fa-plus"></i> Thêm thiết bị mua NCC khác</button>

                                        </div>

                                        <table
                                            class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Tên thiết bị</th>
                                                <th>Thương hiệu</th>
                                                <th>Model</th>
                                                <th>Mã thiết bị</th>
                                                <th>Số lượng</th>
                                                <th>Serial thiết bị làm dịch vụ</th>
                                                {{-- <th>Hình ảnh</th>
                                                <th>Tình trạng</th> --}}
                                                <th>NCC thiết bị</th>
                                                {{-- <th>Người nhập thông tin</th> --}}
                                                <th>Hành động</th>
                                            </tr>
                                            <tr class="text-bold">
                                                <td></td>
                                                <td class="text-center" colspan="2">Tổng cộng:
                                                    <% count_product %> thiết bị
                                                </td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            </thead>
                                            <tbody ng-cloak>
                                            <tr ng-repeat-start="group in rowGroups track by $index">
                                                <td class="text-bold"><% (current.page_product - 1) * per_page_product + $index + 1 %></td>
                                                <td colspan="2" class="text-bold"><% group.name %></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                            <tr ng-repeat="p in group.products">
                                                <td><% (current.page_product - 1) * per_page_product + ($parent.$index + 1) +'.'+ ($index + 1) %></td>
                                                <td><% p.product_no_sale_name || p.product_name %></td>
                                                <td><% p.brand %></td>
                                                <td><% p.model %></td>
                                                <td><% p.product_code %></td>
                                                <td><% p.exported_qty | number %></td>
                                                <td>
                                                    <button type="button" class="btn btn-success btn-cons" ng-click="showSerials(p)">
                                                        Xem serials
                                                    </button>
                                                </td>
                                                {{-- <td><img ng-src="<% p.avatar %>" alt=""
                                                            style="max-width: 50px">
                                                </td> --}}
                                                {{-- <td>
                                                    <select class="form-control" ng-model="p.usage_status" ng-change="updateUsageStatus(p)">
                                                        <option ng-repeat="s in usage_statuses" value="<% s.id %>"
                                                                ng-selected="s.id == p.usage_status">
                                                            <% s.name %>
                                                        </option>
                                                    </select>
                                                </td> --}}
                                                <td><% p.type == 'external_equipment' ? 'NCC khác' : 'Tân Phát' %></td>

                                                <td>
                                                    <div class="btn-group btn-action">
                                                        <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class = "fa fa-cog"></i>
                                                        </button>
                                                        <div class="dropdown-menu">
                                                            <a href="javascript:void(0)" class="dropdown-item"  ng-click="editOldEquipment(p)" ng-if="p.type == 'external_old'"><i class="fa fa-angle-right"></i> Sửa </a>
                                                            <a href="javascript:void(0)" class="dropdown-item"  ng-click="editExternalEquipment(p)" ng-if="p.type == 'external_equipment'"><i class="fa fa-angle-right"></i> Sửa </a>
                                                            <a href="javascript:void(0)" class="dropdown-item"  ng-click="deleteOldEquipment(p)" ng-if="p.type == 'external_old'"><i class="fa fa-angle-right"></i> Xóa </a>
                                                            <a href="javascript:void(0)" class="dropdown-item"  ng-click="deleteExternalEquipment(p)" ng-if="p.type == 'external_equipment'"><i class="fa fa-angle-right"></i> Xóa </a>
                                                            <a href="javascript:void(0)" class="dropdown-item"  ng-click="addSerialToInvoiceableModal(p)" ng-if="p.hasProductExport"><i class="fa fa-angle-right"></i> Thêm serial cho phiếu xuất </a>
                                                        </div>
                                                    </div>
                                                </td>

                                            </tr>
                                            <tr ng-repeat-end></tr>

                                            <tr ng-if="!rowGroups || !rowGroups.length">
                                                <td colspan="9">Chưa có dữ liệu</td>
                                            </tr>
                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-end">
                                            <ul uib-pagination ng-change="pageChangedProductList()"
                                                total-items="total_product_items" ng-model="current.page_product"
                                                max-size="10"
                                                class="pagination-sm" boundary-links="true"
                                                items-per-page="per_page_product" previous-text="‹"
                                                next-text="›" first-text="«" last-text="»">
                                            </ul>
                                        </div>
                                    </div>
                                </div>


                            </div>


                        </div>
                    </div>

                    <div class="tab-pane" id="thongtinkhac" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <div>
                                    <div class="card-header">
                                        <h4>Hình ảnh</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card-block">
                                                <div class="dropzone" id="galleries">
                                                    <div class="dz-message" data-dz-message><span>Chọn ảnh để upload</span></div>
                                                </div>
                                                <div class="mt-2 product-galleries d-flex flex-wrap justify-content-center" ng-if="customer.galleries && customer.galleries.length"
                                                     ui-sortable ng-model="customer.galleries">
                                                    <div class="position-relative m-1 product-gallery" ng-repeat="img in customer.galleries">
                                                        <img ng-src="<% img %>" width="100" height="100">
                                                        <button type="button" class="btn btn-link fa fa-times text-danger delete-img" ng-click="deleteImg(img)"></button>
                                                    </div>
                                                </div>
                                            </div>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="col-md-6">
                                <div>
                                    <div class="card-header">
                                        <h4>Tài liệu liên quan</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>File đính kèm </label>
                                                <div class="d-flex">
                                                    <div class="document-item" ng-repeat="d in customer.documents">
                                                        <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                                            <i class="fa fa-times"></i>
                                                        </a>
                                                        <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                        <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                                    </div>
                                                    <div class="document-item" ng-repeat="d in addition_attachments"
                                                         title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                                        <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                                        <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                                        <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                                        <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                                    </div>
                                                    <div class="document-item">
                                                        <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                                                    </div>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert"
                                                      ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div>
                                    <div class="card-header">
                                        <h4>Video</h4>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="card-block">
                                                <table class="table no-more-tables">
                                                    <thead>
                                                    <tr>
                                                        <th>Tên</th>
                                                        <th>URL</th>
                                                        <th ng-click="customer.addVideo()"><i class="fa fa-plus" aria-hidden="true"></i></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr ng-repeat="video in customer.videos">
                                                        <td>
                                                            <input class="form-control" type="text" ng-model="video.name" ng-class="{'is-invalid': errors && errors['videos.' + $index + '.name']}">
                                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['videos.' + $index + '.name']">
                                <strong><% errors['videos.' + $index + '.name'][0] %></strong>
                            </span>
                                                        </td>
                                                        <td>
                                                            <input class="form-control" type="text" ng-model="video.url" ng-class="{'is-invalid': errors && errors['videos.' + $index + '.url']}">
                                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['videos.' + $index + '.url']">
                                <strong><% errors['videos.' + $index + '.url'][0] %></strong>
                            </span>
                                                        </td>
                                                        <td ng-click="customer.removeVideo($index)">
                                                            <i class="fa fa-minus" aria-hidden="true"></i>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-12">
                                <div class="text-right">
                                    <button type="button" class="btn btn-success btn-cons" ng-click="submitMediaFormCustomer()" ng-disabled="loading">
                                        <i ng-if="!loading" class="fa fa-save"></i>
                                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                        Lưu
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- tab content end -->
            </div>
        </div>

        <div class="modal fade" id="externalEquipment" role="dialog" aria-labelledby="externalEquipment"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold"><% edit_extend_equiment_modal ? 'Cập nhật trang thiết bị' : 'Thêm mới trang thiết bị' %></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="product_no_sale"
                                   ng-model="form.product_no_sale">
                            <label class="border-checkbox-label m-0" for="print_short">Hàng công ty không bán</label>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Trang thiết bị</label>
                            <span class="text-danger">(*)</span>

                            <input class="form-control" ng-model="form.product_no_sale_name" type="text"
                                   ng-if="form.product_no_sale">

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['product_no_sale_name']">
                                    <strong><% errors['product_no_sale_name'][0] %></strong>
                                 </span>

                            <div class="input-group mb-0" ng-if="! form.product_no_sale">
                                <input type="text" class="form-control" placeholder="Trang thiết bị"
                                       ng-value="selectedProduct.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['product_id']">
                                <strong><% errors['product_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số lượng</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.qty" type="number">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['qty']">
                                <strong><% errors['qty'][0] %></strong>
                            </span>
                        </div>

                        <div class="form-group" ng-if="form.product_no_sale">
                            <label class="form-label">Hàng công ty tương đương</label>
                            <span class="text-danger">(*)</span>

                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hàng công ty tương đương"
                                       ng-value="selectedProductEquivalent.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProductEquivalent()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['product_equivalent_id']">
                                    <strong><% errors['product_equivalent_id'][0] %></strong>
                                 </span>
                        </div>


                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_id">
                                <option value="">Chọn NCC</option>
                                <option ng-repeat="s in suppliers" value="<% s.id %>"
                                        ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa điểm sử dụng</label>
                            <textarea class="form-control" ng-model="form.used_place"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['used_place']">
                                <strong><% errors['used_place'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tình trạng thiết bị</label>
                            <select class="form-control" ng-model="form.status">
                                <option value="">Chọn tình trạng</option>
                                <option value="<% o.value %>" ng-repeat="o in statusOptions"><% o.title %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['status']">
                                <strong><% errors['status'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thời gian sử dụng</label>
                            <input class="form-control" ng-model="form.used_time" type="number">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['used_time']">
                                <strong><% errors['used_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitExternalEquipment()"
                                ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="oldEquipment" role="dialog" aria-labelledby="oldEquipment"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold"><% edit_old_equiment_modal ? 'Cập nhật trang thiết bị ngoài hệ thống' : 'Thêm mới trang thiết bị ngoài hệ thống' %></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Trang thiết bị</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Trang thiết bị"
                                       ng-value="selectedProduct.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2['product_id']">
                                <strong><% errors2['product_id'][0] %></strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ngày xuất hàng</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form2.product_export_date">
                                <span class="input-group-btn">
                                        <button class="btn btn-default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2.product_export_date">
                                    <strong><% errors2.product_export_date[0] %></strong>
                                </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Số lượng</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form2.qty" type="number">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2['qty']">
                                <strong><% errors2['qty'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa điểm sử dụng</label>
                            <span class="text-danger">(*)</span>
                            <textarea class="form-control" ng-model="form2.used_place"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2['used_place']">
                                <strong><% errors2['used_place'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitOldEquipment()"
                                ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="customerContactForm" role="dialog" aria-labelledby="customerContactForm"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold">Sửa thông tin liên hệ</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên liên hệ</label>
                            <div class="input-group mb-0">
                                <input class="form-control" type="text" ng-model="formContact.fullname">
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errorsContact && errorsContact.fullname">
                                    <strong><% errorsContact.fullname[0] %></strong>
                                </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Chức vụ</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="formContact.role">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errorsContact && errorsContact['role']">
                                <strong><% errorsContact['role'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Điện thoại</label>
                            <span class="text-danger">(*)</span>
                            <textarea class="form-control" ng-model="formContact.phones"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errorsContact && errorsContact['used_place']">
                                <strong><% errorsContact['used_place'][0] %></strong>
                            </span>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitFormContact()"
                                ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="listSerialModal" role="dialog" aria-labelledby="listSerialModal"
             aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-large">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold">Danh sách serial</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <button type="button" class="btn btn-success" ng-click="addSerial(product_tmp)" ng-if="product_tmp.hasOldEquimentProduct || product_tmp.type == 'external_equipment'"
                                style="float: right; margin-bottom: 10px"
                        ><i class="fa fa-plus"></i>
                            Thêm serial
                        </button>
                        <button type="button" class="btn btn-success" ng-click="addSerialToInvoiceableModal(p)" ng-if="product_tmp.hasProductExport" style="float: right; margin-bottom: 10px">
                            <i class="fa fa-plus"></i>
                            Thêm serial cho phiếu xuất
                        </button>

                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số serial</th>
                                <th>Trạng thái</th>
                                <th>Hình ảnh</th>
                                <th>Ngày nghiệm thu</th>
                                <th>Thời gian bảo hành</th>
                                <th>Thời gian hết bảo hành</th>
                                <th>Phiếu YCXH</th>
                                <th>Hành động</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="s in serials track by $index">
                                <td><% $index + 1 %></td>
                                <td><% s.serial %></td>
                                <td>
                                    <span class="bg-success status-span" ng-if="s.status == 1">Đang sử dụng</span>
                                    <span class="bg-danger status-span" ng-if="s.status == 2">Ngừng sử dụng</span>
                                </td>
                                <td><img ng-src="<% s.attachment %>" alt=""
                                         style="max-width: 50px">
                                </td>
                                <td><% s.product.ngay_ban_giao ? (s.product.ngay_ban_giao | toDate | date:'dd/MM/yyyy') : '' %></td>
                                <td><% s.product.thoi_gian_bao_hanh  %></td>
                                <td><% s.product.thoi_gian_het_bao_hanh ? (s.product.thoi_gian_het_bao_hanh | toDate | date:'dd/MM/yyyy') : '' %></td>
                                <td>
                                    <div ng-if="s.invoiceable_id && s.invoiceable" ng-bind-html="trustAsHtml(s.invoiceable.link)"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="javascript:void(0);" ng-click="editSerial(s)" title="Sửa serial" class="btn btn-mini btn-success edit-serial"><i class="fa fa-pencil"></i></a>
                                    <a href="javascript:void(0);" ng-click="changeSerial(s)" title="Thay đổi serial" class="btn btn-mini btn-primary change-serial"><i class="fa fa-refresh"></i></a>
                                    <a href="javascript:void(0);" ng-click="deleteSerial(s)" title="Xóa serial" class="btn btn-mini btn-danger delete-serial"><i class="fa fa-remove"></i></a>
                                </td>
                            </tr>
                            </tbody>
                        </table>



                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editSerialModal" role="dialog" aria-labelledby="editSerialModal"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold" ng-if="type_model_serial == 'edit'">Chỉnh sửa serial</h4>
                        <h4 id="searchProductLabel" class="semi-bold" ng-if="type_model_serial == 'change'">Thay đổi serial</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group" ng-if="type_model_serial == 'edit'">
                            <label>Nhập serial</label>
                            <input class="form-control" type="text" ng-model="detail_serial.serial">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errorsSerial && errorsSerial['serial.serial']">
                                <strong><% errorsSerial['serial.serial'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="type_model_serial == 'change'">
                            <label>Số serial hiện tại</label>
                            <input class="form-control" type="text" ng-model="detail_serial.serial" disabled>
                        </div>
                        <div class="form-group" ng-if="type_model_serial == 'change'">
                            <label>Nhập lại serial</label>
                            <input class="form-control" type="text" ng-model="detail_serial.serial_change">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errorsSerial && errorsSerial['serial.serial_change']">
                                <strong><% errorsSerial['serial.serial_change'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitUpdateSerial(product_tmp)"
                                ng-disabled="loadingAll" ng-if="type_model_serial == 'edit'">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitChangeSerial()"
                                ng-disabled="loadingAll" ng-if="type_model_serial == 'change'">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Thay đổi
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addSerialModal" role="dialog" aria-labelledby="addSerialModal"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold">Thêm serial cho thiết bị cũ/ ncc khác</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="col-md-12">
                                <div class="input-group mb-0">
                                    <input class="form-control" type="text" ng-model="serial_text">
                                    <span class="input-group-btn">
                                        <button class="btn btn-white" type="button" ng-click="addOneLineSerial($index)">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errorsAddSerials['serial'][0] %></strong>
                                </span>
                            </div>
                            <br>

                            <div class="col-md-12" ng-repeat="s in serialArrsTmp">
                                <div class="form-group">
                                    <div class="input-group mb-0">
                                        <input class="form-control" type="text" ng-model="s.name">
                                        <span class="input-group-btn">
                                            <button class="btn btn-white" type="button" ng-click="removeLineSerial($index)">
                                                <i class="fa fa-times text-danger"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errorsAddSerials['serialArrsTmp.' + $index + '.name'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitAddSerial()"
                                ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="addSerialToInvoiceable" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm serial cho phiếu yêu cầu xuất hàng/ xuất mượn</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Chọn phiếu</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-in-modal" ng-model="invoiceable_code" ng-change="getSerialForInvoice()">
                                <option value="">Chọn phiếu</option>
                                <option ng-repeat="i in invoiceables track by $index" ng-value="i.invoice_code">
                                    <% i.invoice_code %>
                                </option>
                            </select>
                        </div>

                        <table class="table no-more-tables">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Serial</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="row in serialsInvoice track by $index">
                                <td><% ($index + 1) %></td>
                                <td>
                                    <input class="form-control" type="text" ng-model="row.serial" ng-disabled="row.id">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errorsAddSerialInvocieable['serialsInvoice.' + $index + '.serial'][0] %></strong>
                                    </span>
                                </td>
                            </tr>
                            </tbody>
                        </table>

{{--                        <table class="table no-more-tables">--}}
{{--                            <thead>--}}
{{--                            <tr>--}}
{{--                                <th>Phiếu yêu cầu xuất hàng/ xuất mượn</th>--}}
{{--                                <th>Serial</th>--}}
{{--                            </tr>--}}
{{--                            </thead>--}}
{{--                            <tbody>--}}
{{--                            <tr ng-repeat="invoice in invoiceables">--}}
{{--                                <td>--}}
{{--                                   <% invoice.invoice_code %>--}}
{{--                                </td>--}}
{{--                                <td>--}}
{{--                                    <input class="form-control" type="text" ng-model="invoice.serial" ng-disabled="! invoice.isEditSerial">--}}
{{--                                    <span class="invalid-feedback d-block" role="alert">--}}
{{--                                        <strong><% errorsAddSerialInvocieable['invoiceables.' + $index + '.serial'][0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </td>--}}
{{--                            </tr>--}}
{{--                            </tbody>--}}
{{--                        </table>--}}

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng
                        </button>
                        <button type="button" class="btn btn-success" ng-click="submitAddSerialToInvoiceable()"
                                ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        @include('partials.modals.searchProduct')
        @include('partials.modals.searchProductEquivalent')
        <div ng-if="loadingAll" ng-cloak>
            @include('partials.loading')
        </div>
        @include('partials.modals.deliveryPlace')
        @include('partials.customers.createHamletModal.modal')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>

    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    <script>
        Dropzone.autoDiscover = false;
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('CustomerManager', function ($scope, $http, $timeout) {
            $scope.suppliers = @json($suppliers);
            $scope.selectedProduct = null;
            $scope.selectedProductEquivalent = null;
            $scope.form = {};
            $scope.form2 = {};
            $scope.errors = null;
            $scope.errors2 = null;
            $scope.errorsAddSerialInvocieable = null;
            $scope.departments = @json($departments);
            $scope.employees = EMPLOYEES;
            $scope.groups = @json(\App\Model\Product\Group::getForSelect());
            console.log($scope.groups);
            $scope.statusOptions = [
                {title: 'Còn tốt', value: 1},
                {title: 'Cần sửa chữa', value: 2},
                {title: 'Cần đại tu', value: 3},
            ];
            $scope.usage_statuses = [{
                'id': 1,
                'name': 'Đang sử dụng',
            }, {
                'id': 0,
                'name': 'Ngừng sử dụng',
            }];
            @include('partials.modals.js.searchProductJs')
            @include('partials.modals.js.searchServiceProductJs')
            @include('customercare.customermanager.handleJs')

            /// 24/7/23
            $scope.current = {page: 1, page_product: 1};
            $scope.total_contract_items = 0;
            $scope.per_page = 15;
            $scope.total_product_items = 0;
            $scope.per_page_product = 15;
            $scope.formSearchContract = {};

            // hđ bán hàng
            $scope.getContractsData = function (page) {
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('customerCareReport.getContractsDataCustomerCare') }}",
                    data: {
                        ...$scope.formSearchContract,
                        customer: {{$customer->id}},
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.rowContracts = response.data.data;
                            $scope.sum_total_money = response.sum_total_money;
                            $scope.total_contract_items = response.total;
                            $scope.current.page = response.current_page;

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChangedContractList = function () {
                $scope.getContractsData($scope.current.page);
            };

            $scope.getContractsData(1);

            // hđ dịch vụ
            $scope.getWrContractsData = function (page) {
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('customerCareReport.getWrContractsDataCustomerCare') }}",
                    data: {
                        ...$scope.formSearchWrContract,
                        customer: {{$customer->id}},
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.rowWrContracts = response.data.data;
                            $scope.sum_total_wr_contract_money = response.sum_total_money;
                            $scope.total_wr_contract_items = response.total;
                            $scope.current.page = response.current_page;

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChangedWrContractList = function () {
                $scope.getWrContractsData($scope.current.page);
            };

            $scope.getWrContractsData(1);

            // báo giá
            $scope.getQuotationData = function (page) {
                // if(!$scope.form.startDate && !$scope.form.endDate) {
                //     toastr.warning('Vui lòng chọn ngày hạch toán');
                //     return;
                // }

                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('customerCareReport.getQuotationDataCustomerCare') }}",
                    data: {
                        ...$scope.formSearchQuotation,
                        customer: {{$customer->id}},
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.rowQuotations = response.data.data;
                            $scope.sum_total_quotation_money = response.sum_total_money;
                            $scope.total_quotation_items = response.total;
                            $scope.current.page = response.current_page;

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChangedQuotationList = function () {
                $scope.getQuotationData($scope.current.page);
            };

            $scope.getQuotationData(1);

            // báo giá dịch vụ
            $scope.getWrQuotationData = function (page) {
                $scope.current.page = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('customerCareReport.getWrQuotationDataCustomerCare') }}",
                    data: {
                        ...$scope.formSearchWrQuotation,
                        customer: {{$customer->id}},
                        per_page: $scope.per_page,
                        current_page: $scope.current.page
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.rowWrQuotations = response.data.data;
                            $scope.sum_total_wr_quotation_money = response.sum_total_money;
                            $scope.total_wr_quotation_items = response.total;
                            $scope.current.page = response.current_page;

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageWrChangedQuotationList = function () {
                $scope.getWrQuotationData($scope.current.page);
            };

            $scope.getWrQuotationData(1);

            // trang thiết bị
            $scope.getProductData = function (page) {
                $scope.current.page_product = page;
                sendRequest({
                    type: 'GET',
                    url: "{{ route('customerCareReport.getProductDataCustomerCare') }}",
                    data: {
                        ...$scope.formSearchProduct,
                        customer: {{$customer->id}},
                        per_page: $scope.per_page_product,
                        current_page: $scope.current.page_product
                    },
                    success: function (response) {
                        if (response.success) {
                            console.log(response)
                            $scope.rowGroups = response.data.data;
                            console.log($scope.rowGroups);
                            $scope.total_product_items = response.data.total;
                            $scope.current.page_product = response.data.current_page;

                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            };

            $scope.pageChangedProductList = function () {
                $scope.getProductData($scope.current.page_product);
            };

            $scope.getProductData(1);

            $scope.onClear = function (type) {
                if(type == 'quotation') {
                    $scope.formSearchQuotation = {};
                    $('.select2-quotation').trigger('change');
                }
                if(type == 'wr-quotation') {
                    $scope.formSearchWrQuotation = {};
                    $('.select2-wr-quotation').trigger('change');
                }
                if(type == 'contract') {
                    $scope.formSearchContract = {};
                    $('.select2-contract').trigger('change');
                }
                if(type == 'wr-contract') {
                    $scope.formSearchWrContract = {};
                    $('.select2-wr-contract').trigger('change');
                }
                if(type == 'product') {
                    $scope.formSearchProduct = {};
                    $('.select2-product').trigger('change');
                }
            }

            // form khách hàng
            let customer = @json($customer);
            $scope.customer = new Customer(customer);
            $scope.customer._token = CSRF_TOKEN;

            if ($scope.customer && $scope.customer.customer_groups) {
                $scope.customer.groups = $scope.customer.customer_groups.map(group => group.id.toString());
            }

            if ($scope.customer && $scope.customer.customer_vehicle_manufacts) {
                $scope.customer.vehicle_manufacts = $scope.customer.customer_vehicle_manufacts.map(group => group.id.toString());
            }

            $scope.nations = @json(App\Model\Common\Nation::getForSelect());
            $scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

            $scope.provinces = {
                [$scope.customer.nation_id]: @json($provinces)
            };
            $scope.districts = {
                [$scope.customer.province_id]: @json($districts)
            };
            $scope.wards = {
                [$scope.customer.district_id]: @json($wards)
            };
            $scope.hamlets = {
                [$scope.customer.ward_id]: @json($hamlets)
            };
            $scope.data_loading = {};

            $scope.submitFormCustomer = function() {
                var url = "{{ route('customerUpdate', $customer->id) }}";
                let data = $scope.customer.submit_data;
                data.no_set_contacts = true;
                delete data.contacts;
                // if (data && data.contacts) {
                //     data.contacts.forEach(function(contact) {
                //         if (contact.phones && !Array.isArray(contact.phones)) contact.phones = contact.phones.split(', ');
                //     });
                // }

                $scope.loading = true;
                $.ajax({
                    url: url,
                    type: 'PUT',
                    dataType: 'json',
                    contentType: 'application/json',
                    data: JSON.stringify(data),
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            if ($scope.customer && $scope.customer.contacts) {
                                $scope.customer.contacts.forEach(function(contact) {
                                    if (contact.phones && Array.isArray(contact.phones)) contact.phones = contact.phones.join(', ');
                                });
                            }
                            window.location.href = "{{ route('customerIndex') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            $scope.submitMediaFormCustomer = function() {
                var url = "{{ route('customerMediaUpdate', $customer->id) }}";

                let data = $scope.customer.submit_data;
                data = jsonToFormData(data);
                // $scope.product.tech_attachments.forEach((val, index) => {
                //     val.addition_attachments.forEach((a, i) => {
                //         data.append(`tech_attachments[${index}][attachments][${i}]`, $(`#document${index}-${i}`).get(0).files[0]);
                //     })
                // });

                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });

                $scope.loading = true;
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$apply();
                    }
                });
            }

            angular.element(document).ready(function () {
                $('.date-model').each(function() {
                    if (this.dataset.model) {
                        var path = this.dataset.model.split(".");
                        if (path.length > 1) {
                            var object = $scope;
                            for (var i = 0; i < path.length - 1; i++) {
                                object = object[path[i]];
                            }
                            object[path[path.length - 1]] = object[path[path.length - 1]];
                            this.value = formatDate(object[path[path.length - 1]], "YYYY-MM-DD", "DD/MM/YYYY");
                        } else {
                            $scope[this.dataset.model] = $scope[this.dataset.model];
                            this.value = formatDate($scope[this.dataset.model], "YYYY-MM-DD", "DD/MM/YYYY");
                        }
                    }
                })
            });

            function formatDate(date, from, to) {
                if (!date) return null;
                return moment(date, from).format(to);
            }

            @include('partials.modals.js.locationJs')
            @include('partials.modals.js.DeliveryPlace')
            @include('partials.customers.createHamletModal.js')
            @include('partials.customers.customerFormJs')

            $scope.editCustomerContact = function (contact) {
                // contact.phones = contact.phones.toString();
                $scope.formContact = contact;
                $scope.$applyAsync();
                $('#customerContactForm').modal('show')
            }

            $scope.submitFormContact = function () {
                $scope.loadingAll = true;
                $.ajax({
                    type: 'POST',
                    url: "{{route('customer.submitEditContact')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.formContact,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#customerContactForm').modal('hide');
                            let index = $scope.customer.contacts.findIndex(e => e.id === $scope.formContact.id);
                            $scope.customer.contacts.splice(index, 1, response.data);
                        } else {
                            $scope.errorsContact = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                        $('#searchProduct').modal('hide')
                    }
                });
            }

            $scope.updateUsageStatus = function (p) {
                let data = {
                    'id' : p.id,
                    'type' : p.type,
                    'usage_status' : p.usage_status,
                };

                $.ajax({
                    type: 'POST',
                    url: "{{route('customer.submitUsageStatus')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                        $('#searchProduct').modal('hide')
                    }
                });
            }

            var galleries_options = {
                url: "{{ route('uploadCustomerImg') }}",
                headers: {
                    'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                },
                autoProcessQueue: true,
                uploadMultiple: true,
                parallelUploads: 5,
                maxFilesize: 5,
                acceptedFiles: ".jpeg,.jpg,.png",
                dictFileTooBig: 'Image is bigger than 5MB',
                addRemoveLinks: true,
                previewsContainer: null,
                hiddenInputContainer: "body",
                success: function (file, res) {
                    if (res.success) {
                        var url = res.data.pop();
                        file.url = url;
                        this.removeAllFiles();
                        $scope.customer.galleries.push(url);
                        $scope.$apply();
                    }
                }
            }

            $("div#galleries").dropzone(galleries_options);

            var customer_galleries = @json($customer->customer_galleries) || [];

            $scope.customer.galleries = customer_galleries.map(function (val) {
                return val.url
            });

            $scope.deleteImg = function(name) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('deleteImg') }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: {
                        img: name
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.customer.galleries = $scope.customer.galleries.filter(function(img) {return img != name});
                            $scope.$apply();
                        }
                    }
                });
            }

            $scope.deleteFile = function(file) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn xóa file này?`,
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        sendRequest({
                            type: 'POST',
                            url: "{{ route('customer.deleteFile', $customer->id) }}",
                            data: {
                                file: file
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    $scope.customer.attachments = response.data.attachments;
                                } else {
                                    toastr.warning(response.message);
                                }
                            },
                        }, $scope);
                    }
                })
            }

            $scope.addition_attachments = [];
            $scope.getFileName = getFileName;

            $scope.addFile = function() {
                if (!$scope.addition_attachments) $scope.addition_attachments = [];
                $scope.addition_attachments.push({});
            }

            $scope.removeFile = function(index) {
                $scope.addition_attachments.splice(index, 1);
            }

            $(document).on('change', '.attachments', function (e) {
                let index = $(this).data('index');
                let filename = e.target.files[0].name;
                $scope.addition_attachments[index].name = filename;
                $scope.$apply();
            })

            $scope.serials = null;
            $scope.product_tmp = null;
            $scope.showSerials = function (product) {
                $scope.serials = product.serials;
                $scope.product_tmp = product;
                console.log($scope.product_tmp);
                $("#listSerialModal").modal('show');
            }

            $scope.addSerial = function (product) {
                $scope.serial_text = '';
                $scope.serialArrsTmp = [];
                $scope.errorsAddSerials = null;
                $scope.serial_product_id = product.product_id;
                $("#addSerialModal").modal('show');
            }

            $scope.detail_serial = null;
            $scope.type_model_serial = '';
            $scope.editSerial = function (serial) {
                $scope.detail_serial = JSON.parse(JSON.stringify(serial));

                if ($scope.detail_serial.status != 2) {
                    $scope.type_model_serial ='edit';
                    let data_id = $scope.detail_serial.id;
                    $.ajax({
                        type: 'POST',
                        url: "{{route('serial.checkExistSerial')}}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        data: {serial_id: data_id},
                        success: function (response) {
                            if (response.success) {
                                $("#editSerialModal").modal('show');
                                $scope.errorsSerial = null;
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                        error: function () {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function () {
                            $scope.$applyAsync();
                        }
                    });
                } else {
                    toastr.warning('Serial này đã ngưng sử dụng, không thể tiếp tục thao tác');
                }
            }

            $scope.changeSerial = function (serial) {
                $scope.detail_serial = serial;
                if ($scope.detail_serial.status != 2) {
                    $scope.type_model_serial ='change';
                    let data_id = $scope.detail_serial.id;
                    $.ajax({
                        type: 'POST',
                        url: "{{route('serial.checkExistSerial')}}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        data: {serial_id: data_id},
                        success: function (response) {
                            if (!response.success) {
                                $("#editSerialModal").modal('show');
                                $scope.errorsSerial = null;
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                        error: function () {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function () {
                            $scope.$applyAsync();
                        }
                    });
                } else {
                    toastr.warning('Serial này đã ngưng sử dụng, không thể tiếp tục thao tác');
                }
            }

            $scope.deleteSerial = function (serial) {
                $scope.detail_serial = serial;
                if ($scope.detail_serial.status != 2) {
                    let data_id = $scope.detail_serial.id;
                    $.ajax({
                        type: 'POST',
                        url: "{{route('serial.checkExistSerial')}}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        data: {serial_id: data_id},
                        success: function (response) {
                            if (response.success) {
                                swal({
                                    title: "Xác nhận xóa!",
                                    text: "Bạn chắc chắn muốn xóa bản ghi này?",
                                    type: "warning",
                                    showCancelButton: true,
                                    confirmButtonClass: "btn-danger",
                                    confirmButtonText: "Xác nhận",
                                    cancelButtonText: "Hủy",
                                    closeOnConfirm: false
                                }, function(isConfirm) {
                                    if (isConfirm) {
                                        $scope.submitDeleteSerial(data_id);
                                    }
                                })
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                        error: function () {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function () {
                            $scope.$applyAsync();
                        }
                    });
                } else {
                    toastr.warning('Serial này đã ngưng sử dụng, không thể tiếp tục thao tác');
                }
            }

            $scope.submitDeleteSerial = function (serial_id) {
                $scope.loadingAll = true;
                $.ajax({
                    type: 'GET',
                    url: "/admin/sale/serials/" +serial_id+ "/delete",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.getProductData(1);
                            $("#editSerialModal").modal('hide');
                            $("#listSerialModal").modal('hide');
                            setTimeout(function() {
                                swal.close();
                            }, 100);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.getDataSerial = function (product_id) {
                let data = {
                    product_id: product_id
                }
                $scope.loadingAll = true;
                $.ajax({
                    type: 'GET',
                    url: "/admin/sale/serials/getDataSerial",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        product_id: product_id,
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            $scope.serials = response.data;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.submitUpdateSerial = function (pro) {
                $scope.loadingAll = true;
                let data = {
                    product: $scope.product_tmp,
                    serial: $scope.detail_serial,
                    serial_id: $scope.detail_serial.id
                }

                $.ajax({
                    type: 'POST',
                    url: "{{route('serial.update')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.getProductData(1);
                            $("#editSerialModal").modal('hide');
                            $("#listSerialModal").modal('hide');

                        } else {
                            $scope.getProductData($scope.current.page_product);
                            toastr.warning(response.message);
                            $scope.errorsSerial = response.errorsSerial;
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.submitChangeSerial = function () {
                $scope.loadingAll = true;
                console.log($scope.detail_serial.serial_change);
                let data = {
                    product: $scope.product_tmp,
                    serial: $scope.detail_serial,
                    serial_id: $scope.detail_serial.id,
                }

                $.ajax({
                    type: 'POST',
                    url: "{{route('serial.change')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.getProductData(1);
                            $("#editSerialModal").modal('hide');
                            $("#listSerialModal").modal('hide');
                        } else {
                            toastr.warning(response.message);
                            $scope.errorsSerial = response.errorsSerial;
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.submitAddSerial = function () {
                $scope.loadingAll = true;
                let data = {
                    product: $scope.product_tmp,
                    serial: $scope.serial_text,
                    serialArrsTmp: $scope.serialArrsTmp
                }

                $.ajax({
                    type: 'POST',
                    url: "{{route('serial.addSerial')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.getProductData(1);
                            $scope.getDataSerial($scope.serial_product_id);

                            $("#addSerialModal").modal('hide');
                            // $("#listSerialModal").modal('hide');
                        } else {
                            toastr.warning(response.message);
                            $scope.errorsAddSerials = response.errors;
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.addSerial_ = function () {
                let serial = {
                    'name': null,
                    'space': null,
                };

                if (!$scope.addSerials) $scope.addSerials = [];
                $scope.addSerials.push(serial);
            }

            $scope.removeSerial = function (index) {
                $scope.addSerials.splice(index, 1);
            }

            $scope.showContactForm = function (index) {
                $scope.contactToAdd = {
                    customer_id: $scope.customer.id,
                    phones: ['']
                };
                $('#searchContact').modal('show');
            }

            $scope.addPhone = function(contact) {
                if (!contact.phones) contact.phones = [];
                contact.phones.push("");
            };

            $scope.removePhone = function(contact, index) {
                contact.phones.splice(index, 1);
            };

            $scope.submitContact = function() {
                $scope.loadingSubmitContact = true;
                console.log($scope.contactToAdd);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('customerAddContact') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.contactToAdd,
                    success: function(response) {
                        if(response.success) {
                            // $scope.chooseContact(response.data);
                            $scope.customer.contacts.push(response.data)
                            toastr.success(response.message);
                            $scope.contact_errors = null;
                            $('#searchContact').modal('hide');
                        } else {
                            $scope.contact_errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loadingSubmitContact = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).on('change', '.serial_attachments', function (e) {
                let index = $(this).data('index');
                let filename = e.target.files[0].name;
                $scope.addSerials[index].file_name = filename;
                $scope.$apply();
            })

            $(document).on('click', '.print-button-quotations', function(event) {
                let params = $scope.formSearchQuotation ?? {} ;
                params.customer = {{$customer->id}} ;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button-quotations', function (event) {
                let params = $scope.formSearchQuotation ?? {} ;
                params.customer = {{$customer->id}} ;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

            $(document).on('click', '.print-button-wrquotations', function(event) {
                let params = $scope.formSearchWrQuotation ?? {} ;
                params.customer = {{$customer->id}} ;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button-wrquotations', function (event) {
                let params = $scope.formSearchWrQuotation ?? {} ;
                params.customer = {{$customer->id}} ;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

            $(document).on('click', '.print-button-contracts', function(event) {
                let params = $scope.formSearchContract ?? {} ;
                params.customer = {{$customer->id}} ;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button-contracts', function (event) {
                let params = $scope.formSearchContract ?? {} ;
                params.customer = {{$customer->id}} ;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

            $(document).on('click', '.print-button-wrcontracts', function(event) {
                let params = $scope.formSearchWrContract ?? {} ;
                params.customer = {{$customer->id}} ;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button-wrcontracts', function (event) {
                let params = $scope.formSearchWrContract ?? {} ;
                params.customer = {{$customer->id}} ;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

            $(document).on('click', '.print-button-group-products', function(event) {
                let params = $scope.formSearchProduct ?? {} ;
                params.customer = {{$customer->id}} ;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button-group-products', function (event) {
                let params = $scope.formSearchProduct ?? {} ;
                params.customer = {{$customer->id}} ;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

            @include('partials.modals.js.DeliveryPlace')

            $scope.submitAddSerialToInvoiceable = function () {
                let data = {
                    serialsInvoice: $scope.serialsInvoice,
                    invoiceable: $scope.invoiceable
                }

                $.ajax({
                    type: 'POST',
                    url: "{{route('serial.addSerialToInvoiceable')}}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.getProductData(1);

                            $('#addSerialToInvoiceable').modal('hide')

                        } else {
                            $scope.errorsAddSerialInvocieable = response.errors;
                            toastr.warning(response.message);
                        }

                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.serialsInvoice = [];

            $scope.getSerialForInvoice = function () {
                $scope.serialsInvoice = [];
                if( $scope.invoiceable_code ) {
                    $scope.invoiceable = $scope.invoiceables.find(val => val.invoice_code == $scope.invoiceable_code)
                    $scope.serialsInvoice = $scope.invoiceables.find(val => val.invoice_code == $scope.invoiceable_code).serials
                }
            }

            $scope.removeContactCustomerAccountToModal = function (contact, accountIndex) {
                contact.customer_contact_accounts.splice(accountIndex, 1);
            }
        })
    </script>
    @include('partials.confirm')
@endsection
