<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4><% form.type_name %></h4>
                <div ng-if="form.parent_warehouse_import" class="ml-1" style="margin-bottom: 3px">
                    (Nhập lại cho phiếu <a href="/admin/warehouse/warehouse_imports/<% form.parent_warehouse_import.id %>/show" target="_blank"><% form.parent_warehouse_import.code %></a>)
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
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Phiếu đề nghị nhập kho</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Đề nghị nhập kho..."
                                            value="<% form.warehouse_import_request.code %>" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người giao hàng <span class="text-danger">(*)</span></label>
                                    <input type="text" class="form-control" ng-model="form.shipper" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Kho nhập </label>
                                    <input type="text" class="form-control" ng-model="form.warehouse.name" disabled>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="form-label">Người đề nghị</label>
                                    <input class="form-control" ng-value="form.warehouse_import_request.employee_create.info.fullname" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group custom-group mb-0">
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
                                    <label class="form-label">File đính kèm: <span class="text-danger">(*)</span> </label>
                                    <div class="d-flex">
                                        <div class="document-item mb-0" ng-repeat="d in form.documents">
                                            <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                        </div>
                                        <div class="document-item mb-0" ng-repeat="d in addition_attachments"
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

                            <div class="col-md-4 border-right" ng-if="form.transition_type == 2">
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
                            <div class="col-md-4" ng-if="form.transition_type == 2">
                                <div class="form-group">
                                    <label>Số Km dự kiến</label>
                                    <input type="text" class="form-control" ng-model="form.total_km_expected" disabled>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.transition_type == 2">
                                <div class="form-group">
                                    <label>Số Km chốt</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.total_km_actual" ng-disabled="!form.can_edit_road">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['total_km_actual']">
                                        <strong><% errors['total_km_actual'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4" ng-if="form.transition_type == 2">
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
                        <label ng-if="form.transition_type == 2">Chọn chuyến xe <span class="text-danger">(*)</span></label>
                        <div class="row" ng-if="form.transition_type == 2">
                            <div class="col-md-4" ng-repeat="t in form.trips">
                                <div class="form-group">
                                    <div class="input-group mb-0" ng-if="t.trip.status != 1">
                                        <select ng-model="t.delivery_trip_id" class="select2-dynamic form-control" name="trip_id">
                                            <option value="">Chọn chuyến xe</option>
                                            @foreach (\App\Model\Warehouse\DeliveryTrip::getForSelect(2, $import->id, \App\Model\Warehouse\WarehouseImport::class) as $t)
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
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_import_request.id">
                            <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Mã hàng hóa</th>
                                <th rowspan="2">Thương hiệu</th>
                                <th rowspan="2">Đơn vị tính</th>
                                <th rowspan="2">SL đề nghị</th>
                                <th rowspan="2">SL thực nhập</th>
                                <th colspan="3" class="text-center">Chi tiết</th>
                            </tr>
                            <tr>
                                <th class="text-center">Vị trí</th>
                                <th class="text-center">Tồn</th>
                                <th class="text-center">SL nhập</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.code %></td>
                                <td rowspan="<% product.rowspan %>"><% product.brand_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.request_qty | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty %></td>
                                <td colspan="3" class="p-0"></td>
                            </tr>
                            <tr ng-repeat="d in product.details">
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Chọn vị trí..."
                                               value="<% d.position.code %>" disabled>
                                        <span class="input-group-btn">
                                        <button class="btn btn-secondary" type="button" ng-click="selectPosition(d, product.product_id, product.unit_id, form.warehouse_id)">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['lots.' + $parent.$index + '.details.' + $index + '.position_id']">
                                    <strong><% errors['lots.' + $parent.$parent.$index + '.details.' + $index + '.position_id'][0] %></strong>
                                </span>
                                </td>
                                <td class="text-center">
                                    <% d.position.unit_qty || '-' %>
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
                            <tr ng-repeat-end>
                                <td colspan="3" class="text-center">
                                    <a href="javascript:void(0)" ng-click="product.addDetail()">
                                        <i class="fa fa-plus"></i> Thêm
                                    </a>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['lots.' + $index + '.details']">
                                    <strong><% errors['lots.' + $index + '.details'][0] %></strong>
                                </span>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane p-0" id="tab_product<% $index %>" ng-repeat="tab in form.tabs track by $index">
                        <table class="table table-bordered no-more-tables table-head-border table-hover" ng-if="form.warehouse_import_request.id">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>Đơn vị tính</th>
                                <th>SL thực nhập</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in tab.products">
                                <td><% $index + 1 %></td>
                                <td><% product.contract_product.product_name %></td>
                                <td><% product.contract_product.model_name %></td>
                                <td><% product.contract_product.code %></td>
                                <td><% product.contract_product.brand_name %></td>
                                <td><% product.contract_product.unit_name %></td>
                                <td class="text-center">
                                    <input class="form-control text-right" ng-model="product.qty" />
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div ng-if="!form.warehouse_import_request.id">Chưa chọn phiếu đề nghị</div>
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
