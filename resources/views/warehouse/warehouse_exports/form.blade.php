<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4><% form.type_name %></h4>
                <div ng-if="form.parent_warehouse_export" class="ml-1" style="margin-bottom: 3px">
                    (Xuất lại cho phiếu <a href="/admin/warehouse/warehouse_exports/<% form.parent_warehouse_export.id %>/show" target="_blank"><% form.parent_warehouse_export.code %></a>)
                </div>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#chung"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('chung')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('chung')" title="Vui lòng kiểm tra lại mục này"></i> Thông tin chung <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-if="form.has_delivery">
                        <a class="nav-link" data-toggle="tab" href="#van_chuyen"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('van_chuyen')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('van_chuyen')" title="Vui lòng kiểm tra lại mục này"></i> Vận chuyển <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#boc_xep"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('boc_xep')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('boc_xep')" title="Vui lòng kiểm tra lại mục này"></i> Bốc xếp <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="chung">
                        <div class="row">
                            <div class="col-md-3" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label class="form-label required-label">Loại yêu cầu</label>
                                    <select class="form-control select2" ng-model="form.type" disabled>
                                        <option value="">Loại yêu cầu</option>
                                        <option ng-repeat="type in types" ng-value="type.id" ng-selected="form.type == type.id">
                                            <% type.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors.type[0] %></strong>
                                </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Chọn phiếu đề nghị xuất kho <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <span class="input-group-btn">
                                            <button class="btn btn-info" type="button" ng-click="selectRequest()" ng-disabled="form.id">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                        <input type="text" class="form-control" placeholder="Đề nghị xuất kho..."
                                            value="<% form.warehouse_export_request.code %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="form.id">
                                                <i class="fa fa-remove"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['warehouse_export_request_id']">
                                        <strong><% errors['warehouse_export_request_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người nhận hàng <span class="text-danger">(*)</span></label>
                                    <select class="select2 form-control" ng-model="form.receiver_id">
                                        <option value="">Chọn người nhận</option>
                                        <option ng-repeat="e in employees" ng-value="e.id" ng-selected="e.id == form.receiver_id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['receiver_id']">
                                        <strong><% errors['receiver_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Kho xuất</label>
                                    <input type="text" class="form-control" ng-model="form.warehouse.name" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người đề nghị</label>
                                    <input class="form-control" ng-value="form.warehouse_export_request.employee_create.info.fullname" disabled>
                                </div>
                            </div>
                            <div class="col-md-9" ng-if="form.type == 18">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea class="form-control" ng-model="form.note"></textarea>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['note']">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6" ng-if="form.has_contract">
                                <div class="form-group custom-group">
                                    <label class="form-label">Hợp đồng</label>
                                    <input type="text" class="form-control" ng-model="form.contract.code" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6"  ng-if="form.type != 18">
                                <div class="form-group custom-group">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea class="form-control" ng-model="form.note"></textarea>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['note']">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group mb-0">
                                    <label class="form-label">File đính kèm: <span class="text-danger">(*)</span></label>
                                    <div class="d-flex">
                                        <div class="document-item mb-0" ng-repeat="d in form.documents">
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
                                            <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.jpeg,.docx,.doc,.xls,.xlsx,.csv" id="document<% $index %>" name="attachments[]">
                                        </div>
                                        <div class="document-item mb-0">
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
                        <div class="row" ng-if="form.has_customer">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Mã khách hàng: </b><% form.customer.code || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Khách hàng: </b><% form.customer_name || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type == 2">
                                <div class="form-group">
                                    <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type == 2">
                                <div class="form-group">
                                    <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Điạ chỉ giao hàng: </b><% form.delivery_place || '_____' %>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <div class="border-checkbox-section">
                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                            <input class="border-checkbox" type="checkbox" ng-checked="form.is_bulky == 1"
                                                   id="is_bulky" ng-model="form.is_bulky">
                                            <label class="border-checkbox-label m-0" for="is_bulky">Hàng cồng kềnh/nặng trên 50kg</label>
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="van_chuyen" ng-if="form.has_delivery">
                        <div class="row">

                            <div class="col-md-4" ng-if="form.canChangeTransportType">
                                <div class="form-group">
                                    <label>Vận chuyển</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control" ng-model="form.transition_type">
                                        <option value="">Chọn đối tượng vận chuyển</option>
                                        <option ng-repeat="t in transition_types" value="<% t.id %>" ng-selected="t.id == form.transition_type">
                                            <% t.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-fe edback d-block" role="alert" ng-if="errors && errors.transition_type">
                                            <strong><% errors.transition_type[0] %></strong>
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-4 border-right"  ng-if="form.transition_type == 2">
                                <div class="form-group">
                                    <label>Tuyến đường</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="select2 form-control" ng-model="form.road_id" ng-change="calculateDelivery(form)" ng-disabled="!form.can_edit_road">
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
                            <div class="col-md-4"  ng-if="form.transition_type == 2">
                                <div class="form-group">
                                    <label>Số Km dự kiến</label>
                                    <input type="text" class="form-control" ng-model="form.total_km_expected" disabled>
                                </div>
                            </div>
                            <div class="col-md-4"  ng-if="form.transition_type == 2">
                                <div class="form-group">
                                    <label>Số Km chốt</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.total_km_actual"  disabled>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['total_km_actual']">
                                        <strong><% errors['total_km_actual'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4"  ng-if="form.transition_type == 2">
                                <div class="form-group">
                                    <label>Ghi chú vận chuyển</label>
                                    <span class="text-danger" ng-if="form.total_km_actual != form.total_km_expected">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.transition_note">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['transition_note']">
                                        <strong><% errors['transition_note'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <label  ng-if="form.transition_type == 2">
                            Chọn chuyến xe
                            <span class="text-danger">(*)</span>
                        </label>
                        <div class="row"  ng-if="form.transition_type == 2">
                            <div class="col-md-4" ng-repeat="t in form.trips">
                                <div class="form-group">
                                    <div class="input-group mb-0" ng-if="t.trip.status != 1">
                                        <select ng-model="t.delivery_trip_id" class="select2-dynamic form-control"  name="trip_id">
                                            <option value="">Chọn chuyến xe</option>
                                            @foreach (\App\Model\Warehouse\DeliveryTrip::getForSelect(2, $data['id'], \App\Model\Warehouse\WarehouseExport::class) as $t)
                                                <option value="{{$t->id}}" ng-selected="t.delivery_trip_id == {{$t->id}}"  ng-disabled="t.trip.status == 3">
                                                    {{ $t->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="input-group-btn">
                                            <button class="btn btn-white addDeliveryTrip" type="button" data-toggle="modal"  ng-if="t.trip.status != 3"
                                                data-target="#createDeliveryTripModal">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            <button class="btn btn-white" type="button" ng-click="form.removeTrip($index)" ng-if="t.trip.status != 3">
                                                <i class="fa fa-times text-danger"></i>
                                            </button>
                                        </span>
                                    </div>
                                    <div class="form-control" ng-if="t.trip.status == 1">
                                        <a href="/admin/warehouse/delivery_trips/<% t.trip.id %>/show" target="_blank">
                                            <% t.trip.name %>
                                        </a>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['trips.' + $index + '.delivery_trip_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <button class="btn btn-success" ng-click="form.addTrip()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['trips'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="boc_xep">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Loại hình thuê</label>
                                    <select class="select2 form-control" ng-model='form.arrange_delivery.rent_type' ng-change="change(form.arrange_delivery.arrange_type, form.arrange_delivery.rent_type)">
                                        <option value="">Loại hình thuê</option>
                                        <option value="1" ng-selected="form.arrange_delivery.rent_type == 1">Công ty</option>
                                        <option value="2" ng-selected="form.arrange_delivery.rent_type == 2">Thuê ngoài</option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['rent_type'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nhà cung cấp</label>
                                    <select class="select2 form-control" ng-model="form.arrange_delivery.supplier_id" ng-disabled="form.arrange_delivery.rent_type == 1">
                                        <option value="" ng-selected="form.arrange_delivery.supplier_id == null">Nhà cung cấp</option>
                                        <option ng-repeat="s in supplies" ng-value="s.id" ng-selected="s.id == form.arrange_delivery.supplier_id">
                                            <% s.code +' '+ s.fullname %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['supplier_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Loại bốc xếp</label>
                                    <select class="select2 form-control" ng-model="form.arrange_delivery.arrange_type" ng-change="change(form.arrange_delivery.arrange_type, form.arrange_delivery.rent_type)">
                                        <option value="">Loại bốc xếp</option>
                                        <option ng-repeat="a in arrangeDeliveries" ng-value="a.id" ng-selected="a.id == form.arrange_delivery.arrange_type">
                                            <% a.type_name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['arrange_type'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Khối lượng hàng (Tấn)</label>
                                    <input type="text" only-number decimal-upto-2="2" class="form-control text-right" ng-model="form.arrange_delivery.weight">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['weight'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Đơn giá bốc xếp</label>
                                    <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.price" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Số tiền</label>
                                    <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.total_money" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>VAT</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control text-right" type="text" only-number decimal-upto="2" ng-model="form.arrange_delivery.vat">
                                        <span class="input-group-addon">%</span>
                                        <input class="form-control text-right" type="text" value="<% form.arrange_delivery.vat_price %>" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Số tiền sau VAT</label>
                                    <input type="text" class="form-control text-right" ng-model="form.arrange_delivery.after_total_money" disabled>
                                </div>
                            </div>
                        </div>

                        <div class="card-header d-flex align-items-center" ng-if="form.arrange_delivery.rent_type == 1">
                            <h4>Bảng chi tiết người nhận việc</h4>
                        </div>
                        <div class="card-block" ng-if="form.arrange_delivery.rent_type == 1">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th class="space-normal">STT</th>
                                        <th class="td-width-300">Nhân viên
                                            <span ng-if="!show" class="text-primary cursor-pointer f-14" ng-click="form.chooseEmployee()"><i class="fa fa-plus"></i></span></th>
                                        <th class="space-normal">Số tiền</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="item in form.executors">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <% item.employee_name %>
                                        </td>
                                        <td class="v-align-middle text-right">
                                            <input type="text" class="form-control" ng-model="item.employee_price"/>
                                            <span class="invalid-feedback d-block" role="alert" >
                                                <strong><% errors['executors.' + $index + '.employee_price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span ng-if="!show" class="text-danger cursor-pointer f-14" ng-click="form.removeExecutor($index)"><i class="fa fa-remove"></i></span>
                                        </td>
                                    </tr>

                                    <tr ng-if="form.executors.length == 0">
                                        <td colspan="5">
                                            Không có dữ liệu
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['executors'][0] %></strong>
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
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                           role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab_product<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_product == $index}" >
                            <% tab.name %>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="basic-table tab-pane p-0 active" id="hang_hoa">
                        <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_export_request.id">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2" class="td-width-300">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Mã hàng hóa</th>
                                <th rowspan="2">Thương hiệu</th>
                                <th rowspan="2">ĐV đề nghị</th>
                                <th rowspan="2">SL đề nghị</th>
                                <th rowspan="2">ĐV xuất</th>
                                <th rowspan="2" class="td-width-100">SL đề nghị (theo ĐV xuất)</th>
                                <th colspan="4" class="td-width-500 text-center" class="text-center">Chi tiết</th>
                                <th rowspan="2" class="td-width-100">SL xuất (theo ĐV xuất)</th>
                                <th rowspan="2" class="td-width-100">SL xuất (theo ĐV đề nghị)</th>
                                <th rowspan="2">Kiện</th>
                            </tr>
                            <tr>
                                <th class="text-center" style="width: 160px">Vị trí</th>
                                <th class="text-center" style="width: 200px">Lô</th>
                                <th class="text-center" style="width: 45px">Tồn</th>
                                <th class="text-center" style="width: 120px">SL xuất</th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products" ng-class="{ 'invalid': !product.can_export}">
                                    <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td style="white-space: normal; max-width: 50%" rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.brand_name %></td>
                                    <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.request_qty | number %></td>
                                    <td rowspan="<% product.rowspan %>" style="width: 150px">
                                        <select class="form-control select2-dynamic unit-chooser" ng-model="product.export_unit_id" ng-change="product.changeUnit()">
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.export_unit_id == u.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $index + '.export_unit_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.export_unit_request_qty | number %></td>
                                    <td colspan="4" class="p-0"></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.export_unit_qty | my_number %></td>
                                    <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | my_number %></td>
                                    <td rowspan="<% product.rowspan %>">
                                        <select class="form-control select2" ng-model="product.packages" multiple>
                                            <option ng-repeat="p in form.packages" value="<% p.id %>" ng-selected="arrayInclude(product.packages, p.id)">
                                                <% p.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['lots.' + $index + '.packages'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-repeat="d in product.details" ng-class="{'invalid': d.import_lot.unit_qty < d.qty || !product.can_export}">
                                    <td>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Chọn vị trí..."
                                                value="<% d.position.code %>" disabled>
                                            <span class="input-group-btn">
                                                <button class="btn btn-secondary" type="button" ng-click="selectPosition(d, product.product_id, product.export_unit_id, form.warehouse_id, '', form.company_id)">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['lots.' + $parent.$index + '.details.' + $index + '.position_id']">
                                            <strong><% errors['lots.' + $parent.$parent.$index + '.details.' + $index + '.position_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input type="text" class="form-control" placeholder="Chọn lô..."
                                                value="<% d.import_lot.lot_number %>" disabled>
                                            <span class="input-group-btn">
                                                <button class="btn btn-secondary" type="button" ng-disabled="!d.position || !d.position.id"
                                                    ng-click="selectImportLot(d, product.product_id, product.export_unit_id, d.position.id, form.company_id)">
                                                    <i class="fa fa-search"></i>
                                                </button>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['lots.' + $parent.$index + '.details.' + $index + '.import_lot_id']">
                                            <strong><% errors['lots.' + $parent.$parent.$index + '.details.' + $index + '.import_lot_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span ng-class="{'text-danger font-weight-bold': d.import_lot.unit_qty < d.qty}">
                                            <% d.import_lot.unit_qty ? (d.import_lot.unit_qty | number) : '-' %>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <input class="form-control short-quantity" ng-model="d.qty">
                                            <button class="btn btn-link text-danger" ng-click="product.removeDetail($index)">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['lots.' + $parent.$index + '.details.' + $index + '.qty']">
                                            <strong><% errors['lots.' + $parent.$parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-repeat-end  ng-class="{ 'invalid': !product.can_export}">
                                    <td colspan="4" class="text-center v-align-middle">
                                        <a href="javascript:void(0)" ng-click="product.addDetail()">
                                            <i class="fa fa-plus"></i> Thêm
                                        </a>
                                        <span class="invalid-feedback d-block" role="alert"
                                            ng-if="errors && errors['lots.' + $index + '.details']">
                                            <strong><% errors['lots.' + $index + '.details'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="6" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-center"><b><% form.sum_request_qty | my_number %></b></td>
                                    <td></td>
                                    <td class="text-center"><b><% form.sum_export_unit_request_qty | my_number %></b></td>
                                    <td colspan="2"></td>
                                    <td class="text-center"><b><% form.sum_stock %></b></td>
                                    <td class="text-center"><b><% form.sum_export_unit_qty | my_number %></b></td>
                                    <td class="text-center"><b><% form.sum_export_unit_qty | my_number %></b></td>
                                    <td class="text-center"><b><% form.sum_qty | my_number %></b></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                        <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_export_request.id">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>ĐV đề nghị</th>
                                <th>SL đề nghị</th>
                                <th>ĐV xuất</th>
                                <th>SL đề nghị (theo ĐV xuất)</th>
                                <th>SL xuất (theo DV đề nghị)</th>
                                <th>SL xuất (theo DV xuất)</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in tab.products" ng-class="{ 'invalid': !product.contract_product.can_export}">
                                <td class="v-align-middle"><% $index + 1 %></td>
                                <td class="v-align-middle"><% product.contract_product.product_name %></td>
                                <td class="v-align-middle"><% product.contract_product.model_name %></td>
                                <td class="v-align-middle"><% product.contract_product.code %></td>
                                <td class="v-align-middle"><% product.contract_product.brand_name %></td>
                                <td class="v-align-middle"><% product.contract_product.unit_name %></td>
                                <td class="v-align-middle text-center"><% product.request_qty | number %></td>
                                <td class="v-align-middle"><% product.export_unit_name %></td>
                                <td class="v-align-middle text-center"><% product.export_request_qty | number %></td>
                                <td>
                                    <input class="form-control short-quantity" ng-model="product.qty" ng-blur="product.checkQty()">
                                </td>
                                <td class="v-align-middle text-center"><% product.export_qty | number %></td>
                            </tr>
                            <tr>
                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                <td></td>
                                <td class="text-center"><b><% tab.sum_request_qty | my_number %></b></td>
                                <td></td>
                                <td class="text-center"><b><% tab.sum_export_request_qty | my_number %></b></td>
                                <td class="text-center"><b><% tab.sum_qty | my_number %></b></td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div ng-if="!form.warehouse_export_request.id">Chưa chọn phiếu đề nghị</div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['lots']">
                    <strong><% errors['lots'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.selectPositionModal')
@include('partials.modals.selectImportLotModal')
