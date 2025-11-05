<style>
	#select-position-table_filter {
		display: none;
	}
</style>
<div class="modal fade" id="searchImportLot" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Chọn lô</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="mb-2" ng-if="import_lot_obj.position && import_lot_obj.position.code">
                    <b>Vị trí: </b> <% import_lot_obj.position.code %>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" ng-if="!loading.lot && lots && lots.length">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Số lô</th>
                            <th>Ngày nhập</th>
                            <th>Tồn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr ng-repeat="l in lots">
                            <td><% $index + 1 %></td>
                            <td>
                                <a href="javascript:void(0)" ng-click="chooseImportLot(import_lot_obj, l)">
                                    <% l.lot_number %>
                                </a>
                            </td>
                            <td><% l.created_at | toDate | date:'dd/MM/yyyy' %></td>
                            <td><% l.unit_qty | number %></td>
                        </tr>
                    </tbody>
                </table>
                <div ng-if="!loading.lot && (!lots || !lots.length)">Chưa có dữ liệu</div>
                <div ng-if="loading.lot"><i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
