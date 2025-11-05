<style>
    #search-employee-table_wrapper .row:first-child {
        display: none;
    }
    #search-employee-table tbody tr {
        cursor: pointer;
    }
</style>
<div class="modal fade" id="searchEmployee" tabindex="-1" role="dialog" aria-labelledby="searchEmployeeLabel"
     aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 id="searchEmployeeLabel" class="semi-bold">Người duyệt</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="row mb-2">
                    <div class="col-md-6">
                        <select class="select2-in-modal form-control"
                                ng-model="searchEmpQuery.role">
                            <option value="">Lọc theo chức vụ</option>
                            <option ng-repeat="role in roles" value="<% role.id %>"><% role.display_name || role.name %></option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" placeholder="Mã hoặc họ tên" type="text"
                               ng-model="searchEmpQuery.keyword" ng-keyup="$event.keyCode === 13 && searchEmployee()">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary h-100" ng-click="searchEmployee()">
                            <i class="fa fa-search"></i> Tìm kiếm
                        </button>
                    </div>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" id="search-employee-table">
                    <thead>
                    <tr>
                        <th class="text-center v-align-middle">STT</th>
                        <th class="text-center v-align-middle">Mã</th>
                        <th class="text-center v-align-middle">Họ tên</th>
                        <th class="text-center v-align-middle">Chức vụ</th>
                        <th class="text-center v-align-middle">Phòng ban</th>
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
