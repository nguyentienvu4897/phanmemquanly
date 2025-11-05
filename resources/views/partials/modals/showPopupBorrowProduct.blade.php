<div class="modal fade" id="show_borrow_products_popup">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title">Chi tiết hàng mượn hết hạn</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>
				<div class="modal-body">
                    <table class="mt-3 table table-bordered no-more-tables table-head-border" id="product-import-direct-table">
                        <thead>
                        <tr>
                            <th class="text-center v-align-middle">STT</th>
                            <th class="text-center v-align-middle">Tên hàng hóa</th>
                            <th class="text-center v-align-middle">Mã hàng</th>
                            <th class="text-center v-align-middle">ĐVT</th>
                            <th class="text-center v-align-middle">Số lượng</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form_show_detail track by $index">
                                <td class="text-center v-align-middle"><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.product_code %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center v-align-middle"><% product.remain_qty | number %></td>
                            </tr>
                        </tbody>
                    </table>
				</div>
		</div>
	</div>
</div>
