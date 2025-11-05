<style>
	#search-prepick-detail-table_filter {
		display: none;
	}
    #search-prepick-detail-table tr {
        cursor: pointer;
    }
</style>
<div class="modal fade" id="searchPrepickDetail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Chi tiết xuất giữ</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <select class="form-control select2-customers-in-modal" ng-model="searchPrepickDetailQuery.customer_id">
                            <option value="">Khách hàng</option>
{{--                            <option ng-repeat="c in customers" value="<% c.id %>"><% c.fullname %></option>--}}
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary h-100" ng-click="prepickDetailSearchData()">
                            <i class="fa fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-prepick-detail-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Khách hàng</th>
                            <th>Số lượng</th>
                            <th>Thời hạn giữ</th>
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
