

<div class="modal fade" id="search_guarantee_modal" tabindex="-1" role="dialog" aria-labelledby="listProductLable" aria-hidden="true">
    <div class="modal-dialog" style="min-width: 90%">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="listProductLable" class="semi-bold">Danh sách hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label>Phiếu xác nhận BH</label>
                                <input class="form-control" ng-model="form_guarantee.firm_warranty_code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hàng hóa</label>
                                <input class="form-control" ng-model="form_guarantee.product_code">
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button class="btn btn-info" ng-click="getFirmWarrantyConfirms(1)" ng-disabled="loading">
                            <i ng-if="!loading" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success" ng-click="clear('guarantee')" ng-disabled="loading">
                            <i ng-if="!loading" class="fa fa-refresh"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading"></i>
                        </button>
                    </div>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border table-hover cursor-pointer">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle">Mã phiếu xác nhận BH</th>
                                <th class="text-center v-align-middle td-width-300">Tên hàng hóa</th>
                                <th class="text-center v-align-middle">Model</th>
                                <th class="text-center v-align-middle">ĐVT</th>
                                <th class="text-center v-align-middle td-width-150">Khách hàng</th>
                                <th class="text-center v-align-middle">SL</th>
                                <th class="text-center v-align-middle">Đã lập HĐ</th>
                                <th class="text-center v-align-middle">Chưa lập HĐ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in firm_warranty_confirms" ng-click="addProductGuarantee(product)">
                                <td class="text-center"><% $index + 1 %></td>
                                <td>
                                    <a href="/admin/orders/firm_warranty_confirms/<% product.firm_warranty_confirm_id %>/show"><% product.firm_warranty_confirm_code %></a>
                                    <div><b>Ngày XN: </b><% product.firm_warranty_confirm_created_at | toDate | date:'dd/MM/yyyy' %></div>
                                </td>
                                <td class="td-width-300">
                                    <% product.english_name %>
                                    <div><b>Tên TV: </b><% product.product_name %></div>
                                    <div><b>Mã hàng: </b><% product.product_code %></div>
                                </td>
                                <td><% product.model_name %></td>
                                <td><% product.unit_name %></td>
                                <td class="td-width-150"><% product.customer_code %> - <% product.customer_name %></td>
                                <td class="text-right"><% product.qty | number %></td>
                                <td class="text-right"><% product.contracted_qty | number %></td>
                                <td class="text-right"><% product.available_qty | number %></td>
                            </tr>
                            <tr ng-if="firm_warranty_confirms.length == 0">
                                <td colspan="9" class="text-center">
                                    Không có dữ liệu
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>
            <div class="modal-footer">
                <div class="text-right">
                    <ul uib-pagination ng-change="pageChanged()" total-items="total_items"
                        ng-model="current.page" max-size="10"
                        class="pagination-sm" boundary-links="true" items-per-page="per_page"
                        previous-text="‹" next-text="›" first-text="«" last-text="»">
                    </ul>
                </div>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
