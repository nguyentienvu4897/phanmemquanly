<style>
    .icon-remove-column {
        position: absolute;
        top: -3px;
        right: 2px;
        cursor: pointer;
    }

    .form-tag .tags {
        border-radius: 5px;
    }

    .form-tag .tags .tag-list li {
        /* background-color: #e4e4e4;
    background: none; */
        background: -webkit-linear-gradient(top, #e4e4e4 0, #e4e4e4 47%, #e4e4e4 100%)
    }
</style>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên gói bảo dưỡng</label>
                            <input class="form-control" ng-model="form.name">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Mã gói bảo dưỡng</label>
                            <input class="form-control" ng-model="form.code">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.code[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Định mức đàm phán giá (%)</label>
                            <input class="form-control" ng-model="form.sale_max_percent">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.sale_max_percent[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Công ty quản lý gói bảo dưỡng</label>
                            <select class="form-control select2" ng-class="{'is-invalid': errors && errors.company_id}"
                                    ng-change="form.changeCompany()" ng-model="form.company_id">
                                <option value="" ng-selected="!form.company_id">Chọn công ty</option>
                                <option ng-repeat="company in form.companies" ng-value="company.id" ng-selected="form.company_id == company.id">
                                    <% company.name %>
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3"  ng-if="form.id">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Trạng thái</label>
                            <select class="form-control select2" ng-model="form.status">
                                <option value="">Chọn trạng thái</option>
                                <option value="1" ng-selected="form.status == 1">Hoạt động</option>
                                <option value="0" ng-selected="form.status == 0">Khóa</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.status[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.note[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Hệ số giá bán gói bảo dưỡng</label>
                            <input class="form-control" ng-model="form.coefficient_cost_price_service"
                                   only-number decimal-upto="2"
                                   ng-change="form.changeCoefficient()">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.coefficient_cost_price_service[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Danh mục kiểm tra bảo dưỡng định kỳ</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            {{-- <label>Áp dụng cho hàng hóa</label> --}}
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%">STT</th>
                                            <th style="width: 15%">Nội dung kiểm tra bảo dưỡng<span class="text-danger">(*)</span></th>
                                            <th style="width: 7%">ĐVT<span class="text-danger">(*)</span></th>
                                            <th style="width: 8%">SL<span class="text-danger">(*)</span></th>
                                            <th style="width: <% 60/form.levels.length %>%" class="position-relative" ng-repeat="l in form.levels track by $index">
                                                <span class="text-danger icon-remove-column" ng-click="form.removeLevel($index)"><i class="fa fa-remove"></i></span>
                                                <select class="form-control select2-dynamic" ng-model="l.level_id" ng-change="form.onChangeLevel(l, $index)">
                                                    <option value=''>Chọn cấp</option>
                                                    <option ng-repeat="s in levelsMaintain" ng-value="s.id" ng-selected="l.level_id == s.id">
                                                        <% s.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + 0 + '.levels.' + $index + '.level_id' ][0] %>
                                                    </strong>
                                                </span>
                                            </th>
                                            <th class="text-center p-0" style="width: 30px">
                                                <button class="btn btn-link" ng-click="form.addLevel()">
                                                    <i class="fa fa-plus"></i>
                                                </button>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="maintain in form.maintains track by $index">
                                            <td>
                                                <% $index + 1 %>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" ng-model="maintain.name">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + $index + '.name' ][0] %>
                                                    </strong>
                                                </span>
                                            </td>
                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="maintain.unit_id">
                                                    <option value="">ĐVT</option>
                                                    <option ng-repeat="u in units" ng-value="u.id" ng-selected="maintain.unit_id == u.id">
                                                        <% u.name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + $index + '.unit_id' ][0] %>
                                                    </strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input class="form-control" type="text" ng-model="maintain.quantity" only-number allow-decimal="false">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + $index + '.quantity' ][0] %>
                                                    </strong>
                                                </span>
                                            </td>

                                            <td ng-repeat="level in maintain.levels track by $index">
                                                <select class="form-control" ng-select2 ng-change="form.onchange()" ng-model="level.note_maintenance_ids" multiple>
                                                    <option ng-repeat="n in note_maintenances track by $index" ng-value="n.id" ng-selected="arrayInclude(level.note_maintenance_ids, n.id)">
                                                        <% n.key_name %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + $parent.$index + '.levels.' + $index + '.note_maintenance_ids' ][0] %>
                                                    </strong>
                                                </span>
                                            </td>

                                            <td class="text-center v-align-middle">
                                                <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeMaintain($index)">
                                                    <i class="fa fa-minus"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.maintains.length">
                                            <td colspan="8">Không có danh mục kiểm tra bảo dưỡng</td>
                                        </tr>
                                        <tr>
                                            <td colspan="8">
                                                <button class="btn btn-link p-0" ng-click="form.addMaintain()">
                                                    <i class="fa fa-plus"></i> Thêm danh mục kiểm tra bảo dưỡng
                                                </button>
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length">
                                            <td class="text-center" colspan="4">Định mức công</td>
                                            <td ng-repeat="level in form.levels">
                                                <input class="form-control" type="text" only-number decimal-upto="2" ng-model="level.quota_work"
                                                       ng-change="level.changeQuotaWork(level.quota_work)"
                                                >
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + 0 + '.levels.' + $index + '.quota_work' ][0] %>
                                                    </strong>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length">
                                            <td class="text-center" colspan="4">Hệ số công nghệ</td>
                                            <td ng-repeat="level in form.levels">
                                                <input class="form-control" type="text" ng-model="level.benefit_coefficient" only-number decimal-upto-2="2"
                                                ng-change="level.changeBenefitCoefficient(level.benefit_coefficient)">
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length">
                                            <td class="text-center" colspan="4">Giá vốn</td>
                                            <td ng-repeat="level in form.levels">
                                                <input class="form-control" type="text" ng-value="level.prime_cost | my_number" readonly>
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length">
                                            <td class="text-center" colspan="4">Giá công thức</td>
                                            <td ng-repeat="level in form.levels">
                                                <input class="form-control" type="text" ng-value="level.recipe_cost | my_number" readonly>
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length">
                                            <td class="text-center" colspan="4">Giá bán cơ sở</td>
                                            <td ng-repeat="level in form.levels">
                                                <input class="form-control" type="text" ng-model="level.base_price">
                                            </td>
                                        </tr>

                                        <tr ng-if="form.maintains.length">
                                            <td class="text-center" colspan=4>Gợi ý hàng hoá</td>
                                            <td ng-repeat="level in form.levels">
                                                <tags-input class="form-tag" placeholder="Thêm gợi ý" ng-model="level.key_word" replace-spaces-with-dashes="false"></tags-input>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong>
                                                        <% errors['maintains.' + 0 + '.levels.' + $index + '.key_word' ][0] %>
                                                    </strong>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length">
                                            <td colspan="8">
                                                Giá bán theo công ty
                                            </td>
                                        </tr>
                                        <tr ng-if="form.maintains.length"
                                            ng-class="{'text-bold': company.id == form.company_id}"
                                            ng-repeat="company in form.companies">
                                            <td class="text-left" colspan=4>
                                                <% company.name %>
                                            </td>
                                            <td ng-repeat="level in form.levels">
                                                <% (level._base_price * (company.id == form.company_id ? 1 : company.coefficient)) | number %>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Giá vốn theo công ty</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Công ty</th>
                            <th rowspan="2">Đơn giá công</th>
                            <th colspan="<% form.levels.length %>">Giá vốn</th>
                            <th rowspan="2">Hệ số giá bán</th>
                        </tr>
                        <tr>
                            <th ng-repeat="lv in form.levels">
                                <% lv.level_id ? lv.level_name : ('Cấp ' + ($index + 1)) %>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="company in form.companies" ng-class="{'text-bold': company.id == form.company_id}">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% company.name %></td>
                                <td><% company.work_price | number %></td>
                                <td ng-repeat="lv in form.levels">
                                    <% (lv.quota_work * company.work_price) | number  %>
                                </td>
                                <td>
                                    <input class="form-control text-right" type="text" ng-disabled="company.id == form.company_id"
                                           only-number decimal-upto="2" ng-model="company.coefficient">
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['company_coefficients'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Áp dụng cho hàng hóa</h4>
                <div id="product_button">
                    <button type="button" class="btn btn-primary" ng-click="searchProduct(quotation)"><i class="fa fa-search"></i> Hàng hóa</button>
                    <button type="button" class="btn btn-primary" ng-click="chooseProductGroup.open()"><i class="fa fa-search"></i> Nhóm hàng hóa</button>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th style="width: 60px">STT</th>
                                            <th style="min-width: 350px">Tên hàng</th>
                                            <th>Mã hàng</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody ng-repeat="group in form.groups">
                                        <tr>
                                            <th colspan="3" class="text-left">
                                                Nhóm hàng: <% group.name %>
                                            </th>
                                            <th class="text-left">
                                                <a href="javascript:void(0)" class="text-danger ml-1" ng-click="form.removeGroup(group)">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </th>
                                        </tr>
                                        <tr ng-repeat="product in group.products">
                                            <td class="text-center">
                                                <% $index + 1 %>
                                            </td>
                                            <td style="width: 350px">
                                                <span ng-bind-html="trustAsHtml(product.product_name || product.name)"></span>
                                            </td>
                                            <td>
                                                <span ng-bind-html="trustAsHtml(product.code)"></span>
                                            </td>
                                            <td>
                                                <a href="javascript:void(0)" class="text-danger ml-1" ng-click="form.removeProduct(group, product)">
                                                    <i class="fa fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.product_groups[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label>File đính kèm (PDF): </label>
            <span class="text-danger">(*)</span>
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
                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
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

</div>
@include('partials.modals.searchProduct')
