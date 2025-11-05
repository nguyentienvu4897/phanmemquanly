<div class="modal fade" id="modal-detail-commission-sale-settlement" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
        <div class="modal-content">
            <div class="modal-header d-flex">
                <h4 class="semi-bold">
                    DSTC HĐ Quyết Toán - <% detail_title_name %>
                </h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Nhân viên</label>
                                <select class="form-control select2-in-modal employee-search" ng-model="form_detail.employee_id">
                                    <option value="">Chọn nhân viên</option>
                                    <option ng-repeat="e in employees" value="<% e.id %>" ng-selected="e.id == form_detail.employee_id">
                                        <% e.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Khách hàng</label>
                                <select class="form-control select2-in-modal customer_id" ng-model="form_detail.customer_id">
                                    <option value="">Chọn khách hàng</option>
                                    <option ng-repeat="s in customers" value="<% s.id %>" ng-selected="s.id == form_detail.customer_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hợp đồng</label>
                                <input class="form-control" ng-model="form_detail.code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <button class="btn btn-primary" ng-click="filterDetail(1)" ng-disabled="loading.detail">
                                    <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                    <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                    Lọc
                                </button>
                                <button class="btn btn-success refresh-button mr-1" ng-click="clearDetail()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                                <a href="{{route('report.bySalesStaff.printDetail')}}" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-print"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    In
                                </a>
                                <a href="{{route('report.bySalesStaff.exportDetail')}}" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    Xuất excel
                                </a>

                                
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <table class="table table-condensed table-bordered table-head-border table-hover">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số quyết toán</th>
                                <th>Hợp đồng</th>
                                <th>Khách hàng</th>
                                <th>Nhân viên</th>
                                <th>DSTC</th>
                            </tr>
                            <tr class="text-bold-small">
                                <th colspan="5">Tổng cộng</th>
                                <th class="space-normal v-align-middle text-right"><% summaryDetail.settlement_commission_sale | numberOrHyphenNotCommas %></th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr ng-if="!loading.detail && details && details.length"
                                ng-repeat="detail in details track by $index">
                                <td class="text-center v-align-middle head-col-1">
                                    <% (current.detail.page - 1) * 30 + $index + 1 %>
                                </td>
                                <td class="text-left v-align-middle">
                                    <div ng-bind-html="trustAsHtml(detail.link1)"></div>
                                </td>
                                <td class="text-left v-align-middle">
                                    <div ng-bind-html="trustAsHtml(detail.link)"></div>
                                </td>
                                <td class="text-left v-align-middle"><% detail.c_code %> - <% detail.fullname %></td>
                                <td class="text-left v-align-middle"><% detail.e_code %> - <% detail.e_fullname %></td>
                                <td class="text-right v-align-middle"><% detail.settlement_commission_sale | numberOrHyphenNotCommas %></td>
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
