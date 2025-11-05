@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
@if ($_GET['kind_of'] == 2)
Danh mục dịch vụ sửa chữa và chi phí khác
@endif
@if ($_GET['kind_of'] == 1)
Quản lý chi phí
@endif
@endsection
@section('content')
<div class="row" ng-controller="Accounting" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" class="btn btn-info" ng-click="onAdd()">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th ng-if="editing.kind_of == 1">Tên Tiếng Anh</th>
                            <th>Kiểu</th>
                            <th ng-if="editing.kind_of == 1">Loại chi phí</th>
                            <th>Trạng thái</th>
                            <th>ĐM giảm giá</th>
                            <th>% Tính giá vốn</th>
                            <th>Người sửa (gần nhất)</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
                            <th class="text-search" data-column="en_name" ng-if="editing.kind_of == 1"></th>
                            <th class="select-search" data-column="kind_of"></th>
                            <th class="select-search" data-column="type" ng-if="editing.kind_of == 1"></th>
                            <th class="select-search" data-column="status"></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th>
                                <div style="width: 75px">
                                    <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button>
                                    <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    <div class="modal fade" id="form-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="form">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            <% editing.id ? 'Chỉnh sửa' : 'Thêm mới' %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Kiểu</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="editing.kind_of" disabled>
                                <option value="">Chọn kiểu</option>
                                <option ng-repeat="t in kinds_of track by $index" ng-value="t.id" ng-selected="t.id == editing.kind_of">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.kind_of">
                                <strong>
                                    <% errors.kind_of[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Bảo hiểm"</span>
                            <input class="form-control" type="text" ng-model="editing.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>


                        <div class="form-group" ng-if="editing.kind_of == 1">
                            <label class="form-label">Tên Tiếng Anh</label>
                            <input class="form-control" type="text" ng-model="editing.en_name" ng-class="{'is-invalid': errors && errors.en_name}">
                        </div>

                        <div class="form-group" ng-if="editing.kind_of == 1">
                            <label class="form-label">Loại chi phí</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control" ng-model="editing.type">
                                <option value="">Chọn loại chi phí</option>
                                <option ng-repeat="t in types" ng-value="t.id" ng-selected="t.id === editing.type">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.type">
                                <strong>
                                    <% errors.type[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="editing.kind_of == 2">
                            <label class="form-label">% Định mức giảm</label>
                            <span class="help">VD: "10"</span>
                            <input class="form-control" type="number" step="0.1" ng-model="editing.discount" ng-class="{'is-invalid': errors && errors.discount}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.discount">
                                <strong>
                                    <% errors.discount[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group" ng-if="editing.kind_of == 2">
                            <label class="form-label">% Tính giá vốn</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "10"</span>
                            <input class="form-control" type="number" step="0.1" ng-model="editing.rate_value_capital" ng-class="{'is-invalid': errors && errors.rate_value_capital}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.rate_value_capital">
                                <strong>
                                    <% errors.rate_value_capital[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group d-flex align-items-center" ng-if="editing.kind_of == 2">
                            <input type="checkbox" id="revenue_calculation" ng-model="editing.revenue_calculation" ng-checked="editing.revenue_calculation == 1">
                            <label class="form-check-label" for="revenue_calculation">
                                Tính doanh thu
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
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
    column_data = {
		status: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}],
        type: COST_TYPES,
        kind_of: KINDS_OF,
    };
    $('#table_list .search-column th').each(function () {
		if ($(this).hasClass("text-search"))
            $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
        else if ($(this).hasClass("select-search"))
            $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
    });

    const urlParams = new URLSearchParams(window.location.search);
    const paramUrl = urlParams.get('kind_of');

    let tableElement = $('#table_list');
    let table = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '{!! route('cost.searchData') !!}',
            data: function (d) {
                mergeSearch(d);
                d.kind_of = paramUrl;
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false},
            {data: 'name'},
            {
                data: 'en_name',
                visible: (paramUrl == 1),
            },
            {
                data: 'kind_of',
                render: function (data) {
                    if (data) return findType(KINDS_OF, data).name;
                    return null;
                }
            },
            {
                data: 'type',
                render: function (data) {
                    if (data) return findType(COST_TYPES, data).name;
                    return null;
                },
                visible: (paramUrl == 1),
            },
            {
                data: 'status',
                render: function (data) {
                    if (!data) {
                        return `<span class="bg-danger status-span">Khóa</span>`;
                    } else {
                        return `<span class="bg-success status-span">Hoạt động</span>`;
                    }
                }
            },
            {data: 'discount'},
            {data: 'rate_value_capital'},
            {data: 'created_by'},
            {data: 'action', orderable: false}
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: function () {
            this.api().columns().every(function () {
                let column = this;
                let select = $(`#table_list .search-column th:eq(${this.index()}) select`);
                if (select.length && select.data('column')) {
                    select.append('<option value="">Tất cả</option>');
                    column_data[select.data('column')].forEach(function (el) {
                        select.append('<option value="' + el.id + '">' + el.name + '</option>');
                    });
                }
            });
        }
    });

    $(document).on('keyup', '.input-text-search', function(event) {
		if (event.keyCode == 13) table.draw();
	})

    $(document).on('click', '#search-button', function() {
        table.draw();
    })

    $(document).on('click', '#refresh-button', function() {
        resetSearch();
        table.draw();
    })

    app.controller('Accounting', function ($scope, $http) {
        $scope.types = COST_TYPES;
        $scope.kinds_of = KINDS_OF;
        $scope.editing = {
            name: '',
            en_name: '',
            type: '',
            discount: '',
            kind_of: '',
            rate_value_capital: '',
            revenue_calculation: false
        };

        $scope.urlParams = new URLSearchParams(window.location.search);
        $scope.editing.kind_of = $scope.urlParams.get('kind_of');

        $scope.clearData = () => {
            for(const item in $scope.editing) {
                $scope.editing[item] = '';
                $scope.editing['kind_of'] = $scope.urlParams.get('kind_of');
            }
            $scope.errors = null;
        }

        $scope.onAdd = () => {
            $scope.clearData();
            $('#form-modal').modal('show');
        }

        $('#table_list').on( 'click', '.edit', function () {
            $scope.clearData();
            let dataEdit = table.row( $(this).parents('tr') ).data();
            $scope.editing = {
                ...$scope.editing,
                id: dataEdit.id,
                name: dataEdit.name,
                en_name: dataEdit.en_name,
                type: dataEdit.type,
                kind_of: $scope.urlParams.get('kind_of'),
                discount: dataEdit.discount,
                rate_value_capital: dataEdit.rate_value_capital,
                revenue_calculation: dataEdit.revenue_calculation ? true : false,
                status: dataEdit.status
            };
            $scope.$apply();
            $('#form-modal').modal('show');
        });

        $('#form').submit(function(e) {
            e.preventDefault();

            let url = $scope.editing.id ? "/admin/accounting/costs/" + $scope.editing.id : "{!! route('cost.store') !!}";
            let method = $scope.editing.id ? 'put' : 'post';

            $scope.loading = true;
            $scope.$apply();
            console.log($scope.editing);
            $.ajax({
                url: url,
                type: method,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.editing,
                success: function(response) {
                    if (response.success) {
                        $('#form-modal').modal('hide');
                        $scope.editing.id ? table.draw(false) : table.draw();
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
                    $scope.loading = false;
                    $scope.$applyAsync();
                }
            });
        })
    })
</script>
@include('partials.confirm')
@endsection
