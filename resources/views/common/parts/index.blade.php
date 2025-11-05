@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #parts_list_filter {
        display: none;
    }
</style>
@endsection
@section('title')
Quản lý bộ phận
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('parts') }}
@endsection

@section('content')
<div class="row" ng-controller="Parts" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" data-target="#createPart" class="btn btn-info" ng-click="errors = null">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                    <a href="{{ route('parts.exportCSV') }}" class="btn btn-primary"><i class="fa fa-file-word-o"></i> Xuất CSV</a>
                    <a href="{{ route('parts.exportExcel') }}" class="btn btn-primary"><i class="fa fa-file-excel-o"></i> Xuất Excel</a>
                    <a href="{{ route('parts.exportPDF') }}" class="btn btn-primary"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>
                </div>
                <br/>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="parts_list">

                </table>
            </div>
            <br>
        </div>
    </div>

    <div class="modal fade" id="editPart" tabindex="-1" role="dialog" aria-hidden="true">
        <form action="#" method="POST" role="form" id="editPartForm">
            @method('PUT')
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Sửa bộ phận</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Phòng ban</label>
                            <select class="form-control select2-edit" name="department_id" ng-model="editingPart.department_id">
                                <option value="" ng-selected="!editingPart.department_id">Chọn phòng ban</option>
                                <option ng-repeat="d in departments" ng-value="d.id" ng-selected="d.id == editingPart.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_id">
                                <strong>
                                    <% errors.department_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên bộ phận</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Bộ phận kỹ thuật bảo hành"</span>
                            <input class="form-control" type="text" name="name" ng-model="editingPart.name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trưởng bộ phận</label>
                            <select class="form-control select2-in-modal" name="part_lead_id" ng-model="editingPart.part_lead_id" ng-class="{'is-invalid': errors && errors.part_lead_id}">
                                <option value="">Chọn trưởng bộ phận</option>
                                <option ng-repeat="t in employees track by $index" ng-value="t.id" ng-selected="t.id === editingPart.part_lead_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.part_lead_id">
                                <strong>
                                    <% errors.part_lead_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chênh lệch trưởng bộ phận (%)</label>
                            <input class="form-control" type="number" step=".01" name="diff_part_lead_percent" ng-model="editingPart.diff_part_lead_percent" ng-class="{'is-invalid': errors && errors.diff_part_lead_percent}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.diff_part_lead_percent">
                                <strong>
                                    <% errors.diff_part_lead_percent[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Hoa hồng trưởng bộ phận (%)</label>
                            <input class="form-control" type="number" step=".01" name="commission_part_lead_percent" ng-model="editingPart.commission_part_lead_percent" ng-class="{'is-invalid': errors && errors.commission_part_lead_percent}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.commission_part_lead_percent">
                                <strong>
                                    <% errors.commission_part_lead_percent[0] %>
                                </strong>
                            </span>
                        </div>
                        <!-- <div class="form-group">
                                <label class="form-label">Thưởng năm trưởng bộ phận (%)</label>
                                <input class="form-control" type="number" step=".01" name="part_year_reward_percent"
                                    ng-model="editingPart.part_year_reward_percent" ng-class="{'is-invalid': errors && errors.part_year_reward_percent}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.part_year_reward_percent">
                                    <strong><% errors.part_year_reward_percent[0] %></strong>
                                </span>
                            </div> -->
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select class="form-control" name="status" ng-model="editingPart.status" ng-class="{'is-invalid': errors && errors.status}">
                                <option value="1">Hoạt động</option>
                                <option value="0">Khóa</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.status">
                                <strong>
                                    <% errors.status[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text" name="telephone" ng-model="editingPart.telephone" ng-class="{'is-invalid': errors && errors.telephone}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                <strong>
                                    <% errors.telephone[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thực hiện tính hạch toán hoa hồng theo</label>
                            <select class="form-control" name="method_calculate_accounting_commission" ng-model="editingPart.method_calculate_accounting_commission" ng-class="{'is-invalid': errors && errors.method_calculate_accounting_commission}">
                                <option value="1">Giá trị xuất hàng</option>
                                <option value="2">Giá trị thực thu tiền</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.method_calculate_accounting_commission">
                                <strong>
                                    <% errors.method_calculate_accounting_commission[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" name="description" ng-model="editingPart.description">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                            <i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
    </div>

    <div class="modal fade" id="createPart" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createPartForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Thêm mới bộ phận</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Chọn phòng ban</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Phòng kế toán"</span>
                            <select class="form-control select2-create" name="department_id" ng-model="part.department_id">
                                <option value="" ng-selected="!part.department_id">Chọn phòng ban</option>
                                <option ng-repeat="d in departments" ng-value="d.id">
                                    <% d.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.department_id">
                                <strong>
                                    <% errors.department_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tên bộ phận</label>
                            <span class="text-danger">(*)</span>
                            <span class="help">VD: "Bộ phận kỹ thuật bảo hành"</span>
                            <input class="form-control" type="text" name="name" ng-class="{'is-invalid': errors && errors.name}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trưởng bộ phận</label>
                            <select class="form-control select2-in-modal" name="part_lead_id" ng-model="editingPart.part_lead_id" ng-class="{'is-invalid': errors && errors.part_lead_id}">
                                <option value="">Chọn trưởng phòng</option>
                                <option ng-repeat="t in employees track by $index" ng-value="t.id" ng-selected="t.id === editingPart.part_lead_id">
                                    <% t.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.part_lead_id">
                                <strong>
                                    <% errors.part_lead_id[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Chênh lệch trưởng bộ phận (%)</label>
                            <input class="form-control" type="number" step=".01" name="diff_part_lead_percent" ng-class="{'is-invalid': errors && errors.diff_part_lead_percent}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.diff_part_lead_percent">
                                <strong>
                                    <% errors.diff_part_lead_percent[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Hoa hồng trưởng bộ phận (%)</label>
                            <input class="form-control" type="number" step=".01" name="commission_part_lead_percent" ng-class="{'is-invalid': errors && errors.commission_part_lead_percent}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.commission_part_lead_percent">
                                <strong>
                                    <% errors.commission_part_lead_percent[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số điện thoại</label>
                            <input class="form-control telephone-input" type="text" name="telephone" ng-class="{'is-invalid': errors && errors.telephone}">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.telephone">
                                <strong>
                                    <% errors.telephone[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thực hiện tính hạch toán hoa hồng theo</label>
                            <select class="form-control" name="method_calculate_accounting_commission" ng-model="editingPart.method_calculate_accounting_commission" ng-class="{'is-invalid': errors && errors.method_calculate_accounting_commission}">
                                <option value="1">Giá trị xuất hàng</option>
                                <option value="2">Giá trị thực thu tiền</option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.method_calculate_accounting_commission">
                                <strong>
                                    <% errors.method_calculate_accounting_commission[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" type="text" name="description">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading">
                            <i class="fa fa-remove"></i> Hủy
                        </button>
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
    let table = new DATATABLE('parts_list', {
            ajax: {
                url: '{!! route('parts.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                @if($is_big_boss)
                {
                    data: 'company', orderable: false,
                    title: 'Công ty',
                    render: function(data, x , object) {
                        return (object && object.department && object.department.company) ? object.department.company.name : '';
                    }
                },
                @endif
                {
                    data: 'department', orderable: false,
                    title: 'Tên phòng ban',
                    render: function(data) {
                        return data ? data.name : '';
                    }
                },
                {data: 'name', title: 'Tên bộ phận'},
                {data: 'telephone', title: 'Số điện thoại'},
                {data: 'description', title: 'Ghi chú'},
                {
                    data: 'status',title: 'Trạng thái',
                    render: function (data) {
                        if(data == 0) {
                            return `<span class="bg-danger status-span">Khóa</span>`;
                        } else {
                            return `<span class="bg-success status-span">Hoạt động</span>`;
                        }
                    }
                },
                {
                    data: 'regulations', orderable: false
                },
                {data: 'action', orderable: false,title: 'Hành động'},
            ],
            search_columns: [
                {
                    data: 'company', search_type: "select", placeholder: "Công ty",
                    column_data: @json($companies),
                },
                {
                    data: 'department', search_type: "select", placeholder: "Phòng ban",
                    column_data: @json(\App\Model\Common\Department::where('status', '1')->get()),
                },
                {data: 'name', search_type: "text", placeholder: "Tên bộ phận"},
                {
                    data: 'status',
                    search_type: "select",
                    placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]
                },
            ]
        }).datatable

        app.controller('Parts', function ($scope, $http) {
            $scope.departments = @json($departments);
            $scope.editingPart = {};
            $scope.employees = EMPLOYEES;
            $('#parts_list').on('click', '.edit', function () {
                $scope.editingPart = table.row($(this).parents('tr')).data();
                ['month_part_lead_percent', 'part_year_reward_percent', 'diff_part_lead_percent', 'commission_part_lead_percent'].forEach(key => {
                    $scope.editingPart[key] = Number($scope.editingPart[key]);
                })
                $scope.errors = null;
                $scope.$apply();
                $('#editPart').modal('show');
                setTimeout(() => {
                    $('.select2-edit').trigger('change');
                })
            });

            $('#editPart').on('hide.bs.modal', function() {
                $scope.editingPart = null;
            })

            $('#editPartForm').submit(function (e) {
                e.preventDefault();
                var url = "/admin/parts/" + $scope.editingPart.id;
                var data = $('#editPartForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#editPart').modal('hide');
                        document.getElementById("editPartForm").reset();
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
            $('#createPartForm').submit(function (e) {
                e.preventDefault();
                var url = "{!! route('partStore') !!}";
                var data = $('#createPartForm').serialize();
                $scope.loading = true;
                $scope.$apply();
                $.post(url, data, function (response) {
                    if (response.success) {
                        $('#createPart').modal('hide');
                        document.getElementById("createPartForm").reset();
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

            $('.select2-create').select2({
                dropdownParent: $('#createPart .modal-content')
            });
            $('.select2-edit').select2({
                dropdownParent: $('#editPart .modal-content')
            });
        })
</script>
@include('partials.confirm')
@endsection
