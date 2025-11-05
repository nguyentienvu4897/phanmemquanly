<div class="row">
   <div class="col-md-12 p-b-15">
      <ul class="nav nav-tabs  tabs nav-quotation nav-quotation-detail" role="tablist">
         <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#chuyen_xe"
               role="tab" aria-expanded="true">Chuyến xe</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#lai_xe"
               >Lái xe</a>
         </li>
         <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
            Hạch toán
            </a>
         </li>
      </ul>
      <div class="tab-content tab-custom">
         <div class="tab-pane p-0 active" id="chuyen_xe">
            <div class="row">
               <div class="col-md-4">
                  <div class="form-group custom-group">
                     <label class="form-label required-label" style="left: 40px">Số chuyến xe</label>
                     <div class="input-group margin-bottom-10">
                        <span class="input-group-btn">
                        <button class="btn btn-info" type="button" ng-click="searchDeliveryTrip.open()" ng-disabled="mode =='edit' ">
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
            <div class="row">
               <div class="col-lg-12">
                  <div class="row">
                     <div class="col-md-6" style="font-weight: bold">
                        1. Xe chạy thực tế
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Biển số xe</label>
                           <span class="text-danger">(*)</span>
                           <select class="select2 form-control" ng-model="formDeliveryTrip.vehicle_id" disabled>
                              <option value="" ng-selected="!formDeliveryTrip.vehicle_id">Chọn xe yêu cầu</option>
                              <option ng-repeat="e in formDeliveryTrip.vehicles" ng-value="e.id" ng-selected="e.id == formDeliveryTrip.vehicle_id">
                                 <% e.license_plate.name %>
                              </option>
                           </select>
                        </div>
                     </div>
                     <div class="col-md-3" ng-if="formDeliveryTrip.vehicle">
                        <div class="form-group">
                           <label>Chọn lái xe</label>
                           <span class="text-danger">(*)</span>
                           <select class="select2-dynamic form-control" ng-model="formDeliveryTrip.driver_id" ng-if="formDeliveryTrip.vehicle.driver_type == 1" disabled>
                              <option value="" ng-selected="!formDeliveryTrip.driver_id">Chọn lái xe</option>
                              <option ng-repeat="e in formDeliveryTrip.drivers" ng-value="e.id" ng-selected="e.id == formDeliveryTrip.driver_id">
                                 <% e.name %>
                              </option>
                           </select>
                           <select class="select2-dynamic form-control" ng-model="formDeliveryTrip.company_driver_id" ng-if="formDeliveryTrip.vehicle.driver_type == 2" disabled>
                              <option value="" ng-selected="!formDeliveryTrip.company_driver_id">Chọn lái xe</option>
                              <option ng-repeat="e in formDeliveryTrip.drivers" ng-value="e.id" ng-selected="e.id == formDeliveryTrip.company_driver_id">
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
                           <input type="text" class="form-control" ng-value="formDeliveryTrip.driver.phone" disabled>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Nhà cung cấp</label>
                           <input type="text" class="form-control" ng-value="formDeliveryTrip.vehicle_supplier" disabled>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6" style="font-weight: bold">
                        2. Tính toán cho lái xe
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-3 border-right">
                        <div class="form-group">
                           <label>Dòng xe</label>
                           <span class="text-danger">(*)</span>
                           <select class="select2 form-control" disabled>
                              <option ng-repeat="vehicleCate in formDeliveryTrip.vehicleCategories" ng-value="vehicleCate.id" ng-selected="vehicleCate.id == formDeliveryTrip.vehicle_category_id">
                                 <% vehicleCate.name %>
                              </option>
                           </select>
                        </div>
                     </div>
                     <div class="col-md-3 border-right">
                        <div class="form-group">
                           <label>Tải trọng xe tính cước</label>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.vehicle_payload.name" disabled>
                        </div>
                     </div>
                     <div class="col-md-3 border-right">
                        <div class="form-group">
                           <label>Tuyến đường</label>
                           <span class="text-danger">(*)</span>
                           <select class="select2 form-control" ng-model="formDeliveryTrip.road_id" ng-change="changeRoad()" disabled>
                              <option value="" ng-selected="!formDeliveryTrip.road_id">Chọn tuyến đường</option>
                              <option ng-repeat="r in formDeliveryTrip.roads" ng-value="r.id" ng-selected="r.id == formDeliveryTrip.road_id">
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
                        <div class="form-group border-right">
                           <label>KM theo tuyến</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.total_km_actual" disabled>
                           <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['total_km_actual']">
                                 <strong><% errors['total_km_actual'][0] %></strong>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-1">
                        <div class="form-group">
                           <div class="bordexr-checkbox-section">
                                 <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" ng-checked="formDeliveryTrip.is_two_way == 1"
                                             id="is_two_way" ng-model="formDeliveryTrip.is_two_way" ng-change="formDeliveryTrip.go2Way()">
                                    <label class="border-checkbox-label m-0" for="is_two_way">Đi 2 chiều</label>
                                 </div>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>KM định mức</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip._total_km_rated" disabled>
                           <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['total_km_rated']">
                                 <strong><% errors['total_km_rated'][0] %></strong>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>KM thực chạy</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.total_km_real" disabled>
                           <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['total_km_real']">
                                 <strong><% errors['total_km_real'][0] %></strong>
                           </span>
                        </div>
                     </div>

                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Km lúc đi</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.km_start" disabled>
                           <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['km_start']">
                           <strong><% errors['km_start'][0] %></strong>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Km lúc về</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.km_finish" disabled>
                           <span class="invalid-feedback d-block" role="alert"
                              ng-if="errors && errors['km_finish']">
                           <strong><% errors['km_finish'][0] %></strong>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Km đề xuất duyệt</label>
                           <span  ng-if="is_finish" class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.total_km_suggest" disabled>
                           <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['total_km_suggest']">
                                 <strong><% errors['total_km_suggest'][0] %></strong>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Km duyệt</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" ng-model="form.km_approved" ng-disabled=" mode == 'show' ">
                           <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['km_approved']">
                                 <strong><% errors['km_approved'][0] %></strong>
                           </span>
                        </div>
                     </div>
                        <div class="col-md-3">
                        <div class="form-group">
                           <label>Ghi chú</label>
                           <span class="text-danger" ng-if="formDeliveryTrip.diff_cost != 0 || ormDeliveryTrip.business_trip_cost != 0">(*)</span>
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.diff_note" disabled>
                           <span class="invalid-feedback d-block" role="alert">
                           <strong><% errors['diff_note'][0] %></strong>
                           </span>
                        </div>
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-6" style="font-weight: bold">
                        3. Tiền cước
                     </div>
                  </div>
                  <div class="row">
                     <div class="col-md-3" ng-if="formDeliveryTrip.road">
                        <div class="form-group mt-2">
                           <b>Số km bắt đầu tính cước vượt trội: </b><% formDeliveryTrip.min_extra_km | my_number %>
                        </div>
                     </div>
                     <div class="col-md-3" ng-if="formDeliveryTrip.road">
                        <div class="form-group mt-2">
                           <b>Đơn giá cước vượt trội: </b><% priceListDeliveryVehiclePayload.extra_price | my_number %>/km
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
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.price_additional" ng-change="formDeliveryTrip.changePriceAdditional()" disabled>
                        </div>
                     </div>
                     <div class="col-md-3" ng-if="formDeliveryTrip.road">
                        <div class="form-group">
                           <label>Cước vận chuyển theo công thức</label>
                           <input type="text" class="form-control" value="<% formDeliveryTrip.delivery_recipe | number %>" disabled>
                        </div>
                     </div>
                     <div class="col-md-3">
                        <div class="form-group">
                           <label>Cước vận chuyển thực tế</label>
                           <span class="text-danger">(*)</span>
                           <input type="text" class="form-control" value="<% formDeliveryTrip.total_cost_transition  %>" disabled>
                           <span class="invalid-feedback d-block" role="alert">
                           <strong><% errors['total_cost_transition'][0] %></strong>
                           </span>
                        </div>
                     </div>
                     <div class="col-md-3" ng-if="formDeliveryTrip.road">
                        <div class="form-group">
                           <label>Chênh lệch</label>
                           <input type="text" class="form-control" value="<% formDeliveryTrip.diff_cost | my_number %>" disabled>
                        </div>
                     </div>
                     <div class="col-md-3 d-flex align-items-center">
                        <div class="form-group">
                           <div class="border-checkbox-section">
                              <div class="border-checkbox-group border-checkbox-group-primary">
                                 <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="form.delivery_tax_included" ng-disabled="formDeliveryTrip.road.is_tanphat || mode == 'show'">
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
                           <input type="text" class="form-control" ng-model="formDeliveryTrip.toll_cost" disabled>
                           <span class="invalid-feedback d-block" role="alert">
                           <strong><% errors['toll_cost'][0] %></strong>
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
                  </div>
                  <div class="col-md-12">
                     <div class="form-group">
                        <label>File đính kèm: </label>
                        <div class="d-flex">
                           <div class="document-item" ng-repeat="d in form.documents">
                              <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                              <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>">
                              <% getFileName(d) %>
                              </a>
                           </div>
                           <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                              <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                              <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                              <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                              <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>">
                              <% d.name ? d.name : 'Chọn file' %>
                              </label>
                              <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
                           </div>
                           <div class="document-item">
                              <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary" ng-click="addFile()"></a>
                           </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                        <strong>
                        <% errors['attachments'][0] %>
                        </strong>
                        </span>
                     </div>
                  </div>
                  <div class="card-header">
                     <h4>Chi tiết</h4>
                  </div>
                  <div class="card-block">
                     <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.activities.length" >
                        <thead>
                           <tr>
                              <th>STT</th>
                              <th>Mã phiếu</th>
                              <th>Khách hàng</th>
                              <th>Tuyến đường</th>
                              <th>Số km</th>
                              <th>Cước vận chuyển</th>
                              <th>Người yêu cầu</th>
                              <th>Hàng cồng kềnh</th>
                              <th>Công ty hỗ trợ</th>
                              <th>Mã phí</th>
                              <th>Mã vụ việc</th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr ng-repeat="e in form.activities">
                              <td class="text-center"><% $index + 1 %></td>
                              <td>
                                 <a ng-if="e.warehouse_export_id" href="/admin/warehouse/warehouse_exports/<% e.warehouse_export_id %>/show" target="_blank">
                                 <% e.code %>
                                 </a>
                                 <a ng-if="e.warehouse_import_id" href="/admin/warehouse/warehouse_imports/<% e.warehouse_import_id %>/show" target="_blank">
                                 <% e.code %>
                                 </a>
                              </td>
                              <td>
                                 <span ng-if="e.warehouse_export_id"> <% e.warehouse_export_request.customer.code + ' - ' + e.warehouse_export_request.customer.fullname %> </span>
                                 <span ng-if="e.warehouse_import_id"> <% e.warehouse_import_request.customer.code + ' - ' + e.warehouse_import_request.customer.fullname %> </span>
                              </td>
                              <td><% e.road.name %></td>
                              <td><% e.total_km_actual %></td>
                              <td>
                                 <input class="form-control" ng-model="e.total_cost_transition"  ng-disabled=" mode == 'show' ">
                                 <span class="invalid-feedback d-block" role="alert">
                                 <strong><% errors['activities.' + $index + '.total_cost_transition'][0] %></strong>
                                 </span>
                              </td>
                              <td ng-if="e.warehouse_export_id"><% e.warehouse_export_request.product_export_request.employee_create.info.fullname %></td>
                              <td ng-if="e.warehouse_import_id"><% e.warehouse_import_request.product_import_request.employee_create.info.fullname %></td>
                              <td class="v-align-middle text-center">
                                 <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                       <input class="border-checkbox" type="checkbox" id="items<% $index %>" ng-model="e.is_bulky" ng-disabled=" mode == 'show' "
                                          ng-checked="e.is_bulky == 1"
                                          ng-change="e.changeBulky(e.is_bulky)">
                                       <label class="border-checkbox-label m-0" for="items<% $index %>"></label>
                                    </div>
                                 </div>
                              </td>
                              <td class="v-align-middle text-center">
                                 <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                       <input class="border-checkbox" type="checkbox" id="itemsCom<% $index %>" ng-model="e.is_company_sp"  ng-disabled=" mode == 'show' "
                                          ng-checked="e.is_company_sp == 1"
                                          ng-change="e.changeCompanySp(e.is_company_sp, $index)">
                                       <label class="border-checkbox-label m-0" for="itemsCom<% $index %>"></label>
                                    </div>
                                 </div>
                              </td>
                              <td class="v-align-middle text-center">
                                 <select class="form-control select2-dynamic"
                                    ng-class="{'is-invalid': errors && errors.cost_debt_id}"
                                    ng-model="e.cost_debt_id"  ng-disabled=" mode == 'show' ">
                                    <option value="">Chọn mã phí</option>
                                    <option ng-repeat="acc in cost_debts track by $index" ng-value="acc.id" ng-selected="acc.id == e.cost_debt_id">
                                       <% acc.name %>
                                    </option>
                                 </select>
                                 <span class="invalid-feedback d-block" role="alert">
                                 <strong><% errors['activities.' + $index + '.cost_debt_id'][0] %></strong>
                                 </span>
                              </td>
                              <td class="v-align-middle text-center">
                                 <select class="form-control select2-dynamic select-work-<% $index %>"
                                    ng-class="{'is-invalid': errors && errors.work_id}"
                                    ng-model="e.work_id"  ng-disabled=" mode == 'show' ">
                                    <option value="">Chọn mã vụ việc</option>
                                    <option ng-repeat="acc in works track by $index" ng-value="acc.id" ng-selected="acc.id == e.work_id">
                                       <% acc.codename %>
                                    </option>
                                 </select>
                                 <span class="invalid-feedback d-block" role="alert">
                                 <strong><% errors['activities.' + $index + '.work_id'][0] %></strong>
                                 </span>
                              </td>
                           </tr>
                        </tbody>
                     </table>
                     <div ng-if="!formDeliveryTrip.warehouse_exports.length && !formDeliveryTrip.warehouse_imports.length">Chưa có phiếu nào</div>
                     <span class="invalid-feedback d-block" role="alert">
                     <strong><% errors['activities'][0] %></strong>
                     </span>
                  </div>
               </div>
            </div>
         </div>
         <div class="tab-pane p-0" id="lai_xe">
            <div class="row" ng-if="formDeliveryTrip.vehicle.driver_type == 1 || !formDeliveryTrip.vehicle">
               <div class="col-md-3">
                  <label>Chưa có dữ liệu</label>
               </div>
            </div>
            {{--                                // lai xe thuoc cong ty--}}
            <div class="row" ng-if="formDeliveryTrip.vehicle.driver_type == 2">
               <div class="col-md-3">
                  <label>Tên lái xe: <% getNameDriver(formDeliveryTrip.company_driver_id); %></label>
               </div>
               <div class="col-md-3">
                  <label>Công lái xe: <% getInfoLaixe(formDeliveryTrip.road_id).cong_lai_xe | number %> </label>
               </div>
               <div class="col-md-3">
                  <label>Chi phí xăng xe: <% getInfoLaixe(formDeliveryTrip.road_id).xang | number:0 %></label>
               </div>
               <div class="col-md-3">
                  <label>Chi phí khác: <% getInfoLaixe(formDeliveryTrip.road_id).mai_lo | number %></label>
               </div>
            </div>
            {{--                                 // lai xe thuoc cong ty--}}
            <div class="row" ng-if="formDeliveryTrip.vehicle.driver_type == 2">
               <div class="col-md-3">
                  <label>Vé cầu đường: <% getInfoLaixe(formDeliveryTrip.road_id).ve_cau_duong | number %></label>
               </div>
                <div class="col-md-3">
                    <label>Công tác phí: <% formDeliveryTrip.business_trip_cost  %></label>
                </div>
{{--               <div class="col-md-3">--}}
{{--                  <label>Km định mức: <% getInfoLaixe(formDeliveryTrip.road_id).km_dinh_muc | number %></label>--}}
{{--               </div>--}}
{{--               <div class="col-md-3">--}}
{{--                  <label>Km thực chạy: <% getInfoLaixe(formDeliveryTrip.road_id).km_thuc_chay %></label>--}}
{{--               </div>--}}
{{--               <div class="col-md-3">--}}
{{--                  <label>Chênh lệch: <% getInfoLaixe(formDeliveryTrip.road_id).chenh_lech %></label>--}}
{{--               </div>--}}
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
                     <th class="v-align-middle">Hợp đồng</th>
                     <th class="v-align-middle">Khách hàng</th>
                     <th class="v-align-middle">Mã phí</th>
                     <th class="v-align-middle">Mã vụ việc</th>
                     <th class="v-align-middle">Tên vụ việc</th>
                     <th class="v-align-middle">Ghi chú</th>
                  </tr>
               </thead>
               <tbody>
                  <tr ng-repeat="a in form.accounting track by $index">
                     <td class="text-left"><% a.account.name %></td>
                     <td class="text-left"><% a.account.identify_number %></td>
                     <td class="text-right v-align-middle"><% a.type == 1 ?  (a.money_value_exchange | number:0.0-0) : '' %></td>
                     <td class="text-right v-align-middle"><% a.type == 2 ? (a.money_value_exchange  | number:0.0-0)  : '' %></td>
                     <td class="text-left v-align-middle">
                        <span ng-if="a.customer_id && a.customer.code"><% a.customer.code %></span>
                        <span ng-if="a.employee_id"><% a.employee.info.code %></span>
                        <span ng-if="a.product_id"><% a.product.code %></span>
                        <span ng-if="a.customer_id && !a.customer.code"><% a.supplier.code %></span>
                        <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                     </td>
                     <td class="text-left v-align-middle">
                        <span ng-if="a.customer_id && a.customer.fullname"><% a.customer.fullname %></span>
                        <span ng-if="a.employee_id"><% a.employee.info.fullname %></span>
                        <span ng-if="a.product_id"><% a.product.name %></span>
                        <span ng-if="a.customer_id && !a.customer.fullname"><% a.supplier.fullname %></span>
                        <span ng-if="a.obj_part_id"><% a.obj_part.name %></span>
                     </td>
                     <td class="text-left v-align-middle">
                        <span ng-if="a.obj_department_id"><% a.obj_department.code %></span>
                     </td>
                     <td class="text-left v-align-middle">
                        <span ><% a.contractable.code %></span>
                     </td>
                     <td class="text-left v-align-middle">
                        <span ><% a.contractable.customer.code %> - <% a.contractable.customer.fullname %></span>
                     </td>
                     <td class="text-left v-align-middle" >
                        <span ng-if="a.cost_debt_id"><% a.cost_debt.code %></span>
                     </td>
                     <td class="text-left v-align-middle" >
                        <span ng-if="a.work_id"><% a.work.code %></span>
                     </td>
                     <td class="text-left v-align-middle">
                        <span ng-if="a.work_id"><% a.work.name %></span>
                     </td>
                     <td class="">
                        <span><% formDeliveryTrip.diff_note %></span>
                     </td>
                  </tr>
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
