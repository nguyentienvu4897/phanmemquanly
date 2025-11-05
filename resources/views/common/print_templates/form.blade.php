<div class="row">
    <div class="col-md-12">
        <div class="card" style="margin-bottom: 10px">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Mã mẫu in</label>
                            <input class="form-control" type="text" ng-model="form.code">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['code']">
                                <strong><% errors['code'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên mẫu in</label>
                            <input class="form-control" type="text" ng-model="form.name">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['name']">
                                <strong><% errors['name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label" >Loại </label>
                            <div class="input-group mb-0">
                                <select ng-model="form.type" name="type" ng-change="getVariables(form.type)"
                                        class="select2 form-control"
                                        ng-class="{'is-invalid': errors && errors.origin_id}">
                                    <option ng-repeat="t in types" ng-value="t.id" ng-selected="form.type == t.id">
                                        <% t.name %>
                                    </option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type">
                        <strong><% errors.type[0] %></strong>
                    </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group" >
                            <label class="form-label" ng-class="{'required-label': form.type == 3}">Nhà cung cấp</label>
                            <select class="form-control select2" ng-model="form.supplier_id">
                                <option ng-repeat="s in suppliers" ng-value="s.id"
                                        ng-selected="form.supplier_id == s.id"><% s.short_name %>
                                </option>
                            </select>

                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.supplier_id">
                        <strong><% errors.supplier_id[0] %></strong>
                    </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="card">
    <div class="card-block">
        <label class="form-label">Chi tiết mẫu in</label> <span class="text-danger">(*)</span>
        <div class="row">
            <div class="col-lg-8">
                <div class="form-group mb-0">
                    <textarea class="form-control" id="template" rows="10" ng-model="form.template" ck-editor-print
                              ng-change="recalculateSize()"></textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.template">
                            <strong><% errors.template[0] %></strong>
                        </span>
                </div>
            </div>
            <div class="col-lg-4">
                <table class="table table-bordered no-more-tables table-hover table-head-border">
                    <thead>
                    <tr>
                        <th>Tên biến</th>
                        <th>Mô tả</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr ng-repeat-start="v in form.variables">
                        <td colspan="2" class="font-weight-bold"><% v.stt +'. ' +v.group %></td>
                    </tr>

                    <tr ng-repeat-start="i in v.objects" >
                        <td colspan="2" ng-if="i.type == 'ncc' && i.items.length > 0" class="font-weight-bold"><% i.stt %>. Nhà cung cấp</td>
                        <td colspan="2" ng-if="i.type == 'kh' && i.items.length > 0" class="font-weight-bold"><% i.stt %>.Khách hàng</td>
                        <td colspan="2" ng-if="i.type == 'cty' && i.items.length > 0" class="font-weight-bold"><% i.stt %>.Công ty</td>
                        <td colspan="2" ng-if="i.type == 'dia_chi_giao_hang' && i.items.length > 0" class="font-weight-bold"><% i.stt %>.Địa chỉ giao hàng</td>
                        <td colspan="2" ng-if="i.type == 'thoi_gian_giao_hang' && i.items.length > 0" class="font-weight-bold"><% i.stt %>.Thời gian giao hàng</td>
                        <td colspan="2" ng-if="i.type == 'dia_chi_nhan' && i.items.length > 0" class="font-weight-bold"><% i.stt %>.Địa chỉ nhận</td>
                        {{-- <td class="p-0" colspan="2" ng-if="! i.type"></td> --}}
                    </tr>

                    <tr ng-repeat="z in i.items" >
                        <td><% z.name %></td>
                        <td><% z.description %></td>
                    </tr>

                    <tr ng-repeat-end></tr>
                    <tr ng-repeat-end></tr>

                    <tr ng-if="!form.variables.length">
                        <td colspan="5">Chưa có dữ liệu</td>
                    </tr>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

