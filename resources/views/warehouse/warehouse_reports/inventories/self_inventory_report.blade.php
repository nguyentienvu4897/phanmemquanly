@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<style>
    .table-responsive {
        max-height: 700px;
    }
    .table-responsive th {
        position: sticky;
        position: -webkit-sticky;
        top: 0;
    }
</style>
@endsection

@section('title')
    BÁO CÁO HÀNG THỪA THIẾU SAU TỔNG KIỂM KÊ HÀNG HÓA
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
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Từ ngày</label>
                                <input class="form-control date" ng-model="form.date_from" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['date_from'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="required-label">Đến ngày</label>
                                <input class="form-control date" ng-model="form.date_to" />
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['date_to'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Kế hoạch tổng kiểm kê</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Kế hoạch tổng kiểm kê..."
                                        value="<% form.self_inventory_request_all_code %>" disabled>

                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="clearInventoryRequestAll()">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="searchInventoryRequestAll.open()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['self_inventory_request_all_id'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Hàng hóa</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Hàng hóa..."
                                        value="<% form.product_name %>" disabled>

                                    <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="clearProduct()">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </span>
                                    <span class="input-group-btn">
                                        <button class="btn btn-info" type="button" ng-click="searchProduct()">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['product_id'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Kho vật lý</label>
                                <select class="form-control select2" multiple id="select-warehouse" ng-model="form.warehouse_ids" ng-change="changeWarehouse()">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in warehouses" ng-value="w.id"><% w.full_name %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['warehouse_ids'][0] %></strong>
                                </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Công ty thuê kho</label>
                                <select class="form-control select2" multiple id="select-company-rental" ng-model="form.company_rental_ids">
                                    <option value="">Chọn kho</option>
                                    <option ng-repeat="w in company_rentals" ng-value="w.id"><% w.code %></option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['company_rental_ids'][0] %></strong>
                                </span>
                            </div>
                        </div>

                    </div>
                    <hr>
                    <div class="text-right">
                        <a href="<% exportExcelURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-file-excel-o"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Xuất excel
                        </a>
                        <a href="<% printURL() %>" target="_blank" class="btn btn-primary text-light" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-print"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            In
                        </a>
                        <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search">
                            <i ng-if="!loading.search" class="fa fa-filter"></i>
                            <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                            Lọc
                        </button>
                        <button class="btn btn-success refresh-button mr-1" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block collapse show" id="filter">
                    <div class="table-responsive">
                        <table class="table table-condensed table-bordered table-head-border table-hover">
                            <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th>Tên hàng hóa</th>
                                    <th>Model</th>
                                    <th>Mã hàng</th>
                                    <th>SL thừa</th>
                                    <th>SL thiếu</th>
                                    <th>Tình trạng</th>
                                    <th>Phiếu kiểm kê</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-if="!loading.search && (!products || !products.length)">
                                    <td colspan="7">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="7"><i class="fa fa-spin fa-spinner"></i>Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-repeat="(indexP, product) in products">
                                    <td class="v-align-middle text-center"><% (current.page - 1) * per_page + (indexP + 1) %></td>
                                    <td class="v-align-middle"><% product.product_name %></td>
                                    <td class="v-align-middle"><% product.model_name %></td>
                                    <td class="v-align-middle"><% product.product_code %></td>
                                    <td class="v-align-middle"><% product.raw_qty > 0 ? product.qty : '-' %></td>
                                    <td class="v-align-middle"><% product.raw_qty < 0 ? product.qty : '-' %></td>
                                    <td class="v-align-middle td-width-300"><% getNote(product.note) %></td>
                                    <td class="v-align-middle">
                                        <a href="/admin/warehouse/self_inventories/<% product.self_inventory_id %>/show">
                                            <% product.self_inventory_code %>
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
					<div class="text-right">
						<ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
							class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
						</ul>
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
<script>
    angular.module("App").requires.push('ui.bootstrap');
    app.controller('Warehouse', function ($scope) {
        $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
        $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany());

        $scope.changeWarehouse = () => {
            $scope.company_rentals = @json(\App\Model\Warehouse\AccountingWarehouse::getByWarehouseCompany()).filter(val => arrayInclude($scope.form.warehouse_ids, val.warehouse_id));
            $scope.company_rental_ids = [];
            setTimeout(function() {
                $('#select-company-rental').val([]).trigger('change');
            }, 0);
        }

        $scope.current = {page: 1};
        $scope.total_items = 0;
        $scope.per_page = 10;
        $scope.loading = {};
        $scope.form = {
            date_from: '',
            date_to: '',
            self_inventory_request_all_id: '',
            product_id: '',
            product_name: '',
            warehouse_ids: [],
            company_rental_ids: []
        }


		$scope.filter = function(page = 1) {
			$scope.current.page = page;
			$scope.loading.search = true;
			$.ajax({
                type: 'GET',
                url: "{{ route('warehouseReport.selfInventoryReportSearchData') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {
                    ...$scope.form,
                    date_from: $scope.form.date_from ? moment($scope.form.date_from, "DD/MM/YYYY").format("YYYY-MM-DD") : '',
                    date_to: $scope.form.date_to ? moment($scope.form.date_to, "DD/MM/YYYY").format("YYYY-MM-DD") : '',
					per_page: $scope.per_page,
					current_page: $scope.current.page,
				},
                success: function(response) {
                    if (response.success) {
                        $scope.products = response.data.data;
                        $scope.total_items = response.data.total;
                        $scope.current.page = response.data.current_page;
					} else {
                        $scope.errors = response.errors;
                        $scope.products = null;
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

        $scope.clear = function () {
            $scope.form.date_from = '',
            $scope.form.date_to = '',
            $scope.form.self_inventory_request_all_id = '';
            $scope.form.self_inventory_request_all_code = '';
            $scope.form.product_id = '';
            $scope.form.product_name = '';
            $scope.form.warehouse_ids = [];
            $scope.form.company_rental_ids = [];
            setTimeout(function() {
                $('#select-warehouse').val([]).trigger('change');
                $('#select-company-rental').val([]).trigger('change');
            }, 0);
            $scope.$applyAsync();
        }

        $scope.clearInventoryRequestAll = function () {
            $scope.form.self_inventory_request_all_id = '';
            $scope.form.self_inventory_request_all_code = '';
        }

        $scope.clearProduct = function () {
            $scope.form.product_id = '';
            $scope.form.product_name = '';
        }

		$scope.pageChanged = function() {
			$scope.filter($scope.current.page);
        }

        $scope.searchInventoryRequestAll = new BaseSearchModal({
            title: "Kế hoạch tổng kiểm kê hàng hóa",
            ajax: {
                url: "{!! route('selfInventoryRequestAll.searchData') !!}",
                data: function (d, context) {
                    DatatableSearchModal.mergeSearch(d, context);
                    d.type = 1;
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã phiếu"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'created_at', title: "Ngày tạo"},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
            ]
        }, function(obj) {
            $scope.form.self_inventory_request_all_id = obj.id;
            $scope.form.self_inventory_request_all_code = obj.code_raw;
            $scope.searchInventoryRequestAll.close();
            $scope.$applyAsync();
        });


        $scope.addProduct = function(product) {
            $scope.form.product_id = product.id;
            $scope.form.product_name = product.name;
            $('#searchProduct').modal('hide');
        }

        $scope.getColumnName = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).name;
        }

        $scope.getColumnCode = function(warehouse_column) {
            let id = warehouse_column.replace(/warehouse_/, '');
            return $scope.warehouses.find(val => val.id == id).code;
        }

        $scope.exportExcelURL = function() {
            let params = $scope.form;
            params.per_page = 99999999999999999;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/selfInventoryReportExport?${$.param(params)}`;
        }

        $scope.printURL = function() {
            let params = $scope.form;
            params.per_page = 99999999999999999;
            Object.keys(params).forEach(function (index) {
                if (params[index] === '' || params[index] === null || params[index] === undefined) delete params[index];
            })
            return `/admin/warehouse/warehouse_reports/selfInventoryReportPrint?${$.param(params)}`;
        }

        $scope.getLinkRequest = function (detail) {
            let link = '';
            if (detail.objectable_type == "App\\Model\\Warehouse\\ProductImportDetail") {
                link = '/admin/warehouse/product_import_requests/'+ detail.request_id + '/show';
            } else if (detail.objectable_type == "App\\Model\\Warehouse\\ProductExportDetailAccounting") {
                link = '/admin/warehouse/product_export_requests/'+ detail.request_id + '/show';
            }
            return '<a target="_blank" href="'+link+'">'+detail.request_code+'</a>';
        }

        $scope.getLinkBill = function (detail) {
            let link = '';
            if (detail.objectable_type == "App\\Model\\Warehouse\\ProductImportDetail") {
                link = '/admin/warehouse/product_imports/'+ detail.bill_id + '/show';
            } else if (detail.objectable_type == "App\\Model\\Warehouse\\ProductExportDetailAccounting") {
                link = '/admin/warehouse/product_exports/'+ detail.bill_id + '/show';
            }
            return '<a target="_blank" href="'+link+'">'+detail.bill_code+'</a>';
        }

        $scope.getNote = function (note) {
            if (!note) return 'Tốt';
            return note;
        }

        @include('partials.modals.js.searchProductJs')
    })
</script>
@endsection
