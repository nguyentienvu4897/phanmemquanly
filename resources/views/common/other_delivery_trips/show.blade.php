@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Chi tiết chuyến xe khác {{ $object->name }}
@endsection

@section('content')
<div ng-controller="Common">
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#van_chuyen" role="tab" aria-expanded="false">
                            Vận chuyển <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>


                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="van_chuyen">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" ng-checked="form.is_sent == 1"
                                                    id="is_sent" ng-model="form.is_sent"
                                                    ng-change="changeIsShipping()" disabled>
                                            <label class="border-checkbox-label m-0" for="is_sent">Gửi hàng</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3" style="font-weight: bold">
                                Xe chạy thực tế
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Biển số xe</label>
                                    <span class="text-danger">(*)</span>
                                        <select class="select2 form-control" ng-model="form.vehicle_id" ng-change="getVehicleInfo(form)" ng-disabled="isEdit">
                                            <option value="" ng-selected="!form.vehicle_id">Chọn xe yêu cầu</option>
                                            <option ng-repeat="e in form.vehicles" value="<% e.id %>" ng-selected="e.id == form.vehicle_id">
                                                <% e.is_tanphat ? 'TP' : e.supplier.code %> - <% e.payload.name %> - <% e.license_plate.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['vehicle_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.vehicle">
                                <div class="form-group">
                                    <label>Chọn lái xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2-dynamic form-control" ng-model="form.driver_id" ng-if="form.vehicle.driver_type == 1" ng-disabled="isEdit">
                                        <option value="" ng-selected="!form.driver_id">Chọn lái xe</option>
                                        <option ng-repeat="e in form.drivers" ng-value="e.id" ng-selected="e.id == form.driver_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <select class="select2-dynamic form-control" ng-model="form.company_driver_id" ng-if="form.vehicle.driver_type == 2" ng-disabled="isEdit">
                                        <option value="" ng-selected="!form.company_driver_id">Chọn lái xe</option>
                                        <option ng-repeat="e in form.drivers" ng-value="e.id" ng-selected="e.id == form.company_driver_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['driver_id'][0] %></strong>
                                    </span>
                                            <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['company_driver_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>SĐT lái xe</label>
                                    <input type="text" class="form-control" ng-value="form.driver.phone" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nhà cung cấp vận chuyển</label>
                                    <input type="text" class="form-control" ng-value="form.vehicle_supplier" disabled>
                                </div>
                            </div>
                        </div>
                        {{-- form mặc định gửi hàng --}}
                        <div class="row" ng-show="form.is_sent">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Cước thực tế </label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.total_cost_transition" disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['total_cost_transition']">
                                        <strong><% errors['total_cost_transition'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nội dung vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <textarea class="form-control" rows="2" name="sent_note" ng-model="form.sent_note" disabled></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['sent_note'][0] %></strong>
                                        </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Người gửi hàng</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control select2" name="sender_id" ng-model="form.sender_id" disabled>
                                        <option value="">Chọn người gửi hàng</option>
                                        <option ng-repeat="e in employees" ng-value="e.id" ng-selected="e.id == form.sender_id">
                                                    <% e.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.sender_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3 d-flex align-items-end pb-2">
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="form.delivery_tax_included" disabled>
                                            <label class="border-checkbox-label m-0" for="delivery_tax_included">Lấy hóa đơn VAT</label>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['delivery_tax_included']">
                                            <strong><% errors['delivery_tax_included'][0] %></strong>
                                        </span>
                                </div>
                            </div>
                        </div>

                        <div ng-show="!form.is_sent">
                            <div  class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" ng-checked="form.road_default == 1"
                                                    id="road_default" ng-model="form.road_default"
                                                    ng-change="changeRoadDefault()" disabled>
                                            <label class="border-checkbox-label m-0" for="road_default">Tuyến cố định</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" ng-checked="form.road_not_default == 1"
                                                    id="road_not_default" ng-model="form.road_not_default"
                                                    ng-change="changeRoadNotDefault()" disabled>
                                            <label class="border-checkbox-label m-0" for="road_not_default">Tuyến không có sẵn</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- tuyến cố định--}}
                        {{-- Form1: Khi xe chạy thực tế là xe thuộc sở hữu Tân Phát và Tuyến cố định --}}
                        <div ng-show="form.road_default">
                            <div ng-show="form.vehicle_company || form.vehicle_company_id">
                                <div class="row">
                                    <div class="col-md-6" style="font-weight: bold">
                                        Tính toán cho lái xe
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Dòng xe</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="select2 form-control" ng-model="form.vehicle_category_id" ng-change="chaneVehicleCategory(form.vehicle_category_id)" disabled>
                                                <option ng-repeat="vehicleCate in form.vehicle_categories" ng-value="vehicleCate.id" ng-selected="vehicleCate.id == form.vehicle_category_id">
                                                    <% vehicleCate.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.vehicle_category_id[0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Tải trọng xe</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" name="vehicle_payload_id"  ng-model="form.vehicle_payload_id" ng-change="changePayload(form.vehicle_payload_id)" disabled>
                                                <option value="">Tải trọng xe</option>
                                                <option ng-repeat="p in form.vehicle_payloads" value="<% p.id %>" ng-selected="p.id == form.vehicle_payload_id">
                                                    <% p.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.vehicle_payload_id[0] %></strong>
                                        </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tuyến đường</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="select2 form-control select-roads" ng-model="form.road_id" ng-change="changeRoad()" disabled>
                                                <option value="" ng-selected="!form.road_id">Chọn tuyến đường</option>
                                                <option ng-repeat="r in form.roads" ng-value="r.id" ng-selected="r.id == form.road_id">
                                                    <% r.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['road_id']">
                                                    <strong><% errors['road_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    {{-- Km Theo tuyến --}}
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Km theo tuyến</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.total_km_actual" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['total_km_actual']">
                                                <strong><% errors['total_km_actual'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-1 d-flex align-items-end pb-2">
                                        <div class="form-group">
                                            <div class="bordexr-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" ng-checked="form.is_two_way == 1"
                                                            id="is_two_way" ng-model="form.is_two_way" ng-change="form.go2Way()" disabled>
                                                    <label class="border-checkbox-label m-0" for="is_two_way">Đi 2 chiều</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="!form.road.is_tanphat">
                                        <div class="form-group">
                                            <label>KM định mức</label>
                                            <input type="text" class="form-control" value="<% form.total_km_actual | my_number %>" ng-model="form.total_km_rated" disabled  ng-if="!form.is_two_way">
                                            <input type="text" class="form-control" value="<% form.total_km_actual * 2 | my_number %>" ng-model="form.total_km_rated" disabled  ng-if="form.is_two_way">
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.km_finish">
                                        <div class="form-group">
                                            <label>KM thực chạy</label>
                                            <input type="text" class="form-control" disabled ng-model="form.total_km_real">
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group" ng-if="form.km_start">
                                            <label>KM lúc đi</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.km_start" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['km_start']">
                                                    <strong><% errors['km_start'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.km_finish">
                                        <div class="form-group">
                                            <label>Km lúc về</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.km_finish" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['km_finish']">
                                                <strong><% errors['km_finish'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.total_km_suggest">
                                        <div class="form-group">
                                            <label>KM đề xuất duyệt</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.total_km_suggest" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['total_km_suggest']">
                                                <strong><% errors['total_km_suggest'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3" ng-if="form.km_approved > 0">
                                        <div class="form-group">
                                            <label>KM duyệt</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.km_approved" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['km_approved']">
                                                <strong><% errors['km_approved'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ngày bắt đầu</label>
                                            <input class="form-control datetime" type="text" ng-model="form.date_start_run" disabled/>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ngày kết thúc</label>
                                            <input class="form-control datetime" type="text" ng-model="form.date_finish_run" disabled/>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6" style="font-weight: bold">
                                    Tiền cước
                                </div>
                            </div>
                            {{-- Form 1: Tiền cước khi xe chạy thực tế là xe thuộc sở hữu Tân Phát và Tuyến cố định --}}
                            <div ng-show="form.vehicle_company || form.vehicle_company_id">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Số KM bắt đầu tính cước vượt trội</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" value="<% form.min_extra_km | my_number %>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Đơn giá cước vượt trội</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" value="<% priceListDeliveryVehiclePayload.extra_price | my_number %>/km" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Km vượt trội thực tế</label>
                                            <input type="text" class="form-control" ng-model="form.km_additional" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cước vượt trội thực tế</label>
                                            <input type="text" class="form-control" ng-model="form.price_additional" ng-change="form.changePriceAdditional()" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cước vận chuyển theo công thức</label>
                                            <input type="text" class="form-control" value="<% form.delivery_recipe | number %>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cước vận chuyển thực tế</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.total_cost_transition"  ng-change="form.changeTotalCostTransition()" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['total_cost_transition'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Chênh lệch</label>
                                            <input type="text" class="form-control" value="<% form.diff_cost | my_number %>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3 d-flex align-items-end pb-2">
                                        <div class="form-group">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="form.delivery_tax_included" ng-disabled="form.road.is_tanphat" disabled>
                                                    <label class="border-checkbox-label m-0" for="delivery_tax_included">Lấy hóa đơn VAT</label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['delivery_tax_included']">
                                                    <strong><% errors['delivery_tax_included'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Vé cầu đường</label>
                                            <input type="text" class="form-control" ng-model="form.toll_cost" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['toll_cost'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Nội dung vận chuyển</label>
                                            <span class="text-danger">(*)</span>
                                            <textarea class="form-control" rows="2" ng-model="form.diff_note" disabled></textarea>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['diff_note'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- Form 2: Tiền cước khi xe chạy thực tế là xe thuộc sở hữu Tân Phát và Tuyến cố định --}}
                            <div ng-show="!form.vehicle_company && !form.vehicle_company_id">
                                <div class="row" ng-show="!form.road_not_default">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Dòng xe</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="select2 form-control" ng-model="form.vehicle_category_id" ng-change="chaneVehicleCategory(form.vehicle_category_id)" disabled>
                                                <option ng-repeat="vehicleCate in form.vehicle_categories" ng-value="vehicleCate.id" ng-selected="vehicleCate.id == form.vehicle_category_id">
                                                    <% vehicleCate.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.vehicle_category_id[0] %></strong>
                                        </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label class="form-label">Tải trọng xe</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="form-control select2" name="vehicle_payload_id"  ng-model="form.vehicle_payload_id" ng-change="changePayload(form.vehicle_payload_id)" disabled>
                                                <option value="">Tải trọng xe</option>
                                                <option ng-repeat="p in form.vehicle_payloads" value="<% p.id %>" ng-selected="p.id == form.vehicle_payload_id">
                                                    <% p.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.vehicle_payload_id[0] %></strong>
                                        </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Tuyến đường</label>
                                            <span class="text-danger">(*)</span>
                                            <select class="select2 form-control select-roads" ng-model="form.road_id" ng-change="changeRoad()" disabled>
                                                <option value="" ng-selected="!form.road_id">Chọn tuyến đường</option>
                                                <option ng-repeat="r in form.roads" ng-value="r.id" ng-selected="r.id == form.road_id">
                                                    <% r.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['road_id']">
                                                    <strong><% errors['road_id'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Km theo tuyến</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.total_km_actual" disabled>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['total_km_actual']">
                                                <strong><% errors['total_km_actual'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="col-md-1 d-flex align-items-end pb-2">
                                        <div class="form-group">
                                            <div class="bordexr-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" ng-checked="form.is_two_way == 1"
                                                            id="is_two_way" ng-model="form.is_two_way" ng-change="form.go2Way()" disabled>
                                                    <label class="border-checkbox-label m-0" for="is_two_way">Đi 2 chiều</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Số KM bắt đầu tính cước vượt trội</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" value="<% form.min_extra_km | my_number %>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Đơn giá cước vượt trội</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" value="<% priceListDeliveryVehiclePayload.extra_price | my_number %>/km" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Km vượt trội thực tế</label>
                                            <input type="text" class="form-control" ng-model="form.km_additional" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cước vượt trội thực tế</label>
                                            <input type="text" class="form-control" ng-model="form.price_additional" ng-change="form.changePriceAdditional()" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cước vận chuyển theo công thức</label>
                                            <input type="text" class="form-control" value="<% form.delivery_recipe | number %>" disabled>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Cước vận chuyển thực tế</label>
                                            <span class="text-danger">(*)</span>
                                            <input type="text" class="form-control" ng-model="form.total_cost_transition"  ng-change="form.changeTotalCostTransition()" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['total_cost_transition'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Chênh lệch</label>
                                            <input type="text" class="form-control" value="<% form.diff_cost | my_number %>" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-3 d-flex align-items-end pb-2">
                                        <div class="form-group">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="form.delivery_tax_included" ng-disabled="form.road.is_tanphat" disabled>
                                                    <label class="border-checkbox-label m-0" for="delivery_tax_included">Lấy hóa đơn VAT</label>
                                                </div>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert"
                                                    ng-if="errors && errors['delivery_tax_included']">
                                                    <strong><% errors['delivery_tax_included'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Nội dung vận chuyển</label>
                                            <span class="text-danger">(*)</span>
                                            <textarea class="form-control" rows="2" ng-model="form.diff_note" disabled></textarea>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['diff_note'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ghi chú</label>
                                            <input type="text" class="form-control" ng-model="form.note" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['note'][0] %></strong>
                                                </span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ngày bắt đầu</label>
                                            <input class="form-control datetime" type="text" ng-model="form.date_start_run" disabled/>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Ngày kết thúc</label>
                                            <input class="form-control datetime" type="text" ng-model="form.date_finish_run" disabled/>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- tuyến ko có sẵn--}}
                        <div ng-show="form.road_not_default">
                            <div class="row">
                                <div class="col-md-6" style="font-weight: bold">
                                    Tiền cước
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Dòng xe</label>
                                        <span class="text-danger">(*)</span>
                                        <select class="select2 form-control" ng-model="form.vehicle_category_id" ng-change="chaneVehicleCategory(form.vehicle_category_id)" disabled>
                                            <option ng-repeat="vehicleCate in form.vehicle_categories" ng-value="vehicleCate.id" ng-selected="vehicleCate.id == form.vehicle_category_id">
                                                <% vehicleCate.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.vehicle_category_id[0] %></strong>
                                    </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">Tải trọng xe</label>
                                        <span class="text-danger">(*)</span>
                                        <select class="form-control select2" name="vehicle_payload_id"  ng-model="form.vehicle_payload_id" ng-change="changePayload(form.vehicle_payload_id)" disabled>
                                            <option value="">Tải trọng xe</option>
                                            <option ng-repeat="p in form.vehicle_payloads" value="<% p.id %>" ng-selected="p.id == form.vehicle_payload_id">
                                                <% p.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors.vehicle_payload_id[0] %></strong>
                                    </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Điểm đầu</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.start_point" disabled>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['start_point']">
                                        <strong><% errors['start_point'][0] %></strong>
                                    </span>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Điểm cuối</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.end_point" disabled>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['end_point']">
                                        <strong><% errors['end_point'][0] %></strong>
                                    </span>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Số Km</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.km" disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['km']">
                                                <strong><% errors['km'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Cước vận chuyển</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.total_cost_transition" disabled>
                                        <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['total_cost_transition'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-show="(form.vehicle_company || form.vehicle_company_id) && !form.is_form_4">
                                    <div class="form-group">
                                        <label>Km lúc đi</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.km_start" disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['km_start']">
                                            <strong><% errors['km_start'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-show="(form.vehicle_company || form.vehicle_company_id) && !form.is_form_4" >
                                    <div class="form-group">
                                        <label>Km lúc về</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.km_finish" disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['km_finish']">
                                                <strong><% errors['km_finish'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-if="form.is_form_3">
                                    <div class="form-group">
                                        <label>KM đề xuất duyệt</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.total_km_suggest" disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['total_km_suggest']">
                                                <strong><% errors['total_km_suggest'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-3" ng-if="form.is_form_3">
                                    <div class="form-group">
                                        <label>KM duyệt</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.km_approved" disabled>
                                        <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['km_approved']">
                                                <strong><% errors['km_approved'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Ngày bắt đầu</label>
                                        <input class="form-control datetime" type="text" ng-model="form.date_start_run" disabled/>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Ngày kết thúc</label>
                                        <input class="form-control datetime" type="text" ng-model="form.date_finish_run" disabled/>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Nội dung vận chuyển</label>
                                        <span class="text-danger">(*)</span>
                                        <textarea class="form-control" rows="2" ng-model="form.diff_note" disabled></textarea>
                                        <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['diff_note'][0] %></strong>
                                            </span>
                                    </div>
                                </div>

                                <div class="col-md-3 d-flex align-items-center">
                                    <div class="form-group">
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="form.delivery_tax_included" ng-disabled="form.road.is_tanphat" disabled>
                                                <label class="border-checkbox-label m-0" for="delivery_tax_included">Lấy hóa đơn VAT</label>
                                            </div>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                                ng-if="errors && errors['delivery_tax_included']">
                                            <strong><% errors['delivery_tax_included'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="form-group custom-group">

                        <label class="form-label">File đính kèm: </label>

                        <div class="d-flex">
                            <div class="document-item" ng-repeat="d in form.documents">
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
                                       accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                            <strong><% errors['attachments'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>




        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border table-hover">
                    <thead>
                    <tr>
                        <th style="width: 20px">STT</th>
                        <th style="width: 300px">Nhân viên</th>
                        <th>Cước</th>
                        <th>Phiếu nhập/xuất kho</th>
                        <th>Công ty chịu phí</th>
                        <th>Nhân viên chịu phí</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat="e in form.activities">
                        <td class="text-center"><% $index + 1 %></td>
                        <td class="text-center">
                            <select id="" class="form-control select2" ng-model="e.employee_id" ng-select2 disabled>
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="acc in employees track by $index" ng-value="acc.id" ng-selected="e.employee_id == acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                        </td>
                        <td>
                            <input class="form-control" ng-model="e.total_cost_transition" disabled>
                            <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['activities.' + $index + '.total_cost_transition'][0] %></strong>
                                    </span>
                        </td>
                        <td>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Chọn phiếu"
                                       value="<% e.warehouse_export.code || e.warehouse_import.code %>" disabled>
                            </div>
                        </td>


                        <td class="v-align-middle text-center">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="items<% $index %>" ng-model="e.is_company_sp" disabled>
                                    <label class="border-checkbox-label m-0" for="items<% $index %>"></label>
                                </div>

                                <span class="invalid-feedback d-block" role="alert">
                                  <strong><% errors['activities.' + $index + '.is_company_sp'][0] %></strong>
                                </span>
                            </div>
                        </td>

                        <td class="v-align-middle text-center">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="itemsCom<% $index %>" ng-model="e.is_bulky" disabled>
                                    <label class="border-checkbox-label m-0" for="itemsCom<% $index %>"></label>
                                </div>

                                <span class="invalid-feedback d-block" role="alert">
                                  <strong><% errors['activities.' + $index + '.is_bulky'][0] %></strong>
                                </span>
                            </div>
                        </td>

                        <td class="text-center v-align-middle">

                        </td>
                    </tr>

                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['activities'][0] %></strong>
                    </span>
            </div>
        </div>

    </div>
</div>


    <hr>
    <div class="text-right">
        <a href="{{ route('otherDeliveryTrip.all') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.common.OtherDeliveryTrip')
@include('partials.classes.common.OtherDeliveryTripActivity')
<script>
    var searchEmployeeType = 'Duyệt chuyến xe khác';
    var role_by_company_current = true;
    var searchEmployeeLevel = null;

    app.controller('Common', function($scope, $http, $location, $sce) {
        $scope.form = new OtherDeliveryTrip(@json($object));
        $scope.employees = @json($employees);
        $scope.isEdit = true;
        $scope.isShow = true;
        console.log($scope.form.is_form_3)

        @include('common.other_delivery_trips.formJs')

        $scope.chaneVehicleCategory($scope.form.vehicle_category_id)

        $scope.submit = function(status) {
            $scope.loading.submit = true;
            let data = $scope.form.submit_data;
            data.status = status;
            data.action = getParam('type');

            $.ajax({
                type: 'POST',
                url: "{{ route('otherDeliveryTrip.submitApprove', $object->id) }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('otherDeliveryTrip.all') }}";
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading.submit = false;

                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                    $scope.loading.submit = false;

                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        }

        $scope.changeEmployeeApprove = function() {
            $scope.searchEmployeeModal();
        };
        $scope.$on('employeeApprove', function(event, data) {
            swal({
                title: "Xác nhận!",
                text: `Xác nhận gửi cho ${data.name} duyệt?`,
                html: true,
                type: "warning",
                showCancelButton: true,
                closeOnConfirm: false,
                // showLoaderOnConfirm: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
            }, function(isConfirm) {
                if (isConfirm === false) return false;
                $scope.submit(2, data.id);
            })
        });

        @include('partials.modals.js.searchEmployeeJs');

        $scope.searchWarehouseExport = function (employee_id, e) {
            new BaseSearchModal({
                title: "Phiếu nhập/ xuất kho",
                ajax: {
                    url: "{!! route('searchProductExportAndImport') !!}",
                    data: function (d, context) {
                        d.type = 2;
                        d.product_export_requester = employee_id;
                        d.product_import_requester = employee_id;
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                language: i18nDataTable,
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã phiếu"},
                    {data: 'created_by', title: "Người tạo"},
                    {data: 'created_at', title: "Ngày tạo"},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người tạo",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'type', search_type: "select", placeholder: "Loại phiếu",
                        column_data: [{id: 1, name: "Phiếu nhập kho"}, {id: 2, name: "Phiếu xuất kho"}]
                    },
                ]
            }, function(obj) {
                $scope.chooseRequest(obj, e);
            }).open()
        }

        const arrayColumn = (array, column) => {
            return array.map(item => item[column]);
        };

        $scope.chooseRequest = function(obj, e) {
            if(obj.warehouse_export_request_id) {
                sendRequest({
                    type: 'GET',
                    url: `/admin/warehouse/warehouse_exports/${obj.id}/getDataForShow`,
                    success: function(response) {
                        if (response.success) {
                            e.warehouse_export = response.data;
                            e.warehouse_export_id = response.data.id;

                            let warehouse_exports = $scope.form.activities.map(function (a) {
                                return a.warehouse_export;
                            });

                            const road_ids = arrayColumn(warehouse_exports, 'road_id').filter(item => item != null);
                            let unique = [...new Set(road_ids)];

                            console.log(road_ids);
                            console.log(unique);
                            if(road_ids.length != unique.length) {
                            } else {
                                $scope.form.road_id = road_ids[0];
                            }

                            console.log($scope.form.road_id)

                            if($scope.form.road_id) {
                                $('.select-roads').val($scope.form.road_id).trigger('change');

                                $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

                                $scope.getRoadCost($scope.form.road_id);
                            }


                            $scope.$applyAsync();
                        } else {
                            toastr.error(response.message);
                        }
                    }
                }, $scope);
            } else if(obj.warehouse_import_request_id) {
                sendRequest({
                    type: 'GET',
                    url: `/admin/warehouse/warehouse_imports/${obj.id}/getDataForShow`,
                    success: function(response) {
                        if (response.success) {
                            e.warehouse_import = response.data;
                            e.warehouse_import_id = response.data.id;

                            let warehouse_imports = $scope.form.activities.map(function (a) {
                                return a.warehouse_import;
                            });

                            const road_ids = arrayColumn(warehouse_imports, 'road_id').filter(item => item != null);

                            let unique = [...new Set(road_ids)];

                            if(road_ids.length != unique.length) {
                            } else {
                                $scope.form.road_id = road_ids[0];
                            }

                            console.log($scope.form.road_id)

                            if($scope.form.road_id) {
                                $('.select-roads').val($scope.form.road_id).trigger('change');

                                $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

                                $scope.getRoadCost($scope.form.road_id);
                            }

                            $scope.$applyAsync();
                        } else {
                            toastr.error(response.message);
                        }
                    }
                }, $scope);
            }
        };

        // thay đổi tuyến đường
        $scope.changeRoad = function () {
            // lấy cước 1 chiều từ bảng giá đang có hiệu lực
            $scope.getRoadCost($scope.form.road_id)
        }

        $scope.getRoadCost = function(roadId) {
            $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);
            if (!roadId) {
                return;
            }
            // if($scope.form.is_two_way) {
            //     $scope.form.total_km_actual = $scope.form.road.km * 2;
            // } else {
            //     $scope.form.total_km_actual = $scope.form.road.km;
            // }

            sendRequest({
                type: 'GET',
                url: "{{ route('price-list-valid-delivery.getCost') }}",
                data: {
                    road_id: roadId,
                    vehicle_category_id: $scope.form.vehicle_category_id,
                    vehicle_payload_id: $scope.form.vehicle_payload_id,
                },
                success: function(response) {
                    if (response.success) {
                        $scope.form.road.cost = response.data.cost;
                        $scope.form.total_cost_transition = Number($scope.form.delivery_recipe) + Number($scope.form._price_additional);

                        // setTimeout(() => {
                        //     $scope.form.changeTotalCostTransition();
                        // });
                    } else {
                        toastr.warning(response.message);
                    }
                }
            }, $scope);
        }

        $scope.form.road = $scope.form.roads.find(val => val.id == $scope.form.road_id);

        $scope.getRoadCost($scope.form.road_id);

        // thay đổi tải trọng tính cước, lấy đơn giá cước vuot trội trong bảng gia hiệu lực
        // dựa vào loại xe và tải trọng tính cước
        $scope.changePayload = function () {
            $.ajax({
                type: 'GET',
                url: "{{ route('price-list-valid-delivery.getExtraPrice') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    vehicle_category_id: $scope.form.vehicle_category_id,
                    vehicle_payload_id: $scope.form.vehicle_payload_id,
                },
                success: function(response) {
                    if (response.success) {
                        $scope.priceListDeliveryVehiclePayload = response.data;
                        console.log( $scope.priceListDeliveryVehiclePayload);
                    } else {
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                    $scope.loading.submit = false;
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        }

        $scope.is_start = false;
        $scope.is_finish = false;

        if (getParam('type')) {
            if(getParam('type') == 'start') {
                $scope.is_start = true;
            }

            if(getParam('type') == 'finish') {
                $scope.is_finish = true;
            }
        }


    })
</script>

@endsection
