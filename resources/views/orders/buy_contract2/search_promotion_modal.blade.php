

<div class="modal fade" id="search_promotion_modal" tabindex="-1" role="dialog" aria-labelledby="listProductLable" aria-hidden="true">
    <div class="modal-dialog" style="min-width: 90%;">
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
                                <label>Số PI</label>
                                <input class="form-control" ng-model="form_promotion.pi_number">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hàng hóa</label>
                                <input class="form-control" ng-model="form_promotion.product_code">
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <button class="btn btn-info" ng-click="getPromotionData(1)" ng-disabled="loading">
                            <i ng-if="!loading" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success" ng-click="clear('promotion')" ng-disabled="loading">
                            <i ng-if="!loading" class="fa fa-refresh"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading"></i>
                        </button>
                    </div>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border table-hover cursor-pointer">
                        <thead>
                            <tr>
                                <th class="v-align-middle">STT</th>
                                <th class="v-align-middle">Số PI</th>
                                <th class="v-align-middle td-width-300">Tên hàng hóa</th>
                                <th class="v-align-middle">ĐVT</th>
                                <th class="v-align-middle">Phương thức giao</th>
                                <th class="v-align-middle">Nhóm cảng đến</th>
                                <th class="v-align-middle">Ngày DK giao</th>
                                <th class="v-align-middle">SL PI</th>
                                <th class="v-align-middle">Đã lập HĐ</th>
                                <th class="v-align-middle">Chưa lập HĐ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in promotions" ng-click="addPromotion(product)">
                                <td class="text-center"><% $index + 1 %></td>
                                <td>
                                    <div><b>Số PI: </b><a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show"><% product.pi_number %></a></div>
                                    <div><b>Ngày PI: </b> <% product.pi_date | toDate | date:'dd/MM/yyyy' %></div>
                                </td>
                                <td class="td-width-250">
                                    <div><b><% product.english_name %></b></div>
                                    <div><b>Tên TV: </b><% product.product.name %></div>
                                    <div><b>Mã hàng: </b><span><% product.product_code %></span></div>
                                    <div><b>Model: </b><span><% product.model_name %></span></div>
                                    <div><b>Code đặt hàng: </b><span><% product.all_barcodes %></span></div>
                                </td>
                                <td><% product.unit_name %></td>
                                <td class="td-width-125">
                                    <select class="form-control select2-dynamic" ng-model="product.method" disabled>
                                        <option value="">Chọn</option>
                                        <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                            <% t.name %>
                                        </option>
                                    </select>
                                </td>
                                <td class="td-width-125">
                                    <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" disabled>
                                        <option value="">Chọn</option>
                                        <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                            <% t.name %>
                                        </option>
                                    </select>

                                </td>
                                <td class="space-normal">
                                    <% product.delivery_expected_time | toDate | date:'dd/MM/yyyy' %>
                                </td>
                                <td class="text-right"><% product.pi_qty | number %></td>
                                <td class="text-right"><% product.contracted_qty | number %></td>
                                <td class="text-right"><% product.available_qty | number %></td>
                            </tr>
                            <tr ng-if="promotions.length == 0">
                                <td colspan="10">Không có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <div class="text-right">
                    <ul uib-pagination ng-change="pageChangedPromotion()" total-items="total_items"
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
