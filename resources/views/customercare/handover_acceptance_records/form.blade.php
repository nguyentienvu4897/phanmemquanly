<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex">
                <h4>Thông tin chung</h4>
                <div class="ml-auto">
                    <% form.employee_create.info.fullname %> - <% form.created_time %>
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
                                    <button class="btn btn-info" type="button" ng-click="searchAllContract.open()"
                                            ng-disabled="form.mode == 'show'">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                <input type="text" class="form-control" placeholder="Hợp đồng..."
                                       value="<% form.contractable.code || form.contract_code %>" disabled>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['contractable_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <b>Khách hàng: </b><% form.customer_name || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>CMT/MST: </b><% form.identity_card_number || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Nhân viên kinh doanh: </b><% form.employee_name || '_____' %>
                        </div>
                        <div class="form-group">
                            <b>Phòng ban: </b><% form.department_name || '_____' %>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group custom-group">
                            <label class="">Người nhận bàn giao</label>
                            <input type="text" class="form-control" ng-disabled="form.mode == 'show'"
                                   ng-model="form.handover_name">
                        </div>
                        <div class="form-group custom-group">
                            <label class="">Số điện thoại</label>
                            <input type="text" class="form-control" ng-disabled="form.mode == 'show'"
                                   ng-model="form.handover_phone">
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['handover_phone'][0] %></strong>
                            </span>
                        </div>

                        <div class="form-group custom-group">
                                <label class="required-label">Ngày bàn giao</label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date-model date" type="text" ng-disabled="form.mode == 'show'"
                                               date-form ng-model="form.date" max-today="true" ng-change="form.autoFillFollowHandoverDate()">
                                        <span class="input-group-addon">
                                        <i class="fa fa-calendar"></i>
                                    </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['date'][0] %></strong>
                            </span>
                        </div>

                        <div class="form-group custom-group">
                            <label class="required-label">Nhân viên kỹ thuật</label>
                            <select class="form-control"
                                    ng-disabled="form.mode == 'show'"
                                    select2-employee
                                    ng-model="form.technical_staff_id">
                                <option selected ng-if="form.technical_staff_name" ng-value="form.technical_staff_id">
                                    <% form.technical_staff_name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['technical_staff_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label>Ghi chú</label>
                            <textarea type="text" class="form-control ng-pristine ng-valid ng-touched"
                                      ng-disabled="form.mode == 'show'"
                                      ng-model="form.note"></textarea>
                        </div>
                        <div class="form-group" ng-if="form.mode != 'show'">
                            <label>File đính kèm <span class="text-danger">(*)</span>: </label>
                            @include('partials.upload_files.v2.form', ['object_name' => 'form', 'field_name' => 'attachments', 'validate_name' => 'attachments'])
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.attachments">
                                <strong><% errors.attachments[0] %></strong>
                            </span>
                        </div>

                        <div class="form-group" ng-if="form.mode == 'show'">
                            <label>File đính kèm: </label>
                            @include('partials.upload_files.v2.show', ['object_name' => 'form', 'field_name' => 'attachments'])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex">
                <h4>Hàng hoá</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-12 p-b-15">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th style="width: 60px" rowspan="2">STT</th>
                                    <!-- <th rowspan="2">Ảnh</th> -->
                                    <th style="width: 250px" rowspan="2">Tên hàng</th>
                                    <th rowspan="2">Mã hàng hóa</th>
                                    <th rowspan="2">Model</th>
                                    <th rowspan="2">ĐVT</th>
                                    <th rowspan="2">Số lượng theo hợp đồng</th>
                                    <th rowspan="2">Số lượng đã xuất</th>
                                    <th rowspan="2">Số lượng đã nghiệm thu</th>
                                    <th style="min-width: 560px" colspan="5">Thông tin chi tiết</th>
                                </tr>
                                <tr>
                                    <th style="min-width: 180px">Seri</th>
                                    <th style="min-width: 120px">Ngày bàn giao</th>
                                    <th style="min-width: 80px">Thời gian bảo hành (ngày)</th>
                                    <th style="min-width: 120px">Hết hạn</th>
                                    <th style="min-width: 100px">Ghi chú</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products track by $index" ng-init="pi = $index">
                                    <td rowspan="<% product.row %>" class="text-center"><% $index + 1 %></td>
                                    <!-- <td rowspan="<% product.row %>" class="text-center">
                                        <img width="50" height="50" ng-src="<% product.avatar %>">
                                    </td> -->
                                    <td rowspan="<% product.row %>">
                                        <% product.product_name %>
                                    </td>
                                    <td rowspan="<% product.row %>"><% product.code %></td>
                                    <td rowspan="<% product.row %>"><% product.model_name %></td>
                                    <td rowspan="<% product.row %>">
                                        <% product.unit_name %>
                                    </td>
                                    <td rowspan="<% product.row %>">
                                        <% product.contract_quantity | number %>
                                    </td>
                                    <td rowspan="<% product.row %>">
                                        <% product.total_exported_qty | number %>
                                    </td>
                                    <td rowspan="<% product.row %>">
                                        <input class="form-control is-number text-right"
                                                type="text" ng-model="product.qty" ng-disabled="form.mode == 'show'"
                                                ng-change="product.updateSerial(); product.autoFillFollowHandoverDate()">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.' + $index + '.qty']">
                                            <strong><% errors['products.' + $index + '.qty'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="product.serials.length == 0">
                                        <p></p>
                                    </td>
                                    <td ng-if="product.serials.length == 0">
                                        <p></p>
                                    </td>
                                    <td ng-if="product.serials.length == 0">
                                        <p></p>
                                    </td>
                                    <td ng-if="product.serials.length == 0">
                                        <p></p>
                                    </td>
                                    <td ng-if="product.serials.length == 0">
                                        <p></p>
                                    </td>

                                    <td ng-if="product.serials.length > 0">
                                        <input type="text" class="form-control" ng-disabled="form.mode == 'show'" ng-model="product.serials[0].serial">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ $index +'.serials.0.serial']">
                                            <strong><% errors['products.'+ $index +'.serials.0.serial'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="product.serials.length > 0">
                                        <input type="text" class="form-control" ng-disabled="form.mode == 'show'"
                                            date-form ng-model="product.serials[0].handover_date" max-today="true" ng-change="product.serials[0].updateHandoverDate()">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ $index +'.serials.0.handover_date']">
                                            <strong><% errors['products.'+ $index +'.serials.0.handover_date'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="product.serials.length > 0">
                                        <input class="form-control is-number text-right"
                                                type="text" ng-model="product.serials[0].guarantee_day" ng-disabled="form.mode == 'show'">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ $index +'.serials.0.guarantee_day']">
                                            <strong><% errors['products.'+ $index +'.serials.0.guarantee_day'][0] %></strong>
                                        </span>
                                    </td>
                                    <td ng-if="product.serials.length > 0">
                                        <input type="text" class="form-control" ng-disabled="true"
                                            date-form ng-model="product.serials[0].guarantee_date_expired" max-today="true">
                                    </td>
                                    <td ng-if="product.serials.length > 0">
                                        <div style="display: inline-flex;">
                                            <input type="text" class="form-control" ng-disabled="form.mode == 'show'" ng-model="product.serials[0].note">
                                            <i style="margin: 5px;"  ng-if="form.mode !== 'show' && product.can_remove" class="fa fa-times text-danger cursor-pointer" ng-click="product.removeSerial(0)"></i>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ $index +'.serials.0.note']">
                                            <strong><% errors['products.'+ $index +'.serials.0.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-repeat="serial in product.serials track by $index" ng-if="$index > 0">
                                    <td>
                                        <input type="text" class="form-control" ng-disabled="form.mode == 'show'" ng-model="serial.serial">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ pi +'.serials.' + $index + '.serial']">
                                            <strong><% errors['products.'+ pi +'.serials.' + $index + '.serial'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" ng-disabled="form.mode == 'show'"
                                            date-form ng-model="serial.handover_date" max-today="true">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ pi +'.serials.' + $index + '.handover_date']">
                                            <strong><% errors['products.'+ pi +'.serials.' + $index + '.handover_date'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input class="form-control is-number text-right"
                                                type="text" ng-model="serial.guarantee_day" ng-disabled="form.mode == 'show'">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ pi +'.serials.' + $index + '.guarantee_day']">
                                            <strong><% errors['products.'+ pi +'.serials.' + $index + '.guarantee_day'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <input type="text" class="form-control" ng-disabled="true"
                                            date-form ng-model="serial.guarantee_date_expired" max-today="true">
                                    </td>
                                    <td>
                                        <div style="display: inline-flex;">
                                            <input type="text" class="form-control" ng-disabled="form.mode == 'show'"
                                                ng-model="serial.note">
                                            <i style="margin: 5px;" ng-if="form.mode !== 'show' && product.can_remove" class="fa fa-times text-danger cursor-pointer" ng-click="product.removeSerial($index)"></i>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['products.'+ pi +'.serials.' + $index + '.note']">
                                            <strong><% errors['products.'+ pi +'.serials.' + $index + '.note'][0] %></strong>
                                        </span>
                                    </td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-repeat-end></tr>
                                <tr ng-if="!form.products || !form.products.length">
                                    <td colspan="14">
                                        <div class="no-item text-center">
                                            <img src="{{ asset('images/no-product.svg') }}">
                                            <p>Chưa có hàng hóa nào</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


        <div class="text-right">
            @if(!isset($data) || ($data['status'] != 2))
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(1)"
                        ng-disabled="loading.submit" ng-if="form.mode != 'show'">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"
                        ng-disabled="loading.submit" ng-if="form.mode != 'show'">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Lưu & Duyệt
                </button>
            @endif

            <?php
            if (@$data) {
                $object = new \App\Model\Customers\HandoverAcceptanceRecord($data);
                $object->created_by = $data['created_by'];
            }
            ?>

{{--                <button type="button" class="btn btn-success btn-cons" ng-click="submit(2)"--}}
{{--                        ng-disabled="loading.submit" ng-if="form.canFix">--}}
{{--                    <i ng-if="!loading.submit" class="fa fa-save"></i>--}}
{{--                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>--}}
{{--                    Fix--}}
{{--                </button>--}}

            @if(@$object)
                @if($object->canEdit())
                    <a href="{{ route('handoverAcceptanceRecord.edit', $data['id']) }}" class="btn btn-info btn-cons"
                       ng-if="form.mode == 'show'">
                         Sửa
                    </a>
                @endif

                @if($object->canDelete())
                    <a href="{{ route('handoverAcceptanceRecord.delete', $data['id']) }}"
                       class="btn btn-danger btn-cons btn-delete" ng-if="form.mode == 'show'">
                        Xóa
                    </a>
                @endif
            @endif

            <a href="{{ route('handoverAcceptanceRecord.index') }}?type=all" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
