<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chung</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <!-- <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Kiểm soát duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Kiểm soát duyệt..."
                                    ng-value="form.approver.info.fullname || form.approver.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button"
                                        ng-click="searchEmployeeModal()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors['approver_id']">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                    </div> -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <span class="text-danger">(*)</span>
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
                            <label>File đính kèm: </label>
                            <span class="text-danger">(*)</span>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in form.documents">
                                    <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                        <i class="fa fa-times"></i>
                                    </a>
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments"
                                    title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
                                    <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i class="fa fa-times"></i></a>
                                    <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="!d.name"></label>
                                    <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="document<% $index %>" ng-if="d.name"></label>
                                    <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                    <input class="d-none attachments" data-index="<% $index %>" type="file" accept=".pdf,.jpg,.png,.jpeg,.docx,.xls,.xlsx,.ppt,.pptx,.doc,.zip" id="document<% $index %>" name="attachments[]">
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
                            <th rowspan="2">STT</th>
                            <th rowspan="2">Hàng hóa</th>
                            <th rowspan="2">ĐVT <span class="text-danger">(*)</span></th>
                            <th colspan="4" class="td-width-350">Khách hàng <span class="text-danger">(*)</span></th>
                            <th rowspan="2" class="space-normal">Tổng SL đặt</th>
                            <th rowspan="2" style="min-width: 150px;">Giá đề xuất mua trước VAT <span class="text-danger">(*)</span></th>
                            <th rowspan="2"  style="min-width: 120px;" class="space-normal">Thành tiền đề xuất</th>
                            <th colspan="2">VAT</th>
                            <th rowspan="2" class="space-normal">Giá niêm yết</th>
                            <th rowspan="2" class="space-normal">Tồn bán được</th>
                            <th rowspan="2" class="space-normal" class="text-center v-align-middle">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        <tr>
                            <th class="td-width-350">Khách hàng <span class="text-danger">(*)</span></th>
                            <th class="td-width-125">Số Lượng <span class="text-danger">(*)</span></th>
                            <th class="td-width-75">Ngày cần <span class="text-danger">(*)</span></th>
                            <th class="td-width-200">Ghi chú </th>
                            <th class="td-width-100">%</th>
                            <th>Số tiền</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products">
                                <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>" style="width: 350px; max-width: 350px">
                                    <% product.product_name %>
                                    <div><b>Mã hàng: </b ><% product.code %></div>
                                    <div ng-if="product.product_note">
                                        <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                                    </div>
                                    <button type="button" class="btn btn-link btn-mini d-block product-note"
                                        ng-click="product.showNote = !product.showNote" title="<% product.note %>"><i
                                            class="fa fa-pencil"></i> <% product.note || "Nhà cung cấp đề xuất" %>
                                    </button>
                                    <input class="form-control" type="text" ng-if="product.showNote"
                                        ng-model="product.note" ng-blur="product.showNote = false">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.note']">
                                        <strong><% errors['products.' + $index + '.note'][0] %></strong>
                                    </span>
                                </td>
                                <td rowspan="<% product.rowspan %>">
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
                                <td colspan="4" class="p-0 border-none"></td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.sum_qty | number %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <input class="form-control" ng-model="product.suggest_price">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.suggest_price']">
                                        <strong><% errors['products.' + $index + '.suggest_price'][0] %></strong>
                                    </span>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right"><% product.total_suggest_price | number %></td>
                                <td rowspan="<% product.rowspan %>">
                                    <input class="form-control" ng-model="product.vat_percent" disabled>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-right">
                                    <% product.total_amount_vat | my_number %>
                                </td>
                                <td rowspan="<% product.rowspan %>"><% product.price | number %></td>
                                <td rowspan="<% product.rowspan %>" class="text-right">
                                    <% product.display_in_warehouse || '-' %>
                                </td>
                                <td rowspan="<% product.rowspan %>">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat="c in product.customers track by $index">
                                <td>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Khách hàng" value="<% c.customer_code %> - <% c.customer_name %>" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="setCurrent(c);addCustomers()">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>

                                    <div class="d-flex justify-content-between mt-3">
                                        <div class="border-checkbox-section" title="Áp dụng" ng-if="$parent.$index == 0">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="applyAll<% $parent.$index +'.'+$index %>" ng-model="c.apply_all" ng-change="c.applyAll()" ng-disabled="!c.customer_id">
                                                <label class="border-checkbox-label color-black" for="applyAll<% $parent.$index +'.'+$index %>">AD tất cả</label>
                                            </div>
                                        </div>
                                        <button class="btn btn-link text-danger" type="button"
                                        ng-click="product.removeCustomer($index)" title="xóa dòng">

                                        <i class="fa fa-minus"></i>
                                    </button>
                                    </div>

                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.customer_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input class="form-control" type="number" placeholder="SL" min="0" ng-model="c.qty" step="0.1">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="td-width-125">
                                    <input class="form-control date" type="text" placeholder="Ngày cần" ng-model="c.date_needed" ng-change="c.autoFillDateNeed($parent.$index, $index)">
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['products.' + $parent.$index + '.details.' + $index + '.date_needed'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <textarea class="form-control" placeholder="Ghi chú" ng-model="c.note"></textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $parent.$index + '.details.' + $index + '.note']">
                                                    <strong><% errors['products.' + $parent.$parent.$index + '.details.' + $index + '.note'][0] %></strong>
                                                </span>
                                </td>


                            </tr>
                            <tr>
                                <!-- <td>
                                </td>
                                <td>
                                </td> -->
                                <td colspan="4" class="text-right">
                                    <button class="btn btn-link" type="button" ng-click="product.addCustomer()">
                                        <i class="fa fa-plus"></i> Thêm khách hàng
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="15">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
                <hr>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng cộng
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.total_cost | number %>" type="text" disabled>
                    </div>
                </div>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        VAT
                    </div>
                    <div class="col-md-3 p-b-10">
                        <div class="input-group mb-0">
                            <input class="form-control text-right" type="text" value="<% form.vat_cost | number %>"disabled>
                        </div>
                    </div>
                </div>
                <div class="row" ng-if="form.products && form.products.length">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng thanh toán
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.cost_after_vat | number %>" type="text" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="searchProduct" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.product_cate">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.supplier">
                                    <option value="">Nhà cung cấp</option>
                                    <option ng-repeat="s in suppliers" ng-value="s.id"><% s.fullname %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control" ng-model="search.brand_id">
                                    <option value="">Thương hiệu</option>
                                    <option ng-repeat="brand in brands" value="<% brand.id %>" ng-selected="form.brand_id == brand.id"><% brand.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control">
                                    <option value="">Hãng sản xuất</option>
                                    <option ng-repeat="manufacture in manufactures" value="<% manufacture.id %>">
                                        <% manufacture.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-success h-100 w-100" ng-click="resetSearchProduct()"><i class="fa fa-list" aria-hidden="true"></i> Tất cả</button>
                        </div>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="w-90">
                        <div class="w-100 d-flex">
                            <div class="w-25 p-1">
                                <select class="select2-in-modal form-control"
                                    ng-model="search.product_type">
                                    <option value="">Loại hàng hóa</option>
                                    <option ng-repeat="product_type in product_types" value="<% product_type.value %>">
                                        <% product_type.name %></option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <select class="select2-model-in-modal form-control"
                                    ng-model="search.model">
                                    <option value="">Model</option>
                                </select>
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Mã hàng hóa" type="text"
                                    ng-model="search.code">
                            </div>
                            <div class="w-25 p-1">
                                <input class="form-control" placeholder="Tên hàng hóa" type="text"
                                    ng-model="search.name">
                            </div>
                        </div>
                    </div>
                    <div class="w-10">
                        <div class="w-100 h-100 p-1">
                            <button class="btn btn-info h-100 w-100" ng-click="submitSearch()"><i class="fa fa-search" aria-hidden="true"></i> Tìm kiếm</button>
                        </div>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Hãng sản xuất</th>
                            <th class="text-center v-align-middle">Model</th>
                            <th class="text-center v-align-middle">Mã</th>
                            <th class="text-center v-align-middle">Nhóm</th>
                            <th class="text-center v-align-middle">Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
@include('partials.modals.searchCustomer')
@include('partials.modals.searchEmployee')
<hr>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(6)">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('inlandOrderRequest.index') }}?type=all" class="btn btn-danger btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>
