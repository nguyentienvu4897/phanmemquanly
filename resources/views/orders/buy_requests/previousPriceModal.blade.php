<div class="modal fade" id="previousPriceModal" tabindex="-1" role="dialog" aria-labelledby="searchEmployeeLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Giá một số lần nhập trước</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="mb-2">
                    <b>Hàng hóa:</b> <% current_product.product_name %>
                </div>
                <div class="mb-2" ng-if="current_form.currency && current_product._supplier_price">
                    <b>Giá lần nhập hiện tại:</b> <% current_product.supplier_price %> <% current_form.currency %>
                </div>
                <div ng-if="!loading.previous">
                    <table class="table table-bordered no-more-tables table-head-border" ng-if="previous_prices && previous_prices.length">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle">Nhà cung cấp</th>
                                <th class="text-center v-align-middle">ĐVT</th>
                                <th class="text-center v-align-middle">Đơn giá trả NCC</th>
                                <th class="text-center v-align-middle">Thời gian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="p in previous_prices">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% p.supplier_name %></td>
                                <td><% p.unit_name %></td>
                                <td>
                                    <div class="d-flex">
                                        <% p.supplier_price | my_number %> <% p.currency %>
                                        <span ng-if="current_form.currency && current_product.supplier_price && current_form.currency == p.currency && current_product.unit_id == p.unit_id" class="ml-auto">
                                            <i class="fa fa-arrow-down text-success" ng-if="p.supplier_price < current_product._supplier_price" title="Thấp hơn so với giá hiện tại"></i>
                                            <i class="fa fa-arrow-up text-danger" ng-if="p.supplier_price > current_product._supplier_price" title="Cao hơn so với giá hiện tại"></i>
                                            <i class="fa fa-arrows-h text-warning" ng-if="p.supplier_price == current_product._supplier_price" title="Không thay đổi"></i>
                                        </span>
                                    </div>
                                </td>
                                <td><% p.created_at | toDate | date:'dd/MM/yyyy' %></td>
                            </tr>
                        </tbody>
                    </table>
                    <div ng-if="!previous_prices || !previous_prices.length">
                        Chưa có dữ liệu
                    </div>
                </div>
                <div ng-if="loading.previous">
                    <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
