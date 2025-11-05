<style>
    .employee-area {
        border: 1px dashed green !important;
        border-radius: 4px;
    }

    .employee-item {
        background-color: #2ecc71 !important;
        color: white;
        border-radius: 4px;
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
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Nhóm lỗi </label>
                                <span class="text-danger">(*)</span>
                                <input type="text" class="form-control" ng-model="form.name">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['name']">
                                    <strong><% errors['name'][0] %></strong>
                                </span>
                            </div>
{{--                            <div class="form-group">--}}
{{--                                <label class="form-label">Nhóm lỗi </label>--}}
{{--                                <span class="text-danger">(*)</span>--}}
{{--                                <div class="input-group mb-0">--}}
{{--                                    <select ng-model="form.group_error_id" name="group_error_id"--}}
{{--                                            class="select2 form-control" ng-class="{'is-invalid': errors && errors.group_error_id}">--}}

{{--                                        <option value="">Chọn nhóm lỗi</option>--}}
{{--                                        <option ng-repeat="errorGroup in errorGroups" value="<% errorGroup.id %>" ng-selected="form.group_error_id == errorGroup.id">--}}
{{--                                            <% errorGroup.name %>--}}
{{--                                        </option>--}}
{{--                                    </select>--}}
{{--                                    <span class="input-group-btn">--}}
{{--                                    <button class="btn btn-white" type="button" data-toggle="modal"--}}
{{--                                            data-target="#createOrigin">--}}
{{--                                        <i class="fa fa-plus"></i>--}}
{{--                                    </button>--}}
{{--                                 </span>--}}
{{--                                </div>--}}

{{--                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.origin_id">--}}
{{--                        <strong><% errors.origin_id[0] %></strong>--}}
{{--                    </span>--}}
{{--                            </div>--}}
                        </div>
                    </div>

                    <div class="col-md-9">

                        <div class="accordion" id="myaccordion">

                            <div class="card"  ng-repeat="deviceError in form.deviceErrors track by $index">
                                <div class="card-header btn"  data-toggle="collapse" data-target="#error<% $index %>" aria-expanded="true"
                                     data-parent="#myaccordion">
                                    Lỗi <% $index + 1 %>

                                    <button class="btn btn-link text-danger ml-auto" ng-click="form.removeError($index)"><i class="fa fa-times"></i></button>
                                </div>
                                <div class="card-body collapse <% $index == 0 ? 'show' : '' %>"  data-toggle="collapse"  aria-expanded=" false" id="error<% $index %>">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Tên lỗi </label>
                                                <span class="text-danger">(*)</span>
                                                <input type="text" class="form-control" ng-model="deviceError.name">
                                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.name' ]">
                                         <strong><% errors['deviceErrors.' + $index + '.name' ][0] %></strong>
                                    </span>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label class="form-label">Công định mức </label>
                                                <input type="text" class="form-control text-right" only-number ng-model="deviceError.recipe_work_norm">
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-label">Mô tả hiện tượng</label>
                                                <span class="text-danger">(*)</span>
                                                <textarea class="text-editor form-control" rows="10" ng-model="deviceError.description"></textarea>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.description' ]">
                                <strong><% errors['deviceErrors.' + $index + '.description' ][0] %></strong>
                        </span>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-label">Phân tích nguyên nhân</label>
                                                <span class="text-danger">(*)</span>
                                                <textarea class="text-editor form-control" rows="10" ng-model="deviceError.reason"></textarea>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.reason' ]">
                                <strong><% errors['deviceErrors.' + $index + '.reason' ][0] %></strong>
                        </span>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label class="form-label">Biện pháp xử lý</label>
                                                <span class="text-danger">(*)</span>
                                                <textarea class="text-editor form-control" rows="10" ng-model="deviceError.solution"></textarea>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.solution' ]">
                                         <strong><% errors['deviceErrors.' + $index + '.solution' ][0] %></strong>
                                    </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


{{--                        <div class="" ng-repeat="deviceError in form.deviceErrors track by $index">--}}
{{--                                <div class="mb-2 d-flex align-items-center">--}}
{{--                                    <u>Lỗi <% $index + 1 %></u>--}}
{{--                                    <button class="btn btn-link text-danger ml-auto" ng-click="form.removeError($index)"><i class="fa fa-times"></i></button>--}}
{{--                                </div>--}}

{{--                            <div class="row">--}}
{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label class="form-label">Tên lỗi </label>--}}
{{--                                        <span class="text-danger">(*)</span>--}}
{{--                                        <input type="text" class="form-control" ng-model="deviceError.name">--}}
{{--                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.name' ]">--}}
{{--                                         <strong><% errors['deviceErrors.' + $index + '.name' ][0] %></strong>--}}
{{--                                        </span>--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-6">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label class="form-label">Công định mức </label>--}}
{{--                                        <input type="text" class="form-control text-right" only-number ng-model="deviceError.recipe_work_norm">--}}
{{--                                    </div>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-12">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label class="form-label">Mô tả hiện tượng</label>--}}
{{--                                        <span class="text-danger">(*)</span>--}}
{{--                                        <textarea class="text-editor form-control" rows="10" ng-model="deviceError.description"></textarea>--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.description' ]">--}}
{{--                                <strong><% errors['deviceErrors.' + $index + '.description' ][0] %></strong>--}}
{{--                        </span>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-12">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label class="form-label">Phân tích nguyên nhân</label>--}}
{{--                                        <span class="text-danger">(*)</span>--}}
{{--                                        <textarea class="text-editor form-control" rows="10" ng-model="deviceError.reason"></textarea>--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.reason' ]">--}}
{{--                                <strong><% errors['deviceErrors.' + $index + '.reason' ][0] %></strong>--}}
{{--                        </span>--}}
{{--                                </div>--}}

{{--                                <div class="col-md-12">--}}
{{--                                    <div class="form-group">--}}
{{--                                        <label class="form-label">Biện pháp xử lý</label>--}}
{{--                                        <span class="text-danger">(*)</span>--}}
{{--                                        <textarea class="text-editor form-control" rows="10" ng-model="deviceError.solution"></textarea>--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors.' + $index + '.solution' ]">--}}
{{--                                         <strong><% errors['deviceErrors.' + $index + '.solution' ][0] %></strong>--}}
{{--                                    </span>--}}
{{--                                </div>--}}
{{--                            </div>--}}

{{--                        </div>--}}

                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['deviceErrors' ]">
                                         <strong><% errors['deviceErrors' ][0] %></strong>
                                    </span>
                        <button class="btn btn-info btn-sm mt-1" ng-click="form.addError()">
                            <i class="fa fa-plus"></i> Thêm
                        </button>

                    </div>

                </div>




            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Áp dụng cho hàng hóa</h4>
                <div id="product_button">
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
                                        <th>Thương hiệu</th>
                                        <th>Hãng sản xuất</th>
                                        <th></th>
                                    </tr>
                                    </thead>
                                    <tbody ng-repeat="group in form.groups">
                                    <tr>
                                        <th colspan="5" class="text-left">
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
                                            <span ng-bind-html="trustAsHtml(product.brand.name)"></span>
                                        </td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(product.manufacture.name)"></span>
                                        </td>
                                        <td>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>
                                    <% errors.group_ids[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
                <a href="{{ route('deviceErrors.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Hủy
                </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
