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
                            Ngày tạo: <% form.created_at %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            Người tạo: <% form.creator %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            Đặt cho đơn hàng: <a href="/admin/orders/order_summaries/<% form.parent.id %>/show"><% form.parent.code %></a>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            Thương hiệu: <% form.brand.name %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.supplier_id">
                                <option value="">Chọn nhà cung cấp</option>
                                <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="form.supplier_id == s.id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Đơn vị tiền tệ</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.currency">
                                <option value="">Chọn đơn vị tiền</option>
                                <option ng-repeat="c in currencies" ng-value="c" ng-selected="form.currency == c">
                                    <% c %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['currency']">
                                <strong><% errors['currency'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" ng-model="form.note">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['note']">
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
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
                                <div class="document-item" ng-repeat="d in addition_attachments" title="<% d.name ? d.name : 'Chọn file' %>" ng-class="{'error': errors && errors['attachments.' + $index]}">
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
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi"
                            role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('chi_phi')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Chi phí
                        </a>
                    </li>
                </ul>
                <div class="tab-content tab-custom mb-3">
                    <div class="tab-pane p-0 active" id="hang_hoa">
                        <div class="table-responsive">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên hàng hóa</th>
                                        <th>Model</th>
                                        <th>Code đặt hàng</th>
                                        <th>HS Code</th>
                                        <th>ĐVT</th>
                                        <th>SL đặt</th>
                                        <th>Giá công bố của công ty (VNĐ)</th>
                                        <th>Giá NCC đề xuất <% form.currency ? '(' + form.currency + ')' : '' %></th>
                                        <th>Thành tiền <% form.currency ? '(' + form.currency + ')' : '' %></th>
                                        <th>Thời gian dự kiến hàng về <span class="text-danger">(*)</span></th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in form.products track by $index">
                                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td><% product.product_name %></td>
                                        <td><% product.model_name %></td>
                                        <td><% product.all_barcodes %></td>
                                        <td>
                                            <button ng-if="!product.hs_code && !product.updating_hs_code" class="btn btn-link p-0" ng-click="product.updating_hs_code = !product.updating_hs_code">
                                                <% product.hs_code || 'Chưa có' %>
                                            </button>
                                            <input class="form-control uppercase" ng-model="product.update_hs_code" ng-if="!product.hs_code && product.updating_hs_code" placeholder="HS code" ng-blur="updateHSCode(product)">
                                            <span ng-if="product.hs_code"><% product.hs_code %></span>
                                        </td>
                                        <td><% product.unit_name %></td>
                                        <td><% product.qty | number %></td>
                                        <td class="text-right"><% product.price | number %></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div><input class="form-control price-min-width" ng-model="product.supplier_price"></div>
                                                <a href="javascript:void(0)" title="Xem giá các lần nhập trước" ng-click="showPreviousPrice(product, form)">
                                                    <i class="fa fa-info-circle mt-1 ml-1"></i>
                                                </a>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.supplier_price']">
                                                <strong><% errors['products.' + $index + '.supplier_price'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-right"><% product.total_amount | my_number %></td>
                                        <td>
                                            <input class="form-control date" ng-model="product.expected_time">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.expected_time']">
                                                <strong><% errors['products.' + $index + '.expected_time'][0] %></strong>
                                            </span>
                                        </td>
                                        <td>
                                            <input class="form-control" ng-model="product.note">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.note']">
                                                <strong><% errors['products.' + $index + '.note'][0] %></strong>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.products || !form.products.length">
                                        <td colspan="12">
                                            Chưa có hàng hóa
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane p-0" id="chi_phi">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chi phí</th>
                                    <th>Giá trị <span class="text-danger">(*)</span></th>
                                    <th>File đính kèm <span class="text-danger">(*)</span></th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="cost in form.costs">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id">
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.cost_id']">
                                            <strong><% errors['costs.' + $index + '.cost_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.value">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.value']">
                                            <strong><% errors['costs.' + $index + '.value'][0] %></strong>
                                        </span>
                                    </td>
                                    <td style="width: 150px">
                                        <div class="d-flex flex-column align-items-center">
                                            <div class="document-item m-0" title="<% cost.file_name ? cost.file_name : 'Chọn file' %>">
                                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer" for="cost_document<% $index %>" ng-if="!cost.file_name" title="Chọn file"></label>
                                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer" for="cost_document<% $index %>" ng-if="cost.file_name" title="Chọn file"></label>
                                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer" for="cost_document<% $index %>"><% cost.file_name ? cost.file_name : 'Chọn file' %></label>
                                                <input class="d-none cost_attachments" data-index="<% $index %>" type="file" accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx" id="cost_document<% $index %>">
                                            </div>
                                            <a href="<% cost.attachment %>" target="_blank" ng-if="cost.attachment && !cost._file_name"><small>Xem file</small></a>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs.' + $index + '.attachment']">
                                            <strong><% errors['costs.' + $index + '.attachment'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-center v-align-middle">
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="form.removeCost($index)">
                                            <i class="fa fa-minus"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-if="!form.costs.length">
                                    <td colspan="5">Không có chi phí</td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="text-center">
                                        <button class="btn btn-link p-0" ng-click="form.addCost()">
                                            <i class="fa fa-plus"></i> Thêm chi phí
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['costs']">
                            <strong><% errors['costs'][0] %></strong>
                        </span>
                    </div>
                </div>

                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        Thành tiền <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.total_product_cost | number %>" type="text" disabled>
                    </div>
                </div>
                <div class="row" ng-repeat="cost in form.costs">
                    <div class="offset-md-6 col-md-3 text-right">
                        <% cost.name %> <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% cost.value %>" type="text" disabled>
                    </div>
                </div>
                <div class="row">
                    <div class="offset-md-6 col-md-3 text-right">
                        Tổng thanh toán <% form.currency ? '(' + form.currency + ')' : '' %>
                    </div>
                    <div class="col-md-3 p-b-10">
                        <input class="form-control text-right" value="<% form.payed_cost | number %>" type="text" disabled>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
