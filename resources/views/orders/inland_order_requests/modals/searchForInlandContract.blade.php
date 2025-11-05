<style>
	#search-request-table_filter {
		display: none;
	}
</style>
<div class="modal fade" id="searchRequest" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Phiếu yêu cầu đặt hàng ngoài</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-4">
                        <input class="form-control" placeholder="Mã phiếu" type="text"
                               ng-model="searchRequestQuery.code">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary h-100" ng-click="searchRequest()">
                            <i class="fa fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-request-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Mã phiếu</th>
                            <th>Người lập</th>
                            <th>Ngày lập</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
</div>
