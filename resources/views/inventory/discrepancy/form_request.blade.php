<div class="card-header d-flex">
    <h4>1. Phương án đề xuất NCC</h4>
</div>
<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border">
        <thead>
        <tr>
            <th rowspan="2">STT</th>
            <th rowspan="2" style="width: 200px">Tên hàng hóa</th>
            <th rowspan="2">Model</th>
            <th rowspan="2">Mã hàng</th>
            <th rowspan="2">ĐVT</th>
            <th rowspan="2">SL đề nghị nhập</th>
            <th rowspan="2">SL thực nhập</th>
            <th rowspan="2">SL thiếu</th>
            <th rowspan="2" style="width: 100px">Đơn giá</th>
            <th rowspan="2" style="width: 100px">Thành tiền</th>
            <th  colspan="2">NCC <span class="text-danger">(*)</span></th>
            <th rowspan="3" style="width: 200px">Ghi chú</th>
        </tr>
        <tr>
            <th>Phương án</th>
            <th style="width: 100px">SL</th>
        </tr>
        </thead>
        <tbody>
        <tr ng-if="form.products && form.products.length" ng-repeat-start="(pk, product) in form.products">
            <td class="text-center v-align-middle" rowspan="<% product.rowspan_sr %>"><% $index + 1 %></td>
            <td rowspan="<% product.rowspan_sr %>" class="td-width-300 v-align-middle">
                <div><b>Tên TA:</b><% product.product.english_name %></div>
                <div><b>Tên TV:</b> <% product.product.name %></div>

            </td>
            <td class="v-align-middle text-left" rowspan="<% product.rowspan_sr %>"><% product.model_name %></td>
            <td class="v-align-middle text-left" rowspan="<% product.rowspan_sr %>"><% product.product_code %></td>
            <td class="v-align-middle text-left" rowspan="<% product.rowspan_sr %>"><% product.unit_name %></td>
            <td rowspan="<% product.rowspan_sr %>" class="text-right v-align-middle"><% product.request_qty | number %></td>
            <td rowspan="<% product.rowspan_sr %>" class="v-align-middle text-right"><% product.qty | number %></td>
            <td rowspan="<% product.rowspan_sr %>" class="v-align-middle text-right"><% product.shrtg_qty %></td>
            <td rowspan="<% product.rowspan_sr %>" class="v-align-middle text-right"><% product.price %> (<% product.currency || '' %>)</td>
            <td rowspan="<% product.rowspan_sr %>" class="v-align-middle text-right"><% product.amount %> (<% product.currency || '' %>)</td>
            <td colspan="2" class="p-0"></td>
            <td rowspan="<% product.rowspan_sr %>" class="v-align-middle">
                <textarea class="form-control" rows="3" ng-model="product.note1">
                </textarea>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products.' + pk + '.note1'][0] %></strong>
                </span>
            </td>
        </tr>
        <tr ng-repeat="(sk, s) in product.supplier_request">
            <td>
                <select class="form-control select2-dynamic" ng-model="s.insurance_plan_id">
                    <option value="">Chọn phương án</option>
                    <option ng-repeat="sr in supplier_requests" value="<% sr.id %>" ng-selected="s.insurance_plan_id == sr.id" >
                        <% sr.name %>
                    </option>
                </select>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products.' + pk + '.supplier_request.' + sk + '.insurance_plan_id'][0] %></strong>
                </span>
            </td>
            <td>
                <div class="input-group mb-0">
                    <input class="form-control short-quantity" type="text"
                            ng-model="s.insurance_qty" allow-decimal="false"
                            maxlength="15"
                            ng-class="{'is-invalid': errors && errors['products.' + pk + '.supplier_request.' + sk +  '.insurance_qty'][0]}" ng-blur="product.checkQty()">
                    <button ng-if="sk != 0" class="btn btn-link text-danger" type="button" ng-click="product.removeSupplierRequest(sk)">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['products.' + pk + '.supplier_request.' + sk + '.insurance_qty'][0] %></strong>
                    </span>
            </td>
        </tr>
        <tr ng-repeat-end class="p-0 border-none"></tr>
        <tr ng-if="!(form.products && form.products.length)">
            <td colspan="13">Chưa có dữ liệu</td>
        </tr>
        </tbody>
    </table>
</div>
<span class="invalid-feedback d-block" role="alert">
    <strong><% errors['products'][0] %></strong>
</span>
<div class="card-header">
    <div class="d-flex justify-content-between">
        <h4>2. Phương án đề xuất Bảo Hiểm
        </h4>
    </div>

