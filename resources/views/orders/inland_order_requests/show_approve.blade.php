<table class="table table-hover table-condensed table-bordered table-head-border">
    <thead>
    <tr>
        <th rowspan="2">STT</th>
        <th rowspan="2" class="td-width-300">Hàng hóa</th>
        <th rowspan="2">ĐVT</th>
        <th colspan="2" class="text-center space-normal">Khách hàng</th>
        <th rowspan="2">Tổng SL đặt</th>
        <th rowspan="2">Giá đề xuất mua trước VAT</th>
        <th rowspan="2">Giá duyệt <span class="text-danger">(*)</span></th>
        <th rowspan="2">Thành tiền đề xuất</th>
        <th rowspan="2">Thành tiền duyệt</th>
        <th colspan="2" class="text-center space-normal">Chênh lệch</th>
        <th rowspan="2">Nhà cung cấp</th>
        <th colspan="2">VAT</th>
        <th rowspan="2">Giá niêm yết</th>
        <th rowspan="2">Tồn bán được</th>
    </tr>
    <tr>
        <th class="td-width-300">Khách hàng</th>
        <th class="space-normal">SL yêu cầu</th>
        <th class="space-normal">Đơn giá</th>
        <th class="space-normal">Thành tiền</th>
        <th class="td-width-100">%</th>
        <th>Số tiền</th>
    </tr>
    </thead>
    <tbody>
        <tr ng-repeat-start="product in form.products">
            <td rowspan="<% product.rowspan %>"><% $index + 1 %></td>
            <td rowspan="<% product.rowspan %>">
                <% product.product_name %>
                <div><b>Mã hàng: </b ><% product.code %></div>
                <div ng-if="product.product_note">
                    <b>Ghi chú hàng hóa:</b> <% product.product_note %>
                </div>
                <div ng-if="product.note"><b>Nhà cung cấp đề xuất: </b ><% product.note %></div>
            </td>
            <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
            <td colspan="2" class="p-0 border-none"></td>
            <td rowspan="<% product.rowspan %>"><% product.sum_qty %></td>
            <td rowspan="<% product.rowspan %>" class="text-right"><% product.suggest_price %></td>
            <td rowspan="<% product.rowspan %>" class="cost-cell">
                <input class="form-control" ng-model="product.supplier_price" disabled>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products.' + $index + '.supplier_price']">
                    <strong><% errors['products.' + $index + '.supplier_price'][0] %></strong>
                </span>
            </td>
            <td class="text-right" rowspan="<% product.rowspan %>"><% product.total_suggest_price | my_number %></td>
            <td class="text-right" rowspan="<% product.rowspan %>"><% product.total_supplier_price | my_number %></td>
            <td colspan="2" class="p-0 border-none"></td>
            <td rowspan="<% product.rowspan %>">
                <select class="form-control select2-dynamic supplier-chooser" ng-model="product.supplier_id" disabled>
                    <option value="" ng-selected="!product.supplier_id">Chọn nhà cung cấp</option>
                    <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="product.supplier_id == s.id">
                        <% s.fullname %>
                    </option>
                </select>
                <span class="invalid-feedback d-block" role="alert"
                    ng-if="errors && errors['products.' + $index + '.supplier_id']">
                    <strong><% errors['products.' + $index + '.supplier_id'][0] %></strong>
                </span>
            </td>
            <td rowspan="<% product.rowspan %>" class="text-right">
                <% product.vat_percent | number %>
            </td>
            <td rowspan="<% product.rowspan %>" class="text-right">
                <% product.total_amount_vat | my_number %>
            </td>
            <td rowspan="<% product.rowspan %>"><% product.price | number %></td>
            <td rowspan="<% product.rowspan %>" class="text-center">
                <% product.display_in_warehouse || '-' %>
            </td>
        </tr>
        <tr ng-repeat="(key, c) in product.customers">
            <td>
                    <div><% c.customer_name %></div>
                    <div><b>Ngày cần: </b><% c.date_needed %></div>
                    <div ng-if="c.note"><b>Ghi chú: </b><% c.note %></div>
                    <div ng-if="c.comment"><b>Ghi chú duyệt: </b><% c.comment %></div>
            </td>
            <td class="text-center"><% c.qty %></td>
            <td rowspan="<% product.customers.length %>" ng-if="key == 0" class="text-right"><% product.diff_price | my_number %></td>
            <td rowspan="<% product.customers.length %>"ng-if="key == 0" class="text-right" rowspan="<% product.approve_rowspan %>"><% product.total_diff_price | my_number %></td>
        </tr>
        <tr ng-repeat-end></tr>
        <tr>
            <td colspan="8" class="text-center"><b>Tổng cộng</b></td>
            <td class="text-right"><b><% form.total_suggest_price | my_number %></b></td>
            <td class="text-right"><b><% form.total_supplier_price | my_number %></b></td>
            <td></td>
            <td class="text-right"><b><% form.total_diff_price | my_number %></b></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </tbody>
</table>