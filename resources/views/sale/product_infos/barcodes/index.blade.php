@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #barcode_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý danh sách code đặt hàng
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('barcodes') }}
@endsection
@section('content')
<div class="row" ng-controller="Barcodes" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createBarcode" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="barcode_list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Hãng sản xuất</th>
                            <th>Code đặt hàng</th>
                            <th>Ngày cập nhật</th>
                            <th>Người cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="select-search" data-column="manufacture"></th>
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
    <div class="modal fade" id="editBarcode" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editBarcodeForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa code đặt hàng</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Hãng sản xuất</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2-edit" name="manufacture_id" ng-model="editingBarcode.manufacture_id">
                                <option value="">Chọn hãng</option>
                                <option ng-repeat="s in manufactures" ng-value="s.id" ng-selected="s.id == editingBarcode.manufacture_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufacture_id">
                                <strong>
                                    <% errors.manufacture_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Code đặt hàng</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control uppercase" type="text" name="name" ng-model="editingBarcode.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading.barcode">
                            <i class="fa fa-save" ng-if="!loading.barcode"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.barcode"></i>
                            Lưu
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.barcode"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="modal fade" id="createBarcode" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới code đặt hàng</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Hãng sản xuất</label>
                        <span class="text-danger">(*)</span>
                        <select class="form-control select2-create" ng-model="new_barcode.manufacture_id">
                            <option value="">Chọn hãng</option>
                            <option ng-repeat="s in manufactures" ng-value="s.id">
                                <% s.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufacture_id">
                            <strong>
                                <% errors.manufacture_id[0] %>
                            </strong>
                        </span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Code đặt hàng</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control uppercase" type="text" ng-model="new_barcode.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong>
                                <% errors.name[0] %>
                            </strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-disabled="loading.barcode" ng-click="createBarcode()">
                        <i class="fa fa-save" ng-if="!loading.barcode"></i>
                        <i class="fa fa-spinner fa-spin" ng-if="loading.barcode"></i>
                        Lưu
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.barcode"><i class="fa fa-remove"></i> Hủy</button>
                </div>
            </div>
        </div>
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
            manufacture: @json($manufactures),
        }
        $('#barcode_list .search-column th').each(function () {
            if ($(this).hasClass("text-search"))
                $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
            else if ($(this).hasClass("select-search"))
                $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
        });
        var tableElement = $('#barcode_list');
        var table = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('pi-barcodes.searchData') !!}',
                data: function (d) {
                    d.name = $('#name').val();
                    d.manufacture = $('#manufacture').val();
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {
                    data: 'manufacture', orderable: false,
                    render: function(data) {
                        return data ? data.name : '';
                    }
                },
                {data: 'name'},
                {data: 'updated_at'},
                {data: 'updated_by'},
                {data: 'action', orderable: false}
            ],
            initComplete: function () {
				this.api().columns().every(function () {
					var column = this;
					var select = $(`#barcode_list .search-column th:eq(${this.index()}) select`);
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
            $('#manufacture').val('');
            $('.select2-dynamic').trigger('change');
            table.draw();
        })

        $('#editBarcode .select2-edit').select2({
            dropdownParent: $('#editBarcode .modal-content')
        });

        $('#createBarcode .select2-create').select2({
            dropdownParent: $('#createBarcode .modal-content')
        });

        app.controller('Barcodes', function ($scope, $http) {
            $scope.editingBarcode = {};
            $scope.loading = {};
            $scope.manufactures = @json($manufactures);

            $('#barcode_list').on('click', '.edit', function () {
                $scope.editingBarcode = table.row($(this).parents('tr')).data();
                $scope.errors = null;
                $scope.$apply();
                $('#editBarcode').modal('show');
                setTimeout(() => {
                    $('.select2-edit').trigger('change');
                })
            });

            $('#editBarcodeForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/sale/pi-barcodes/" + $scope.editingBarcode.id;
                var data = $('#editBarcodeForm').serialize();
                $scope.loading.barcode = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editBarcode').modal('hide');
                        table.ajax.reload();
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading.barcode = false;
                    $scope.$apply();
                });
            })

            $scope.createBarcode = function() {
                var url = "{!! route('pi-barcodes.store') !!}";
                $scope.loading.barcode = true;
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.new_barcode,
                    success: function(response) {
                        if (response.success) {
                            $('#createBarcode').modal('hide');
                            toastr.success(response.message);
                            table.ajax.reload();
                            $scope.errors = null;
                            $scope.new_barcode = null;
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.barcode = false;
                        $scope.$applyAsync();
                    }
                });
            }
        })
</script>
@include('partials.confirm')
@endsection
