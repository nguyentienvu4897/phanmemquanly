<style>
    #search-product-table_wrapper .row:first-child {
        display: none;
    }
    #search-product-table tbody tr {
        cursor: pointer;
    }
    #search-product-table-personal_wrapper .row:first-child {
        display: none;
    }
    #search-product-table-personal tbody tr {
        cursor: pointer;
    }
</style>
<div class="modal fade" id="searchProductWarrantyNew" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content modal-content">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Tìm kiếm hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div class="row">

                    <div class="col-md-3">
                        <div class="form-group">
                            <input class="form-control" placeholder="Số HĐ/ĐH" ng-model="searchProduct.contract_code">
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">
                            <input class="form-control" placeholder="Mã hàng hoặc tên hàng" ng-model="searchProduct.product_name">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <input class="form-control" placeholder="Số serial" ng-model="searchProduct.serial">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-info" ng-click="searchProducts()">
                            <i class="fa fa-search"></i>
                        </button>
                        <button type="button" class="btn btn-success" ng-click="resetSearchProduct()">
                            <i class="fa fa-refresh"></i>
                        </button>
                    </div>

                </div>
                <table class="mt-3 table table-bordered no-more-tables table-head-border" id="search-product-table">
                    <thead>
                    <tr>
                        <th class="text-center v-align-middle">STT</th>
                        <th class="text-center v-align-middle">Tên hàng hóa</th>
                        <th class="text-center v-align-middle">Model</th>
                        <th class="text-center v-align-middle">Mã</th>
                        <th class="text-center v-align-middle">Số HĐ / Đơn hàng</th>
                        <th class="text-center v-align-middle">Số serial</th>
                        <th class="text-center v-align-middle">Ngày bàn giao</th>
                        <th class="text-center v-align-middle">Thời gian bảo hành (ngày)</th>
                        <th class="text-center v-align-middle">Ngày hết hạn bảo hành</th>
                    </tr>
                    </thead>
                    <tbody></tbody>
                    <!-- <tr ng-repeat="product in products track by $index" ng-click="selectProduct(product)" class="pointer-event">
                        <td class="text-center v-align-middle"><% $index + 1 %></td>
                        <td><% product.name %></td>
                        <td><% product.model_name %></td>
                        <td><% product.code %></td>
                        <td><% product.contract_code %></td>
                        <td><% product.pe_created_at %></td>
                        <td><% product.guarantee %> <% product.guarantee_type %></td>
                    </tr> -->
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

