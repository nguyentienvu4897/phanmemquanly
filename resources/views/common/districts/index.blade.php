@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh sách Quận/Huyện
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('districts') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Districts">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    {{-- <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createDistrict" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div> --}}
                    <table id="district_list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editDistrict" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editDistrictForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa Quận/Huyện</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên Quận/Huyện</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Thanh Trì"</span>
                                <input class="form-control" type="text" name="name" ng-model="editingDistrict.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Chọn Tỉnh/TP</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Hà Nội"</span>
                                <select class="form-control select2-edit" name="province" data-model="province_value" ng-class="{'is-invalid': errors && errors.province}" ng-model="editingDistrict.province_value">
                                    <option value="">Chọn Tỉnh/TP</option>
                                    <option ng-repeat="province in provinces" ng-value="province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.province">
                                    <strong>
                                        <% errors.province[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingDistrict.status_value" ng-class="{'is-invalid': errors && errors.status}">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Khóa</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                    <strong>
                                        <% errors.status[0] %>
                                    </strong></span>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                                </button>
                            </div>

                        </div>
                        <!-- /.modal-content -->
                    </div>
                </div>
            </form>
        </div>
    </div>
    @include('partials.sale.createDistrict')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let table = new DATATABLE('district_list', {
        ajax: {
            url: '{!! route('districts.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT', className: 'text-center'},
            {data: 'name', title: 'Tên Quận/Huyện'},
            {data: 'province_name', title: 'Tỉnh/TP'},
            {data: 'nation_name', title: 'Quốc gia'},
            {data: 'status', title: 'Trạng thái', className: 'text-center'},
            {data: 'action', orderable: false, title: 'Hành động', className: 'text-center'},
        ],
        search_columns: [
            {data: 'name', search_type: "text", placeholder: "Tên"},
            {data: 'status', search_type: "select", placeholder: "Trạng thái", column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]},
        ],
        search_by_nationality: true,
        search_only_province: true,
        create_link: "javascript:void(0)"
    }).datatable;
    app.controller('Districts', function ($scope, $http) {
        $(document).on('click', '.btn-add', function(event) {
            event.preventDefault();
            $('#createDistrict').modal('show');
        })

        $scope.editingDistrict = {};
        $scope.provinces = @json(App\Model\Common\Province::select('id','name')->where('status',1)->get());
        $('#district_list').on('click', '.edit', function () {
            $scope.editingDistrict = table.row($(this).parents('tr')).data();
            $scope.errors = null;
            $('.select2-edit').each(function () {
                if (this.dataset.model) {
                    if (!$scope.editingDistrict[this.dataset.model]) $scope.editingDistrict[this.dataset.model] = "";
                    $(this).val($scope.editingDistrict[this.dataset.model]);
                    $(this).trigger('change');
                }
            })
            $scope.$apply();
            $('#editDistrict').modal('show');
        });

        $('#editDistrictForm').submit(function (e) {
            e.preventDefault();
            var url = "/admin/districts/" + $scope.editingDistrict.id;
            var data = $('#editDistrictForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function (response) {
                if (response.success) {
                    $('#editDistrict').modal('hide');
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

        angular.element(document).ready(function() {
            $('.select2-edit').select2({
                dropdownParent: $('#editDistrict .modal-content')
            });
        })
    })
</script>
@include('partials.confirm')
@endsection
