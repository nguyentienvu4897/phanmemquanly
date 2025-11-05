<style>
    #search-product-table_filter {
        display: none!important;
    }
</style>

<div class="modal fade" id="searchExtendBrand" tabindex="-1" role="dialog" aria-labelledby="searchExtendBrandLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-full">
        <div class="modal-content modal-content-full">
            <div class="modal-header">

                <h4 id="searchExtendBrandLabel" class="semi-bold">Danh sách thương hiệu hãng sản xuất</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2-in-modal employee-search" ng-model="form_detail.brand_id">
                                        <option value="">
                                            Chọn thương hiệu
                                        </option>
                                        <option ng-repeat="b in brands" ng-value="b.id"><% b.name %></option>
                                    </select>
                                </div>
                        </div>
                        <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2-in-modal employee-search" ng-model="form_detail.manufacture_id">
                                        <option value="">
                                            Chọn hãng sản xuất
                                        </option>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                        </div>
                        <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Trạng thái phân công</label>
                                    <select class="form-control select2-in-modal employee-search" ng-model="form_detail.status">
                                        <option value="">
                                            Tất cả
                                        </option>
                                        <option value="1">
                                            Đã phân công
                                        </option>
                                        <option value="2">
                                            Chưa phân công
                                        </option>
                                    </select>
                                </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <button class="btn btn-primary" ng-click="filter()" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                    Lọc
                                </button>
                                <button class="btn btn-success refresh-button mr-1" ng-click="clearDetail()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            <div class="modal-body" style="max-height: 60vh; overflow: auto">
                <table class="table table-bordered no-more-tables table-head-border" id="search-extend-product-table">
                    <thead>
                        <tr>
                            <th style="width: 30px; text-align: left" class="">
                                <input class="border-checkbox" type="checkbox" ng-model="form_detail.checkAllBrand">
                            </th>
                            <th>STT</th>
                            <th>Thương hiệu</th>
                            </th>
                            <th class="text-center v-align-middle" >
                                Hãng sản xuất
                            </th>
                            <th class="text-center v-align-middle" >
                                Đại diện hãng
                            </th>
                            <th class="text-center v-align-middle" >
                                Mua hàng
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-if="!loading.search && form_detail.brands.length" ng-repeat-start="brand in form_detail.brands track by $index">
                                <td rowspan="<% brand.manufactures.length + 2 %>" class="">
                                    <input class="border-checkbox" type="checkbox" id="brand<% $index %>" ng-model="brand.checked">
                                </td>
                                <td class="text-left" rowspan="<% brand.manufactures.length + 2 %>"><% (current.page - 1) * per_page + $index + 1 %></td>
                                <td class="text-left" rowspan="<% brand.manufactures.length + 2 %>">
                                        <% brand.brand_name %>
                                </td>

                                <td colspan="3" class="p-0"></td>
                            </tr>

                            <tr ng-repeat="manu in brand.manufactures track by $index">
                                <td class="text-left">
                                    <% manu.manufactures_name %>
                                </td>
                                <td class="text-center">
                                    <% manu.brand_employee_name %>
                                </td>

                                <td class="text-center">
                                    <% manu.buy_employee_name %>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>

                            <tr ng-if="!loading.search && !form_detail.brands.length">
                                <td colspan="5">Chưa có dữ liệu</td>
                            </tr>
                            <tr ng-if="loading.search">
                                <td colspan="5"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                        </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <div class="text-right">
                    <ul uib-pagination ng-change="pageChanged()" total-items="total_items"
                        ng-model="current.page" max-size="10"
                        class="pagination-sm" boundary-links="true" items-per-page="per_page"
                        previous-text="‹" next-text="›" first-text="«" last-text="»">
                    </ul>
                </div>
                <button type="button" class="btn btn-primary" ng-click="chooseExtendBrand();">
                    Chọn</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
