@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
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
</style>
@endsection
@section('title')
    Hàng tạm của tôi
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('my_tmp_products') }}
@endsection
@section('content')
<div ng-controller="ProductList">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="button-tool pb-2 text-right">
                        <a href="javascript:void(0)" class="btn btn-inverse" ng-click="columnSetting()"><i class="icon-settings"></i> Tùy chỉnh cột</a>
					</div>
					<table class="table table-hover table-condensed table-bordered table-head-border" id="product-list">
						<thead>
							<tr id="header">
							</tr>
						</thead>
						<thead class="search-column">
							<tr id="search-header">
							</tr>
						</thead>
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
					<div ui-sortable ng-model="tempSetting">
						<div class="d-flex align-items-center order-col-row"
							ng-repeat="column in tempSetting track by $index" style="cursor: move">
							<div class="border-checkbox-section">
								<div class="border-checkbox-group border-checkbox-group-primary">
									<input class="border-checkbox" type="checkbox" id="column-<% $index %>" ng-model="column.visible">
									<label class="border-checkbox-label ml-2 m-0" for="column-<% $index %>"><% column.header %></label>
								</div>
							</div>
                            <div class="box-icon pull-right">
                                <i class="icon-menu"></i>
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

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    app.controller('ProductList', function ($scope, $http) {
        $scope.defaultColumns = [
            { data: 'name', visible: true, class: "text-search", header: "Tên hàng hóa" },
            { data: 'model_id', visible: true, class: "select-search", header: "Model" },
            { data: 'attributes', visible: true, class: "", orderable: false, header: "Thông số cơ bản" },
            // { data: 'product_attributes', visible: false, class: "text-search", header: "Đặc điểm" },
            { data: 'group_id', visible: true, class: "select-search", orderable: false, header: "Nhóm" },
            { data: 'brand_id', visible: true, class: "select-search", orderable: false, header: "Thương hiệu" },
            { data: 'status', visible: true, class: "select-search", header: "Trạng thái"},
            { data: 'origin_id', visible: false, class: "select-search", orderable: false, header: "Xuất xứ" },
            { data: 'manufacture_id', visible: false, class: "select-search", orderable: false, header: "Hãng sản xuất" },
            // { data: 'barcode', visible: false, class: "", header: "Code đặt hàng" },
            { data: 'norm', visible: false, class: "text-search", header: "Định mức công" },
            { data: 'product_type', visible: false, class: "select-search", header: "Loại sản phẩm" },
			{ data: 'avatar', visible: false, class: "", orderable: false, header: "Ảnh" },
			{ data: 'approver', visible: true, header: "Người duyệt"},
			{ data: 'comment', visible: true, header: "Ghi chú duyệt"},
        ];

        $scope.displayColumns = clone($scope.defaultColumns);

        $scope.columnSetting = function () {
            $scope.tempSetting = clone($scope.displayColumns);
            $("#columnSetting").modal("show");
        };

        $scope.resetDefault = function() {
            $scope.tempSetting = clone($scope.defaultColumns);
        }

        $scope.applyColumnSetting = function () {
            $scope.displayColumns = clone($scope.tempSetting);
            initTable($scope.displayColumns)
        }

        initTable($scope.displayColumns)
    })
</script>
<script>
	column_data = {
		product_type: PRODUCT_TYPES,
		categories: @json( App\Model\Product\Category::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		group_id: @json( App\Model\Product\Group::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		brand_id: @json( App\Model\Product\Brand::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		origin_id: @json( App\Model\Product\Origin::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		manufacture_id: @json( App\Model\Product\Manufacture::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		status: [{id: 1, name: "Đã duyệt"}, {id: 0, name: "Đã từ chối"}, {id: 2, name: "Đang chờ duyệt"}],
		model_id: @json(App\Model\Product\ProductModel::select(['id', 'name'])->orderBy('name', 'asc')->get()),
	}
	var datatable;
	var initTable = function (columns = []) {
		if (datatable) datatable.clear().destroy();
		columns = columns.filter(function(column) {return column.visible});
		$("#header").empty();
		$("#search-header").empty();
		columns.forEach(function(column) {
			$("#header").append("<th>" + column.header + "</th>");
			$("#search-header").append("<th class='" + column.class + "' data-column='" + column.data + "'></th>")
		})
		$("#header").append("<th>Hành động</th>");
		$("#search-header").append("<th></th>");
		var attributeColumn = columns.findIndex(function(column) {return column.data == 'product_attributes'});
		var config = {
			responsive: true,
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: "{!! route('myTmpProduct.searchData') !!}",
				data: function (d) {
					d.categories = $('#categories').val()
				}
			},
			language: i18nDataTable,
			columns: columns.concat({data: 'action', orderable: false}),
			initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#product-list .search-column th:eq(${this.index()}) select`);
					select.on('change', function () {
						var val = $.fn.dataTable.util.escapeRegex(
							$(this).val()
						);

						if (!['categories', 'updated_by'].includes(select.attr('id'))) {
							column
								.search(val ? '^' + val + '$' : '', true, false)
								.draw();
						} else datatable.draw();
					});
					if (select.length && select.data('column')) {
						select.append('<option value="">Tất cả</option>');
						column_data[select.data('column')].forEach(function (el) {
							if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
							else select.append('<option value="' + el.id + '">' + el.name + '</option>');
						});
					}
					$(`#product-list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
						if (column.search() !== this.value) {
							column
								.search(this.value)
								.draw();
						}
					});
				});
			}
		}
		if (attributeColumn > -1) {
			config.columnDefs = [{
				targets: [attributeColumn],
				createdCell: function (cell) {
					var $cell = $(cell);
					if ($(cell).contents().length) {
						$(cell).contents().wrapAll("<div class='short-content'></div>");
						var $content = $cell.find(".short-content");

						$(cell).append($(`<button class='btn btn-link btn-mini'>Read more <i class="fa fa-caret-down"></i></button>`));
						$btn = $(cell).find("button");

						$cell.data("isLess", true);

						$btn.click(function () {
							var isLess = $cell.data("isLess");
							$content.toggleClass("short-content");
							$(this).html(isLess ? `Read less <i class="fa fa-caret-up"></i>` : `Read more <i class="fa fa-caret-down"></i>`)
							$cell.data("isLess", !isLess)
						})
					}
				}
			}];
		}
		$('#product-list .search-column th').each(function () {
			if ($(this).hasClass("text-search"))
				$(this).html('<input class="form-control" type="text" />');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
			else $(this).html('');
		});
		var tableElement = $('#product-list');
		datatable = tableElement.DataTable(config);
	}
</script>
@include('partials.confirm')
@endsection
