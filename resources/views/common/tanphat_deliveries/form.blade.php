<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
{{--                    <div class="col-md-6">--}}
{{--                        <div class="form-group">--}}
{{--                            <label>Công ty</label>--}}
{{--                            <span class="text-danger">(*)</span>--}}
{{--                            <select class="form-control select2" ng-model="form.company_id" ng-disabled="form.id">--}}
{{--                                <option value="">Chọn công ty</option>--}}
{{--                                <option ng-repeat="s in form.companies" ng-value="s.id" ng-selected="s.id == form.company_id">--}}
{{--                                    <% s.name %>--}}
{{--                                </option>--}}
{{--                            </select>--}}
{{--                            <span class="invalid-feedback d-block" role="alert">--}}
{{--                                <strong><% errors.company_id[0] %></strong>--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    <div class="col-md-6">--}}
{{--                        <div class="form-group">--}}
{{--                            <label class="form-label">Kho xuất phát</label>--}}
{{--                            <span class="text-danger">(*)</span>--}}
{{--                            <select class="form-control select2" ng-model="form.warehouses" multiple>--}}
{{--                                <option ng-repeat="w in form.all_warehouses" ng-value="w.id" ng-selected="arrayInclude(form.warehouses, w.id)">--}}
{{--                                    <% w.name %>--}}
{{--                                </option>--}}
{{--                            </select>--}}
{{--                            <span class="invalid-feedback d-block" role="alert">--}}
{{--                                <strong><% errors.warehouses[0] %></strong>--}}
{{--                            </span>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note">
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
            <div class="card-block">
                <div class="table-responsive w-100">
                    <table class="table table-bordered no-more-tables table-hover table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2" style="width: 345px">Tuyến đường</th>
                                <th rowspan="2">Số km</th>
                                <th ng-repeat="v in form.vehicles track by $index" colspan="<% v.payloads.length %>">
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

                                        <button class="btn btn-link text-success" ng-click="saveVehicle(v)" ng-if="edit">
                                            <i class="fa fa-save"></i>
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
                                <th ng-repeat="p in form.payloads track by $index">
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
                                    <span class="invalid-feedback d-block" role="alert" >
                                         <strong><% errors['vehicles.' + $index + '.payloads.' + $index + '.vehicle_payload_id'][0] %></strong>

{{--                                        <strong><% errors['payloads.' + $index + '.vehicle_payload_id'] %></strong>--}}
                                    </span>
                                </th>
                            </tr>
                            <tr>
                                <th>Định mức công lái xe <span class="text-danger">(*)</span></th>
                                <th>-</th>
                                <th ng-repeat="p in form.payloads">
                                    <input class="form-control text-right" ng-model="p.driver_salary">
                                    <span class="invalid-feedback d-block" role="alert">
                                         <strong><% errors['payloads.' + $index + '.driver_salary'] %></strong>
                                    </span>
                                </th>
                                <th></th>
                            </tr>
                            <tr>
                                <th>Định mức xăng <span class="text-danger">(*)</span></th>
                                <th>-</th>
                                <th ng-repeat="p in form.payloads">
                                    <input class="form-control text-right" ng-model="p.fuel" type="number">
                                    <span class="invalid-feedback d-block" role="alert">
                                         <strong><% errors['payloads.' + $index + '.fuel'] %></strong>
                                    </span>
                                </th>
                                <th></th>
                            </tr>
                            <tr>
                                <th>Chi phí hao mòn</th>
                                <th>-</th>
                                <th ng-repeat="p in form.payloads">
                                    <input class="form-control text-right" ng-model="p.depreciation">
                                    <span class="invalid-feedback d-block" role="alert">
                                         <strong><% errors['payloads.' + $index + '.depreciation'] %></strong>
                                    </span>
                                </th>
                                <th></th>
                            </tr>
                            <tr>
                                <th>Định mức mãi lộ</th>
                                <th>-</th>
                                <th ng-repeat="p in form.payloads">
                                    <input class="form-control text-right" ng-model="p.bribery_cost">
                                    <span class="invalid-feedback d-block" role="alert">
{{--                                        <strong><% errors['vehicles.' + $parent.$index + '.payloads.' + $index + '.bribery_cost'][0] %></strong>--}}
                                        <strong><% errors['payloads.' + $index + '.bribery_cost'] %></strong>

                                    </span>
                                </th>
                                <th></th>
                            </tr>
                        </thead>
{{--                        <tbody>--}}
{{--                            <tr ng-repeat="r in form.roads">--}}
{{--                                <td>--}}
{{--                                    <div class="d-flex">--}}
{{--                                        <select class="form-control" ng-model="r.road_id" ng-change="form.updateRoad($index, 'road_id')">--}}
{{--                                            <option value="">Chọn tuyến đường</option>--}}
{{--                                            <option ng-repeat="road in r.available_roads" value="<% road.id %>" ng-selected="r.road_id == road.id">--}}
{{--                                                <% road.name %>--}}
{{--                                            </option>--}}
{{--                                        </select>--}}
{{--                                        <select class="form-control select-road"--}}
{{--                                                select2-road--}}
{{--                                                ng-model="r.road_id" ng-change="form.changeRoad(r)">--}}
{{--                                            <option selected ng-value="r.road_id">--}}
{{--                                                <% r.getNameRoad() %>--}}
{{--                                            </option>--}}
{{--                                        </select>--}}

{{--                                        <div class="input-group mb-0">--}}
{{--                                        <span class="input-group-btn">--}}
{{--                                            <button class="btn btn-info" type="button" ng-click="chooseRoad(r)" ng-if="! r.road_id">--}}
{{--                                                <i class="fa fa-search"></i>--}}
{{--                                            </button>--}}
{{--                                        </span>--}}
{{--                                            <input type="text" class="form-control" placeholder="Chọn tuyến đường"--}}
{{--                                                   value="<% r.getNameRoad() %>" disabled>--}}
{{--                                        </div>--}}

{{--                                        <button class="btn btn-link text-danger" ng-click="form.removeRoad($index)">--}}
{{--                                            <i class="fa fa-times"></i>--}}
{{--                                        </button>--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert">--}}
{{--                                        <strong><% errors['roads.' + $index + '.road_id'][0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </td>--}}
{{--                                <td>--}}
{{--                                    <input class="form-control text-right" ng-model="r.km"  ng-change="form.updateRoad($index, 'km')">--}}
{{--                                    <span class="invalid-feedback d-block" role="alert">--}}
{{--                                        <strong><% errors['roads.' + $index + '.km'][0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </td>--}}
{{--                                <td ng-repeat="p in form.payloads">--}}
{{--                                    <input class="form-control text-right" ng-model="p.roads[$parent.$index].road_cost">--}}
{{--                                </td>--}}
{{--                                <td class="text-center v-align-middle">--}}
{{--                                    <button class="btn btn-link text-danger" ng-click="form.removeRoad($index)">--}}
{{--                                        <i class="fa fa-minus"></i>--}}
{{--                                    </button>--}}
{{--                                </td>--}}
{{--                            </tr>--}}
{{--                            <tr>--}}
{{--                                <td>--}}
{{--                                    <button class="btn btn-link" ng-click="form.addRoad()"><small>Thêm tuyến đường</small></button>--}}

{{--                                    <button class="btn btn-link" ng-click="allRoads()"><small>Chọn hết tuyến đường</small></button>--}}

{{--                                    <span class="invalid-feedback d-block" role="alert">--}}
{{--                                        <strong><% errors.roads[0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </td>--}}
{{--                                <td></td>--}}
{{--                                <td ng-repeat="p in form.payloads" class="text-center v-align-middle">--}}
{{--                                    <button class="btn btn-link text-danger" ng-click="p.parent.removePayloadByRef(p)" ng-if="p.parent.payloads.length > 1">--}}
{{--                                        <i class="fa fa-times"></i>--}}
{{--                                    </button>--}}
{{--                                </td>--}}
{{--                                <td></td>--}}
{{--                            </tr>--}}
{{--                        </tbody>--}}
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
