@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh sách Tỉnh/Tp
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('provinces') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Provinces">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    {{-- <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createProvince" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div> --}}
                    <table id="province_list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editProvince" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editProvinceForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa Tỉnh/TP</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên Tỉnh/TP</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Hà Nội"</span>
                                <input class="form-control" type="text" name="name" ng-model="editingProvince.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Biển số xe</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="license_plate" ng-model="editingProvince.license_plate" ng-class="{'is-invalid': errors && errors.license_plate}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.license_plate">
                                    <strong>
                                        <% errors.license_plate[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Chọn Quốc gia</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Việt Nam"</span>
                                <select class="form-control select2-in-modal" ng-model="editingProvince.nation_value" name="nation" ng-change="chooseNation(editingProvince.nation_value)" ng-class="{'is-invalid': errors && errors.nation}" >
                                    <option value="" ng-selected="!editing.nation_value">Chọn Quốc gia</option>
                                    <option ng-repeat="nation in nations" value="<% nation.id %>" ng-selected="nation.id == editingProvince.nation_value">
                                        <% nation.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.nation">
                                    <strong>
                                        <% errors.nation[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Chọn Khu vực</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Bắc bộ"</span>
                                <select class="form-control select2-in-modal" name="area" ng-model="editingProvince.area_value" ng-class="{'is-invalid': errors && errors.area}" ng-disabled="!editingProvince.nation_value">
                                    <option value="" ng-selected="!editingProvince.area_value">Chọn khu vực</option>
                                    <option ng-repeat="area in filter_areas" value="<% area.id %>" ng-selected="area.id == editingProvince.area_value">
                                        <% area.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.area">
                                        <strong><% errors.area[0] %></strong>
                                    </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingProvince.status_value" ng-class="{'is-invalid': errors && errors.status}">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Khóa</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                    <strong>
                                        <% errors.status[0] %>
                                    </strong>
                                </span>
                            </div>
                            <!-- /.modal-content -->
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @include('partials.sale.createProvince')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let table = new DATATABLE('province_list', {
        ajax: {
            url: '{!! route('provinces.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT', className: 'text-center'},
            {data: 'name', title: 'Tên Tỉnh/TP'},
            {data: 'license_plate', title: 'Biển số xe'},
            {data: 'nation_name', title: 'Quốc gia'},
            {data: 'area_name', title: 'Khu vực'},
            {data: 'status', title: 'Trạng thái', className: 'text-center'},
            {data: 'action', orderable: false, title: 'Hành động', className: 'text-center'},
        ],
        search_columns: [
            {data: 'name', search_type: "text", placeholder: "Tên"},
            {data: 'status', search_type: "select", placeholder: "Trạng thái", column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]},
        ],
        search_by_nationality: true,
        search_only_nationality: true,
        create_link: "javascript:void(0)"
    }).datatable;

    app.controller('Provinces', function ($scope, $http) {
        $(document).on('click', '.btn-add', function(event) {
            event.preventDefault();
            $('#createProvince').modal('show');
        })

        $scope.editingProvince = {};
        $scope.nations = @json(App\Model\Common\Nation::where('status',1)->get());
        $scope.areas = @json(App\Model\Common\Area::getForSelect());
        $scope.nation_id = '';

        $('#province_list').on('click', '.edit', function () {
            let row = table.row($(this).parents('tr')).data();
            $scope.errors = null;
            $.ajax({
                url: "{{route('provinces.getDataForEdit')}}",
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: {id: row.id},
                success: function (response) {
                    if (response.success) {
                        $scope.editingProvince = response.data;
                        $scope.filter_areas = $scope.areas.filter(val => val.nation_id == $scope.editingProvince.nation_value);
                        $scope.$apply();
                        $('#editProvince').modal('show');
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function () {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function () {
                }
            })
        });
        $scope.chooseNation = function(val) {
            $scope.nation_id = val;
            $scope.filter_areas = $scope.areas.filter(val => val.nation_id == $scope.nation_id);
        }
        $('#editProvinceForm').submit(function (e) {
            e.preventDefault();
            var url = "/admin/provinces/" + $scope.editingProvince.id;
            var data = $('#editProvinceForm').serialize();
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function (response) {
                if (response.success) {
                    $('#editProvince').modal('hide');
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
    })
</script>
@include('partials.confirm')
@endsection
