<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Hàng hóa</h4>
                <div style="width:180px" class="ml-auto mr-2" ng-if="!form.id">
                    <select class="form-control select2" ng-model="form.type">
                        <option ng-repeat="t in form.types" value="<% t.id %>" ng-selected="t.id == form.type">
                            <% t.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="!form.isParent">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng</th>
                            <th>Mã hàng</th>
                            <th>Model</th>
                            <th>Số lượng</th>
                            <th>ĐVT</th>
                            <th>Hình ảnh</th>
                            <th>
                                <button class="btn btn-link p-0 text-success" ng-click="searchProduct()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody ui-sortable ng-model="form.products">
                    <tr ng-repeat="p in form.products"  ng-class="{'odd-row': $index % 2 == 0}">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% p.product_name || p.product.name %></td>
                            <td><% p.code || p.product.code %></td>
                            <td><% p.model.name || p.product.model.name %></td>
                            <td>
                                <input class="form-control" ng-model="p.qty">
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                </span>
                            </td>

                            <td ng-if="! p.product">
                                <select class="form-control select2-dynamic unit-chooser" ng-model="p.unit_id">
                                    <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                    </option>
                                </select>

                            </td>

                            <td ng-if="p.product">
                                <select class="form-control select2-dynamic unit-chooser" ng-model="p.unit_id">
                                    <option ng-repeat="u in p.product.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                        <% u.unit.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                    </option>
                                </select>

                            </td>

                            <td class="text-center">
                                <img width="50" height="50" ng-src="<% p.avatar || p.product.avatar %>">
                            </td>
                            <td class="text-center v-align-middle">
                                <button class="btn btn-link p-0 text-danger" ng-click="form.removeProduct($index)">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!form.products.length">
                            <td colspan="5">Chưa có dữ liệu</td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered no-more-tables table-hover table-head-border" ng-if="form.isParent">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên báo giá mẫu</th>
                            <th>
                                <button class="btn btn-link p-0 text-success" ng-click="searchQuotationTemplate.open()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="p in form.quotation_templates">
                            <td class="text-center"><% $index + 1 %></td>
                            <td><% p.name %></td>
                            <td class="text-center v-align-middle">
                                <button class="btn btn-link p-0 text-danger" ng-click="form.removeQuotationTemplate($index)">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </td>
                        </tr>
                        <tr ng-if="!form.quotation_templates.length">
                            <td colspan="5">Chưa có dữ liệu</td>
                        </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors.products[0] %></strong>
                    <strong><% errors.quotation_templates[0] %></strong>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <label class="form-label">Tên mẫu</label>
                    <span class="text-danger">(*)</span>
                    <input type="text" class="form-control" ng-model="form.name">
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.name[0] %></strong>
                    </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Ghi chú</label>
                    <input type="text" class="form-control" ng-model="form.note">
                </div>
                <hr>
                <div class="form-group" ng-if="!form.isParent">
                    <label>File đính kèm: </label>
                    @include('partials.upload_files.v2.form', ['object_name' => 'form', 'field_name' => 'attachments', 'validate_name' => 'attachments'])
                </div>
            </div>
        </div>
    </div>
</div>
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>

    @if(@$object)
    <a href="{{route('QuotationTemplate.print', $object->id)}}" target="_blank">
        <button type="button" class="btn btn-success btn-cons">
            In tổng hợp
        </button>
    </a>

        <a href="{{route('QuotationTemplate.copy', $object->id)}}" target="_blank">
            <button type="button" class="btn btn-success btn-cons">
               Copy
            </button>
        </a>
        <a href="{{ route('QuotationTemplate.edit', $object->id) }}" class="btn btn-info btn-cons"
            ng-if="show">
                Sửa
        </a>

        <button type="button" class="btn btn-danger btn-cons" ng-click="delete()">
            Xóa
        </button>


    @endif


    <a href="{{ route('QuotationTemplate.index') }}" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
@include('partials.modals.searchProduct')
