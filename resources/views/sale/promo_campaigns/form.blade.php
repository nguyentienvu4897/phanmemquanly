<style>
    .range-radio {
        width: 160px;
    }
</style>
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
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#thong_tin"
                        role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('thong_tin')}">
                        <i class="fa fa-exclamation-circle" ng-if="tabHasError('thong_tin')" title="Vui lòng kiểm tra lại mục này"></i> Thông tin khuyến mại <span class="text-danger">(*)</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#pham_vi"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('pham_vi')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('pham_vi')" title="Vui lòng kiểm tra lại mục này"></i> Phạm vi áp dụng <span class="text-danger">(*)</span>
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="thong_tin">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Mã chương trình</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.code">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['code']">
                                        <strong><% errors['code'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tên chương trình</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control" ng-model="form.name">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['name']">
                                        <strong><% errors['name'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Từ ngày</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control date" ng-model="form.from_date">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['from_date']">
                                        <strong><% errors['from_date'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Đến ngày</label>
                                    <span class="text-danger">(*)</span>
                                    <input type="text" class="form-control date" ng-model="form.to_date">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['to_date']">
                                        <strong><% errors['to_date'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Trạng thái</label>
                                    <span class="text-danger">(*)</span>
                                    <select class="form-control" ng-model="form.status">
                                        <option value="1">Kích hoạt</option>
                                        <option value="2">Chưa áp dụng</option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['status']">
                                        <strong><% errors['status'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ghi chú</label>
                                    <input type="text" class="form-control" ng-model="form.note">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['note']">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <hr>
                                <div class="form-group">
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
                                        <div class="document-item">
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
                    <div class="tab-pane p-0" id="pham_vi">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-radio mt-2">
                                    <div class="radio radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.scope" value="1">
                                            <i class="helper"></i> Toàn hệ thống
                                        </label>
                                    </div>
                                    <div class="radio radio-inverse d-flex align-items-center">
                                        <label class="range-radio">
                                            <input type="radio" ng-model="form.scope" value="2">
                                            <i class="helper"></i> Công ty
                                        </label>
                                        <select class="form-control select2" ng-disabled="form.scope != 2" ng-model="form.companies" ng-change="form.reloadDepartments()" multiple>
                                            <option ng-repeat="c in form.all_companies" value="<% c.id %>" ng-selected="arrayInclude(form.companies, c.id)">
                                                <% c.name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['scope']">
                                    <strong><% errors['scope'][0] %></strong>
                                </span>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['company_id']">
                                    <strong><% errors['company_id'][0] %></strong>
                                </span>
                            </div>
                            <div class="col-md-6">
                                <div class="form-radio mt-2">
                                    <div class="radio radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.customers" value="1">
                                            <i class="helper"></i> Toàn bộ khách hàng
                                        </label>
                                    </div>
                                    <div class="radio radio-inverse d-flex align-items-center">
                                        <label class="range-radio">
                                            <input type="radio" ng-model="form.customers" value="2">
                                            <i class="helper"></i> Nhóm khách hàng
                                        </label>
                                        <select class="form-control select2" ng-disabled="form.customers != 2" ng-model="form.customer_groups" multiple>
                                            <option ng-repeat="c in form.all_customer_groups" value="<% c.id %>" ng-selected="arrayInclude(form.customer_groups, c.id)">
                                                <% c.name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['customers']">
                                    <strong><% errors['customers'][0] %></strong>
                                </span>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['customer_group_id']">
                                    <strong><% errors['customer_group_id'][0] %></strong>
                                </span>
                            </div>
                            <div class="col-md-6">
                                <div class="form-radio mt-2">
                                    <div class="radio radio-inverse">
                                        <label>
                                            <input type="radio" ng-model="form.sellers" value="1">
                                            <i class="helper"></i> Toàn bộ nhân viên
                                        </label>
                                    </div>
                                    <div class="radio radio-inverse d-flex align-items-center">
                                        <label class="range-radio">
                                            <input type="radio" ng-model="form.sellers" value="2">
                                            <i class="helper"></i> Phòng ban
                                        </label>
                                        <select class="form-control select2" ng-disabled="form.sellers != 2" ng-model="form.departments" multiple>
                                            <option ng-repeat="d in form.available_departments" value="<% d.id %>" ng-selected="arrayInclude(form.departments, d.id)">
                                                <% d.name %>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['sellers']">
                                    <strong><% errors['sellers'][0] %></strong>
                                </span>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['department_id']">
                                    <strong><% errors['department_id'][0] %></strong>
                                </span>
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
                <div class="table-responsive">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Hàng hóa</th>
                                <th class="cost-cell">Số lượng</th>
                                <th>ĐVT</th>
                                <th colspan="2">Hàng khuyến mãi</th>
                                <th class="text-center v-align-middle">
                                    <button class="btn btn-link text-success p-0" type="button"
                                        ng-click="searchProductType = 'product';searchProduct()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td class="v-align-middle text-center" rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                <td class="v-align-middle" rowspan="<% product.rowspan %>">
                                    <div><% product.product_name %></div>
                                    <b>Model: </b><% product.model_name || product.model.name %><br>
                                    <b>Mã hàng: </b><% product.code %>
                                </td>
                                <td colspan="4" class="p-0"></td>
                                <td class="text-center v-align-middle" rowspan="<% product.rowspan %>">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat="c in product.checkpoints">
                                <td>
                                    <input class="form-control" type="number" ng-model="c.qty">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="c.unit_id">
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="c.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.checkpoints.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td style="min-width: 600px">
                                    <div class="border mb-2 promo-group p-2" ng-repeat="g in c.groups">
                                        <div ng-repeat="o in g.options">
                                            <div class="d-flex promo-group-item m-1 align-items-center">
                                                <span ng-if="$index == 0">Nhận: </span>
                                                <span ng-if="$index > 0">Hoặc: </span>
                                                <div class="promo-group-item-name ml-2"><b><% o.code %></b> - <% o.product_name %></div>
                                                <input class="form-control short-quantity mx-2" type="number" ng-model="o.qty">
                                                <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="o.unit_id">
                                                    <option ng-repeat="u in o.units" value="<% u.unit_id %>" ng-selected="o.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <button class="btn btn-link text-danger ml-2" ng-click="g.removeOption($index)"><i class="fa fa-times"></i></button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$index + '.groups.' + $parent.$index + '.options.' + $index + '.qty'][0] %></strong>
                                            </span>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['products.' + $parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$index + '.groups.' + $parent.$index + '.options.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['products.' + $parent.$parent.$index + '.checkpoints.' + $parent.$index + '.groups.' + $index + '.options'][0] %></strong>
                                        </span>
                                        <button class="btn btn-link" ng-click="addOption(g);searchProduct()">
                                            <i class="fa fa-plus"></i> Hoặc
                                        </button>
                                        <button class="btn btn-link text-danger"
                                            ng-click="c.removeGroup($index)" ng-if="c.groups && c.groups.length">
                                            <i class="fa fa-times"></i> Xóa
                                        </button>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.checkpoints.' + $index + '.groups'][0] %></strong>
                                    </span>
                                    <button class="btn btn-link" ng-click="c.addGroup()">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="product.removeCheckpoint($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-center v-align-middle">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $index + '.checkpoints'][0] %></strong>
                                    </span>
                                    <button class="btn btn-link" ng-click="product.addCheckpoint()"><i class="fa fa-plus"></i> Thêm điều kiện</button>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!form.products.length">
                                <td colspan="7">Không có hàng hóa</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
