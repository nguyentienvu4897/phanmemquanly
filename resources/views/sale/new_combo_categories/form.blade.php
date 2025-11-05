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
                            <div class="col-md-3">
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

                            <div class="col-md-3">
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

                            <div class="col-md-3">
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
                            <div class="col-md-3">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Ghi chú</label>
                                    <input type="text" class="form-control" ng-model="form.note">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['note']">
                                        <strong><% errors['note'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>File đính kèm: </label>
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
                                                accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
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
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Mã khuyến mãi</h4>
                <div class="ml-auto">

                    <div id="product_button">
                        <button type="button" class="btn btn-primary" ng-click="addNewCampaign()"><i
                            class="fa fa-plus"></i>Thêm mã khuyến mãi</button>

                        <button type="button" class="btn btn-primary" ng-click="addNewGifts()"><i class="fa fa-plus"></i>Thêm hàng tặng</button>
                    </div>


                </div>
            </div>
            <div class="card-block">
                <div class="row" ng-repeat="campaign in form.combo_campaigns track by $index">
                    <div class="col-12 mb-4 d-flex">
                        <h5 class="mb-2"><% $index + 1 %>. Mã khuyến mãi</h5>
                        <button class="btn btn-link text-danger p-0" type="button"
                            ng-click="removeCampaigns($index)">
                            <i class="fa fa-minus"></i>
                        </button>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Tên mã khuyến mại <span class="text-danger">(*)</span></label>
                            <input type="text" class="form-control"
                                ng-model="campaign.name">
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="(errors && errors['combo_campaigns.' + $index + '.name'])">
                                <strong><% errors['combo_campaigns.' + $index + '.name'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại</label>
                            <select class="form-control btn-blank"
                                    ng-model="campaign.type">
                                <option value="0">Đơn lẻ</option>
                                <option value="1">Combo</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-2"><% campaign.type == '0' ? 'A. Hàng bán được hưởng khuyến mại' : 'A. Hàng bán được hưởng khuyến mại theo Combo' %></h5>
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng</th>
                                    <th>ĐVT</th>
                                    <th ng-if="campaign.type == '1'">Số lượng mua</th>
                                    <th>SL giới hạn <span class="text-danger">(*)</span></th>
                                    <th>Ghi chú</th>
                                    <th class="text-center v-align-middle">
                                        <button class="btn btn-link text-success p-0" type="button"
                                            ng-click="addComboProduct($index);searchProduct()">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="product in campaign.products">
                                    <td class="v-align-middle text-center"><% $index + 1 %></td>
                                    <td class="v-align-middle">
                                        <div><% product.product_name %></div>
                                    </td>
                                    <td class="v-align-middle"><% product.model_name || product.model.name %></td>
                                    <td class="v-align-middle"><% product.code %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                            <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="campaign.type == '1'" class="v-align-middle">
                                        <input type="number" class="form-control" ng-model="product.buy_qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.buy_qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input type="number" class="form-control" ng-model="product.max_qty">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input type="text" class="form-control" ng-model="product.note">
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button"
                                            ng-click="campaign.removeProduct($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!campaign.products.length">
                                    <td colspan="6">Không có hàng hóa</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-12">
                        <h5 class="mb-2">B. Hàng tặng theo mã khuyến mại</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2"></th>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2" class="cost-cell"><% campaign.type == '0' ? 'Số lượng hàng mua' : 'SL combo' %> <span class="text-danger">(*)</span></th>
                                        <th colspan="6">Hàng khuyến mãi</th>
                                        <th rowspan="2" class="text-center v-align-middle">
                                            <button class="btn btn-link" ng-click="campaign.addCheckpoint()"><i class="fa fa-plus"></i></button>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Mã tặng</th>
                                        <th>Hàng hóa tặng</th>
                                        <th>ĐVT</th>
                                        <th>SL được tặng <span class="text-danger">(*)</span></th>
                                        <th>SL giới hạn <span class="text-danger">(*)</span></th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="c in campaign.checkpoints">
                                        <td rowspan="<% c.rowspans %>">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="campaign.removeCheckpoint($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                        <td rowspan="<% c.rowspans %>" class="text-center align-items-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% c.rowspans %>" class="align-items-center v-align-middle">

                                            <input class="form-control" type="number" ng-model="c.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="c.addNewGroup()">
                                                <i class="fa fa-plus"></i> Hoặc
                                            </button>
                                        </td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                    </tr>
                                    <tr ng-repeat-start="g in c.groups" class="d-none">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-repeat-start="o in g.options">
                                        <td rowspan="<% o.rowspans %>" class="text-center align-items-center v-align-middle">
                                            <p><% $index + 1 %> </p>
                                            <button class="btn btn-link" ng-click="addOption(o);searchProduct()">
                                                <i class="fa fa-plus"></i> Và
                                            </button>
                                            <button class="btn btn-link text-danger"
                                                ng-click="g.removeOption($index)" ng-if="c.groups && c.groups.length">
                                                <i class="fa fa-times"></i> Xóa
                                            </button>
                                        </td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                    </tr>
                                    <tr ng-repeat="p in o.products">
                                        <td>
                                            <% p.product_name %> <br>
                                            <b>Mã hàng: </b><% p.code %>
                                        </td>
                                        <td>
                                            <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="p.unit_id">
                                                <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="form-group custom-group">
                                                <input type="text" class="form-control"
                                                    ng-model="p.qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control"
                                                ng-model="p.max_qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control"
                                                ng-model="p.note">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.note'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-link text-danger ml-2" ng-click="o.removeProduct($index)"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    {{-- <tr>
                                        <td colspan="4" class="text-center v-align-middle">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['checkpoints'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr> --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.gifts.length > 0">
                    <div class="col-12">
                        <h5 class="mb-2">HÀNG TẶNG THEO CHƯƠNG TRÌNH KHUYẾN MẠI</h5>
                    </div>
                    <div class="col-12">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th rowspan="2"></th>
                                        <th rowspan="2">Tên nhóm <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="cost-cell td-width-300">Các mã khuyến mại <span class="text-danger">(*)</span></th>
                                        <th rowspan="2" class="cost-cell">Số lượng hàng mua <span class="text-danger">(*)</span></th>
                                        <th colspan="6">Hàng khuyến mãi</th>
                                        <th rowspan="2" class="text-center v-align-middle">
                                            <button class="btn btn-link" ng-click="addNewGifts()"><i class="fa fa-plus"></i></button>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th>Mã tặng</th>
                                        <th>Hàng hóa tặng</th>
                                        <th>ĐVT</th>
                                        <th>SL được tặng <span class="text-danger">(*)</span></th>
                                        <th>SL giới hạn <span class="text-danger">(*)</span></th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="campaign in form.gifts">
                                        <td rowspan="<% campaign.rowspans %>" class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="removeGift($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                        <td rowspan="<% campaign.rowspans %>" class="v-align-middle">
                                            <div class="form-group custom-group">
                                                <input type="text" class="form-control"
                                                    ng-model="campaign.name">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $index + '.name'][0] %></strong>
                                                </span>
                                            </div>
                                        </td>
                                        <td rowspan="<% campaign.rowspans %>" class="v-align-middle td-width-300">
                                            <select class="form-control td-width-300" ng-select2 multiple
                                                ng-model="campaign.group_ids">
                                                <option ng-repeat="cc in form.combo_campaigns" value="<% $index %>"
                                                        ng-selected="arrayInclude(campaign.group_ids, $index)">
                                                    Nhóm <% $index + 1 %> - <% cc.name %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['gifts.' + $index + '.name'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="campaign.addCheckpoint()"><i class="fa fa-plus"></i> Thêm</button>
                                        </td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                    </tr>

                                    <tr ng-repeat-start="c in campaign.checkpoints">
                                        <td rowspan="<% c.rowspans %>" class="align-items-center v-align-middle">

                                            <input class="form-control" type="number" ng-model="c.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['gifts.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="c.addNewGroup()">
                                                <i class="fa fa-plus"></i> Hoặc
                                            </button>
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="campaign.removeCheckpoint($index)">
                                                <i class="fa fa-times"></i> Xóa
                                            </button>
                                        </td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                    </tr>
                                    <tr ng-repeat-start="g in c.groups" class="d-none">
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr ng-repeat-start="o in g.options">
                                        <td rowspan="<% o.rowspans %>" class="text-center align-items-center v-align-middle">
                                            <p><% $index + 1 %> </p>
                                            <button class="btn btn-link" ng-click="addOption(o);searchProduct()">
                                                <i class="fa fa-plus"></i> Và
                                            </button>
                                            <button class="btn btn-link text-danger"
                                                ng-click="g.removeOption($index)" ng-if="c.groups && c.groups.length">
                                                <i class="fa fa-times"></i> Xóa
                                            </button>
                                        </td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                        <td class="d-none"></td>
                                    </tr>
                                    <tr ng-repeat="p in o.products">
                                        <td>
                                            <% p.product_name %> <br>
                                            <b>Mã hàng: </b><% p.code %>
                                        </td>
                                        <td>
                                            <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="p.unit_id">
                                                <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="form-group custom-group">
                                                <input type="text" class="form-control"
                                                    ng-model="p.qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control"
                                                ng-model="p.max_qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" class="form-control"
                                                ng-model="p.note">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.note'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-link text-danger ml-2" ng-click="o.removeProduct($index)"><i class="fa fa-times"></i></button>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>


                                    {{-- <tr ng-repeat="c in campaign.checkpoints">
                                        <td>
                                            <input class="form-control" type="number" ng-model="c.qty">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['gifts.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td style="min-width: 600px">
                                            <div class="border mb-2 promo-group p-2" ng-repeat="g in c.groups">
                                                <div ng-repeat="o in g.options">
                                                    <div class="d-flex align-items-center">
                                                        <b ng-if="$index == 0" style="width: 50px">Nhận: </b>
                                                        <b ng-if="$index > 0" style="width: 50px">Hoặc: </b>
                                                        <div class="border mb-2 p-2">
                                                            <div ng-repeat="p in o.products">
                                                                <div class="d-flex promo-group-item m-1 align-items-center">
                                                                    <span ng-if="$index == 0" style="width: 100px">Nhận: </span>
                                                                    <span ng-if="$index > 0" style="width: 100px">Và: </span>
                                                                    <div class="promo-group-item-name ml-2"><b><% p.code %></b> - <% p.product_name %></div>
                                                                    <div class="form-group custom-group">
                                                                        <label class="form-label">SL khuyến mại</label>
                                                                        <input type="text" class="form-control"
                                                                            ng-model="p.qty">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                                        </span>
                                                                    </div>
                                                                    <div class="form-group custom-group">
                                                                        <label class="form-label">Đơn vị tính</label>
                                                                        <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="p.unit_id">
                                                                            <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                                                                <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                                            </option>
                                                                        </select>
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                                                        </span>
                                                                    </div>
                                                                    <div class="form-group custom-group ml-5">
                                                                        <label class="form-label">SL giới hạn</label>
                                                                        <input type="text" class="form-control"
                                                                            ng-model="p.max_qty">
                                                                        <span class="invalid-feedback d-block" role="alert">
                                                                            <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                                                        </span>
                                                                    </div>
                                                                    <button class="btn btn-link text-danger ml-2" ng-click="o.removeProduct($index)"><i class="fa fa-times"></i></button>
                                                                </div>
                                                            </div>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                                <strong><% errors['gifts.' + $parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$index + '.groups.' + $parent.$index + '.options.' + $index + '.products'][0] %></strong>
                                                            </span>
                                                            <button class="btn btn-link" ng-click="addOption(o);searchProduct()">
                                                                <i class="fa fa-plus"></i> Và
                                                            </button>
                                                            <button class="btn btn-link text-danger"
                                                                ng-click="g.removeOption($index)" ng-if="c.groups && c.groups.length">
                                                                <i class="fa fa-times"></i> Xóa
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['combo_campaigns.' + $parent.$parent.$index + '.checkpoints.' + $parent.$index + '.groups.' + $index + '.options'][0] %></strong>
                                                </span>
                                                <button class="btn btn-link" ng-click="g.addOption()">
                                                    <i class="fa fa-plus"></i> Hoặc
                                                </button>
                                                <button class="btn btn-link text-danger"
                                                    ng-click="c.removeGroup($index)" ng-if="c.groups && c.groups.length">
                                                    <i class="fa fa-times"></i> Xóa
                                                </button>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$parent.$index + '.checkpoints.' + $index + '.groups'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="c.addGroup()">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </td>
                                        <td class="text-center v-align-middle">
                                            <button class="btn btn-link text-danger p-0" type="button"
                                                ng-click="campaign.removeCheckpoint($index)">
                                                <i class="fa fa-minus"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="6" class="text-center v-align-middle">
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['checkpoints'][0] %></strong>
                                            </span>
                                            <button class="btn btn-link" ng-click="campaign.addCheckpoint()"><i class="fa fa-plus"></i> Thêm điều kiện</button>
                                        </td>
                                    </tr> --}}
                                    <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@include('partials.modals.searchProduct')
