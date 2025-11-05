<div class="row">
    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['date_from'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['date_to'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="required-label">Kho vật lý</label>
                                    <select class="form-control select2-dynamic" ng-model="form.warehouse_id" ng-disabled="show">
                                        <option value="">Kho</option>
                                        <option ng-repeat="e in warehouses" value="<% e.id %>" ng-selected="form.warehouse_id == e.id">
                                            <% e.name %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['warehouse_id'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label>Ghi chú</label>
                                    <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <hr>
                                <div class="form-group custom-group">
                                    <label>File đính kèm (PDF): </label>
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
                                                accept=".pdf" id="document<% $index %>" name="attachments[]">
                                        </div>
                                        <div class="document-item" ng-if="!show">
                                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                                ng-click="addFile()"></a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                        <strong><% errors['attachments'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>


    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <h4>Phiếu kiểm kê</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="classify-section">
                            <div class="border-checkbox-section mb-1 ml-2" ng-repeat="w in form.inventory">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="kiem_ke_<% $index %>"
                                        ng-model="w.selected" value="<% w.id %>" ng-checked="!!w.selected" ng-disabled="show">
                                    <label class="border-checkbox-label m-0" for="kiem_ke_<% $index %>"><% w.self_inventory_code %></label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Chi tiết</h4>
                <div class="ml-auto" ng-if="!show">
                    <button class="btn btn-primary" ng-click="filter()" ng-disabled="loading.filter">
                        <i ng-if="!loading.filter" class="fa fa-filter"></i>
                        <i ng-if="loading.filter" class="fa fa-spinner fa-spin"></i>
                        Lấy dữ liệu
                    </button>
                </div>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_thua"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_thua')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_thua')" title="Vui lòng kiểm tra lại mục này"></i> Hàng thừa <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hang_thieu"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('hang_thieu')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_thieu')" title="Vui lòng kiểm tra lại mục này"></i> Hàng thiếu <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_thua">
                        <div class="table-responsive basic-table">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-200">Tên hàng</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal">Mã kho</th>
                                    <th>SL</th>
                                    <th class="space-normal">Đơn giá bán</th>
                                    <th class="space-normal">Thành tiền bán</th>
                                    <th class="space-normal">Đơn giá vốn</th>
                                    <th class="space-normal">Thành tiền vốn</th>
                                    <th class="td-width-150">Phiếu xử lý</th>
                                    <th class="td-width-200">Lý do <span class="text-danger">(*)</span></th>
                                    <th class="td-width-125">Giá xử lý</th>
                                    <th class="td-width-75">% Chi phí nhân viên</th>
                                    <th class="td-width-75">% Chi phí công ty</th>
                                    <th class="td-width-250">NV chịu</th>
                                    <th class="space-mormal">Chi phí nhân viên</th>
                                    <th class="space-mormal">Chi phí công ty</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(indexD, d) in form.surplus">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle td-width-200"><% d.product_name %></td>
                                        <td class="v-align-middle space-normal"><% d.model_name %></td>
                                        <td class="v-align-middle space-normal"><% d.product_code || d.code %></td>
                                        <td class="v-align-middle space-normal">
                                            <div ng-repeat="w in d.acc_warehouses">
                                                <% w.acc_warehouse_code %>
                                            </div>
                                        </td>
                                        <td class="v-align-middle space-normal"><% d.qty %></td>
                                        <td class="v-align-middle space-normal"><% d.sell_price | number %></td>
                                        <td class="v-align-middle space-normal"><% d.sell_amount | number %></td>
                                        <td class="v-align-middle space-normal"><% d.cost_price | number %></td>
                                        <td class="v-align-middle space-normal"><% d.cost_amount | number %></td>
                                        <td class="v-align-middle space-normal">
                                            <a ng-if="d.handleable_type == 'App\\\Model\\\Warehouse\\\InventoryImport'" href="/admin/warehouse/inventory_imports/<% d.handleable_id %>/show"><%  d.handleable_code  %></a>
                                            <a ng-if="d.handleable_type == 'App\\\Model\\\Warehouse\\\InventoryExport'" href="/admin/warehouse/inventory_imports/<% d.handleable_id %>/show"><%  d.handleable_code  %></a>
                                        </td>
                                        <td class="v-align-middle td-width-200">
                                            <input class="form-control" ng-model="d.reason" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['surplus.'+ indexD +'.reason'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-125">
                                            @if (isset($object) && $object->canApprove())
                                            <select class="form-control" ng-model="d.type_handle_price">
                                                <option value="1" ng-selected="d.type_handle_price == 1">Giá vốn</option>
                                                <option value="2" ng-selected="d.type_handle_price == 2">Giá bán</option>
                                            </select>
                                            @else
                                            <select class="form-control" ng-model="d.type_handle_price" ng-disabled="show">
                                                <option value="1" ng-selected="d.type_handle_price == 1">Giá vốn</option>
                                                <option value="2" ng-selected="d.type_handle_price == 2">Giá bán</option>
                                            </select>
                                            @endif
                                        </td>
                                        <td class="v-align-middle td-width-75">
                                            @if (isset($object) && $object->canApprove())
                                            <input class="form-control" ng-model="d.employee_cost_percent" />
                                            @else
                                            <input class="form-control" ng-model="d.employee_cost_percent" ng-disabled="show"/>
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.employee_cost_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-75">
                                            @if (isset($object) && $object->canApprove())
                                            <input class="form-control" ng-model="d.company_cost_percent" />
                                            @else
                                            <input class="form-control" ng-model="d.company_cost_percent" ng-disabled="show" />
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.company_cost_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-250">
                                            @if (isset($object) && $object->canApprove())
                                            <select class="form-control"
                                                    select2-employee
                                                    ng-model="d.fee_bearer_id">
                                                <option selected ng-if="d.fee_bearer_name" ng-value="d.fee_bearer_id">
                                                    <% d.fee_bearer_name %>
                                                </option>
                                            </select>
                                            @else
                                            <select class="form-control"
                                                    ng-disabled="show"
                                                    select2-employee
                                                    ng-model="d.fee_bearer_id">
                                                <option selected ng-if="d.fee_bearer_name" ng-value="d.fee_bearer_id">
                                                    <% d.fee_bearer_name %>
                                                </option>
                                            </select>
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.fee_bearer_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle space-normal"><% d.employee_cost | number %></td>
                                        <td class="v-align-middle space-normal"><% d.company_cost | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr>
                                        <td colspan="18" ng-if="form.surplus.length == 0">
                                            Không có dữ liệu
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['surplus'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="hang_thieu">
                        <div class="table-responsive basic-table">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-200">Tên hàng</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal">Mã kho</th>
                                    <th>SL</th>
                                    <th class="space-normal">Đơn giá bán</th>
                                    <th class="space-normal">Thành tiền bán</th>
                                    <th class="space-normal">Đơn giá vốn</th>
                                    <th class="space-normal">Thành tiền vốn</th>
                                    <th class="td-width-150">Phiếu xử lý</th>
                                    <th class="td-width-200">Lý do <span class="text-danger">(*)</span></th>
                                    <th class="td-width-125">Giá xử lý</th>
                                    <th class="td-width-75">% Chi phí nhân viên</th>
                                    <th class="td-width-75">% Chi phí công ty</th>
                                    <th class="td-width-250">NV chịu</th>
                                    <th class="space-mormal">Chi phí nhân viên</th>
                                    <th class="space-mormal">Chi phí công ty</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(indexD, d) in form.deficients">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td class="v-align-middle td-width-200"><% d.product_name %></td>
                                        <td class="v-align-middle space-normal"><% d.model_name %></td>
                                        <td class="v-align-middle space-normal"><% d.product_code || d.code %></td>
                                        <td class="v-align-middle space-normal">
                                            <div ng-repeat="w in d.acc_warehouses">
                                                <% w.acc_warehouse_code %>
                                            </div>
                                        </td>
                                        <td class="v-align-middle space-normal"><% d.qty %></td>
                                        <td class="v-align-middle space-normal"><% d.sell_price | number %></td>
                                        <td class="v-align-middle space-normal"><% d.sell_amount | number %></td>
                                        <td class="v-align-middle space-normal"><% d.cost_price | number %></td>
                                        <td class="v-align-middle space-normal"><% d.cost_amount | number %></td>
                                        <td class="v-align-middle space-normal">
                                            <a ng-if="d.handleable_type == 'App\\\Model\\\Warehouse\\\InventoryImport'" target="_blank" href="/admin/warehouse/inventory_imports/<% d.handleable_id %>/show"><%  d.handleable_code  %></a>
                                            <a ng-if="d.handleable_type == 'App\\\Model\\\Warehouse\\\InventoryExport'" target="_blank" href="/admin/warehouse/inventory_imports/<% d.handleable_id %>/show"><%  d.handleable_code  %></a>
                                        </td>
                                        <td class="v-align-middle td-width-200">
                                            <input class="form-control" ng-model="d.reason" ng-disabled="show"/>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.reason'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-125">
                                            @if (isset($object) && $object->canApprove())
                                            <select class="form-control" ng-model="d.type_handle_price">
                                                <option value="1" ng-selected="d.type_handle_price == 1">Giá vốn</option>
                                                <option value="2" ng-selected="d.type_handle_price == 2">Giá bán</option>
                                            </select>
                                            @else
                                            <select class="form-control" ng-model="d.type_handle_price" ng-disabled="show">
                                                <option value="1" ng-selected="d.type_handle_price == 1">Giá vốn</option>
                                                <option value="2" ng-selected="d.type_handle_price == 2">Giá bán</option>
                                            </select>
                                            @endif
                                        </td>
                                        <td class="v-align-middle td-width-75">
                                            @if (isset($object) && $object->canApprove())
                                            <input class="form-control" ng-model="d.employee_cost_percent" />
                                            @else
                                            <input class="form-control" ng-model="d.employee_cost_percent" ng-disabled="show"/>
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.employee_cost_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-75">
                                            @if (isset($object) && $object->canApprove())
                                            <input class="form-control" ng-model="d.company_cost_percent" />
                                            @else
                                            <input class="form-control" ng-model="d.company_cost_percent" ng-disabled="show" />
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.company_cost_percent'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle td-width-250">
                                            @if (isset($object) && $object->canApprove())
                                            <select class="form-control"
                                                    select2-employee
                                                    ng-model="d.fee_bearer_id">
                                                <option selected ng-if="d.fee_bearer_name" ng-value="d.fee_bearer_id">
                                                    <% d.fee_bearer_name %>
                                                </option>
                                            </select>
                                            @else
                                            <select class="form-control"
                                                    ng-disabled="show"
                                                    select2-employee
                                                    ng-model="d.fee_bearer_id">
                                                <option selected ng-if="d.fee_bearer_name" ng-value="d.fee_bearer_id">
                                                    <% d.fee_bearer_name %>
                                                </option>
                                            </select>
                                            @endif
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['deficients.'+ indexD +'.fee_bearer_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle space-normal"><% d.employee_cost | number %></td>
                                        <td class="v-align-middle space-normal"><% d.company_cost | number %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr>
                                        <td colspan="18" ng-if="form.deficients.length == 0">
                                            Không có dữ liệu
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['deficients'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
