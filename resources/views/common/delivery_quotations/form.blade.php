<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Ngày hiệu lực từ</label>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text"
                                           ng-model="form.date_valid_from" ng-disabled="form.price_list_valid_id">

                                    <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['date_valid_from']">
                                            <strong><% errors['date_valid_from'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label class="form-label">Ngày hiệu lực đến</label>
                            <div class="input-group">
                                <div class="input-group mb-0">
                                    <input class="form-control date" type="text"
                                           ng-model="form.date_valid_to" ng-disabled="form.price_list_valid_id">
                                    <span class="input-group-addon">
                                                <i class="fa fa-calendar"></i>
                                            </span>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['date_valid_to']">
                                            <strong><% errors['date_valid_to'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Số Km tính cước vượt trội</label>
                            <input type="text" class="form-control" ng-model="form.km_actual">
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['km_actual']">
                                            <strong><% errors['km_actual'][0] %></strong>
                            </span>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Áp dụng cho bảng giá hiệu lực</label>
                            <select class="form-control select2" ng-model="form.price_list_valid_id"  ng-change="changePriceListValid(form.price_list_valid_id)">
                                <option value="">Chọn bảng giá hiệu lực</option>
                                <option ng-repeat="l in priceListValid track by $index" ng-value="l.id"
                                        ng-selected="l.id == form.price_list_valid_id">
                                    <% l.code %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <textarea rows="3" class="form-control" ng-model="form.note"></textarea>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.note[0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>

            <div class="button-tool text-right">
                <a data-toggle="modal" href="javascript:void(0)" data-target="#createRoadModal" class="btn btn-info" >
                    <i class="fa fa-plus"></i> Thêm nhanh tuyến
                </a>
            </div>

            <div class="card-block">
                <div class="table-responsive w-100">
                    <table class="table table-bordered no-more-tables table-hover table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 300px">Tuyến đường</th>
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
                                    <input class="form-control" disabled>
                                </th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="r in form.roads">
                                <td>
{{--                                    <div class="d-flex">--}}
{{--                                        <select class="form-control select2-dynamic" ng-model="r.road_id" ng-change="form.updateRoad($index, 'road_id')">--}}
{{--                                            <option value="">Chọn tuyến đường</option>--}}
{{--                                            <option ng-repeat="road in r.available_roads" value="<% road.id %>" ng-selected="r.road_id == road.id">--}}
{{--                                                <% road.name %>--}}
{{--                                            </option>--}}
{{--                                        </select>--}}
{{--                                        <button class="btn btn-link text-danger" ng-click="form.removeRoad($index)">--}}
{{--                                            <i class="fa fa-times"></i>--}}
{{--                                        </button>--}}
{{--                                    </div>--}}

                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="chooseRoad(r)" ng-if="! r.road_id">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Chọn tuyến đường"
                                               value="<% r.getNameRoad() %>" disabled style="width: 300px">
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $index + '.road_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control" ng-model="r.km"  ng-change="form.updateRoad($index, 'km')" style="width: 50px">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['roads.' + $index + '.km'][0] %></strong>
                                    </span>
                                </td>
                                <td ng-repeat="p in form.payloads">
                                    <input class="form-control" disabled>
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
{{--                                    <button class="btn btn-link" ng-click="allRoads()"><small>Chọn hết tuyến đường</small></button>--}}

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
        </div>



    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <a href="{{ route('DeliveryQuotation.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
