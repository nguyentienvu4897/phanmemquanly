@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh sách Đường phố/ Thôn/ Xóm/ Tổ
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('hamlets') }}
@endsection
@section('content')
<div ng-cloak>
    <div class="row" ng-controller="Hamlets">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="hamlet_list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editHamlet" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editHamletForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa Thôn/Ấp</h4>
                        </div>
                        <div class="modal-body" ng-hide="editingHamlet.loading">
                            <div class="form-group">
                                <label class="form-label">Tên Thôn/Ấp</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Quyết Tiến"</span>
                                <input class="form-control" type="text" name="name" ng-model="editingHamlet.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Quốc gia <span class="text-danger">(*)</span></label>
                                <select class="select2-edit form-control" ng-change="getProvinces(editingHamlet.nation_id)" ng-class="{'is-invalid': errors && errors.nation_id}" ng-model="editingHamlet.nation_id">
                                    <option value="">Chọn quốc gia</option>
                                    <option ng-repeat="nation in nations" ng-value="nation.id" ng-selected="editingHamlet.nation_id == nation.id">
                                        <% nation.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.nation_id">
                                    <strong>
                                        <% errors.nation_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Tỉnh/Thành phố <span class="text-danger">(*)</span></label>
                                <select class="select2-edit form-control" ng-change="getDistricts(editingHamlet.province_id)" ng-class="{'is-invalid': errors && errors.province_id}" ng-model="editingHamlet.province_id">
                                    <option value="">Chọn tỉnh/thành phố</option>
                                    <option ng-repeat="province in provinces[editingHamlet.nation_id]" ng-value="province.id" ng-selected="editingHamlet.province_id == province.id">
                                        <% province.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.province_id">
                                    <strong>
                                        <% errors.province_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Quận/Huyện/Thị xã <span class="text-danger">(*)</span></label>
                                <select class="select2-edit form-control" ng-change="getWards(editingHamlet.district_id)" ng-class="{'is-invalid': errors && errors.district_id}" ng-model="editingHamlet.district_id">
                                    <option value="">Chọn quận/huyện</option>
                                    <option ng-repeat="district in districts[editingHamlet.province_id]" ng-value="district.id" ng-selected="editingHamlet.district_id == district.id">
                                        <% district.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.district_id">
                                    <strong>
                                        <% errors.district_id[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Chọn Phường/Xã</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Đoàn Kết"</span>
                                <select class="form-control select2-edit" ng-class="{'is-invalid': errors && errors.ward_value}" ng-model="editingHamlet.ward_value">
                                    <option value="">Chọn Phường/Xã</option>
                                    <option ng-repeat="ward in wards[editingHamlet.district_id]" ng-value="ward.id" ng-selected="editingHamlet.ward_value == ward.id">
                                        <% ward.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.ward_value">
                                    <strong>
                                        <% errors.ward_value[0] %>
                                    </strong>
                                </span>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingHamlet.status_value" ng-class="{'is-invalid': errors && errors.status}">
                                    <option value="1">Hoạt động</option>
                                    <option value="0">Khóa</option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                    <strong>
                                        <% errors.status[0] %>
                                    </strong>
                                </span>
                            </div>
                        </div>
                        <div class="modal-body text-center" ng-show="editingHamlet.loading">
                            <i class="fa fa-spin fa-spinner"></i>
                        </div>
                        <!-- /.modal-content -->
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading">
                                <i ng-if="!loading" class="fa fa-save"></i>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @include('partials.sale.createHamlet')
    @include('partials.modals.importExcel')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let tableElement = new DATATABLE('hamlet_list', {
        ajax: {
            url: '{!! route('hamlets.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT', className: 'text-center'},
            {data: 'name', title: 'Tên'},
            {data: 'ward_name', title: 'Xã/Phường'},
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
        create_link: "javascript:void(0)",
        import_link_with_params: true,
        print_link: "{!! route('hamlets.printList') !!}",
        export_link: "{!! route('hamlets.exportList') !!}",
    }).datatable;

    app.controller('Hamlets', function ($scope, $http) {
        $scope.editingHamlet = {};
        $scope.nations = @json(App\Model\Common\Nation::getForSelect());
        $scope.provinces = {};
        $scope.districts = {};
        $scope.wards = {};

        $(document).on('click', '.btn-add', function(event) {
            event.preventDefault();
            $('#createHamlet').modal('show');
        })

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.location.href = $(this).attr('href') + "?" + $.param(data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })

        $('#hamlet_list').on('click', '.edit', function () {
            $scope.editingHamlet = tableElement.row($(this).parents('tr')).data();
            $scope.editingHamlet._token = CSRF_TOKEN;
            $scope.errors = null;
            $scope.editingHamlet.loading = true;
            var url = "/admin/hamlets/" + $scope.editingHamlet.id + "/infos";
            $.get(url, function(response) {
                if (response.success) {
                    $scope.editingHamlet.nation_id = response.nation_id;
                    $scope.editingHamlet.province_id = response.province_id;
                    $scope.editingHamlet.district_id = response.district_id;
                    $scope.nations = response.nations;
                    $scope.provinces[$scope.editingHamlet.nation_id] = response.provinces;
                    $scope.districts[$scope.editingHamlet.province_id] = response.districts;
                    $scope.wards[$scope.editingHamlet.district_id] = response.wards;
                    $scope.editingHamlet.loading = false;
                    $scope.$apply();
                }
            });
            $scope.$apply();
            $('#editHamlet').modal('show');
        });

        $('#editHamletForm').submit(function (e) {
            e.preventDefault();
            var url = "/admin/hamlets/" + $scope.editingHamlet.id;
            $scope.loading = true;
            $scope.$apply();
            $.ajax({
                url: url,
                type: 'PUT',
                data:  $scope.editingHamlet,
                success: function(response) {
                    if (response.success) {
                        tableElement.ajax.reload();
                        toastr.success(response.message);
                        $('#editHamlet').modal('hide');
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$apply();
                }
            });
        })

        $scope.getProvinces = function(nation) {
            $scope.editingHamlet.province_id = "";
            $scope.editingHamlet.district_id = "";
            $scope.editingHamlet.ward_value = "";
            if (nation && !$scope.provinces[nation]) {
                var url = "/admin/location/nations/" + nation + "/provinces";
                $.get(url, function(response) {
                    if (response.success) {
                        $scope.provinces[nation] = response.data;
                        $scope.$apply();
                    }
                });
            }
        }

        $scope.getDistricts = function(province) {
            $scope.editingHamlet.district_id = "";
            $scope.editingHamlet.ward_value = "";
            if (province && !$scope.districts[province]) {
                var url = "/admin/location/provinces/" + province + "/districts";
                $.get(url, function(response) {
                    if (response.success) {
                        $scope.districts[province] = response.data;
                        $scope.$apply();
                    }
                });
            }
        }

        $scope.getWards = function(district) {
            $scope.editingHamlet.ward_value = "";
            if (district && !$scope.wards[district]) {
                var url = "/admin/location/districts/" + district + "/wards";
                $.get(url, function(response) {
                    if (response.success) {
                        $scope.wards[district] = response.data;
                        $scope.$apply();
                    }
                });
            }
        }

        angular.element(document).ready(function() {
            $('.select2-edit').select2({
                dropdownParent: $('#editHamlet .modal-content')
            });
        })
    })

    app.controller('ImportExcel', function ($scope) {
        $scope.sample = "{{ asset('samples/ImportExcel_DuongPhoThonXomTo.xlsx') }}";
        $scope.import = function() {
            var url = "{!! route('hamlets.importExcel') !!}";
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
                        tableElement.ajax.reload();
                        $scope.loading = false;
                        // $('#import-excel').modal('hide');
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                        $scope.loading = false;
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
</script>
@include('partials.confirm')
@endsection
