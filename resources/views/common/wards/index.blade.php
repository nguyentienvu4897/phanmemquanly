@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh sách Xã/Phường
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('wards') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Wards">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    {{-- <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createWard" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div> --}}
                    <table id="ward_list">
                        {{-- <thead>
                            <tr>
                                <th>Tên</th>
                                <th>Huyện</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <thead class="search-column">
                            <tr id="search-header">
                                <th class="text-search"></th>
                                <th class="select-search" data-column="district_id"></th>
                                <th class="select-search" data-column="status"></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody> --}}
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editWard" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editWardForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa Xã/Phường</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên Xã/Phường</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Quốc Tử Giám"</span>
                                <input class="form-control" type="text" name="name" ng-model="editingWard.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Chọn Quận/Huyện</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Đống Đa"</span>
                                <select class="form-control select2-edit" name="district" data-model="district_value" ng-class="{'is-invalid': errors && errors.district}" ng-model="editingWard.district_value">
                                    <option value="">Chọn Quận/Huyện</option>
                                    <option ng-repeat="district in districts" ng-value="district.id">
                                        <% district.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.district">
                                    <strong>
                                        <% errors.district[0] %>
                                    </strong>
                                </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingWard.status_value" ng-class="{'is-invalid': errors && errors.status}">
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
    @include('partials.sale.createWard')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let tableElement = new DATATABLE('ward_list', {
        ajax: {
            url: '{!! route('wards.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT', className: 'text-center'},
            {data: 'name', title: 'Tên'},
            {data: 'district_name', title: 'Quận/Huyện/Thị xã'},
            {data: 'province_name', title: 'Tỉnh/Thành phố'},
            {data: 'nation_name', title: 'Quốc gia'},
            {data: 'status', title: 'Trạng thái', className: 'text-center'},
            {data: 'action', orderable: false, title: 'Hành động', className: 'text-center'},
        ],
        search_columns: [
            {data: 'name', search_type: "text", placeholder: "Tên"},
            {data: 'status', search_type: "select", placeholder: "Trạng thái", column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]},
        ],
        search_by_nationality: true,
        search_only_district: true,
        create_link: "javascript:void(0)"
    }).datatable;

    app.controller('Wards', function ($scope, $http) {
        $(document).on('click', '.btn-add', function(event) {
            event.preventDefault();
            $('#createWard').modal('show');
        })

        $scope.editingWard = {};
        $scope.districts = @json(App\Model\Common\District::select('id','name')->where('status',1)->get());
        $('#ward_list').on('click', '.edit', function () {
            $scope.editingWard = tableElement.row($(this).parents('tr')).data();
            $scope.errors = null;
            $('.select2-edit').each(function () {
                if (this.dataset.model) {
                    if (!$scope.editingWard[this.dataset.model]) $scope.editingWard[this.dataset.model] = "";
                    $(this).val($scope.editingWard[this.dataset.model]);
                    $(this).trigger('change');
                }
            })
            $scope.$apply();
            $('#editWard').modal('show');
        });

        $('#editWardForm').submit(function (e) {
            e.preventDefault();
            var url = "/admin/wards/" + $scope.editingWard.id;
            var data = $('#editWardForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function (response) {
                if (response.success) {
                    $('#editWard').modal('hide');
                    tableElement.ajax.reload();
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
                dropdownParent: $('#editWard .modal-content')
            });
        })
    })
</script>
@include('partials.confirm')
@endsection
