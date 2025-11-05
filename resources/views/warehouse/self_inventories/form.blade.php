<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Kế hoạch kiểm kê</label>
                            <div class="input-group mb-0">
                                <div class="form-control py-1">
                                    <a target="_blank" href="<% form.parent_link %>"><% form.parent.code ? form.parent.code : '-' %></a>
                                </div>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="clearParent()" ng-disabled="show">
                                        <i class="fa fa-remove"></i>
                                    </button>
                                </span>
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchSelfInventory.open()" ng-disabled="show">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Ngày kiểm kê</label>
                            <input type="text" class="form-control date"
                                value="<% form.inventory_time %>" disabled>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="required-label">Kho</label>
                            <select class="form-control select-warehouse" ng-select2 ng-model="form.warehouses" multiple ng-change="changeWarehouse()" ng-disabled="show || form.has_parent">
                                <option value="">Chọn kho kiểm</option>
                                <option ng-repeat="w in warehouses" value="<% w.id %>" ng-selected="arrayInclude(form.warehouses, w.id)">
                                    <% w.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['warehouses'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label>Công ty thuê kho</label>
                            <select class="form-control" ng-select2 ng-model="form.company_rentals" multiple ng-disabled="show || form.has_parent || !form.warehouses || !form.warehouses.length">
                                <option value="">Chọn công ty</option>
                                <option ng-repeat="w in company_rentals" value="<% w.id %>" ng-selected="arrayInclude(form.company_rentals, w.id)">
                                    <% w.code %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['company_rentals'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <input type="text" class="form-control" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    @if (isset($object) && ($object->canUpdateResult() || $object->is_update_result))
                    <div class="col-md-12">
                        <hr>
                        <div class="form-group custom-group">
                            <label class="required-label">File kết quả (PDF): </label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.result_documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1">File <% $index + 1 %></a>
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
                                @if (!$object->is_update_result)
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                </div>
                                @endif
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    @endif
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
                    @if (isset($object) && ($object->canUpdateResult() || $object->is_update_result))
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#hang_thua_khac"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('hang_thua_khac')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_thua_khac')" title="Vui lòng kiểm tra lại mục này"></i> Hàng thừa khác <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#thanh_vien"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('thanh_vien')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('thanh_vien')" title="Vui lòng kiểm tra lại mục này"></i> Hội đồng kiểm kê <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item ml-auto">
                        <a class="nav-link btn btn-info" href="javascript:void(0)" ng-click="updateStock(form)">
                            <i class="fa fa-refresh" title="Làm mới số liệu"></i>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="td-width-300">Tên hàng</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Mã hàng</th>
                                    <th class="space-normal">ĐVT</th>
                                    <th class="space-normal">SL tồn kho</th>
                                    <th class="space-normal">Vị trí</th>
                                    <th class="space-normal">Công ty</th>
                                    <th class="space-normal">Lô</th>
                                    <th class="space-normal">Tồn theo lô</th>
                                    <th class="space-normal td-width-100">ĐVT kiểm kê</th>
                                    @if (isset($object) && ($object->canUpdateResult() || $object->is_update_result))
                                    <th class="space-normal">Thực kiểm <span class="text-danger">(*)</span></th>
                                    <th class="space-normal">Chênh lệch</th>
                                    <th class="space-normal">Ghi chú</th>
                                    @endif
                                    <th class="text-center v-align-middle" ng-if="!show && form.can_add_product">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="searchProduct(getOptions())" ng-disabled="!form.warehouses || !form.warehouses.length">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="(prodIndex, product) in form.products track by $index" ng-class="{'invalid': product.error}">
                                        <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle td-width-300"><% product.product_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.code %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                        <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                            <% product.qty | number %>
                                            <div class="text-danger" ng-repeat="com in product.company_rental_qtys">
                                                <% com.company_code %> - <% com.qty %>
                                            </div>
                                        </td>
                                        <td colspan="5" class="p-0"></td>
                                        <td rowspan="<% product.rowspan %>" ng-if="!show && form.can_add_product" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="form.removeProduct($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="(posIndex, position) in product.positions" ng-init="detail = position.details[0]; result = detail.results[0];" ng-class="{'invalid': product.error}">
                                        <td rowspan="<% position.rowspan %>" class="text-center v-align-middle">
                                            <% position.position.code || position.position_code %>
                                            <span class="text-danger">(<% position.qty | number %>)</span>
                                        </td>

                                        <td class="v-align-middle" rowspan="<% detail.rowspan %>"><% detail.company.code %></td>
                                        <td class="v-align-middle" rowspan="<% detail.rowspan %>"><% detail.lot.lot_number || detail.lot_number %></td>

                                        <td class="text-center v-align-middle"><% result.qty |number %></td>
                                        <td class="text-center v-align-middle td-width-100">
                                            <select class="form-control" ng-model="result.unit_id" ng-change="result.changeUnit(0)" ng-disabled="show">
                                                <option ng-repeat="u in result.units" ng-value="u.unit_id" ng-selected="u.unit_id == result.unit_id">
                                                    <% u.name %>
                                                </option>
                                            </select>
                                        </td>
                                        @if (isset($object) && $object->canUpdateResult())
                                        <td class="text-center v-align-middle">
                                            <input class="form-control" ng-model="result.real_qty" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.'+ $parent.$index +'.positions.'+ $index +'.details.0.results.0.real_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="result.note" />
                                        </td>
                                        @elseif (isset($object) && $object->is_update_result)
                                        <td class="text-center v-align-middle"><% result.real_qty %></td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle"><% result.note %></td>
                                        @endif
                                    </tr>
                                    <tr ng-repeat="(resIndex, result) in detail.results" ng-if="$index > 0" ng-class="{'invalid': product.error}">
                                        <td class="text-center v-align-middle"><% result.qty | number %></td>
                                        <td class="text-center v-align-middle a">
                                            <select class="form-control" ng-model="result.unit_id" ng-change="result.changeUnit($index)" ng-disabled="show">
                                                <option ng-repeat="u in result.units" ng-value="u.unit_id" ng-selected="u.unit_id == result.unit_id">
                                                    <% u.name %>
                                                </option>
                                            </select>
                                        </td>
                                        @if (isset($object) && $object->canUpdateResult())
                                        <td class="text-center v-align-middle">
                                            <input class="form-control" ng-model="result.real_qty" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.'+ prodIndex +'.positions.'+ posIndex +'.details.0.results.'+ resIndex +'.real_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="result.note" />
                                        </td>
                                        @elseif (isset($object) && $object->is_update_result)
                                        <td class="text-center v-align-middle"><% result.real_qty %></td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle"><% result.note %></td>
                                        @endif
                                    </tr>
                                    <tr ng-repeat-start="(detailIndex, detail) in position.details" ng-if="$index > 0" ng-init="result = detail.results[0]" ng-class="{'invalid': product.error}">
                                        <td class="v-align-middle" rowspan="<% detail.rowspan %>"><% detail.company.code %></td>
                                        <td class="v-align-middle" rowspan="<% detail.rowspan %>"><% detail.lot.lot_number || detail.lot_number %></td>
                                        <td class="text-center v-align-middle"><% result.qty | number %></td>
                                        <td class="text-center v-align-middle">
                                            <select class="form-control" ng-model="result.unit_id" ng-change="result.changeUnit(0)" ng-disabled="show">
                                                <option ng-repeat="u in result.units" ng-value="u.unit_id" ng-selected="u.unit_id == result.unit_id">
                                                    <% u.name %>
                                                </option>
                                            </select>
                                        </td>
                                        @if (isset($object) && $object->canUpdateResult())
                                        <td class="text-center v-align-middle">
                                            <input class="form-control" ng-model="result.real_qty" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.'+ prodIndex +'.positions.'+ posIndex +'.details.'+ detailIndex +'.results.0.real_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="result.note" />
                                        </td>
                                        @elseif (isset($object) && $object->is_update_result)
                                        <td class="text-center v-align-middle"><% result.real_qty %></td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle"><% result.note %></td>
                                        @endif
                                    </tr>
                                    <tr ng-repeat="(resIndex, result) in detail.results" ng-if="$index > 0 && $parent.$index > 0" ng-class="{'invalid': product.error}">
                                        <td class="text-center v-align-middle"><% result.qty | number %></td>
                                        <td class="text-center v-align-middle">
                                            <select class="form-control" ng-model="result.unit_id" ng-change="result.changeUnit($index)" ng-disabled="show">
                                                <option ng-repeat="u in result.units" ng-value="u.unit_id" ng-selected="u.unit_id == result.unit_id">
                                                    <% u.name %>
                                                </option>
                                            </select>
                                        </td>
                                        @if (isset($object) && $object->canUpdateResult())
                                        <td class="text-center v-align-middle">
                                            <input class="form-control" ng-model="result.real_qty" />
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.'+ prodIndex +'.positions.'+ posIndex +'.details.'+ detailIndex +'.results.'+ resIndex +'.real_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="result.note" />
                                        </td>
                                        @elseif (isset($object) && $object->is_update_result)
                                        <td class="text-center v-align-middle"><% result.real_qty %></td>
                                        <td class="text-center v-align-middle">
                                            <span ng-class="{'text-danger': result.diff_qty != 0}">
                                                <% result.diff_qty | number %>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle"><% result.note %></td>
                                        @endif
                                    </tr>

                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="!form.products.length">
                                        <td colspan="10">Chưa chọn hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['products'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="thanh_vien">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Thành viên</th>
                                <th>Chức vụ</th>
                                <th class="text-center v-align-middle" ng-if="!show">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="form.addMember()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="m in form.members">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td style="width: 400px">
                                        <select class="select2-dynamic form-control" ng-model="m.employee_id" ng-disabled="show">
                                            <option value="">Chọn thành viên</option>
                                            <option ng-repeat="e in form.employees" value="<% e.id %>" ng-selected="m.employee_id == e.id">
                                                <% e.info.fullname %> - <% e.info.department.code %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.employee_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <select class="form-control" ng-model="m.role_id" ng-disabled="show">
                                            <option value="">Chọn chức vụ</option>
                                            <option ng-repeat="r in m.roles" value="<% r.id %>" ng-selected="m.role_id == r.id">
                                                <% r.display_name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['members.' + $index + '.role_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle" ng-if="!show">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeMember($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.members.length">
                                    <td colspan="4">Chưa có thành viên</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['members'][0] %></strong>
                        </span>
                    </div>
                    <div class="tab-pane p-0" id="hang_thua_khac">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th class="td-width-300">Tên hàng</th>
                                <th class="space-normal">Model</th>
                                <th class="space-normal">Mã hàng</th>
                                <th class="space-normal">ĐVT</th>
                                <th class="space-normal">SL tồn</th>
                                <th class="space-normal">Vị trí</th>
                                <th class="space-normal">Thực kiểm</th>
                                @if (isset($object) && (!$object->is_update_result || $object->is_update_result && $object->status == 7))
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="form.addOtherProduct()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                                @endif
                            </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="(index, m) in form.other_products">
                                    <td rowspan="<% m.rowspan %>" class="text-center"><% $index + 1 %></td>
                                    <td rowspan="<% m.rowspan %>" class="td-width-300">
                                        <div class="d-flex align-items-center">
                                            <span ng-if="m.type != 'new'"><% m.product_name %></span>
                                            <input ng-if="m.type == 'new'" class="form-control" ng-model="m.product_name" />
                                            @if (isset($object) && (!$object->is_update_result || $object->is_update_result && $object->status == 7))
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="form.type_add='other_product';setOtherProdCurrent($index);searchProduct(getOptions())" ng-disabled="!form.warehouses || !form.warehouses.length">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            @endif
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['other_products.' + $index + '.product_name'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% m.rowspan %>"><% m.model_name %></td>
                                    <td rowspan="<% m.rowspan %>"><% m.product_code || m.code %></td>
                                    <td rowspan="<% m.rowspan %>">
                                        <select class="form-control" ng-select2 ng-model="m.unit_id" ng-if="m.type == 'new'">
                                            <option value="">Chọn ĐVT</option>
                                            <option ng-repeat="u in m.units" ng-value="u.id">
                                                <% u.name %>
                                            </option>
                                        </select>
                                        <span ng-if="m.type != 'new'"><% m.unit_name %></span>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['other_products.' + $index + '.unit_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td rowspan="<% m.rowspan %>"><% m.qty %></td>
                                    <td colspan="2" class="p-0"></td>
                                    @if (isset($object) && (!$object->is_update_result || $object->is_update_result && $object->status == 7))
                                    <td rowspan="<% m.rowspan %>" class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="form.removeOtherProduct($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                    @endif
                                </tr>
                                <tr ng-repeat="(indexPos, pos) in m.positions">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <select class="form-control select2-dynamic" ng-model="pos.position_id" ng-if="m.type == 'new'">
                                                <option value="">Chọn vị trí</option>
                                                <option ng-repeat="p in m.warehouse_positions" ng-value="p.id" ng-selected="pos.position_id == p.id">
                                                    <% p.code %>
                                                </option>
                                            </select>
                                            <button class="btn btn-link text-success p-0" type="button"
                                                ng-click="m.addPosition()" ng-if="m.type == 'new' && indexPos == 0">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="m.removePosition(indexPos)" ng-if="m.type == 'new' && indexPos != 0">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                        <span ng-if="m.type != 'new'"><% pos.position.code || pos.position_code %></span>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['other_products.' + index + '.positions.' + indexPos + '.position_id'][0] %></strong>
                                        </span>

                                    </td>
                                    @if (isset($object) && (!$object->is_update_result || $object->is_update_result && $object->status == 7))
                                    <td>
                                        <input class="form-control" ng-model="pos.real_qty" />
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['other_products.' + index + '.positions.' +indexPos+ '.real_qty'][0] %></strong>
                                        </span>
                                    </td>
                                    @else
                                    <td><% pos.real_qty | number %></td>
                                    @endif
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="!form.other_products.length">
                                    <td colspan="9">Không có dữ liệu</td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['other_products'][0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="card" ng-if="show">
            <div class="card-header d-flex align-items-center">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <textarea class="form-control" ng-model="form.comment" @if(isset($object) && !$object->canApprove()) disabled @endif></textarea>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['comment'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
