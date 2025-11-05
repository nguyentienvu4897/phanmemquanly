@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #department_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý lĩnh vực
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('scopes') }}
@endsection
@section('content')
<div class="row" ng-controller="Scopes" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createScope" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="scope_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Lĩnh vực</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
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

    <div class="modal fade" id="editScope" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editScopeForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa lĩnh vực</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Tên lĩnh vực</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" type="text" name="name" ng-model="editingScope.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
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
    </div>
</div>
@include('partials.sale.scopes.createScope')
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    $('#scope_list .search-column th').each(function () {
		if ($(this).hasClass("text-search"))
            $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
        else if ($(this).hasClass("select-search"))
            $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
    });

    var tableElement = $('#scope_list');
    var table = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '{!! route('scope.searchData') !!}',
            data: function (d) {
                d.name = $('#name').val();
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false},
            {
                data: 'name',
            },
            {
                data: 'updated_by'
            },
            {
                data: 'updated_at'
            },
            {data: 'action', orderable: false}
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: function () {
            this.api().columns().every(function () {
                var column = this;
                var select = $(`#scope_list .search-column th:eq(${this.index()}) select`);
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
        $('#name').val('');
        $('.select2-dynamic').trigger('change');
        table.draw();
    })

    app.controller('Scopes', function ($scope, $http) {
        $scope.editingScope = {};
        $('#scope_list').on( 'click', '.edit', function () {
            $scope.editingScope = table.row( $(this).parents('tr') ).data();
            $scope.errors = null;
            $scope.$apply();
            $('.select2-edit').trigger('change');
            $('#editScope').modal('show');
        } );

        $('#editScopeForm').submit(function(e) {
            e.preventDefault();
            var url = "/admin/sale/scopes/" + $scope.editingScope.id;
            var data = $('#editScopeForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function(response) {
                if (response.success) {
                    $('#editScope').modal('hide');
                    document.getElementById("editScopeForm").reset();
                    table.ajax.reload();
                    toastr.success(response.message);
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        })

        $('#editScope .select2-edit').select2({
            dropdownParent: $('#editScope .modal-content')
        });

        $('#createScope .select2-create').select2({
            dropdownParent: $('#createScope .modal-content')
        });
    })
</script>
@include('partials.confirm')
@endsection