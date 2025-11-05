<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin khách hàng</h4>
                <div class="ml-auto" ng-if="show">
                    <% form.creator %> - <% form.created_time %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Khách hàng</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                    value="<% form.customer_name ? form.customer_code + ' - ' + form.customer_name : '' %>" disabled>
                                <span class="input-group-btn" ng-if="!show">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['customer_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Người liên hệ</label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Người liên hệ..."
                                    ng-value="form.customer.contact.fullname" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-if="!show"
                                        ng-disabled="form.customer.customer_type == 1 || !form.customer_name"
                                        ng-click="addCustomerContact(form.customer.id, form.customer)">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="hasErr && errors['customer_contact_name']">
                                <strong><% errors['customer_contact_name'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Số điện thoại liên hệ</label>
                            <input class="form-control" type="text" ng-value="form.customer.contact.phones" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Địa chỉ sửa chữa</label>
                            <div class="input-group mb-0" ng-if="!show">
                                <select ng-model="form.delivery_place_id" class="select2 form-control" ng-disabled="show || !form.customer || !form.customer.id" ng-change="form.chooseDeliveryPlace(form.delivery_place_id)">
                                    <option value="">Địa chỉ sửa chữa...</option>
                                    <option ng-repeat="place in form.customer.delivery_places" ng-value="place.id" ng-selected="place.id == form.delivery_place_id"><% place.address %></option>
                                </select>
                                <span class="input-group-btn">
                                    <button class="btn btn-white" type="button" ng-disabled="show || !form.customer || !form.customer.id" ng-click="createDeliveryPlaceModal(form.customer, form);">
                                        <i class="fa fa-plus"></i>
                                    </button>
                                </span>
                            </div>

                            <input type="text" class="form-control" ng-if="show" placeholder="Địa chỉ sửa chữa..."
                                ng-disabled="show || !form.customer || !form.customer.id"
                                ng-value="form.delivery_place" ng-keydown="$event.preventDefault()" popover-delivery>

                            <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors['delivery_place'] || errors['delivery_place_id']">
                                <strong><% errors['delivery_place'][0] || errors['delivery_place_id'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label">Loại khách</label>
                            <input class="form-control" type="text" ng-value="form.customer_type_name" disabled>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note" ng-disabled="show">
                            <span class="invalid-feedback d-block" role="alert" ng-if="hasErr && errors['note']">
                                <strong><% errors['note'][0] %></strong>
                            </span>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Phòng tiếp nhận xử lý</label>
                            <select class="form-control select2 department-reception" ng-model="form.department_reception_id" ng-disabled="show">
                                <option value="">Chọn phòng tiếp nhận xử lý</option>
                                <option ng-repeat="s in departments" value="<% s.id %>" ng-selected="s.id == form.department_reception_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="hasErr && errors['department_reception_id']">
                                <strong><% errors['department_reception_id'][0] %></strong>
                            </span>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>I - Danh sách thiết bị cần kiểm tra sửa chữa - bảo hành</h4>
            </div>
            <div class="card-block">
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="width: 350px">Tên thiết bị <span class="text-danger">(*)</span></th>
                            <th>Thương hiệu</th>
                            <th>Model</th>
                            <th>Serial <span class="text-danger">(*)</span></th>
                            <th>Số BBBGNT hoặc BBXNCV</th>
                            <th>Nội dung yêu cầu <span class="text-danger">(*)</span></th>
                            <th>File đính kèm</th>
                            <th>Loại trang thiết bị</th>
                            <th ng-if="!show">
                                <i class="fa fa-plus text-primary cursor-pointer" ng-click="addNewProduct('')"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.products track by $index">
                            <td class="v-align-middle"><% $index + 1 %></td>
                            <td ng-if='product.type != "new"' class="v-align-middle">
                                <% product.product_no_sale_name || product.product_name %> <br>
                                <span ng-if="product.product_no_sale_name" style="font-weight: bold">Thiết bị tương đương: <% product.product_name  %></span>
                            </td>
                            <td ng-if='product.type == "new"' class="text-center v-align-middle">
                                <input class="form-control" ng-model="product.product_name" ng-disabled="show">
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.product_name']">
                                    <strong><% errors['products.' + $index + '.product_name'][0] %></strong>
                                </span>
                            </td>

                            <td class="text-center v-align-middle">
                                <select class="form-control" ng-select2 ng-model="product.brand_id" ng-disabled="show" ng-if="! product.product_no_sale_name">
                                    <option value="">Chọn thương hiệu</option>
                                    <option ng-value="b.id" ng-repeat="b in brands" ng-selected="product.brand_id == b.id">
                                        <% b.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.brand_id']">
                                    <strong><% errors['products.' + $index + '.brand_id'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle"><% product.product_no_sale_name ? '' : product.model_name %></td>
                            <td class="text-center v-align-middle">
                                {{-- nếu thiết bị chưa có serials nào - hiện input nhập--}}
                                <input class="form-control" type="text" ng-model="product.serial" ng-if="! product.serials.length">
                                {{-- nếu thiết bị có serials và qty = số lượng serial chỉ cho select--}}
                                <select class="form-control" ng-select2 ng-model="product.serial_id" ng-disabled="show" ng-if="product.serials.length && product.qty == product.serials.length">
                                    <option value="">Chọn serial</option>
                                    <option ng-value="s.id" ng-repeat="s in product.serials" ng-selected="s.id == product.serial_id">
                                        <% s.serial %>
                                    </option>
                                </select>
                                {{-- nếu thiết bị có serials và qty > số lượng serial chỉ cho select + tự nhập --}}
                                <select class="form-control" ng-select2 ng-model="product.serial_id" ng-disabled="show"
                                        ng-if="product.serials.length && product.qty > product.serials.length && !product.add_serial">
                                    <option value="">Chọn serial</option>
                                    <option ng-value="s.id" ng-repeat="s in product.serials" ng-selected="s.id == product.serial_id">
                                        <% s.serial %>
                                    </option>
                                </select>

                                <input class="form-control" type="text" ng-model="product.serial" ng-if="product.serials.length && product.qty > product.serials.length && product.add_serial">

                                <div style="text-align: end; color: #007bff; font-style: italic; cursor: pointer;" ng-click="product.add_serial = !product.add_serial" ng-if="product.serials.length && product.qty > product.serials.length && !product.add_serial && !show" >Nhập serial tạm</div>
                                <div style="text-align: end; color: #007bff; font-style: italic; cursor: pointer;" ng-click="product.add_serial = !product.add_serial" ng-if="product.serials.length && product.qty > product.serials.length && product.add_serial && !show">Chọn serial</div>

                                {{--                                <% product.product_no_sale_name ? '' : product.serial %>--}}
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['products.' + $index + '.serial_id']">
                                    <strong><% errors['products.' + $index + '.serial_id'][0] %></strong>
                                </span>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['products.' + $index + '.serial']">
                                    <strong><% errors['products.' + $index + '.serial'][0] %></strong>
                                </span>
                            </td>

                            <td class="text-center v-align-middle">
                                <span class="cursor-pointer text-primary" ng-if="product.handover_acceptance_record_code" ng-click="product.can_update = 1">
                                    <% product.product_no_sale_name ? '' : product.handover_acceptance_record_code %>
                                </span>
                                <input ng-if="!product.handover_acceptance_record_code || product.can_update == 1" class="form-control" ng-model="product.handover_acceptance_record_code" ng-blur="product.can_update = 0" />
                            </td>
                            <td class="text-center v-align-middle">
                                <textarea class="form-control" ng-model="product.request_description"
                                    ng-disabled="show"></textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors['products.' + $index + '.request_description']">
                                    <strong><% errors['products.' + $index + '.request_description'][0] %></strong>
                                </span>
                            </td>
                            <td style="width: 150px">
                                <div class="d-flex flex-column align-items-center">
                                    <div class="document-item m-0" ng-if="product.attachment && !show">
                                        <a href="javascript:void(0)" class="remove" ng-click="deleteFile(product, $index)">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% product.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% product.attachment %>" target="_blank" class="mt-1 text-ellipsis" title=>File</a>
                                    </div>

                                    <div class="document-item m-0" title="<% product.file_name ? product.file_name : 'Chọn file' %>" ng-if="!show && !product.attachment">
                                        <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="wr_document<% $index %>" ng-if="!product.file_name"
                                            title="Chọn file"></label>
                                        <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                            for="wr_document<% $index %>" ng-if="product.file_name"
                                            title="Chọn file"></label>
                                        <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                            for="wr_document<% $index %>"><% product.file_name ? product.file_name : 'Chọn file' %></label>
                                        <input class="d-none wr_attachments" data-index="<% $index %>" type="file"
                                            accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx"
                                            id="wr_document<% $index %>">
                                    </div>
                                    <div class="document-item" ng-if="show">
                                        <a href="<% product.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% product.attachment %>" target="_blank" class="mt-1">File</a>
                                    </div>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['products.' + $index +'.attachment'][0] %></strong>
                                </span>
                            </td>
                            <td class="text-center v-align-middle" ng-if="!show">
                                <% product.product_type_name %>
                            </td>
                            <td class="text-center v-align-middle" ng-if="!show">
                                <i class="fa fa-trash-o text-danger cursor-pointer"
                                    ng-click="removeProduct(product, $index)"></i>
                            </td>
                        </tr>
                        <tr ng-if="form.products.length == 0">
                            <td colspan="8"> Không có dữ liệu </td>
                        </tr>
                    </tbody>
                </table>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header align-items-center">
                <div class="row">
                    <div class="col-md-4">
                        <h4>II - Danh mục trang thiết bị hiện có của khách hàng</h4>
                    </div>
                    <div class="col-md-8" ng-if="! show">
                        <div class="button-tool pb-2 text-right">
                            <button type="button" class="btn btn-info" ng-click="openAddProductCustomer()" ng-disabled="! form.customer.id"><i class="fa fa-plus"></i> Thêm trang thiết bị của khách hàng</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-block">
                <div class="d-flex float-right">
                    <div class="form-group custom-group mr-2" style="width: 350px">
                        <input class="form-control" type="text" ng-model="formSearchProduct" placeholder="Mã/Model/Tên thiết bị" ng-disabled="! form.customer.id">
                    </div>
                    <div class="button-tool mr-2">
                        <button class="btn btn-info"
                            ng-click="getListCustomerProducts(1)" ng-disabled="! form.customer.id">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i class="fa fa-spinner fa-spin"
                                ng-if="loading.search"></i>
                            Lọc
                        </button>
                    </div>
                    <div class="button-tool">
                        <button class="btn btn-success refresh-button mr-1" ng-click="clearListCustomerProduct()" ng-disabled="!form.customer.id"><i class="fa fa-refresh"></i></button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border">
                    <thead>
                        <tr>
                            <th style="width: 60px">STT</th>
                            <th style="width: 350px">Tên thiết bị</th>
                            <th>Thương hiệu</th>
                            <th>Model</th>
                            <th>Số BBBGNT hoặc BBXNCV</th>
                            <th>Nhà cung cấp</th>
                            <th>Số lượng</th>
                            <th>Serial</th>
                            <th>Loại trang thiết bị</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="product in form.customer_products track by $index">
                            <td class=""><% $index + 1 %></td>
                            <td><% product.product_no_sale_name || product.product_name %> <br>
                               <span ng-if="product.product_no_sale_name" style="font-weight: bold">Thiết bị tương đương: <% product.product_name %></span>
                            </td>
                            <td><% product.product_no_sale_name ? '' : product.brand_name %></td>
                            <td><% product.product_no_sale_name ? '' : product.model_name %></td>
                            <td><% product.product_no_sale_name ? '' : product.handover_acceptance_record_code %></td>
                            <td><% product.supplier_name %></td>
                            <td class="text-right" style="white-space: nowrap;"><% product.qty | number %><a href="javascipt:void(0);" style="display: block;font-style: italic;" ng-click="addQuantity(product)" ng-if="!show">Thêm số lượng</a></td>
                            <td><% product.serial_names %></td>
                            <td><% product.product_type_name %></td>
                            <td ng-if="!show">
                                <i class="fa fa-plus text-primary cursor-pointer"
                                    ng-click="chooseProduct(product, $index)"></i>
                            </td>
                        </tr>
                        <tr ng-if="form.customer_products.length == 0">
                            <td colspan="9"> Không có dữ liệu </td>
                        </tr>
                    </tbody>
                </table>
                <div class="text-right" >
                    <ul uib-pagination ng-change="pageChangedProductList()" total-items="total_product_items" ng-model="current.page_product" max-size="10"
                        class="pagination-sm" boundary-links="true" items-per-page="per_page_product" previous-text="‹" next-text="›" first-text="«" last-text="»">
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @if (isset($warranty_repair_request))
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Ghi chú duyệt</h4>
            </div>
            <div class="card-block">
                <div class="form-group">
                    <textarea class="form-control" ng-model="form.comment" @if (!$warranty_repair_request->canHandelRequest()) disabled @endif rows="3"></textarea>
                    <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors.comment[0] %></strong>
                    </span>
                </div>
            </div>
        </div>
    </div>
    @endif
    <div class="col-md-12">
        <div class="text-right">
            <button ng-if="!show" type="button" class="btn btn-primary btn-cons" ng-click="submitData(1)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <button ng-if="!show" type="button" class="btn btn-success btn-cons" ng-click="submitData(2)"
                ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu & Gửi duyệt
            </button>
            @if (isset($warranty_repair_request) && $warranty_repair_request->canHandelRequest())
            <button type="button" class="btn btn-success btn-cons transfer-department-reception"
                ng-disabled="loading">
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Chuyển phòng tiếp nhận
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="reject()"
                ng-disabled="loading">
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Không duyệt
            </button>
            <a href="{{ route('warrantyRepairHandleRequest.create') }}?warranty_repair_request_id={{ $warranty_repair_request->id }}" class="btn btn-success btn-cons">
                Tạo phiếu xử lý yêu cầu
            </a>
            <a href="{{ route('warrantyRepairRequest.index', ['type' => 'waiting_handle']) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
            @else
                <a href="{{ route('warrantyRepairRequest.index') }}?type=all" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Quay lại
                </a>
            @endif
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchCustomer')
@include('partials.modals.searchContact')
@include('partials.modals.searchEmployee')
@include('partials.modals.deliveryPlace')


<div class="modal fade" id="addProductCustomer" tabindex="-1" role="dialog" aria-hidden="true" >
    <div class="modal-dialog modal-lg" style="width: 30%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm trang thiết bị khách hàng</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Loại thiết bị</label>
                    <select class="form-control select2-in-modal" ng-model="choose_product_type" style="font-size: 15px">
                        <option value="">Chọn loại thiết bị</option>
                        <option value="1" selected>Thiết bị Tân Phát CC</option>
                        <option value="2">Thiết bị mua NCC khác</option>
                    </select>
                </div>
                <div class="form-group">
                    <button type="button" class="btn btn-success btn-cons" ng-click="chooseProductType(choose_product_type)">
                        Chọn
                    </button>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="addQuantity" tabindex="-1" role="dialog" aria-hidden="true" >
    <div class="modal-dialog modal-lg" style="width: 30%">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Thêm số lượng cho thiết bị</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table>
                    <tbody>
                        <tr>
                            <th class="pb-3">Tên thiết bị: </th>
                            <td class="pb-3"><% product_customer.product_no_sale_name || product_customer.product_name %> <br>
                            <span ng-if="product_customer.product_no_sale_name" style="font-weight: bold">Thiết bị tương đương: <% product_customer.product_name %></td>
                        </tr>
                        <tr>
                            <th class="pb-3">Thương hiệu: </th>
                            <td class="pb-3"><% product_customer.product_no_sale_name ? '' : product_customer.brand_name %></td>
                        </tr>
                        <tr>
                            <th class="pb-3">Model: </th>
                            <td class="pb-3"><% product_customer.product_no_sale_name ? '' : product_customer.model_name %></td>
                        </tr>
                        <tr>
                            <th class="pb-3">Nhà cung cấp: </th>
                            <td class="pb-3"><% product_customer.supplier_name %></td>
                        </tr>
                        <tr>
                            <th class="pb-3">Loại thiết bị: </th>
                            <td class="pb-3"><% product_customer.product_type_name %></td>
                        </tr>
                        <tr>
                            <th class="pb-3">Số lượng hiện có:</th>
                            <td class="pl-5 pb-3"><% product_customer.qty %></td>
                        </tr>
                    </tbody>
                </table>
                <div class="form-group">
                    <label class="form-label"><b>Số lượng cần thêm</b></label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" ng-model="add_quantity" type="number">
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['add_quantity']">
                        <strong><% errors['add_quantity'][0] %></strong>
                    </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-click="updateQuantityProductCustomer()" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Cập nhật</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<div class="modal fade" id="externalEquipment" role="dialog" aria-labelledby="externalEquipment"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold">Thêm mới trang thiết bị</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="border-checkbox-group border-checkbox-group-primary">
                    <input class="border-checkbox" type="checkbox" id="product_no_sale" ng-model="ncck.product_no_sale">
                    <label class="border-checkbox-label m-0" for="print_short">Hàng công ty không bán</label>
                </div>

                <div class="form-group">
                    <label class="form-label">Trang thiết bị</label>
                    <span class="text-danger">(*)</span>

                    <input class="form-control" ng-model="ncck.product_no_sale_name" type="text" ng-if="ncck.product_no_sale">

                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['product_no_sale_name']">
                                    <strong><% errors['product_no_sale_name'][0] %></strong>
                                 </span>

                    <div class="input-group mb-0" ng-if="! ncck.product_no_sale">
                        <input type="text" class="form-control" placeholder="Trang thiết bị"
                               ng-value="selectedProduct.name" disabled>
                        <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="form.type_search='product'; searchProduct();">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                    </div>

                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['product_id'] && ! ncck.product_no_sale">
                                <strong><% errors['product_id'][0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Số lượng</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" ng-model="ncck.qty" type="number">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['qty']">
                                <strong><% errors['qty'][0] %></strong>
                            </span>
                </div>

                <div class="form-group" ng-if="ncck.product_no_sale">
                    <label class="form-label">Hàng công ty tương đương</label>
                    <span class="text-danger">(*)</span>

                    <div class="input-group mb-0">
                        <input type="text" class="form-control" placeholder="Hàng công ty tương đương"
                               ng-value="selectedProductEquivalent.name" disabled>
                        <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="form.type_search='equivalent'; searchProduct() ">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                    </div>

                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['product_id']">
                                    <strong><% errors['product_id'][0] %></strong>
                                 </span>
                </div>


                <div class="form-group">
                    <label class="form-label">Nhà cung cấp</label>
                    <select class="form-control select2-in-modal" ng-model="ncck.supplier_id">
                        <option value="">Chọn NCC</option>
                        <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == ncck.supplier_id">
                            <% s.fullname %>
                        </option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Địa điểm sử dụng</label>
                    <textarea class="form-control" ng-model="ncck.used_place"></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['used_place']">
                                <strong><% errors['used_place'][0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Tình trạng thiết bị</label>
                    <select class="form-control" ng-model="ncck.status">
                        <option value="">Chọn tình trạng</option>
                        <option value="<% o.value %>" ng-repeat="o in statusOptions"><% o.title %></option>
                    </select>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['status']">
                                <strong><% errors['status'][0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Thời gian sử dụng</label>
                    <input class="form-control" ng-model="ncck.used_time" type="number">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors && errors['used_time']">
                                <strong><% errors['used_time'][0] %></strong>
                            </span>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-click="submitExternalEquipment()" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Lưu lại</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="oldEquipment" role="dialog" aria-labelledby="oldEquipment"
     aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content modal-content-large">
            <div class="modal-header">
                <h4 id="searchProductLabel" class="semi-bold" ng-if="!title_update_product">Thêm mới trang thiết bị</h4>
                <h4 id="searchProductLabel" class="semi-bold" ng-if="title_update_product">Cập nhật thông tin thiết bị</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Trang thiết bị</label>
                    <span class="text-danger">(*)</span>
                    <div class="input-group mb-0">
                        <input type="text" class="form-control" placeholder="Trang thiết bị"
                               ng-value="selectedProduct.name" disabled>
                        <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors2 && errors2['product_id']">
                                <strong><% errors2['product_id'][0] %></strong>
                            </span>
                </div>

                <div class="form-group">
                    <label class="form-label">Ngày xuất hàng</label>
                    <div class="input-group mb-0">
                        <input class="form-control date" type="text" ng-model="old_product.product_export_date">
                        <span class="input-group-btn">
                                        <button class="btn btn-default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                    </div>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors2 && errors2.product_export_date">
                                    <strong><% errors2.product_export_date[0] %></strong>
                                </span>
                </div>

                <div class="form-group">
                    <label class="form-label">Số lượng</label>
                    <span class="text-danger">(*)</span>
                    <input class="form-control" ng-model="old_product.qty" type="number">
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors2 && errors2['qty']">
                                <strong><% errors2['qty'][0] %></strong>
                            </span>
                </div>
                <div class="form-group">
                    <label class="form-label">Địa điểm sử dụng</label>
                    <span class="text-danger">(*)</span>
                    <textarea class="form-control" ng-model="old_product.used_place"></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                          ng-if="errors2 && errors2['used_place']">
                                <strong><% errors2['used_place'][0] %></strong>
                            </span>
                </div>


            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" ng-click="submitOldEquipment()" ng-disabled="loadingAll">
                    <i ng-if="!loadingAll" class="fa fa-save"></i>
                    <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                    Lưu lại</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>

@include('partials.modals.searchProduct')
@include('partials.modals.searchProductEquivalent')
