<div class="row">
   <div class="col-md-12 p-b-15">
      <ul class="nav nav-tabs  tabs nav-quotation nav-quotation-detail" role="tablist">
            <li class="nav-item">
               <a class="nav-link active" data-toggle="tab" href="#chuyen_xe" role="tab"
                  aria-expanded="true">Chuyến xe</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" data-toggle="tab" href="#lai_xe">Lái xe</a>
            </li>
            <li class="nav-item">
               <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab"
                  aria-expanded="false">
                  Hạch toán
               </a>
            </li>
      </ul>
      <div class="tab-content tab-custom">
            <div class="tab-pane p-0 active" id="chuyen_xe">
               <div class="row">
                  <div class="col-md-4">
                        <div class="form-group custom-group">
                           <label class="form-label required-label" style="left: 40px">Chọn chuyến
                              xe</label>
                           <div class="input-group margin-bottom-10">
                              <span class="input-group-btn">
                                    <button class="btn btn-info" type="button"
                                       ng-click="searchDeliveryTrip.open()"
                                       ng-disabled="mode =='edit' ">
                                       <i class="fa fa-search"></i>
                                    </button>
                              </span>
                              <input type="text" class="form-control" placeholder="Chuyến xe..."
                                    value="<% formDeliveryTrip.name %>" disabled>
                           </div>
                           <span class="invalid-feedback d-block" role="alert">
                              <strong><% errors['contract_id'][0] %></strong>
                           </span>
                        </div>
                  </div>
                  <div class="col-md-4">
                        <div class="form-group custom-group" >
                           <label>Người tạo chuyến</label>
                           <input type="text" class="form-control" ng-value="formDeliveryTrip.employee_create.info.fullname" disabled>
                        </div>
                  </div>
                  <div class="col-md-4">
                        <div class="form-group custom-group" >
                           <label>Diễn giải</label>
                           <input type="text" class="form-control" ng-model="form.note" ng-disabled="mode == 'show'">
                        </div>
                  </div>
               </div>

               {{-- form 1: Tuyễn có sẵn  --}}
               <div class="row" ng-if="formDeliveryTrip.road_not_default == 0">
                  <div class="col-lg-12">
                        <div class="row">
                           <div class="col-md-6" style="font-weight: bold">
                              Xe chạy thực tế
                           </div>
                        </div>

                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Biển số xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control"
                                       ng-model="formDeliveryTrip.vehicle_id" disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.vehicle_id">Chọn xe yêu cầu
                                       </option>
                                       <option ng-repeat="e in formDeliveryTrip.vehicles"
                                          ng-value="e.id"
                                          ng-selected="e.id == formDeliveryTrip.vehicle_id">
                                          <% e.license_plate.name %>
                                       </option>
                                    </select>
                              </div>
                           </div>
                           <div class="col-md-3" ng-if="formDeliveryTrip.vehicle">
                              <div class="form-group">
                                    <label>Chọn lái xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2-dynamic form-control"
                                       ng-model="formDeliveryTrip.driver_id"
                                       ng-if="formDeliveryTrip.vehicle.driver_type == 1" disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.driver_id">Chọn lái xe
                                       </option>
                                       <option ng-repeat="e in formDeliveryTrip.drivers"
                                          ng-value="e.id"
                                          ng-selected="e.id == formDeliveryTrip.driver_id">
                                          <% e.name %>
                                       </option>
                                    </select>
                                    <select class="select2-dynamic form-control"
                                       ng-model="formDeliveryTrip.company_driver_id"
                                       ng-if="formDeliveryTrip.vehicle.driver_type == 2" disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.company_driver_id">Chọn lái
                                          xe</option>
                                       <option ng-repeat="e in formDeliveryTrip.drivers"
                                          ng-value="e.id"
                                          ng-selected="e.id == formDeliveryTrip.company_driver_id">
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
                                    <input type="text" class="form-control"
                                       ng-value="formDeliveryTrip.driver.phone" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>NCC vận chuyển</label>
                                    <input type="text" class="form-control"
                                       ng-value="formDeliveryTrip.vehicle_supplier" disabled>
                              </div>
                           </div>
                        </div>
                        <div  class="row">
                           <div class="col-md-3">
                              <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                       <div class="border-checkbox-group border-checkbox-group-primary">
                                          <input class="border-checkbox" type="checkbox" ng-checked="formDeliveryTrip.road_default == 1"
                                                   id="road_default" ng-model="formDeliveryTrip.road_default"
                                                   disabled>
                                          <label class="border-checkbox-label m-0" for="road_default">Tuyến cố định</label>
                                       </div>
                                    </div>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                       <div class="border-checkbox-group border-checkbox-group-primary">
                                          <input class="border-checkbox" type="checkbox" ng-checked="formDeliveryTrip.road_not_default == 1"
                                                   id="road_not_default" ng-model="formDeliveryTrip.road_not_default"
                                                   disabled>
                                          <label class="border-checkbox-label m-0" for="road_not_default">Tuyến không có sẵn</label>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>
                        {{-- tính toán cho lái xe --}}
                        <div class="row">
                           <div class="col-md-6" style="font-weight: bold">
                              Tính toán cho lái xe
                           </div>
                        </div>

                        <div class="row">
                           <div class="col-md-3 border-right">
                              <div class="form-group">
                                    <label>Dòng xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control" disabled>
                                       <option
                                          ng-repeat="vehicleCate in formDeliveryTrip.vehicleCategories"
                                          ng-value="vehicleCate.id"
                                          ng-selected="vehicleCate.id == formDeliveryTrip.vehicle_category_id">
                                          <% vehicleCate.name %>
                                       </option>
                                    </select>
                              </div>
                           </div>

                           <div class="col-md-3 border-right">
                              <div class="form-group">
                                    <label>Tải trọng xe</label>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.vehicle_payload.name" disabled>
                              </div>
                           </div>

                           <div class="col-md-3 border-right">
                              <div class="form-group">
                                    <label>Tuyến đường</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control"
                                       ng-model="formDeliveryTrip.road_id" ng-change="changeRoad()"
                                       disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.road_id">Chọn tuyến đường
                                       </option>
                                       <option ng-repeat="r in formDeliveryTrip.roads"
                                          ng-value="r.id"
                                          ng-selected="r.id == formDeliveryTrip.road_id">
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
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.road.km" disabled>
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
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip._total_km_rated" disabled>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>KM thực chạy</label>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.total_km_real" disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['total_km_real']">
                                 <strong><% errors['total_km_real'][0] %></strong>
                           </span>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>KM lúc đi</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.km_start" disabled>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Km lúc về</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                    ng-model="formDeliveryTrip.km_finish" disabled>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>KM đề xuất duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                    ng-model="formDeliveryTrip.total_km_suggest" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                 <label>Km duyệt</label>
                                 <span class="text-danger">(*)</span>
                                 <input type="text" class="form-control" ng-model="form.km_approved" ng-disabled="mode == 'show'">
                                 <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['km_approved']">
                                       <strong><% errors['km_approved'][0] %></strong>
                                 </span>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Ghi chú</label>
                                    <input type="text" class="form-control"
                                    ng-model="formDeliveryTrip.diff_note" disabled>
                              </div>
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-md-6" style="font-weight: bold">
                              Tiền cước
                           </div>
                        </div>
                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Số KM bắt đầu tính cước vượt trội</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" value="<% formDeliveryTrip.min_extra_km | my_number %>" disabled>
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
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.km_additional" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Cước vượt trội thực tế</label>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.price_additional" ng-change="formDeliveryTrip.changePriceAdditional()" ng-disabled="mode == 'show'">
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Cước vận chuyển theo công thức</label>
                                    <input type="text" class="form-control" value="<% formDeliveryTrip.delivery_recipe | number %>" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Cước vận chuyển thực tế</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.total_cost_transition" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                       </span>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Chênh lệch</label>
                                    <input type="text" class="form-control" value="<% formDeliveryTrip.diff_cost | my_number %>" disabled>
                              </div>
                           </div>

                           <div class="col-md-3 d-flex align-items-end pb-2">
                              <div class="form-group">
                                    <div class="border-checkbox-section">
                                       <div class="border-checkbox-group border-checkbox-group-primary">
                                          <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="formDeliveryTrip.delivery_tax_included" ng-disabled="formDeliveryTrip.road.is_tanphat">
                                          <label class="border-checkbox-label m-0" for="delivery_tax_included">Lấy hóa đơn VAT</label>
                                       </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['delivery_tax_included']">
                                       </span>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Vé cầu đường</label>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.toll_cost" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                       </span>
                              </div>
                           </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Công tác phí</label>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.business_trip_cost" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['business_trip_cost'][0] %></strong>
                                                </span>
                                </div>
                            </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Nội dung vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.diff_note" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                       </span>
                              </div>
                           </div>
                        </div>

                        <div class="card-header">
                           <h4>Chi tiết</h4>
                        </div>
                        <div class="card-block">
                           <table
                              class="table table-bordered no-more-tables table-head-border table-hover">
                              <thead>
                                    <tr>
                                       <th>STT</th>
                                       <th>Nhân viên</th>
                                       <th>Cước</th>
                                       <th>Phiếu nhập/xuất kho</th>
                                       <th>Công ty chịu phí</th>
                                       <th>Nhân viên chịu phí</th>
                                       <th>Mã phí</th>
                                       <th>Mã vụ việc</th>
                                       <th></th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <tr ng-repeat="e in form.activities">
                                       <td class="text-center"><% $index + 1 %></td>
                                       <td class="text-center">
                                          <select id="" class="form-control select2"
                                                ng-model="e.employee_id" ng-select2
                                                ng-disabled="mode == 'show'">
                                                <option value="">Chọn nhân viên</option>
                                                <option ng-repeat="acc in employees track by $index"
                                                   ng-value="acc.id"
                                                   ng-selected="e.employee_id == acc.id">
                                                   <% acc.name %>
                                                </option>
                                          </select>

                                           <span class="invalid-feedback d-block" role="alert">
                                                   <strong><% errors['activities.' + $index + '.employee_id'][0] %></strong>
                                                </span>
                                       </td>
                                       <td>
                                          <input class="form-control"
                                                ng-model="e.total_cost_transition"
                                                ng-disabled="mode == 'show'">
                                          <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['activities.' + $index + '.total_cost_transition'][0] %></strong>
                                          </span>
                                       </td>
                                       <td>
                                          <div class="input-group mb-0">
                                                <span class="input-group-btn">
                                                   <button class="btn btn-info" type="button"
                                                      ng-click="searchWarehouseExport(e.employee_id, e)"
                                                      ng-disabled="! e.employee_id || ! form.vehicle_payload_id">
                                                      <i class="fa fa-search"></i>
                                                   </button>
                                                </span>
                                                <input type="text" class="form-control"
                                                   placeholder="Chọn phiếu"
                                                   value="<% e.warehouse_export.code || e.warehouse_import.code %>"
                                                   disabled>

                                                <span class="input-group-btn">
                                                   <button class="btn btn-default" type="button"
                                                      ng-click="clearParent()"
                                                      ng-disabled="form.id">
                                                      <i class="fa fa-remove"></i>
                                                   </button>
                                                </span>
                                          </div>
                                       </td>


                                       <td class="v-align-middle text-center">
                                          <div class="border-checkbox-section">
                                                <div
                                                   class="border-checkbox-group border-checkbox-group-primary">
                                                   <input class="border-checkbox" type="checkbox"
                                                      id="items<% $index %>"
                                                      ng-model="e.is_company_sp"
                                                      ng-disabled="e.is_bulky || mode == 'show'">
                                                   <label class="border-checkbox-label m-0"
                                                      for="items<% $index %>"></label>
                                                </div>

                                                <span class="invalid-feedback d-block" role="alert">
                                                   <strong><% errors['activities.' + $index + '.is_company_sp'][0] %></strong>
                                                </span>
                                          </div>
                                       </td>

                                       <td class="v-align-middle text-center">
                                          <div class="border-checkbox-section">
                                                <div
                                                   class="border-checkbox-group border-checkbox-group-primary">
                                                   <input class="border-checkbox" type="checkbox"
                                                      id="itemsCom<% $index %>"
                                                      ng-change="e.changeBulky(e.is_bulky, $index)"
                                                      ng-model="e.is_bulky"
                                                      ng-disabled="e.is_company_sp || mode =='show'">
                                                   <label class="border-checkbox-label m-0"
                                                      for="itemsCom<% $index %>"></label>
                                                </div>

                                                <span class="invalid-feedback d-block" role="alert">
                                                   <strong><% errors['activities.' + $index + '.is_bulky'][0] %></strong>
                                                </span>
                                          </div>
                                       </td>

                                       <td class="v-align-middle text-center">
                                          <select class="form-control select2-dynamic"
                                                ng-class="{'is-invalid': errors && errors.cost_debt_id}"
                                                ng-model="e.cost_debt_id"
                                                ng-disabled=" mode == 'show' "
                                                ng-disabled="mode == 'show'">
                                                <option value="">Chọn mã phí</option>
                                                <option ng-repeat="acc in cost_debts track by $index"
                                                   ng-value="acc.id"
                                                   ng-selected="acc.id == e.cost_debt_id">
                                                   <% acc.name %>
                                                </option>


                                          </select>

                                          <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['activities.' + $index + '.cost_debt_id'][0] %></strong>
                                          </span>
                                       </td>

                                       <td class="v-align-middle text-center">
                                          <select
                                                class="form-control select2-dynamic select-work-<% $index %>"
                                                ng-class="{'is-invalid': errors && errors.work_id}"
                                                ng-model="e.work_id" ng-disabled=" mode == 'show' ">
                                                <option value="">Chọn mã vụ việc</option>
                                                <option ng-repeat="acc in works track by $index"
                                                   ng-value="acc.id"
                                                   ng-selected="acc.id == e.work_id">
                                                   <% acc.codename %>
                                                </option>
                                          </select>
                                          <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['activities.' + $index + '.work_id'][0] %></strong>
                                          </span>
                                       </td>

                                       <td class="text-center v-align-middle">
                                          <button class="btn btn-link text-danger"
                                                ng-click="form.removeActivity($index)">
                                                <i class="fa fa-minus"></i>
                                          </button>
                                       </td>
                                    </tr>

                                    <tr>
                                       <td>
                                          <button class="btn btn-link" ng-if="mode != 'show'"
                                                ng-click="form.addActivity()"><small>Thêm phiếu
                                                   nhập/xuất</small></button>
                                       </td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                    </tr>

                              </tbody>
                           </table>
                           <span class="invalid-feedback d-block" role="alert">
                              <strong><% errors['activities'][0] %></strong>
                           </span>
                        </div>


                  </div>
               </div>
               {{-- form 2: Tuyễn không có sẵn  --}}
               <div class="row" ng-if="formDeliveryTrip.road_not_default == 1">
                  <div class="col-lg-12">
                        <div class="row">
                           <div class="col-md-6" style="font-weight: bold">
                              Xe chạy thực tế
                           </div>
                        </div>

                        <div class="row">
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Biển số xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control"
                                       ng-model="formDeliveryTrip.vehicle_id" disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.vehicle_id">Chọn xe yêu cầu
                                       </option>
                                       <option ng-repeat="e in formDeliveryTrip.vehicles"
                                          ng-value="e.id"
                                          ng-selected="e.id == formDeliveryTrip.vehicle_id">
                                          <% e.license_plate.name %>
                                       </option>
                                    </select>
                              </div>
                           </div>
                           <div class="col-md-3" ng-if="formDeliveryTrip.vehicle">
                              <div class="form-group">
                                    <label>Chọn lái xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2-dynamic form-control"
                                       ng-model="formDeliveryTrip.driver_id"
                                       ng-if="formDeliveryTrip.vehicle.driver_type == 1" disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.driver_id">Chọn lái xe
                                       </option>
                                       <option ng-repeat="e in formDeliveryTrip.drivers"
                                          ng-value="e.id"
                                          ng-selected="e.id == formDeliveryTrip.driver_id">
                                          <% e.name %>
                                       </option>
                                    </select>
                                    <select class="select2-dynamic form-control"
                                       ng-model="formDeliveryTrip.company_driver_id"
                                       ng-if="formDeliveryTrip.vehicle.driver_type == 2" disabled>
                                       <option value=""
                                          ng-selected="!formDeliveryTrip.company_driver_id">Chọn lái
                                          xe</option>
                                       <option ng-repeat="e in formDeliveryTrip.drivers"
                                          ng-value="e.id"
                                          ng-selected="e.id == formDeliveryTrip.company_driver_id">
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
                                    <input type="text" class="form-control"
                                       ng-value="formDeliveryTrip.driver.phone" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>NCC vận chuyển</label>
                                    <input type="text" class="form-control"
                                       ng-value="formDeliveryTrip.vehicle_supplier" disabled>
                              </div>
                           </div>
                        </div>
                        <div  class="row">
                           <div class="col-md-3">
                              <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                       <div class="border-checkbox-group border-checkbox-group-primary">
                                          <input class="border-checkbox" type="checkbox" ng-checked="formDeliveryTrip.road_default == 1"
                                                   id="road_default" ng-model="formDeliveryTrip.road_default"
                                                   disabled>
                                          <label class="border-checkbox-label m-0" for="road_default">Tuyến cố định</label>
                                       </div>
                                    </div>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                       <div class="border-checkbox-group border-checkbox-group-primary">
                                          <input class="border-checkbox" type="checkbox" ng-checked="formDeliveryTrip.road_not_default == 1"
                                                   id="road_not_default" ng-model="formDeliveryTrip.road_not_default"
                                                   disabled>
                                          <label class="border-checkbox-label m-0" for="road_not_default">Tuyến không có sẵn</label>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>
                        {{-- tính toán cho lái xe --}}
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
                                    <select class="select2 form-control" disabled>
                                       <option
                                          ng-repeat="vehicleCate in formDeliveryTrip.vehicleCategories"
                                          ng-value="vehicleCate.id"
                                          ng-selected="vehicleCate.id == formDeliveryTrip.vehicle_category_id">
                                          <% vehicleCate.name %>
                                       </option>
                                    </select>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Tải trọng xe</label>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.vehicle_payload.name" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Điểm đầu</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.start_point" disabled>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Điểm cuối</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.end_point" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Số KM</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.km" disabled>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Cước vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.total_cost_transition" disabled>
                              </div>
                           </div>
                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>KM lúc đi</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                       ng-model="formDeliveryTrip.km_start" disabled>
                              </div>
                           </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Km lúc về</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                    ng-model="formDeliveryTrip.km_finish" disabled>
                              </div>
                           </div>

                            <div class="col-md-3" ng-if="formDeliveryTrip.is_form_3">
                                <div class="form-group">
                                    <label>Km duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.km_approved" ng-disabled="mode == 'show' || !form.required_km_approved">
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['km_approved']">
                                       <strong><% errors['km_approved'][0] %></strong>
                                 </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>KM đề xuất duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                           ng-model="formDeliveryTrip.total_km_suggest" disabled>
                                </div>
                            </div>

                           <div class="col-md-3 d-flex align-items-end pb-2">
                              <div class="form-group">
                                    <div class="border-checkbox-section">
                                       <div class="border-checkbox-group border-checkbox-group-primary">
                                          <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="formDeliveryTrip.delivery_tax_included" disabled>
                                          <label class="border-checkbox-label m-0" for="delivery_tax_included">Lấy hóa đơn VAT</label>
                                       </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['delivery_tax_included']">
                                       </span>
                              </div>
                           </div>

                            <div class="col-md-3" ng-if="formDeliveryTrip.vehicle.is_tanphat">
                                <div class="form-group">
                                    <label>Vé cầu đường</label>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.toll_cost" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['toll_cost'][0] %></strong>
                                                </span>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="formDeliveryTrip.vehicle.is_tanphat">
                                <div class="form-group">
                                    <label>Công tác phí</label>
                                    <input type="text" class="form-control" ng-model="formDeliveryTrip.business_trip_cost" disabled>
                                    <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['business_trip_cost'][0] %></strong>
                                                </span>
                                </div>
                            </div>

                           <div class="col-md-3">
                              <div class="form-group">
                                    <label>Nội dung vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control"
                                    ng-model="formDeliveryTrip.diff_note" disabled>
                              </div>
                           </div>
                        </div>

                        <div class="card-header">
                           <h4>Chi tiết</h4>
                        </div>
                        <div class="card-block">
                           <table
                              class="table table-bordered no-more-tables table-head-border table-hover">
                              <thead>
                                    <tr>
                                        <th style="width: 20px">STT</th>
                                        <th style="width: 300px">Nhân viên</th>
                                       <th>Cước</th>
                                       <th>Phiếu nhập/xuất kho</th>
                                       <th>Công ty chịu phí</th>
                                       <th>Nhân viên chịu phí</th>
                                       <th>Mã phí</th>
                                       <th>Mã vụ việc</th>
                                       <th></th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <tr ng-repeat="e in form.activities">
                                       <td class="text-center"><% $index + 1 %></td>
                                       <td class="text-center">
                                          <select id="" class="form-control select2"
                                                ng-model="e.employee_id" ng-select2
                                                ng-disabled="mode == 'show'">
                                                <option value="">Chọn nhân viên</option>
                                                <option ng-repeat="acc in employees track by $index"
                                                   ng-value="acc.id"
                                                   ng-selected="e.employee_id == acc.id">
                                                   <% acc.name %>
                                                </option>
                                          </select>

                                           <span class="invalid-feedback d-block" role="alert">
                                                   <strong><% errors['activities.' + $index + '.employee_id'][0] %></strong>
                                                </span>
                                       </td>
                                       <td>
                                          <input class="form-control"
                                                ng-model="e.total_cost_transition"
                                                ng-disabled="mode == 'show'">
                                          <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['activities.' + $index + '.total_cost_transition'][0] %></strong>
                                          </span>
                                       </td>
                                       <td>
                                          <div class="input-group mb-0">
                                                <span class="input-group-btn">
                                                   <button class="btn btn-info" type="button"
                                                      ng-click="searchWarehouseExport(e.employee_id, e)"
                                                      ng-disabled="! e.employee_id || ! form.vehicle_payload_id">
                                                      <i class="fa fa-search"></i>
                                                   </button>
                                                </span>
                                                <input type="text" class="form-control"
                                                   placeholder="Chọn phiếu"
                                                   value="<% e.warehouse_export.code || e.warehouse_import.code %>"
                                                   disabled>

                                                <span class="input-group-btn">
                                                   <button class="btn btn-default" type="button"
                                                      ng-click="clearParent()"
                                                      ng-disabled="form.id">
                                                      <i class="fa fa-remove"></i>
                                                   </button>
                                                </span>
                                          </div>
                                       </td>


                                       <td class="v-align-middle text-center">
                                          <div class="border-checkbox-section">
                                                <div
                                                   class="border-checkbox-group border-checkbox-group-primary">
                                                   <input class="border-checkbox" type="checkbox"
                                                      id="items<% $index %>"
                                                      ng-model="e.is_company_sp"
                                                      ng-disabled="e.is_bulky || mode == 'show'">
                                                   <label class="border-checkbox-label m-0"
                                                      for="items<% $index %>"></label>
                                                </div>

                                                <span class="invalid-feedback d-block" role="alert">
                                                   <strong><% errors['activities.' + $index + '.is_company_sp'][0] %></strong>
                                                </span>
                                          </div>
                                       </td>

                                       <td class="v-align-middle text-center">
                                          <div class="border-checkbox-section">
                                                <div
                                                   class="border-checkbox-group border-checkbox-group-primary">
                                                   <input class="border-checkbox" type="checkbox"
                                                      id="itemsCom<% $index %>"
                                                      ng-change="e.changeBulky(e.is_bulky, $index)"
                                                      ng-model="e.is_bulky"
                                                      ng-disabled="e.is_company_sp || mode =='show'">
                                                   <label class="border-checkbox-label m-0"
                                                      for="itemsCom<% $index %>"></label>
                                                </div>

                                                <span class="invalid-feedback d-block" role="alert">
                                                   <strong><% errors['activities.' + $index + '.is_bulky'][0] %></strong>
                                                </span>
                                          </div>
                                       </td>

                                       <td class="v-align-middle text-center">
                                          <select class="form-control select2-dynamic"
                                                ng-class="{'is-invalid': errors && errors.cost_debt_id}"
                                                ng-model="e.cost_debt_id"
                                                ng-disabled=" mode == 'show' "
                                                ng-disabled="mode == 'show'">
                                                <option value="">Chọn mã phí</option>
                                                <option ng-repeat="acc in cost_debts track by $index"
                                                   ng-value="acc.id"
                                                   ng-selected="acc.id == e.cost_debt_id">
                                                   <% acc.name %>
                                                </option>


                                          </select>

                                          <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['activities.' + $index + '.cost_debt_id'][0] %></strong>
                                          </span>
                                       </td>

                                       <td class="v-align-middle text-center">
                                          <select
                                                class="form-control select2-dynamic select-work-<% $index %>"
                                                ng-class="{'is-invalid': errors && errors.work_id}"
                                                ng-model="e.work_id" ng-disabled=" mode == 'show' ">
                                                <option value="">Chọn mã vụ việc</option>
                                                <option ng-repeat="acc in works track by $index"
                                                   ng-value="acc.id"
                                                   ng-selected="acc.id == e.work_id">
                                                   <% acc.codename %>
                                                </option>
                                          </select>
                                          <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['activities.' + $index + '.work_id'][0] %></strong>
                                          </span>
                                       </td>

                                       <td class="text-center v-align-middle">
                                          <button class="btn btn-link text-danger"
                                                ng-click="form.removeActivity($index)">
                                                <i class="fa fa-minus"></i>
                                          </button>
                                       </td>
                                    </tr>

                                    <tr>
                                       <td>
                                          <button class="btn btn-link" ng-if="mode != 'show'"
                                                ng-click="form.addActivity()"><small>Thêm phiếu
                                                   nhập/xuất</small></button>
                                       </td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
                                       <td></td>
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

            <div class="tab-pane p-0" id="lai_xe">
               <div class="row"
                  ng-if="formDeliveryTrip.vehicle.driver_type == 1 || !formDeliveryTrip.vehicle">
                  <div class="col-md-3">
                        <label>Chưa có dữ liệu</label>
                  </div>
               </div>

               {{-- // lai xe thuoc cong ty --}}
               <div class="row" ng-if="formDeliveryTrip.vehicle.driver_type == 2">
                  <div class="col-md-3">
                        <label>Tên lái xe:
                           <% getNameDriver(formDeliveryTrip.company_driver_id); %></label>
                  </div>
                  <div class="col-md-3">
                        <label>Công lái xe:
                           <% getInfoLaixe(formDeliveryTrip.road_id).cong_lai_xe | number %> </label>
                  </div>
                  <div class="col-md-3">
                        <label>Chi phí xăng xe:
                           <% getInfoLaixe(formDeliveryTrip.road_id).xang | number %></label>
                  </div>
                  <div class="col-md-3">
                        <label>Chi phí khác:
                           <% getInfoLaixe(formDeliveryTrip.road_id).mai_lo | number %></label>
                  </div>
               </div>

               {{-- // lai xe thuoc cong ty --}}
               <div class="row" ng-if="formDeliveryTrip.vehicle.driver_type == 2">
                  <div class="col-md-3">
                        <label>Vé cầu đường:
                           <% getInfoLaixe(formDeliveryTrip.road_id).ve_cau_duong | number %></label>
                  </div>
                   <div class="col-md-3">
                       <label>Công tác phí: <% formDeliveryTrip.business_trip_cost  %></label>
                   </div>
{{--                  <div class="col-md-3">--}}
{{--                        <label>Km định mức:--}}
{{--                           <% getInfoLaixe(formDeliveryTrip.road_id).km_dinh_muc | number %></label>--}}
{{--                  </div>--}}
{{--                  <div class="col-md-3">--}}
{{--                        <label>Km thực chạy:--}}
{{--                           <% getInfoLaixe(formDeliveryTrip.road_id).km_thuc_chay %></label>--}}
{{--                  </div>--}}
{{--                  <div class="col-md-3">--}}
{{--                        <label>Chênh lệch:--}}
{{--                           <% getInfoLaixe(formDeliveryTrip.road_id).chenh_lech %></label>--}}
{{--                  </div>--}}
               </div>
            </div>


            <div class="tab-pane p-0" id="hach_toan">
               <table class="table table-bordered table-striped">
                  <thead>
                        <tr>
                           <th class="v-align-middle">Tên tài khoản</th>
                           <th class="v-align-middle">Số tài khoản</th>
                           <th class="v-align-middle">Nợ</th>
                           <th class="v-align-middle">Có</th>
                           <th class="v-align-middle">Mã đối tượng</th>
                           <th class="v-align-middle">Tên đối tượng</th>
                           <th class="v-align-middle">Phòng ban</th>
                           <th class="v-align-middle">Mã phí</th>
                           <th class="v-align-middle">Mã vụ việc</th>
                           <th class="v-align-middle">Tên vụ việc</th>
                        </tr>
                  </thead>
                  <tbody>
                        <tr ng-repeat="a in form.accounting track by $index">
                           <td class="text-left"><% a.account.name %></td>
                           <td class="text-left"><% a.account.identify_number %></td>
                           <td class="text-right v-align-middle">
                              <% a.type == 1 ?  (a.money_value_exchange | number:0.0-0) : '' %></td>
                           <td class="text-right v-align-middle">
                              <% a.type == 2 ? (a.money_value_exchange  | number:0.0-0)  : '' %></td>

                           <td class="text-left v-align-middle">
                              <span
                                    ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                              <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                              <span ng-if="a.product_id"><% a.product.code %></span>
                              <span
                                    ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                              <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                               <span ng-if="a.obj_company_id"><% a.obj_company.code %></span>
                           </td>
                           <td class="text-left v-align-middle">
                              <span
                                    ng-if="a.customer_id && a.customer.fullname"><% a.customer.fullname %></span>
                              <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                              <span ng-if="a.product_id"><% a.product.name %></span>
                              <span
                                    ng-if="a.customer_id && !a.customer.fullname"><% a.supplier.fullname %></span>
                              <span ng-if="a.obj_department_id"><% a.obj_department.name %></span>
                              <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                               <span ng-if="a.obj_company_id"><% a.obj_company.name %></span>

                           </td>

                           <td class="text-left v-align-middle">
                              <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                           </td>

                           <td class="text-left v-align-middle">
                              <span ng-if="a.cost_debt_id"><% a.cost_debt.code %></span>
                           </td>

                           <td class="text-left v-align-middle">
                              <span ng-if="a.work_id"><% a.work.code %></span>
                           </td>
                           <td class="text-left v-align-middle">
                              <span ng-if="a.work_id"><% a.work.name %></span>
                           </td>
                        </tr>
                  </tbody>
               </table>

            </div>

      </div>
   </div>
</div>
