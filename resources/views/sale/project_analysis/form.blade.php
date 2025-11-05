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
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Chọn báo giá</label>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchQuotation.open()"
                                            ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Báo giá..." value="<% form.project_quotation.code %>"
                                       disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['project_quotation_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng </label>
                            <!-- <input class="form-control" type="text" value="<% form.project_quotation.customer_name %>" disabled> -->
                            <input class="form-control" type="text" value="<% form.project_quotation.customer_name %>" disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                        <a class="nav-link" data-toggle="tab" href="#tab<% $index %>" role="tab" aria-expanded="true"
                           ng-class="{'active': form.active_tab == $index}" ng-click="form.active_tab = $index">
                            <% tab.name %>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" ng-click="form.active_tab = null"
                           role="tab" aria-expanded="false"> Dịch vụ đi kèm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#chi_phi" ng-click="form.active_tab = null"
                           role="tab" aria-expanded="false"> Chi phí
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop_hang_hoa" ng-click="form.active_tab = null"
                           role="tab" aria-expanded="false">
                            Tổng hợp hàng hóa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tong_hop" ng-click="form.active_tab = null"
                           role="tab" aria-expanded="false">
                            Tổng hợp
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#hach_toan" ng-click="form.active_tab = null"
                           role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('hach_toan')}">
                            <i class="fa fa-exclamation-circle" ng-if="tabHasError('hach_toan')"
                               title="Vui lòng kiểm tra lại mục này"></i> Hạch toán
                        </a>
                    </li>
                </ul>
                <div class="tab-content p-2 border">
                    <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab<% $index %>"
                         ng-class="{'active': form.active_tab == $index}">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2" style="width: 60px">STT</th>
                                    <th rowspan="2" style="width: 350px">Tên hàng</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">Số lượng</th>
                                    <th colspan="4">Giá trị hợp đồng bán ra</th>
                                    <th colspan="4">Giá trị nhập hàng</th>
                                </tr>
                                <tr>
                                    <th>Đơn giá</th>
                                    <th>Chưa VAT</th>
                                    <th>VAT</th>
                                    <th>Tổng</th>
                                    <th>Đơn giá</th>
                                    <th class="cost-cell">Chưa VAT</th>
                                    <th class="cost-cell">VAT</th>
                                    <th>Tổng</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0}">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td style="width: 350px; max-width: 350px">
                                        <% product.product_name %>
                                        <div><b>Mã: </b><% product.code %></div>
                                        <div><b>Model: </b><% product.model_name %></div>
                                    </td>
                                    <td><% product.unit_name %></td>
                                    <td class="text-center"><% product.qty %></td>
                                    <td class="text-right">
                                        <% product.price_with_extra | number %>
                                    </td>
                                    <td class="text-right">
                                        <% product.total_cost | number %>
                                    </td>
                                    <td class="text-right">
                                        <% product.vat_cost | number %>
                                    </td>
                                    <td class="text-right">
                                        <% product.cost_after_vat | number %>
                                    </td>
                                    <td class="text-right">
                                        <% product.import_price %>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.import_price'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <% product.import_cost | number %>
                                    </td>
                                    <td class="text-right">
                                        <% product.import_vat_cost | number %>
                                    </td>
                                    <td class="text-right">
                                        <% product.import_cost_after_vat | number %>
                                    </td>
                                </tr>
                                <tr ng-if="tab.products.length">
                                    <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                    <td class="text-right"><b><% tab.total_cost | number %></b></td>
                                    <td class="text-right"><b><% tab.vat_cost | number %></b></td>
                                    <td class="text-right"><b><% tab.cost_after_vat | number %></b></td>
                                    <td></td>
                                    <td class="text-right"><b><% tab.import_cost | number %></b></td>
                                    <td class="text-right"><b><% tab.import_vat_cost | number %></b></td>
                                    <td class="text-right"><b><% tab.import_cost_after_vat | number %></b></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="dich_vu_sua_chua">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Chi phí</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Doanh số vượt trội</th>
                                            <th rowspan="2">TT sau điều chỉnh</th>
                                            <th rowspan="2">Giảm giá</th>
                                            <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm)</th>
                                            <th colspan="2">VAT</th>
                                            <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                            <th rowspan="2">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th class="cost-cell">%</th>
                                            <th class="cost-cell">Giá trị</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.revenue_costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td>
                                                <% cost.name %>
                                            </td>
                                            <td>
                                                <% cost.price | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_extra | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_after_extra | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_discount | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_before_vat | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.vat_percent | number:0 %>
                                            </td>
                                            <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                            <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                            <td>
                                                <% cost.note %>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="8">Không có chi phí</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="chi_phi">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">Chi phí</th>
                                            <th rowspan="2">Đơn giá</th>
                                            <th rowspan="2">Doanh số vượt trội</th>
                                            <th rowspan="2">TT sau điều chỉnh</th>
                                            <th rowspan="2">Giảm giá</th>
                                            <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm)</th>
                                            <th colspan="2">VAT</th>
                                            <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                            <th rowspan="2">Ghi chú</th>
                                        </tr>
                                        <tr>
                                            <th class="cost-cell">%</th>
                                            <th class="cost-cell">Giá trị</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td>
                                                <% cost.name %>
                                            </td>
                                            <td>
                                                <% cost.price | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_extra | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_after_extra | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_discount | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.value_before_vat | number:0 %>
                                            </td>
                                            <td class="text-right">
                                                <% cost.vat_percent | number:0 %>
                                            </td>
                                            <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                            <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                            <td>
                                                <% cost.note %>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="8">Không có chi phí</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="tong_hop_hang_hoa">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered no-more-tables table-head-border">
                                        <thead>
                                        <tr>
                                            <th rowspan="2" style="width: 60px">STT</th>
                                            <th rowspan="2" style="width: 350px">Nhóm</th>
                                            <th colspan="3">Giá trị hợp đồng bán ra</th>
                                            <th colspan="3">Giá trị nhập hàng</th>
                                            <th rowspan="2">Khách thanh toán trước khi giao (%)</th>
                                            <th rowspan="2">Đơn vị cung cấp hàng</th>
                                        </tr>
                                        <tr>
                                            <th>Chưa VAT</th>
                                            <th>VAT</th>
                                            <th>Tổng</th>
                                            <th class="cost-cell">Chưa VAT</th>
                                            <th class="cost-cell">VAT</th>
                                            <th>Tổng</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr ng-repeat="tab in form.tabs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td style="width: 350px; max-width: 350px">
                                                <% tab.name %>
                                            </td>
                                            <td class="text-right">
                                                <% tab.total_cost | number %>
                                            </td>
                                            <td class="text-right">
                                                <% tab.vat_cost | number %>
                                            </td>
                                            <td class="text-right">
                                                <% tab.cost_after_vat | number %>
                                            </td>
                                            <td class="text-right">
                                                <% tab.import_cost | number %>
                                            </td>
                                            <td class="text-right">
                                                <% tab.import_vat_cost | number %>
                                            </td>
                                            <td class="text-right">
                                                <% tab.import_cost_after_vat | number %>
                                            </td>
                                            <td></td>
                                            <td style="min-width: 150px">
                                                <input class="form-control" type="text" ng-model="tab.supplier_name">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['supplier_name'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr>
                                        <tr ng-if="form.tabs.length">
                                            <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                                            <td class="text-right"><b><% form.total_cost | number %></b></td>
                                            <td class="text-right"><b><% form.vat_cost | number %></b></td>
                                            <td class="text-right"><b><% form.cost_after_vat | number %></b></td>
                                            <td class="text-right"><b><% form.import_cost | number %></b></td>
                                            <td class="text-right"><b><% form.import_vat_cost | number %></b></td>
                                            <td class="text-right"><b><% form.import_cost_after_vat | number %></b></td>
                                            <td class="cost-cell">
                                                <input class="form-control" type="text" ng-model="form.pre_payment">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['pre_payment'][0] %></strong>
                                                </span>
                                            </td>
                                            <td></td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="tong_hop">
                        @include('sale.project_quotations.payment-info', ['object_name' => 'form.project_quotation'])
                    </div>
                    <div class="tab-pane p-0 active" id="hach_toan">
                        <div class="row" ng-if="form.project_quotation.quotation_type == 4">
                            @include('partials.sale.support_accounting.index', ['object_name' => 'form.accounting', 'no_comment' => true])
                        </div>
                        <div class="row" ng-if="form.project_quotation.quotation_type == 5">
                            @include('sale.project_analysis.accounting.index', ['object_name' => 'form.accounting'])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" ng-if="form.approve_comment">
            <div class="card-header">
                <h4>Ghi chú của người duyệt</h4>
            </div>
            <div class="card-block" ng-cloak>
                <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment" disabled>
                    </textarea>
                </div>
            </div>
        </div>
    </div>
</div>
<hr>

<div class="text-right">
    <button type="button" class="btn btn-info btn-cons" ng-click="typeApprove = 'valid'; searchEmployee.open()" ng-readonly="loading.submit">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Chuyển Duyệt
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)" ng-disabled="loading.submit" ng-if="!form.id">
        <i ng-if="!loading.submit" class="fa fa-check"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Duyệt
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-click="submitData()" ng-disabled="loading.submit" ng-if="form.id">
        <i ng-if="!loading.submit" class="fa fa-check"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi Duyệt
    </button>
    <a href="{{ route('ProjectAnalysis.index') }}" class="btn btn-default btn-cons">
        <i class="fa fa-remove"></i> Hủy
    </a>
</div>

<div class="modal fade" id="acceptApproveValidModal" tabindex="-1" role="dialog" aria-labelledby="searchEmployeeLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Gửi duyệt hiệu lực</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Gửi duyệt</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control"
                                       placeholder="Người duyệt..."
                                       value="<% form.approver.name || form.approver.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['approver_id'][0] %></strong>
                            </span>
                        </div>
                        @if (!Auth::user()->can('Xem giá vốn dự án'))
                        <div class="form-group">
                            <label class="form-label">File đính kèm</label>
                            <div class="d-flex">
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
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-readonly="loading.submit" ng-click="submitData(2)">
                    <i ng-if="!loading.submit" class="fa fa-send"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Gửi duyệt hiệu lực
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>