</div>
<div class="table-responsive">
    <table class="table table-bordered no-more-tables table-head-border">
        <thead>
            <tr>
                <th rowspan="2">STT</th>
                <th rowspan="2" style="width: 200px">Tên hàng hóa</th>
                <th rowspan="2">Model</th>
                <th rowspan="2">Mã hàng</th>
                <th rowspan="2">ĐVT</th>
                <th rowspan="2">SL đề nghị nhập</th>
                <th rowspan="2">SL thực nhập</th>
                <th rowspan="2">SL thiếu</th>
                <th rowspan="2" style="width: 100px">Đơn giá</th>
                <th rowspan="2" style="width: 100px">Thành tiền</th>
                <th  colspan="2">Bảo hiểm <span class="text-danger">(*)</span></th>
                <th rowspan="3" style="width: 200px">Ghi chú</th>
            </tr>
            <tr>
                <th>Phương án</th>
                <th style="width: 100px">SL</th>
            </tr>
        </thead>
        <tbody>
        <tr ng-if="form.products && form.products.length" ng-repeat-start="(pk, product) in form.products">
        <td class="text-center v-align-middle" rowspan="<% product.rowspan_ir %>"><% $index + 1 %></td>
            <td rowspan="<% product.rowspan_ir %>" class="td-width-300 v-align-middle">
                <div><b>Tên TA:</b><% product.product.english_name %></div>
                <div><b>Tên TV:</b> <% product.product.name %></div>

            </td>
            <td class="v-align-middle text-left" rowspan="<% product.rowspan_ir %>"><% product.model_name %></td>
            <td class="v-align-middle text-left" rowspan="<% product.rowspan_ir %>"><% product.product_code %></td>
            <td class="v-align-middle text-left" rowspan="<% product.rowspan_ir %>"><% product.unit_name %></td>
            <td rowspan="<% product.rowspan_ir %>" class="text-right v-align-middle"><% product.request_qty | number %></td>
            <td rowspan="<% product.rowspan_ir %>" class="v-align-middle text-right"><% product.qty | number %></td>
            <td rowspan="<% product.rowspan_ir %>" class="v-align-middle text-right"><% product.shrtg_qty %></td>
            <td rowspan="<% product.rowspan_ir %>" class="v-align-middle text-right"><% product.price %> (<% product.currency || '' %>)</td>
            <td rowspan="<% product.rowspan_ir %>" class="v-align-middle text-right"><% product.amount %> (<% product.currency || '' %>)</td>
            <td colspan="2" class="p-0"></td>
            <td rowspan="<% product.rowspan_ir %>" class="v-align-middle">
                <textarea class="form-control" rows="3" ng-model="product.note2">
                </textarea>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products.' + pk + '.note2'][0] %></strong>
                </span>
            </td>
        </tr>
        <tr ng-repeat="(sk, s) in product.insurance_request">
            <td>
                <select class="form-control select2-dynamic" ng-model="s.insurance_plan_id">
                    <option value="">Chọn phương án</option>
                    <option ng-repeat="sr in insurance_requests" value="<% sr.id %>" ng-selected="s.insurance_plan_id == sr.id" >
                        <% sr.name %>
                    </option>
                </select>
                <span class="invalid-feedback d-block" role="alert">
                    <strong><% errors['products.' + pk + '.insurance_request.' + sk + '.insurance_plan_id'][0] %></strong>
                </span>
            </td>
            <td>
                <div class="input-group mb-0">
                    <input class="form-control short-quantity" type="text"
                            ng-model="s.insurance_qty" allow-decimal="false"
                            maxlength="15"
                            ng-class="{'is-invalid': errors && errors['products.' + pk + '.insurance_request.' + sk +  '.insurance_qty'][0]}" ng-blur="product.checkInsuranceQty()">
                    <button ng-if="sk != 0" class="btn btn-link text-danger" type="button" ng-click="product.removeInsuranceRequest(sk)">
                        <i class="fa fa-minus"></i>
                    </button>
                </div>
                <span class="invalid-feedback d-block" role="alert">
                        <strong><% errors['products.' + pk + '.insurance_request.' + sk + '.insurance_qty'][0] %></strong>
                    </span>
            </td>
        </tr>
        <tr ng-repeat-end class="p-0 border-none"></tr>
        <tr ng-if="!(form.products && form.products.length)">
            <td colspan="13">Chưa có dữ liệu</td>
        </tr>
        </tbody>
    </table>
</div>