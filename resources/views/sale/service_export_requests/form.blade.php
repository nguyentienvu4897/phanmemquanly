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
                            <label class="form-label">Chọn hợp đồng/đơn hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchAllContract.open()" ng-disabled="form.mode == 'show'">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       value="<% form.contractable.code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contractable_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Ghi chú</label>
                            <textarea type="text" class="form-control ng-pristine ng-valid ng-touched" ng-model="form.note"></textarea>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="row" ng-if="form.contractable">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Mã khách hàng: </b><% form.contractable.customer.code || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Khách hàng: </b><% form.customer_name || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Tên viết tắt: </b><% form.customer_unit || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>CMT/MST: </b><% form.identity_card_number || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type == 2">
                                <div class="form-group">
                                    <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type == 2">
                                <div class="form-group">
                                    <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h4>Thông tin chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                            <li class="nav-item active">
                                <a class="nav-link" data-toggle="tab" href="#goi_dich_vu" role="tab" aria-expanded="false">Gói dịch vụ</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                                    Dịch vụ đi kèm
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content tab-custom">
                            <!-- Gói dịch vụ -->
                            <div class="tab-pane p-0 active" id="goi_dich_vu" aria-expanded="true">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                        <th>
                                            <div class="border-checkbox-section" title="Cần xuất">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="checkAll" ng-model="form.check_all_items">
                                                    <label class="border-checkbox-label m-0" for="checkAll"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên dịch vụ</th>
                                        <th class="text-center v-align-middle">Mã dịch vụ</th>
                                        <th class="text-center v-align-middle">Cấp dịch vụ</th>
                                        <th class="text-center v-align-middle">ĐVT</th>
                                        <th class="text-center v-align-middle">Số lượng</th>
                                        <th class="text-center v-align-middle">Giá niêm yết</th>
                                        <th class="text-center v-align-middle">Giảm giá</th>
                                        <th class="text-center v-align-middle">Giá trên hợp đồng</th>
                                        <th class="text-center v-align-middle">Thành tiền</th>
                                        <th class="text-center v-align-middle">Ghi chú</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="item in form.items" ng-class="{'disabled': !item.need_export, 'invalid': item.exported}">
                                        <td class="text-center"><b class=""><% $index + 1 %></b></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="items<% $index %>" ng-model="item.need_export">
                                                    <label class="border-checkbox-label m-0" for="items<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <b class=""><% item.service_name %></b>
                                        </td>
                                        <td class=""><% item.service_code %></td>
                                        <td class=""><% item.service_level.level.name %></td>
                                        <td>Gói</td>
                                        <td class="text-center"><% item.qty %></td>
                                        <td class="text-right "><% item.price | number %></td>
                                        <td class="text-right "><% item.value_discount | number %></td>
                                        <td class="text-right "><% (item.price - item.value_discount) | number %></td>
                                        <td class="text-right "><% ((item.price - item.value_discount) * item.qty) | number %></td>
                                        <td class="text-center "><% item.note ? item.note : '____' %></td>
                                    </tr>
                                    </tbody>
                                    <tfoot ng-if="form.items">
                                    <tr class="text-bold">
                                        <td colspan="6" class="text-right">Tổng</td>
                                        <td class="text-center"><% form.total_qty | number %></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"><% form.total_price | number %></td>
                                    </tr>
                                    <tr class="text-bold" ng-if="form.vat_percent">
                                        <td colspan="6"class="text-right">VAT(<% form.vat_percent | my_number %>%)</td>
                                        <td></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"><% form.total_price_vat | number %></td>
                                    </tr>
                                    <tr class="text-bold">
                                        <td colspan="6"class="text-right">Tổng thành tiền</td>
                                        <td></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"><% form.total_price_after_vat | number %></td>
                                    </tr>
                                    <tr class="text-bold">
                                        <td colspan="6"class="text-right">Tổng giảm giá</td>
                                        <td></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"></td>
                                        <td class="text-right"><% form.total_discount | number %></td>
                                    </tr>
                                    </tfoot>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['items']">
                                    <strong><% errors['items'][0] %></strong>
                                </span>
                            </div>
                            <!-- Dịch vụ sửa chữa -->
                            <div class="tab-pane p-0" id="dich_vu_sua_chua" aria-expanded="false">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>
                                            <div class="border-checkbox-section" title="Cần xuất">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="checkAllRevenueCosts" ng-model="form.check_all_revenue_costs">
                                                    <label class="border-checkbox-label m-0" for="checkAllRevenueCosts"></label>
                                                </div>
                                            </div>
                                        </th>
                                        <th>Dịch vụ đi kèm</th>
                                        <th>Giá niêm yết</th>
                                        <th>Doanh số vượt trội</th>
                                        <th>Giá bán</th>
                                        <th>Giảm giá</th>
                                        <th>Giá trên hợp đồng</th>
                                        <th>Ghi chú</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="cost in form.revenue_costs" ng-class="{'disabled': !cost.need_export, 'invalid': cost.exported}">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle text-center">
                                            <div class="border-checkbox-section">
                                                <div class="border-checkbox-group border-checkbox-group-primary">
                                                    <input class="border-checkbox" type="checkbox" id="revenue_costs<% $index %>" ng-model="cost.need_export">
                                                    <label class="border-checkbox-label m-0" for="revenue_costs<% $index %>"></label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class=""><% cost.name %></td>
                                        <td class="text-right"><% (cost._price) | number %></td>
                                        <td class="text-right"><% cost.value_extra %></td>
                                        <td class="text-right"><% (cost._price + cost._value_extra) | number %></td>
                                        <td class="text-right"><% cost.value_discount %></td>
                                        <td class="text-right"><% cost._value_before_vat | number  %></td>
                                        <td class="text-center"><% cost.note ? cost.note : '____'  %></td>
                                    </tr>
                                    </tbody>
                                    <tfoot ng-if="form.revenue_costs">
                                    <tr class="text-bold">
                                        <td colspan="4" class="text-right">Tổng</td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"><% form.total_revenue_cost_discount | number %></td>
                                        <td class="text-right"><% form.total_revenue_cost_price | number %></td>
                                    </tr>
                                    <tr class="text-bold" ng-if="form.vat_percent">
                                        <td colspan="4"class="text-right">VAT(<% form.vat_percent | my_number %>%)</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"><% form.total_revenue_cost_price_vat | number %></td>
                                    </tr>
                                    <tr class="text-bold">
                                        <td colspan="4"class="text-right">Tổng thành tiền</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td class="text-right"><% form.total_revenue_cost_price_after_vat | number %></td>
                                    </tr>
                                    </tfoot>
                                </table>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['revenue_costs']">
                                    <strong><% errors['revenue_costs'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card" ng-if="form.comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                    </div>
                </div>
            </div>

            @if(isset($data) && isset($data['valid_approve_documents']) && count($data['valid_approve_documents']))
                <div class="col-md-12">
                    <div class="form-group">
                        <label>File đính kèm: </label>
                        <div class="d-flex">
                            @foreach($data['valid_approve_documents'] as $attachment)
                                <div class="document-item">
                                    <a href="{{ $attachment['path'] }}" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="{{ $attachment['path'] }}" target="_blank" class="mt-1 text-ellipsis" title="{{ $attachment['name'] }}">
                                        {{ $attachment['name'] }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi
            </button>
            <a href="{{ route('serviceExportRequest.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
