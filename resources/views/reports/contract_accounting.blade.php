@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<style>
	.category {
		padding: 2px;
		background: #eee;
		border-radius: .25rem;
		margin: 2px;
	}
	#product-list_filter {
		display: none;
	}
	.drag-handle {
		cursor: move;
	}
</style>
@endsection
@section('title')
    Hạch toán
@endsection


@section('content')
<div ng-controller="ContractAccounting">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="button-tool pb-2 d-flex">
						<div class="mr-auto"></div>
						<div>
							<a href="javascript:void(0)" class="btn btn-inverse" ng-click="columnSetting()"><i class="icon-settings"></i> Tùy chỉnh cột</a>
							<a href="javascript:void(0)" data-href="{{ route('report.contract_accounting.export') }}" class="btn btn-primary export-button"><i class="fa fa-file-excel-o"></i> Xuất Excel</a>
						</div>
					</div>
					<table id="table-list">
                    </table>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="columnSetting" tabindex="-1" role="dialog"
		aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="semi-bold">Điều chỉnh cột hiển thị</h4>
				</div>
				<div class="modal-body">
					<button class="btn btn-default btn-sm btn-small" ng-click="resetDefault()" style="margin-bottom: 10px"><i class="icon-reload"></i>   Phục hồi mặc định</button>
					<div ui-sortable="sortableOptions" ng-model="displayColumns">
						<div class="d-flex align-items-center order-col-row"
							ng-repeat="column in displayColumns track by $index">
							<div class="border-checkbox-section" style="flex-grow: 1">
								<div class="border-checkbox-group border-checkbox-group-primary">
									<input class="border-checkbox" type="checkbox" id="column-<% $index %>" ng-model="column.visible">
									<label class="border-checkbox-label ml-2 m-0" for="column-<% $index %>"><% column.title %></label>
								</div>
							</div>
                            <div class="box-icon drag-handle">
								<i class="fa fa-bars" aria-hidden="true"></i>
                            </div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-info" data-dismiss="modal" ng-click="applyColumnSetting()"><i class="fa fa-save"></i>   Áp dụng</button>
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Hủy</button>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>

</div>


{{-- @include('partials.modals.importExcel') --}}

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
<script>
    app.controller('ContractAccounting', function ($scope, $http) {
        let savedSetting = localStorage.getItem('contract-accounting-columns');
        let defaultColumns = [
                { data: 'contract_id', visible: true, orderable: false, title: "Hợp đồng" },
                { data: 'customer', visible: true, orderable: false, title: "Khách hàng(Mã - tên)" },
                { data: 'created_by_contract', visible: false, orderable: false, title: "Người lập" },
                { data: 'approver_valid', visible: false, orderable: false, title: "Người duyệt hiệu lực" },
                { data: 'created_at', visible: false, orderable: false, title: "Ngày duyệt hiệu lực" },
                { data: 'total_price', visible: false, title: "Giá công bố" },
                { data: 'cost_before_vat', visible: true, title: "Giá trị HĐ trước thuế" },
                { data: 'net_price', visible: true, title: "Giá net" },
                { data: 'customer_cost', visible: true, title: "Tổng KD phải trả KH"},
                { data: 'market_development_tax', visible: true, title: "Thưởng NVKD" },
                { data: 'gain_from_contract', visible: false, title: "Tổng HĐ thu về" },
                { data: 'sale_commission', visible: true, title: "Doanh số tính hoa hồng" },
                { data: 'employee_get', visible: false, title: "Chênh lệch" },
                { data: 'commission_get', visible: false, title: "Thưởng năng suất" },
                { data: 'risk_fund_amount', visible: true, title: "Quỹ thưởng cuối năm" },
            ];
        if (savedSetting) {
            $scope.displayColumns = JSON.parse(savedSetting);
        } else {
            $scope.displayColumns = [...defaultColumns];
        }
        $scope.search_columns = [
            {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
			{
				data: 'valid_approver_id', search_type: "select", placeholder: "Người duyệt hiệu lực",
				column_data: EMPLOYEES
			},
            {
				data: 'created_by', search_type: "select", placeholder: "Người lập",
				column_data: EMPLOYEES
			},
            {data: 'price_from', search_type: "currency", placeholder: "Từ giá"},
            {data: 'price_to', search_type: "currency", placeholder: "Đến giá"},
        ];

        $scope.sortableOptions = {
            handle: '> .drag-handle',
        };

        $scope.getColumns = () => {
            return $scope.displayColumns.map(val => {
                delete val.bVisible
                delete val.mData
                delete val.sTitle
                return val;
            });
        }

        let datatable = null;
        $scope.initTable = function () {
            if (datatable) datatable.clear().destroy();
            datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('report.contract_accounting.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: $scope.getColumns(),
                search_columns: $scope.search_columns,
                search_by_time: true,
                search_by_info: true
            }).datatable;
        };

        $scope.columnSetting = function () {
            $("#columnSetting").modal("show");
        };

        $scope.resetDefault = function() {
            $scope.displayColumns = [...defaultColumns];
        }

        $scope.applyColumnSetting = function () {
            $scope.initTable();
            localStorage.setItem('contract-accounting-columns', JSON.stringify($scope.displayColumns));
        }


        $scope.initTable();


        $(document).on('focusin', '.product-fancy', function() {
            $("a.fancybox", this).fancybox();
        })

        let popOverSettings = {
            placement: 'right',
            container: 'body',
            html: true,
            selector: '.product-name',
            trigger: 'hover',
            content: function () {
                return $(this).next('.product-attributes').html();
            }
        }

        $('body').popover(popOverSettings);
    })
</script>
<script>

	$(document).on('click', '.export-button', function(event) {
		event.preventDefault();
		let data = {};
		mergeSearchV2(data);
		window.location.href = $(this).data('href') + "?" + $.param(data);
	})

</script>
@include('partials.confirm')
@endsection
