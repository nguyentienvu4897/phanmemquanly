<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Chọn hợp đồng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchDeliveryContract.open()" ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng vận chuyển..."
                                    value="<% form.parent_contract.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['parent_contract_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nhà cung cấp</label>
                            <select class="form-control select2" ng-model="form.supplier_id" disabled>
                                <option value="" ng-selected="!form.supplier_id">Chọn NCC</option>
                                <option ng-repeat="s in form.suppliers" ng-value="s.id" ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Số km tính cước vượt trội</label>
                            <span class="text-danger">(*)</span>
                            <input type="number" class="form-control" ng-model="form.min_extra_km">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.min_extra_km[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Kho xuất phát</label>
                            <select class="form-control select2" ng-model="form.warehouses" multiple disabled>
                                <option ng-repeat="w in form.all_warehouses" value="<% w.id %>" ng-selected="arrayInclude(form.warehouses, w.id)">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.warehouses[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        @include('partials.upload_files.form', ['form_document' => 'form.documents', 'field_name' => 'attachments', 'title' => 'File đính kèm'])
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chi_tiet"
                        role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_tiet')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_tiet')" title="Vui lòng kiểm tra lại mục này"></i> Chi tiết
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#template"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('template')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('template')" title="Vui lòng kiểm tra lại mục này"></i> Mẫu in <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chi_tiet">
                        <div class="card-block">
                            <div class="button-tool pb-3 text-right">
                                <a href="" data-toggle="modal" class="btn btn-info import-excel"><i class="fa fa-upload"></i> Import Excel</a>
                            </div>
                        </div>

                        <div class="table-responsive w-100">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2">Tuyến đường</th>
                                        <th rowspan="2">Số km</th>
                                        <th ng-repeat="v in form.vehicles" colspan="<% v.payloads.length %>">
                                            <div class="d-flex">
                                                <select class="form-control select2-dynamic" ng-model="v.vehicle_category_id">
                                                    <option value="">Chọn loại xe</option>
                                                    <option ng-repeat="c in v.available_vehicle_categories" value="<% c.id %>" ng-selected="v.vehicle_category_id == c.id">
                                                        <% c.name %>
                                                    </option>
                                                </select>
                                                <button class="btn btn-link text-danger" ng-click="form.removeVehicle($index)">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['vehicles.' + $index + '.vehicle_category_id'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="v.addPayload()">
                                                <small>Thêm trọng tải</small>
                                            </button>
                                        </th>
                                        <th rowspan="2">
                                            <button class="btn btn-link" ng-click="form.addVehicle()"><small>Thêm loại xe</small></button>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.vehicles[0] %></strong>
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th ng-repeat="p in form.payloads">
                                            <div class="d-flex">
                                                <select class="form-control select2-dynamic" ng-model="p.vehicle_payload_id">
                                                    <option value="">Chọn trọng tải</option>
                                                    <option ng-repeat="payload in p.available_payloads" value="<% payload.id %>" ng-selected="p.vehicle_payload_id == payload.id">
                                                        <% payload.name %>
                                                    </option>
                                                </select>
                                                <button class="btn btn-link text-danger" ng-click="p.parent.removePayloadByRef(p)" ng-if="p.parent.payloads.length > 1">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['vehicles.' + $parent.$index + '.payloads.' + $index + '.vehicle_payload_id'][0] %></strong>
                                            </span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Giá cước vượt trội</th>
                                        <th>-</th>
                                        <th ng-repeat="p in form.payloads">
                                            <input class="form-control" ng-model="p.extra_price">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['vehicles.' + $parent.$index + '.payloads.' + $index + '.extra_price'][0] %></strong>
                                            </span>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="r in form.roads">
                                        <td>
                                            <div class="d-flex">
                                                <select class="form-control select2-dynamic" ng-model="r.road_id" ng-change="form.updateRoad($index, 'road_id')">
                                                    <option value="">Chọn tuyến đường</option>
                                                    <option ng-repeat="road in r.available_roads" value="<% road.id %>" ng-selected="r.road_id == road.id">
                                                        <% road.name %>
                                                    </option>
                                                </select>

{{--                                                <select class="form-control select2-dynamic"--}}
{{--                                                        select2-road--}}
{{--                                                        ng-model="r.road_id" ng-change="form.updateRoad($index, 'road_id')">--}}
{{--                                                    <option selected ng-if="r.road_id" ng-value="r.road_id">--}}
{{--                                                        <% r.road.name %>--}}
{{--                                                    </option>--}}
{{--                                                </select>--}}

                                                <button class="btn btn-link text-danger" ng-click="form.removeRoad($index)">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['roads.' + $index + '.road_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="r.km" ng-change="form.updateRoad($index, 'km')">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['roads.' + $index + '.km'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-repeat="p in form.payloads">
                                            <input class="form-control" ng-model="p.roads[$parent.$index].cost">

                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger" ng-click="form.removeRoad($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <button class="btn btn-link" ng-click="form.addRoad()"><small>Thêm tuyến đường</small></button>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors.roads[0] %></strong>
                                            </span>
                                        </td>
                                        <td></td>
                                        <td ng-repeat="p in form.payloads" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger" ng-click="p.parent.removePayloadByRef(p)" ng-if="p.parent.payloads.length > 1">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="template">
                        <label class="form-label">Mẫu in</label>
                        <span class="text-danger">(*)</span>
                        <textarea rows="3" ng-model="form.template" ck-editor-print></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['template'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(3)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Gửi
    </button>
    <a href="{{ route('deliveryContract.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
