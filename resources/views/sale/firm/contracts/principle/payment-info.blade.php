@php
    $is_create = $is_create ?? false;
    $is_show = $is_show ?? true;
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                <tr>
                    <th>STT</th>
                    <th>Nhóm</th>
                    <th>Thành tiền</th>
                    <th>Thuế VAT</th>
                    <th>Thành tiền sau thuế</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% form.total_product_before_vat | number %></td>
                    <td class="text-right"><% form.total_product_vat | number %></td>
                    <td class="text-right"><% form.total_product_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% form.total_revenue_before_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_vat | number %></td>
                    <td class="text-right"><% form.total_revenue_after_vat | number %></td>
                </tr>
                <tr class="align-middle">
                    <td class="text-center align-middle">III</td>
                    <td class="align-middle"><strong>Vận chuyển</strong></td>
                    <td class="text-right align-middle"><% form.delivery_before_vat | number %></td>
                    <td class="text-right align-middle"><% form.delivery_vat | number %></td>
                    <td class="text-right align-middle"><% form.delivery_after_vat | number %></td>
                </tr>
                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% form.total_before_vat | number %></td>
                    <td class="text-right"><% form.total_vat | number %></td>
                    <td class="text-right"><% form.total_after_vat | number %></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
