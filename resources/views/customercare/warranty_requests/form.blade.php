<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin khách hàng</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       ng-value="form.customer.fullname" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['customer_id']">
                                    <strong><% errors['customer_id'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="! form.customer_id">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <div class="input-group mb-0">
                                <select class="select2 form-control" name="" ng-class=""
                                       ng-if="! form.customer_id">
                                </select>

                                <span class="input-group-btn">
                                    <button class="btn btn-addon" type="button"
                                    ><i class="fa fa-plus"></i></button>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" ng-if="form.customer_id">
                        <div class="form-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <div class="input-group mb-0">
                                <select class="select2 form-control" name=""
                                        ng-class=""
                                        ng-model="form.customer_mobile" ng-if="form.customer_type == 'Cá nhân' || form.customer.customer_type == 1">
                                    <option ng-repeat="p in phones track by $index"
                                            ng-value="p" ng-selected="p == form.customer_mobile">
                                        <% p %>
                                    </option>
                                </select>

                                <input type="text" class="form-control" placeholder="Người liên hệ..." ng-if="form.customer_type == 'Tổ chức' || form.customer.customer_type == 2 "
                                       ng-model="form.customer_mobile"  disabled>

{{--                                <select class="select2 form-control" name="customer_contacts"--}}
{{--                                        ng-class=""--}}
{{--                                        ng-model="form.customer_mobile" ng-if="form.customer_type == 'Tổ chức' || form.customer.customer_type == 2 ">--}}
{{--                                    <option ng-repeat="p in contactInfos track by $index"--}}
{{--                                            ng-value="p.phones" ng-selected="p.phones == form.customer_mobile">--}}
{{--                                        <% p.phone %>--}}
{{--                                    </option>--}}

{{--                                    --}}
{{--                                </select>--}}


                                <span class="input-group-btn" ng-if="form.customer_type == 'Tổ chức' || form.customer.customer_type == 2 ">
                                    <button class="btn btn-default" type="button"
                                        ng-click="addCustomerContact(form.customer_id, null)">
                                    <i class="fa fa-plus"></i>
                                    </button>
                                </span>


                                    <span class="input-group-btn" ng-if="form.customer_type == 'Cá nhân' || form.customer.customer_type == 1 ">
                                    <button class="btn btn-addon" type="button" data-toggle="modal"
                                            data-target="#createCustomerPhone"><i class="fa fa-plus"></i></button>
                                    </span>

                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors.groups">
                                <strong><% errors.groups[0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <input class="form-control" type="text" placeholder="Địa chỉ"
                                   ng-model="form.customer_address">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="hasErr && errors['customer_address']">
                                <strong><% errors['customer_address'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nội dung yêu cầu</label>
                        <textarea class="form-control" rows="5" ng-model="form.description"></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Ghi chú</label>
                        <textarea class="form-control" rows="2" ng-model="form.note"></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
                <div id="product_button" ng-if="form.customer_id" class="ml-3">
                    <button type="button" class="btn btn-primary" ng-click="showSearchProduct()"><i
                            class="fa fa-search"></i> Hàng hóa</button>
                </div>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="width: 350px">Bộ</th>
                            <th style="width: 350px">Tên hàng</th>
                            <th>Mã hàng hóa</th>
                            <th>Model</th>
                            <th>Serial</th>
                            <th>Số HĐ</th>
                            <th>Ngày bàn giao</th>
                            <th>Thời gian BH của SP (ngày)</th>
                            <th>Ngày hết hạn bảo hành</th>
                            <th></th>
                        </tr>
                    </thead>
                    <!--  ui-sortable ng-model="quotation.quotation_products"> -->
                    <tbody >
                        <tr ng-repeat-start="product in form.products track by $index" ng-init="pi = $index">
                            <td class="text-center v-align-middle" rowspan="<% product.recipe_products.length %>"><% pi + 1 %></td>
                            <td class="v-align-middle" rowspan="<% product.recipe_products.length %>"><% product.base_product_name %></td>
                            <td><% product.recipe_products[0].product_name %></td>
                            <td><% product.recipe_products[0].product_code %></td>
                            <td><% product.recipe_products[0].model_name %></td>
                            <td><% product.recipe_products[0].serial_number %></td>
                            <td><% product.recipe_products[0].contract_code %></td>
                            <td><% product.recipe_products[0].handover_date %></td>
                            <td><% product.recipe_products[0].guarantee_day %></td>
                            <td><% product.recipe_products[0].guarantee_date_expired %></td>
                            <td>
                                <i class="fa fa-trash-o red-colors" ng-click="deleteProduct(product, 0)"></i>
                            </td>
                        </tr>
                        <tr ng-repeat="recipe_product in product.recipe_products track by $index" ng-if="$index > 0">
                            <td><% recipe_product.product_name %></td>
                            <td><% recipe_product.product_code %></td>
                            <td><% recipe_product.model_name %></td>
                            <td><% recipe_product.serial_number %></td>
                            <td><% recipe_product.contract_code %></td>
                            <td><% recipe_product.handover_date %></td>
                            <td><% recipe_product.guarantee_day %></td>
                            <td><% recipe_product.guarantee_date_expired %></td>
                            <td>
                                <i class="fa fa-trash-o red-colors" ng-click="deleteProduct(product, $index)"></i>
                            </td>
                        </tr>
                        <tr ng-repeat-end></tr>
                        <tr ng-repeat-end></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button type="button" class="btn btn-primary btn-cons" ng-click="submitData(1)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button type="button" class="btn btn-success btn-cons" ng-click="submitData(2)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi duyệt
            </button>
            <a href="{{ route('warrantyRequest.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>

<div class="modal fade" id="createCustomerPhone" tabindex="-1" role="dialog" aria-hidden="true">
    <form method="POST" role="form" id="createCustomerPhoneForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm số điện thoại liên hệ</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Số điện thoại</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control" type="text" name="phone" ng-class="{'is-invalid': errors && errors.phone}" ng-model="phone">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.phone">
                                <strong><% errors.phone[0] %></strong>
                            </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i>   Lưu</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </form>
    <!-- /.modal-dialog -->
</div>

@include('partials.modals.searchCustomer')

@include('partials.modals.searchProductWarrantyNew')

{{--@include('partials.modals.searchProductWarranty')--}}
@include('partials.modals.searchContact')

