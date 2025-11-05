@extends('layouts.app')
@section('title')
    Quản lý danh mục hàng hóa
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('categories') }}
@endsection
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .category-name-row:hover {
        background-color: #eee;
    }
    .category-item[data-level="1"] > .category-name-row > .category-name {
        text-transform: uppercase;
        font-weight: bold;
    }
    .category-item[data-level="2"] > .category-name-row > .category-name {
        font-weight: bold;
    }
    #category-showing-name {
        font-weight: bold;
    }
</style>
@endsection

@section('content')
<div class="row">
	<div class="col-lg-12">
		<div class="card">
			<div class="card-block">
				<div class="button-tool pb-2 text-right">
					<a href="{{ route('categoryCreate') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                    <a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import Excel</a>
                    <a href="{{ route('categories.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('categories.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i></i> Xuất Excel</a>
                    <a href="{{ route('categories.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
				</div>
				<!-- <table class="table table-hover table-condensed table-bordered table-head-border" id="category-list">
					<thead>
						<tr>
							<th>STT</th>
							<th>Tên danh mục</th>
                            <th>Danh mục cấp 1</th>
                            <th>Danh mục cấp 2</th>
							<th>Trạng thái</th>
							<th>Ngày cập nhật</th>
							<th>Người cập nhật</th>
							<th>Hành động</th>
						</tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="status"></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
				</table> -->
                <div class="row">
                    <div class="col-lg-6 border-right">
                        <div class="category-item" id="category-0" data-id="0" data-level="0">
                            <div id="category-0-collapse">
                                <div class="children" id="category-0-children"></div>
                            </div>
                            <div class="loading ml-5" style="display: none">
                                <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div id="category-showing" style="display: none">
                            <div id="category-showing-name"></div>
                            <div>Trạng thái: <span id="category-showing-status"></span></div>
                            <div>Số danh mục con: <span id="category-child-length"></span></div>
                        </div>
                        <div id="category-loading" style="display: none">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <hr>
                        <div ng-controller="Categories">
                            <div class="row mb-2">
                                <div class="col-md-3">
                                    <input class="form-control" placeholder="Tên danh mục" type="text"
                                        ng-model="search.name" ng-keyup="$event.keyCode === 13 && submitSearch()">
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-primary h-100" ng-click="submitSearch()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            <table class="table table-hover table-condensed table-bordered table-head-border" ng-if="!loading && categories && categories.length">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên danh mục</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="category in categories track by $index">
                                        <td><% $index + 1 %></td>
                                        <td><% category.name %></td>
                                        <td>
                                            <a href="/admin/categories/<% category.id %>/edit" title="Sửa danh mục" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a>
                                            <a href="/admin/categories/<% category.id %>/delete" title="Xóa danh mục" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div ng-if="loading">
                                <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>

@include('partials.modals.importExcel')

