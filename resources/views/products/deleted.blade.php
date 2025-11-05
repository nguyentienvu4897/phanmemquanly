@extends('layouts.app')

@section('css')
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
    Quản lý hàng hóa đã xóa
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('productDeleted') }}
@endsection

@section('content')
<div ng-controller="ProductList">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="button-tool pb-2 d-flex">
						<div class="ml-auto">
							<a href="javascript:void(0)" class="btn btn-inverse" ng-click="columnSetting()"><i class="icon-settings"></i> Tùy chỉnh cột</a>
						</div>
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
					<div ui-sortable="sortableOptions" ng-model="tempSetting">
						<div class="d-flex align-items-center order-col-row"
							ng-repeat="column in tempSetting track by $index">
							<div class="border-checkbox-section" style="flex-grow: 1">
								<div class="border-checkbox-group border-checkbox-group-primary">
									<input class="border-checkbox" type="checkbox" id="column-<% $index %>" ng-model="column.visible">
									<label class="border-checkbox-label ml-2 m-0" for="column-<% $index %>"><% column.header %></label>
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

	<div class="modal fade" id="show-comment" tabindex="-1" role="dialog" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="semi-bold">Ghi chú sản phẩm</h4>
				</div>
				<div class="modal-body">
					<% currentProduct.comment %>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" data-dismiss="modal"><i class="icon-close"></i>   Đóng</button>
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
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
<script>
    app.controller('ProductList', function ($scope, $http) {
        $scope.defaultColumns = [
            { data: 'avatar', visible: true, class: "", orderable: false, className: 'product-fancy', header: "Ảnh" },
            { data: 'name', visible: true, class: "text-search", header: "Tên hàng hóa" },
            { data: 'attributes', visible: true, class: "", orderable: false, header: "Thông số cơ bản" },
            { data: 'model_name', visible: true, class: "text-search", header: "Model" },
            // { data: 'product_attributes', visible: false, class: "text-search", header: "Đặc điểm" },
            { data: 'brand', visible: true, class: "select-search", orderable: false, header: "Thương hiệu" },
            { data: 'product_type', visible: false, class: "select-search", header: "Loại sản phẩm" },
            { data: 'group_id', visible: false, class: "select-search", orderable: false, header: "Nhóm" },
            { data: 'updated_by', visible: false, header: "Người sửa(gần nhất)", orderable: false },
            { data: 'origin_id', visible: false, class: "select-search", orderable: false, header: "Xuất xứ" },
            { data: 'manufacture_id', visible: false, class: "select-search", orderable: false, header: "Hãng sản xuất" },
            { data: 'code', visible: false, class: "text-search", header: "Mã hàng hóa", orderable: false },
            { data: 'order_code', visible: false, header: "Code đặt hàng" },
            { data: 'norm', visible: false, class: "", header: "Định mức công" },
            { data: 'english_name', visible: false, class: "text-search", header: "Tên tiếng Anh" },
            { data: 'created_by', visible: false, header: "Người tạo", orderable: false },
            { data: 'note', visible: false, header: "Ghi chú" },
            { data: 'product_recipe_products', orderable: false, visible: false, class: "text-search", header: "Công thức lắp ráp" },
            { data: 'product_accessories', orderable: false, visible: false, class: "text-search", header: "Phụ kiện mua thêm" },
        ];

        $scope.displayColumns = clone($scope.defaultColumns);

        let savedSetting = localStorage.getItem('product-columns-deleted');

        if (savedSetting) $scope.displayColumns = JSON.parse(savedSetting);

        $scope.sortableOptions = {
            handle: '> .drag-handle',
        };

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
            localStorage.setItem('product-columns-deleted', JSON.stringify($scope.displayColumns));
        }

        $('#product-list').on('click', '.show-comment', function () {
            $scope.currentProduct = datatable.row($(this).parents('tr')).data();
            $scope.$apply();
            $('#show-comment').modal('show');
        });

        initTable($scope.displayColumns)

        $(document).on('focusin', '.product-fancy', function() {
            $("a.fancybox", this).fancybox();
        })
    })
</script>

<script>
	column_data = {
		product_type: PRODUCT_TYPES,
		categories: @json( App\Model\Product\Category::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		group_id: @json( App\Model\Product\Group::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		brand: @json( App\Model\Product\Brand::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		origin_id: @json( App\Model\Product\Origin::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		manufacture_id: @json( App\Model\Product\Manufacture::select(['id', 'name'])->orderBy('name', 'asc')->get()),
		model: @json(App\Model\Product\ProductModel::select(['id', 'name'])->orderBy('name', 'asc')->get()),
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
		$("#search-header").append(`
			<th>
				<div style="width: 75px">
					<button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
					<button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
				</div>
			</th>
		`);
		var attributeColumn = columns.findIndex(function(column) {return column.data == 'product_attributes'});
		var config = {
			responsive: true,
			processing: true,
			serverSide: true,
			order: [],
			ajax: {
				url: "{!! route('products.searchData') !!}",
				data: function (d) {
					mergeSearch(d);
					d.type = 'deleted';
				}
			},
			language: i18nDataTable,
			columns: columns.concat({data: 'action', orderable: false}),
			initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#product-list .search-column th:eq(${this.index()}) select`);

					if (select.length && select.data('column')) {
						select.append('<option value="">Tất cả</option>');
						column_data[select.data('column')].forEach(function (el) {
							if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
							else select.append('<option value="' + el.id + '">' + el.name + '</option>');
						});
					}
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
				$(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
			else if ($(this).hasClass("select-search"))
				$(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
		});
		var tableElement = $('#product-list');
		datatable = tableElement.DataTable(config);
	}

	$(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) datatable.draw();
	})

	$(document).on('click', '#search-button', function() {
		datatable.draw();
	})

	$(document).on('click', '#refresh-button', function() {
		resetSearch();
		$('.select2-dynamic').trigger('change');
		datatable.draw();
	})
</script>
@include('partials.confirm')
@endsection
