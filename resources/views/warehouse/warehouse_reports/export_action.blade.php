@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Báo cáo hoạt động xuất kho
@endsection

@section('content')
<div ng-controller="Warehouse">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Bộ lọc</h4>
                    <div class="card-header-right">
                        <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                    </div>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Từ ngày:</label>
                                <input class="form-control date" ng-model="form.from_date">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Đến ngày:</label>
                                <input class="form-control date" ng-model="form.to_date">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kho</label>
                                <select class="select2 form-control" ng-model="form.warehouse_id">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in warehouses" value="<% w.id %>"><% w.name %></option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-right">
                        <button class="btn btn-primary" ng-click="search()" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Thống kê</h4>
                </div>
                <div class="card-block">
                    <div ng-if="loading.search">
                        <i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
                    </div>
                    <div ng-if="!loading.search && data">
                        <div class="row">
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.total_product_export_request %></div>
                                <div>Số phiếu yêu cầu</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.approved_product_export_request %></div>
                                <div>Số phiếu yêu cầu được xử lý</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.product_export_request_rate | my_number %>%</div>
                                <div>Tỉ lệ hoàn thành</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.total_warehouse_export_request %></div>
                                <div>Số phiếu đề nghị</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.approved_warehouse_export_request %></div>
                                <div>Số phiếu đề nghị được xử lý</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.warehouse_export_request_rate | my_number %>%</div>
                                <div>Tỉ lệ hoàn thành</div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.total_warehouse_export %></div>
                                <div>Tổng số phiếu xuất kho</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.picking_warehouse_export %></div>
                                <div>Số phiếu đang lấy hàng</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.exporting_warehouse_export %></div>
                                <div>Số phiếu đang xuất kho</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.completed_warehouse_export %></div>
                                <div>Số phiếu xuất kho xong</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.approved_warehouse_export %></div>
                                <div>Số phiếu được hạch toán</div>
                            </div>
                            <div class="col-md-4 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center">
                                <div class="analytic-item-count"><% data.warehouse_export_rate | my_number %>%</div>
                                <div>Tỉ lệ hoàn thành</div>
                            </div>
                        </div>
                    </div>
                    <div ng-if="!loading.search && !data">
                        Chưa có dữ liệu
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.modals.searchProduct')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.warehouse.WarehouseReport')
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.form = new WarehouseReport({});
        $scope.loading = {};
        let draw = 0;

        $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());

		$scope.search = function() {
			draw++;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.exportActionSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
					...$scope.form.submit_data,
					draw: draw
				},
                success: function(response) {
                    if (response.success) {
                        if (response.draw == draw && response.data) {
                            $scope.data = response.data;
                        }
					} else {
                        toastr.warning(response.message);
                    }
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.loading.search = false;
					$scope.$applyAsync();
				}
            });
        }

        $scope.search();
    })
</script>
@endsection
