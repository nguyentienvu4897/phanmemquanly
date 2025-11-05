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
                            <div class="col-md-6" style="font-weight: bold">
                                1. Xe chạy thực tế
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Biển số xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control" ng-model="form.vehicle_id" disabled>
                                        <option value="" ng-selected="!form.vehicle_id">Chọn xe yêu cầu</option>
                                        <option ng-repeat="e in form.vehicles" ng-value="e.id" ng-selected="e.id == form.vehicle_id">
                                            <% e.license_plate.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.vehicle">
                                <div class="form-group">
                                    <label>Lái xe</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2-dynamic form-control" ng-model="form.driver_id" ng-if="form.vehicle.driver_type == 1" ng-disabled="isShow">
                                        <option value="" ng-selected="!form.driver_id">Chọn lái xe</option>
                                        <option ng-repeat="e in form.drivers" ng-value="e.id" ng-selected="e.id == form.driver_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <select class="select2-dynamic form-control" ng-model="form.company_driver_id" ng-if="form.vehicle.driver_type == 2" ng-disabled="isShow">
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
                                    <label>SĐT liên hệ</label>
                                    <input type="text" class="form-control" ng-value="form.driver.phone" disabled>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nhà cung cấp</label>
                                    <input type="text" class="form-control" ng-value="form.vehicle_supplier" disabled>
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
                                        <option ng-repeat="vehicleCate in form.vehicleCategories" ng-value="vehicleCate.id" ng-selected="vehicleCate.id == form.vehicle_category_id">
                                            <% vehicleCate.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3 border-right">
                                <div class="form-group">
                                    <label>Tải trọng xe tính cước</label>
                                    <input type="text" class="form-control" ng-model="form.vehicle_payload.name" disabled>
                                </div>
                            </div>



                            <div class="col-md-3 border-right">
                                <div class="form-group">
                                    <label>Tuyến đường</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control" ng-model="form.road_id" ng-change="changeRoad()" ng-disabled="isShow">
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

                            <div class="col-md-2 border-right">
                                <div class="form-group">
                                    <label>KM theo tuyến</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.total_km_actual" ng-disabled="isShow" ng-change="form.changeKmActual()">
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['total_km_actual']">
                                        <strong><% errors['total_km_actual'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <!-- <div class="form-group mt-2">
                                    <b>Số km 1 chiều: </b><% form.road.km | my_number %>
                                </div>
                                <div class="form-group">
                                    <b>Cước 1 chiều: </b><% form.road.cost | my_number %>
                                </div> -->
                                <div class="form-group">
                                    <div class="bordexr-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" ng-checked="form.is_two_way == 1"
                                                    id="is_two_way" ng-model="form.is_two_way" ng-change="form.go2Way()" ng-disabled="isShow">
                                            <label class="border-checkbox-label m-0" for="is_two_way">Đi 2 chiều</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>KM định mức</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.total_km_rated" disabled>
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
                                    <input type="text" class="form-control" ng-model="form.total_km_real" disabled>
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
                                    <input type="text" class="form-control" ng-model="form.km_start" ng-disabled="isShow">
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['km_start']">
                                        <strong><% errors['km_start'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Km lúc về</label>
                                    <span  ng-if="is_finish" class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.km_finish" ng-disabled="is_start || isShow">
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['km_finish']">
                                        <strong><% errors['km_finish'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="is_finish || isShow">
                                <div class="form-group">
                                    <label>Km đề xuất duyệt</label>
                                    <span  ng-if="is_finish" class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.total_km_suggest" ng-disabled="isShow">
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['total_km_suggest']">
                                        <strong><% errors['total_km_suggest'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.km_approved > 0">
                                <div class="form-group">
                                    <label>Km duyệt</label>
                                    <input type="text" class="form-control" ng-model="form.km_approved" disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['km_approved']">
                                        <strong><% errors['km_approved'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="isShow">
                                <div class="form-group">
                                    <label>Ngày bắt đầu</label>
                                    <input class="form-control datetime" type="text" ng-model="form.date_start_run" disabled/>
                                </div>
                            </div>

                            <div class="col-md-3" ng-if="isShow">
                                <div class="form-group">
                                    <label>Ngày kết thúc</label>
                                    <input class="form-control datetime" type="text" ng-model="form.date_finish_run" disabled/>
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-md-6" style="font-weight: bold">
                               3. Tiền cước
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3" ng-if="form.road && !form.road.is_tanphat">
                                <div class="form-group mt-2">
                                   Số km bắt đầu tính cước vượt trội: <% form.min_extra_km | my_number %>
                                </div>
                            </div>
                            <div class="col-md-3" ng-if="form.road && !form.road.is_tanphat">
                                <div class="form-group mt-2">
                                    Đơn giá cước vượt trội: <% priceListDeliveryVehiclePayload.extra_price | my_number %>/km
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Km vượt trội thực tế</label>
                                    <input type="text" class="form-control" ng-model="form.km_additional" ng-disabled="isShow">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Cước vượt trội thực tế</label>
                                    <input type="text" class="form-control" ng-model="form.price_additional" ng-change="form.changePriceAdditional()" ng-disabled="isShow">
                                </div>
                            </div>

                            <div class="col-md-4" ng-if="form.road && form.road.is_tanphat">
                                <div class="form-group mt-2">
                                    <b>Số km </b><% form.road.km | my_number %>
                                </div>
                                <div class="form-group">
                                    <b>Định mức cầu đường: </b><% form.road.road_cost | my_number %>
                                </div>
                                <div class="form-group">
                                    <b>Định mức mãi lộ: </b><% form.road.bribery_cost | my_number %>/km
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.road && form.road.is_tanphat">
                                <div class="form-group mt-2">
                                    <b>Định mức công lái xe: </b><% form.road.driver_salary | my_number %>/km
                                </div>
                                <div class="form-group">
                                    <b>Định mức xăng: </b><% form.road.fuel | my_number %>l/km
                                </div>
                                <div class="form-group">
                                    <b>Chi phí hao mòn: </b><% form.road.depreciation | my_number %>/km
                                </div>
                            </div>

                            <div class="col-md-4" ng-if="form.road && form.road.is_tanphat">
                                <div class="form-group">
                                    <label>Chi phí trả lái xe</label>
                                    <input type="text" class="form-control" value="<% form.driver_recipe %>" disabled>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.road">
                                <div class="form-group">
                                    <label>Cước vận chuyển theo công thức</label>
                                    <input type="text" class="form-control" value="<% form.delivery_recipe | number %>" disabled>
                                </div>
                            </div>
                            <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Cước vận chuyển thực tế</label>
                                        <span class="text-danger">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.total_cost_transition" ng-change="form.changeTotalCostTransition()" ng-disabled="isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['total_cost_transition'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4" ng-if="form.road">
                                    <div class="form-group">
                                        <label>Chênh lệch</label>
                                        <input type="text" class="form-control" value="<% form.diff_cost | my_number %>" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Ghi chú</label>
                                        <span class="text-danger" ng-if="form.diff_cost != 0 || form.business_trip_cost != 0">(*)</span>
                                        <input type="text" class="form-control" ng-model="form.diff_note" ng-disabled="isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['diff_note'][0] %></strong>
                                        </span>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Vé cầu đường</label>
                                        <input type="text" class="form-control" ng-model="form.toll_cost" ng-disabled="isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['toll_cost'][0] %></strong>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Công tác phí</label>
                                        <input type="text" class="form-control" ng-model="form.business_trip_cost" ng-disabled="isShow">
                                        <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['business_trip_cost'][0] %></strong>
                                            </span>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-items-center">
                                    <div class="form-group">
                                        <div class="border-checkbox-section">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="delivery_tax_included" ng-model="form.delivery_tax_included" ng-disabled="isShow">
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
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.activities.length">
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
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="e in form.activities">
                            <td class="text-center"><% $index + 1 %></td>
                            <td>
                                <a ng-if="e.warehouse_export_id" href="/admin/warehouse/warehouse_exports/<% e.warehouse_export_id %>/show" target="_blank">
                                    <% e.code %>
                                </a>
                                <a ng-if="e.warehouse_import_id" href="/admin/warehouse/warehouse_imports/<% e.warehouse_export_id %>/show" target="_blank">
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
                                <input class="form-control" ng-model="e.total_cost_transition" ng-disabled="isShow">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['activities.' + $index + '.total_cost_transition'][0] %></strong>
                                </span>
                            </td>
                            <td ng-if="e.warehouse_export_id"><% e.warehouse_export_request.product_export_request.employee_create.info.fullname %></td>
                            <td ng-if="e.warehouse_import_id"><% e.warehouse_import_request.product_import_request.employee_create.info.fullname %></td>

                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="items<% $index %>" ng-model="e.is_bulky" ng-change="e.changeBulky(e.is_bulky)" ng-disabled="isShow">
                                        <label class="border-checkbox-label m-0" for="items<% $index %>"></label>
                                    </div>
                                </div>
                            </td>

                            <td class="v-align-middle text-center">
                                <div class="border-checkbox-section">
                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                        <input class="border-checkbox" type="checkbox" id="itemsCom<% $index %>" ng-model="e.is_company_sp" disabled>
                                        <label class="border-checkbox-label m-0" for="itemsCom<% $index %>"></label>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div ng-if="!form.warehouse_exports.length">Chưa có phiếu nào</div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['activities'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="col-md-12">
    <div class="form-group">
        <label>File đính kèm: </label>
        <span ng-if="form.toll_cost" class="text-danger">(*)</span>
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


<div class="col-md-12" ng-if="isShow">
    <div class="form-group">
        <label>Lý do không duyệt</label>
        <textarea class="form-control" rows="3" ng-model="form.reason_deny" disabled></textarea>
        <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors_deny_approved %></strong>
                                    </span>
    </div>
</div>