@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    // column_data = {
    //     status: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}],
    // }
    // $('#category-list .search-column th').each(function () {
    //     if ($(this).hasClass("text-search"))
    //         $(this).html('<input class="form-control" type="text" />');
    //     else if ($(this).hasClass("select-search"))
    //         $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '"></select>');
    //     else $(this).html('');
    // });
    // var tableElement = $('#category-list');
    // var datatable = tableElement.DataTable({
    //     responsive: true,
    //     processing: true,
    //     serverSide: true,
    //     order: [],
    //     ajax: '{!! route('categories.searchData') !!}',
    //     language: i18nDataTable,
    //     columns: [
    //         {data: 'DT_RowIndex', orderable: false},
    //         {data: 'name'},
    //         {data: 'lv_1', orderable: false},
    //         {data: 'lv_2', orderable: false},
    //         {
    //             data: 'status',
    //             render: function (data) {
    //                 if(data == 0) {
    //                     return `<span class="bg-danger status-span">Khóa</span>`;
    //                 } else {
    //                     return `<span class="bg-success status-span">Hoạt động</span>`;
    //                 }
    //             }
    //         },
    //         {data: 'updated_at'},
    //         {data: 'created_by', orderable: false},
    //         {data: 'action', orderable: false}
    //     ],
    //     columnDefs: [{
    //         targets: [0],
    //         sortable: false,
    //         searchable: false
    //     }],
    //     initComplete: function () {
    //         this.api().columns().every(function () {
    //             var column = this;
    //             var select = $(`#category-list .search-column th:eq(${this.index()}) select`);
    //             select.on('change', function () {
    //                 var val = $.fn.dataTable.util.escapeRegex(
    //                     $(this).val()
    //                 );

    //                 column
    //                     .search(val ? '^' + val + '$' : '', true, false)
    //                     .draw();
    //             });
    //             if (select.length && select.data('column')) {
    //                 select.append('<option value="">Tất cả</option>');
    //                 column_data[select.data('column')].forEach(function (el) {
    //                     select.append('<option value="' + el.id + '">' + el.name + '</option>');
    //                 });
    //             }
    //             $(`#category-list .search-column th:eq(${this.index()}) input`).on('keyup change clear', function () {
    //                 if (column.search() !== this.value) {
    //                     column
    //                         .search(this.value)
    //                         .draw();
    //                 }
    //             });
    //         });
    //     }
    // });

    let data = {};

    $(document).on('click' , '.category-item.has-child', function(event) {
        event.stopPropagation();
        getCategory(this);
    })

    function getCategory(element) {
        let parent_id = $(element).data('id');
        if (data[parent_id]) {
            generateChildrenHtml(element);
            generateCategoryInfo(element);
            return;
        }
        var url = "{!! route('categories.getChildren') !!}";
        $(element).find(`> .loading`).show();
        $("#category-loading").show();
        $("#category-showing").hide();
        $(element).find(`#category-${parent_id}-collapse > .children`).html('');
        $.ajax({
            type: 'GET',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                parent_id: parent_id
            },
            success: function(response) {
                if (response.success) {
                    data[parent_id] = response.data;
                    generateChildrenHtml(element);
                    generateCategoryInfo(element);
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function(error) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $(element).find(`> .loading`).hide();
                $("#category-loading").hide();
                if (parent_id != 0) $("#category-showing").show();
            }
        });
    }

    function generateCategoryInfo(element) {
        $("#category-showing-name").text($(element).data('name'));
        $("#category-showing-status").text($(element).data('status') == 1 ? 'Hoạt động' : 'Khóa');
        $("#category-showing-status").attr("class", $(element).data('status') == 1 ? 'text-success' : 'text-danger');
        $("#category-child-length").text($(element).data('children'));
    }

    function generateChildrenHtml(element) {
        let parent_id = $(element).data('id');
        let level = $(element).data('level');
        let children = $(element).find(`#category-${parent_id}-collapse > .children`);
        let html = data[parent_id].map((child) => {
            let arrow = child.children.length ? '<i class="fa" aria-hidden="true"></i> ' : '';
            let item_class = child.children.length ? 'has-child' : '';
            let cursor = child.children.length ? 'cursor-pointer' : '';
            let status = child.status == 1 ? 'text-dark' : 'text-danger';
            return `
            <div class="category-item ${item_class}" id="category-${child.id}" data-id="${child.id}" data-level="${level + 1}" data-children="${child.children.length}" data-name="${child.name}" data-status="${child.status}">
                <div class="d-flex border category-name-row p-2 m-1">
                    <div class="category-name collapsed ${status} ${cursor} mr-auto" data-toggle="collapse" data-target="#category-${child.id}-collapse">
                        ${arrow}
                        <span id="category-name-${child.id}">${child.name}</span>
                    </div>
                    <a href="/admin/categories/${child.id}/edit" title="Sửa danh mục" class="mx-1 text-info"><i class="fa fa-pencil"></i></a>
					<a href="/admin/categories/${child.id}/delete" title="Xóa danh mục" class="mx-1 text-danger delete"><i class="fa fa-remove"></i></a>
                </div>
                <div class="loading ml-5 my-2" style="display: none">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <div id="category-${child.id}-collapse" class="collapse">
                    <div class="children ml-5">
                    </div>
                </div>
            </div>
            `;
        }).join("");
        $(children).html(html);
    }

    getCategory(document.getElementById('category-0'));

    app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/ImportExcel_DanhMuc.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('categories.importExcel') !!}";
            var data = new FormData(document.getElementById('import-excel-form'));
            $scope.loading = true;
            $scope.errors = null;
			$scope.import_details = null;
            $.ajax({
                type: 'POST',
                url: url,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $scope.import_details = response.details;
                        location.reload();
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }

        $('#import-excel').on('hidden.bs.modal', function (e) {
			document.getElementById('import-excel-form').reset();
            $scope.errors = null;
			$scope.import_details = null;
            $scope.$applyAsync();
		})
    });

    app.controller('Categories', function ($scope) {
        $scope.search = {
            name: ''
        }

        $scope.submitSearch = function() {
            $scope.loading = true;
            $.ajax({
                type: 'GET',
                url: "{{ route('categories.search') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.search,
                success: function(response) {
                    if (response.success) {
                        $scope.categories = response.data;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        }
    });
</script>
@include('partials.confirm')
@endsection
