@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết phân tích giá dự án
@endsection
@section('content')
    <div ng-controller="Sale">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin chung</h4>
                        <div class="ml-auto">
                            <% form.creator %> - <% form.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Chọn báo giá</label>
                                    <div class="input-group margin-bottom-10">
                                <span class="input-group-btn">
                                    <button class="btn btn-info" type="button" ng-click="searchQuotation.open()"
                                            ng-disabled="form.id">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                        <input type="text" class="form-control" placeholder="Báo giá..." value="<% form.project_quotation.code %>"
                                               disabled>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['project_quotation_id'][0] %></strong>
                            </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng </label>
                                    <!-- <input class="form-control" type="text" value="<% form.project_quotation.customer_name %>" disabled> -->
                                    <input class="form-control" type="text" value="<% form.project_quotation.customer_name %>" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                            @if (Auth::user()->can('Xem giá vốn dự án'))
                                <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                    <a class="nav-link" data-toggle="tab" href="#tab<% $index %>" role="tab" aria-expanded="true"
                                       ng-class="{'active': form.active_tab == $index}" ng-click="form.active_tab = $index">
                                        <% tab.name %>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" ng-click="form.active_tab = null"
                                       role="tab" aria-expanded="false"> Dịch vụ đi kèm
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#chi_phi" ng-click="form.active_tab = null"
                                       role="tab" aria-expanded="false"> Chi phí
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tong_hop_hang_hoa" ng-click="form.active_tab = null"
                                       role="tab" aria-expanded="false">
                                        Tổng hợp hàng hóa
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tong_hop" ng-click="form.active_tab = null"
                                       role="tab" aria-expanded="false">
                                        Tổng hợp
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link @if(!Auth::user()->can('Xem giá vốn dự án')) active @endif" data-toggle="tab" href="#hach_toan" ng-click="form.active_tab = null"
                                   role="tab" aria-expanded="false" ng-class="{'text-danger': tabHasError('hach_toan')}">
                                    <i class="fa fa-exclamation-circle" ng-if="tabHasError('hach_toan')"
                                       title="Vui lòng kiểm tra lại mục này"></i> Hạch toán
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content p-2 border">
                            @if (Auth::user()->can('Xem giá vốn dự án'))
                                <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab<% $index %>"
                                     ng-class="{'active': form.active_tab == $index}">
                                    <div class="table-responsive">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th rowspan="2" style="width: 60px">STT</th>
                                                <th rowspan="2" style="width: 350px">Tên hàng</th>
                                                <th rowspan="2">ĐVT</th>
                                                <th rowspan="2">Số lượng</th>
                                                <th colspan="4">Giá trị hợp đồng bán ra</th>
                                                <th colspan="4">Giá trị nhập hàng</th>
                                            </tr>
                                            <tr>
                                                <th>Đơn giá</th>
                                                <th>Chưa VAT</th>
                                                <th>VAT</th>
                                                <th>Tổng</th>
                                                <th>Đơn giá</th>
                                                <th class="cost-cell">Chưa VAT</th>
                                                <th class="cost-cell">VAT</th>
                                                <th>Tổng</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0}">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td style="width: 350px; max-width: 350px">
                                                    <% product.product_name %>
                                                    <div><b>Mã: </b><% product.code %></div>
                                                    <div><b>Model: </b><% product.model_name %></div>
                                                </td>
                                                <td><% product.unit_name %></td>
                                                <td class="text-center"><% product.qty %></td>
                                                <td class="text-right">
                                                    <% product.price_with_extra | number %>
                                                </td>
                                                <td class="text-right">
                                                    <% product.total_cost | number %>
                                                </td>
                                                <td class="text-right">
                                                    <% product.vat_cost | number %>
                                                </td>
                                                <td class="text-right">
                                                    <% product.cost_after_vat | number %>
                                                </td>
                                                <td class="text-right">
                                                    <% product.import_price %>
                                                    <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['tabs.' + $parent.$index + '.products.' + $index + '.import_price'][0] %></strong>
                                        </span>
                                                </td>
                                                <td class="text-right">
                                                    <% product.import_cost | number %>
                                                </td>
                                                <td class="text-right">
                                                    <% product.import_vat_cost | number %>
                                                </td>
                                                <td class="text-right">
                                                    <% product.import_cost_after_vat | number %>
                                                </td>
                                            </tr>
                                            <tr ng-if="tab.products.length">
                                                <td colspan="5" class="text-center"><b>Tổng cộng</b></td>
                                                <td class="text-right"><b><% tab.total_cost | number %></b></td>
                                                <td class="text-right"><b><% tab.vat_cost | number %></b></td>
                                                <td class="text-right"><b><% tab.cost_after_vat | number %></b></td>
                                                <td></td>
                                                <td class="text-right"><b><% tab.import_cost | number %></b></td>
                                                <td class="text-right"><b><% tab.import_vat_cost | number %></b></td>
                                                <td class="text-right"><b><% tab.import_cost_after_vat | number %></b></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered no-more-tables table-head-border">
                                                    <thead>
                                                    <tr>
                                                        <th rowspan="2">STT</th>
                                                        <th rowspan="2">Chi phí</th>
                                                        <th rowspan="2">Đơn giá</th>
                                                        <th rowspan="2">Doanh số vượt trội</th>
                                                        <th rowspan="2">TT sau điều chỉnh</th>
                                                        <th rowspan="2">Giảm giá</th>
                                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm)</th>
                                                        <th colspan="2">VAT</th>
                                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                                        <th rowspan="2">Ghi chú</th>
                                                    </tr>
                                                    <tr>
                                                        <th class="cost-cell">%</th>
                                                        <th class="cost-cell">Giá trị</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr ng-repeat="cost in form.revenue_costs">
                                                        <td class="text-center"><% $index + 1 %></td>
                                                        <td>
                                                            <% cost.name %>
                                                        </td>
                                                        <td>
                                                            <% cost.price | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_extra | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_after_extra | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_discount | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_before_vat | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.vat_percent | number:0 %>
                                                        </td>
                                                        <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                                        <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                                        <td>
                                                            <% cost.note %>
                                                        </td>
                                                    </tr>
                                                    <tr ng-if="!form.costs.length">
                                                        <td colspan="8">Không có chi phí</td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane p-0" id="chi_phi">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered no-more-tables table-head-border">
                                                    <thead>
                                                    <tr>
                                                        <th rowspan="2">STT</th>
                                                        <th rowspan="2">Chi phí</th>
                                                        <th rowspan="2">Đơn giá</th>
                                                        <th rowspan="2">Doanh số vượt trội</th>
                                                        <th rowspan="2">TT sau điều chỉnh</th>
                                                        <th rowspan="2">Giảm giá</th>
                                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm)</th>
                                                        <th colspan="2">VAT</th>
                                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                                        <th rowspan="2">Ghi chú</th>
                                                    </tr>
                                                    <tr>
                                                        <th class="cost-cell">%</th>
                                                        <th class="cost-cell">Giá trị</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr ng-repeat="cost in form.costs">
                                                        <td class="text-center"><% $index + 1 %></td>
                                                        <td>
                                                            <% cost.name %>
                                                        </td>
                                                        <td>
                                                            <% cost.price | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_extra | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_after_extra | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_discount | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.value_before_vat | number:0 %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% cost.vat_percent | number:0 %>
                                                        </td>
                                                        <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                                        <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                                        <td>
                                                            <% cost.note %>
                                                        </td>
                                                    </tr>
                                                    <tr ng-if="!form.costs.length">
                                                        <td colspan="8">Không có chi phí</td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane p-0" id="tong_hop_hang_hoa">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="table-responsive">
                                                <table class="table table-bordered no-more-tables table-head-border">
                                                    <thead>
                                                    <tr>
                                                        <th rowspan="2" style="width: 60px">STT</th>
                                                        <th rowspan="2" style="width: 350px">Nhóm</th>
                                                        <th colspan="3">Giá trị hợp đồng bán ra</th>
                                                        <th colspan="3">Giá trị nhập hàng</th>
                                                        <th rowspan="2">Khách thanh toán trước khi giao (%)</th>
                                                        <th rowspan="2">Đơn vị cung cấp hàng</th>
                                                    </tr>
                                                    <tr>
                                                        <th>Chưa VAT</th>
                                                        <th>VAT</th>
                                                        <th>Tổng</th>
                                                        <th class="cost-cell">Chưa VAT</th>
                                                        <th class="cost-cell">VAT</th>
                                                        <th>Tổng</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr ng-repeat="tab in form.tabs">
                                                        <td class="text-center"><% $index + 1 %></td>
                                                        <td style="width: 350px; max-width: 350px">
                                                            <% tab.name %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% tab.total_cost | number %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% tab.vat_cost | number %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% tab.cost_after_vat | number %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% tab.import_cost | number %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% tab.import_vat_cost | number %>
                                                        </td>
                                                        <td class="text-right">
                                                            <% tab.import_cost_after_vat | number %>
                                                        </td>
                                                        <td></td>
                                                        <td style="min-width: 150px">
                                                            <input class="form-control" type="text" ng-model="tab.supplier_name" disabled>
                                                            <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['supplier_name'][0] %></strong>
                                                </span>
                                                        </td>
                                                    </tr>
                                                    <tr ng-if="form.tabs.length">
                                                        <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                                                        <td class="text-right"><b><% form.total_cost | number %></b></td>
                                                        <td class="text-right"><b><% form.vat_cost | number %></b></td>
                                                        <td class="text-right"><b><% form.cost_after_vat | number %></b></td>
                                                        <td class="text-right"><b><% form.import_cost | number %></b></td>
                                                        <td class="text-right"><b><% form.import_vat_cost | number %></b></td>
                                                        <td class="text-right"><b><% form.import_cost_after_vat | number %></b></td>
                                                        <td class="cost-cell">
                                                            <input class="form-control" type="text" ng-model="form.pre_payment" disabled>
                                                        </td>
                                                        <td></td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane p-0" id="tong_hop">
                                    @include('sale.project_quotations.payment-info', ['object_name' => 'form.project_quotation'])
                                </div>
                            @endif
                            <div class="tab-pane p-0 @if(!Auth::user()->can('Xem giá vốn dự án')) active @endif" id="hach_toan">
                                <div class="row">
                                    @include('sale.project_analysis.accounting.index', ['object_name' => 'form.accounting', 'is_preview' => true])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Lịch sử duyệt</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>Tài khoản</th>
                                <th>Nội dung</th>
                                <th>Hành động</th>
                                <th>Thời gian</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="l in form.log_approves">
                                <td>
                                    <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                                </td>
                                <td>
                                    <% l.note %>
                                </td>
                                <td>
                                    <% l.type %>
                                </td>
                                <td>
                                    <% l.created_date %>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <br>
                </div>
            </div>
        </div>
        <hr>

        <div class="text-right">
            @if ($object->project_quotation->canApproveValid())
                <button type="button" class="btn btn-info btn-cons" ng-click="typeApprove = 'valid'; searchEmployee.open()" ng-readonly="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển Duyệt
                </button>
                <button type="button" class="btn btn-success btn-cons" ng-readonly="loading.submit" ng-click="approveValid()">
                    <i ng-if="!loading.submit" class="fa fa-check"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt hiệu lực
                </button>
                <button type="button" class="btn btn-danger btn-cons" data-toggle="modal" data-target="#rejectApproveModal" ng-readonly="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endif

            <a href="{{ route('ProjectQuotation.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>

        <div class="modal fade" id="rejectApproveModal" tabindex="-1" role="dialog" aria-labelledby="rejectApproveLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="rejectApproveLabel" class="semi-bold">Không duyệt báo giá</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Nhập lý do không duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <textarea class="form-control" rows="3" ng-model="comment"></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['comment'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-danger" ng-readonly="loading.submit" ng-click="reject()">
                            <i ng-if="!loading.submit" class="fa fa-send"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Không duyệt hiệu lực
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.ProjectAnalysis')
    <script>
        app.controller('Sale', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new ProjectAnalysis(@json($object));
            $scope.form.log_approves = @json($data['log_approves']);
            $scope.isPreview = $scope.form.status != 1;
            let data = @json($data);
            $scope.form.project_quotation = @json($project_quotation);
            $scope.form.accounting = @json($support_accounting);
            $scope.form.active_tab = 0;
            $scope.form.tabs = data.tabs;
            $scope.form.costs = data.costs;
            $scope.form.revenue_costs = data.revenue_costs;
            $scope.form.delivery_cost = data.delivery_cost;
            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;

            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }

            $scope.validApprover = null;
            $scope.addition_attachments = []
            $scope.selectValidApprover = function (employee) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển phân tích giá dự án này cho ${employee.name} duyệt? `,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    showLoaderOnConfirm: true,
                }, function(isConfirm) {
                    if (isConfirm === false) return false;
                    $scope.searchEmployee.close();
                    $scope.changeApprover(employee.id);
                })
            }

            $scope.changeApprover = function (approver) {
                $scope.loading = true;
                $scope.loading.submit = true;
                $scope.errors = {};
                let quotationSubmit = $scope.form.submit_data;
                quotationSubmit.approver_id = approver;
                var url = "{{ route('ProjectAnalysis.changeValidApprover', $object->id) }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: quotationSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('ProjectAnalysis.index') }}?type=waiting";
                            toastr.success(response.message);
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.comment = '';
            $scope.reject = function () {
                $scope.submitDataToServer(3)
            }

            $scope.approveValid = function () {
                $scope.submitDataToServer(2)
            }

            $scope.submitDataToServer = (status) => {
                $scope.loading.submit = true;
                let dataSubmit = $scope.form.submit_data;
                dataSubmit.status = status;
                dataSubmit.comment = $scope.comment;
                $scope.errors = {};
                $.ajax({
                    url: '{{ route('ProjectAnalysis.approve', $object->id) }}',
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: dataSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('ProjectAnalysis.index') }}?type=forApprover";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.str2Number = function (str) {
                return Number(str);
            }

            @include('partials.upload_files.formJs')
            @include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hiệu lực báo giá dự án', 'callback' => '$scope.selectValidApprover(obj)', 'title' => 'Người duyệt hiệu lực báo giá'])

        });
        $(document).on('click', '.nav-quotation-detail .nav-link', function () {
            let href = $(this).attr('href');
            if ($(`${href} .nav-item`).length) {
                $(`${href} .nav-link:first`).addClass('active')
                $(`${href} .tab-pane:first`).addClass('active')
            }
        })
    </script>
@endsection
