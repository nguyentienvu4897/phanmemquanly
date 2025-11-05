<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Ngày lập</label>
                            <input class="form-control" type="text" value="<% form.created_at %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Người lập</label>
                            <input class="form-control" type="text" value="<% form.creator %>" disabled>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note">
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
                            <span class="text-danger">(*)</span>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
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
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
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
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
                <div style="width:180px" class="ml-auto mr-2">
                    <select class="form-control" ng-model="form.stock_query" ng-change="updateStock(form)">
                        <option value="">Xem tồn</option>
                        <option ng-repeat="w in form.warehouses" value="<% w.id %>" ng-selected="w.id == form.stock_query">
                            <% w.name %>
                        </option>
                    </select>
                </div>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Hàng hóa</th>
                            <th>ĐVT</th>
                            <th>Giá niêm yết</th>
                            <th>SL tồn</th>
                            <th>Khách hàng <span class="text-danger">(*)</span></th>
                            <th class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td>
                                    <div><% product.product_name %></div>
                                    <b>Model: </b><% product.model.name %><br>
                                    <b>Mã hàng: </b><% product.code %>
                                </td>
                                <td>
                                    <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.unit_id']">
                                        <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-right"><% product.price | number %></td>
                                <td class="text-center">
                                    <% product.display_in_stock || '-' %>
                                </td>
                                <td style="width: 500px;">
                                    <div ng-repeat="c in product.customers" class="d-flex mb-1">
                                        <div style="width: 565px" class="d-flex">
                                            <div class="px-1" style="width: 275px">
                                                <div class="input-group mb-0">
                                                    <input type="text" class="form-control" placeholder="Khách hàng"
                                                        ng-value="c.customer_name" disabled>
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" ng-click="setCurrent(c);addCustomers()">
                                                            <i class="fa fa-search"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.customer_id'][0] %></strong>
                                                </span>
                                            </div>
                                            <div class="px-1" style="width: 90px">
                                                <input class="form-control" type="number" placeholder="SL" min="0" ng-model="c.qty" step="1">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </div>
                                            <div class="px-1" style="width: 100px">
                                                <input class="form-control date" type="text" placeholder="Ngày cần" ng-model="c.date_needed">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.date_needed'][0] %></strong>
                                                </span>
                                            </div>
                                            <div class="px-1" style="width: 100px">
                                                <input class="form-control" type="text" placeholder="Ghi chú" ng-model="c.note">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.note'][0] %></strong>
                                                </span>
                                            </div>
                                        </div>
                                        <div style="width: 35px" class="text-center">
                                            <button class="btn btn-link text-danger" ng-click="product.removeCustomer($index)">
                                                <i class="fa fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button class="btn btn-link" type="button" ng-click="product.addCustomer()">
                                        <i class="fa fa-plus"></i> Thêm khách hàng
                                    </button>
                                    <div class="border-top d-flex py-1">
                                        <div class="w-75 px-1"><b>Tổng cộng:</b></div>
                                        <div class="w-25 px-1"><% product.sum_qty %></div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.details']">
                                        <strong><% errors['products.' + $index + '.details'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-center v-align-middle">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="7">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchProduct')
@include('partials.modals.searchCustomer')
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('productTransferRequest.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
