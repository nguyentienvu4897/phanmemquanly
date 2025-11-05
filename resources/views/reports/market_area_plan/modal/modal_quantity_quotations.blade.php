<div class="modal fade" id="modal-detail" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
        <div class="modal-content">
            <div class="modal-header d-flex">
                <h4 class="semi-bold">
                    {{-- Chi tiết <span
                        class="text-primary"><% data_detail.employee.employee_code +' - '+ data_detail.employee.employee_name  %></span> --}}
                        Danh sách báo giá
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Khách hàng</label>
                                <input class="form-control" ng-model="form_detail.customer_name">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Số báo giá</label>
                                <input class="form-control" ng-model="form_detail.code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Người Lập</label>
                                <select class="form-control select2-in-modal employee-search" ng-model="form_detail.employee_id">
                                    <option value="">Chọn người lập</option>
                                    <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == form_detail.employee_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <button class="btn btn-info" ng-click="filterDetail(1)" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                    Lọc
                                </button>
                                <a href="{{route('report.marketPlanDepartmentPrintDetail', 'market-area-department')}}" data-type="quotation" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-print"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    In
                                </a>
                                <a href="{{route('report.marketPlanDepartmentExportDetail', 'market-area-department')}}" data-type="quotation" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    Xuất excel
                                </a>
                                <button class="btn btn-success refresh-button mr-1" ng-click="clearDetail()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số báo giá</th>
                                <th>Khách hàng</th>
                                <th>Tổng thanh toán</th>
                                <th>Người lập</th>
                                <th>Ngày duyệt</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr ng-if="!loading.detail && details && details.length"
                                ng-repeat="detail in details track by $index">
                                <td class="text-left v-align-middle head-col-1">
                                    <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                <td class="text-left v-align-middle">
                                    <div ng-bind-html="trustAsHtml(detail.link)"></div>
                                </td>
                                <td class="text-left v-align-middle"><% detail.customer_name %></td>
                                <td class="text-right v-align-middle"><% detail.total_after_vat | my_number %></td>
                                <td class="text-left v-align-middle"><% detail.employee_name %></td>
                                <td class="text-left v-align-middle"><% detail.approved_time %></td>
                            </tr>
                            <tr ng-if="loading.detail">
                                <td colspan="8"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.detail && (!details || !details.length)">
                                <td colspan="8">Chưa có dữ liệu</td>
                            </tr>
                        </tbody>
                    </table>
                    <div class="text-right">
                        <ul uib-pagination ng-change="pageChangedDetail()" total-items="total_items_detail"
                            ng-model="current.detail.page" max-size="10" class="pagination-sm"
                            boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                            first-text="«" last-text="»">
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
    </div>
    <!-- /.modal-dialog -->
</div>
