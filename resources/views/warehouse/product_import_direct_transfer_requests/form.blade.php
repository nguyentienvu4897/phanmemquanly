<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.creator %> - <% form.created_at %>
                </div>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Người nhận <span class="text-danger">(*)</span></label>
                            <select id="select-employee" class="form-control select2" ng-model="form.receiver_id" ng-disabled="show" ng-change="chooseEmployee(form.receiver_id)">
                                <option value="">Chọn nhân viên</option>
                                <option ng-repeat="acc in employees track by $index" ng-value="acc.id" ng-selected="form.receiver_id == acc.id">
                                    <% acc.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['receiver_id']">
                                <strong><% errors['receiver_id'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Phòng ban</label>
                            <input class="form-control" type="text" ng-model="form.department_name" disabled>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" ng-model="form.note" ng-disabled="show">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <h4>Chi tiết</h4>
            </div>
            <div class="card-block">
                <div class="table-responsive">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên hàng <span class="text-danger">(*)</span></th>
                            <th>Mã hàng</th>
                            <th style="width: 120px;">ĐVT</th>
                            <th style="width: 120px;">Số lượng <span class="text-danger">(*)</span></th>
                            <th style="width: 120px;">Số lượng theo đơn vị cơ bản</th>
                            <th class="text-center v-align-middle" ng-if="!show">
                                <button class="btn btn-link text-success p-0" type="button"
                                    ng-click="searchProduct()">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products">
                                <td><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.product_code %></td>
                                <td>
                                    <select class="form-control select2 unit-chooser" ng-model="product.unit_id" ng-disabled="show" ng-change="product.changeUnit()">
                                        <option value="">Chọn đơn vị</option>
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.unit_id']">
                                        <strong><% errors['products.' + $index + '.unit_id'][0] %></strong>
                                    </span>
                                </td>
                                <td>
                                    <input type="text" class="form-control" only-number ng-model="product.qty" ng-disabled="show" ng-keyup="product.changeQty()">
                                    <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors['products.' + $index + '.qty']">
                                        <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                    </span>
                                </td>
                                <td class="text-right"><% product.changed_qty | number %></td>
                                <td class="text-center v-align-middle" ng-if="!show">
                                    <button class="btn btn-link text-danger p-0" type="button"
                                        ng-click="form.removeProduct($index)">
                                        <i class="fa fa-minus"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-if="!form.products || !form.products.length">
                                <td colspan="7">
                                    Chưa có hàng hóa
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products']">
                    <strong><% errors['products'][0] %></strong>
                </span>
            </div>
        </div>
        @if (isset($object) && $object->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea class="text-editor form-control" rows="10" ng-model="form.approver_comment">
                                    </textarea>
                                <span class="invalid-feedback d-block" role="alert"
                                        ng-if="errors && errors.approver_comment">
                                    <strong><% errors.approver_comment[0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<hr>
<div class="modal fade" id="searchEmployeeProduct" tabindex="-1" role="dialog" aria-labelledby="searchEmployeeProductLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchEmployeeProductLabel" class="semi-bold">Danh sách tồn hàng nhập thẳng của nhân viên</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <table class="table table-bordered no-more-tables table-head-border" id="search-employee-product-table">
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-click="chooseProducts();">
                    Chọn</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
<div class="text-right">
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)" ng-if="!show">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(2)" ng-if="!show">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Lưu & Gửi
    </button>
    <a href="{{ route('productImportDirectTransfers.index') }}?type=all" class="btn btn-danger btn-cons" ng-if="!show">
        <i class="fa fa-remove"></i> Hủy
    </a>
    @if (isset($object) && $object->canApprove())
    <button type="button" class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="approve(4)" ng-if="show">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Không duyệt
    </button>
    <button type="button" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve(3)" ng-if="show">
        <i ng-if="!loading.submit" class="fa fa-save"></i>
        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
        Duyệt
    </button>
    <a href="{{ route('productImportDirectTransfers.index') }}?type=waiting_approve" class="btn btn-danger btn-cons" ng-if="show">
        <i class="fa fa-remove"></i> Hủy
    </a>
    @endif
</div>
