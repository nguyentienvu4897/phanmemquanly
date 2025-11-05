<style>
	#select-position-table_filter {
		display: none;
	}
</style>
<div class="modal fade" id="searchPosition" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Chọn vị trí</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <table class="table table-bordered no-more-tables table-head-border" id="select-position-table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Vị trí</th>
                            <th>Nhà</th>
                            <th>Dãy</th>
                            <th>Khoang</th>
                            <th>Tồn</th>
                        </tr>
                    </thead>
                    <thead>
                        <tr>
                            <th></th>
                            <th>
                                <input class="form-control w-auto" ng-model="searchPositionQuery.code" ng-keyup="$event.keyCode === 13 && searchPosition()">
                            </th>
                            <th>
                                <select class="form-control select2-in-modal" ng-model="searchPositionQuery.house_id" ng-change="searchPosition()">
                                    <option value="">Nhà</option>
                                    <option ng-repeat="e in availableHouses(searchPositionQuery)"
                                        ng-value="e.id" ng-selected="e.id == searchPositionQuery.house_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </th>
                            <th>
                                <select class="form-control select2-in-modal" ng-model="searchPositionQuery.row_id" ng-change="searchPosition()">
                                    <option value="">Dãy</option>
                                    <option ng-repeat="e in availableRows(searchPositionQuery)"
                                        ng-value="e.id" ng-selected="e.id == searchPositionQuery.row_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </th>
                            <th>
                            <select class="form-control select2-in-modal" ng-model="searchPositionQuery.space_id" ng-change="searchPosition()">
                                <option value="">Khoang</option>
                                <option ng-repeat="e in availableSpaces(searchPositionQuery)"
                                    ng-value="e.id" ng-selected="e.id == searchPositionQuery.space_id">
                                    <% e.name %>
                                </option>
                            </select>
                            </th>
                            <th></th>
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
