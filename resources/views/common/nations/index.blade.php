@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý danh sách Quốc gia
@endsection
@section('breadcrumb')
{{ Breadcrumbs::render('nations') }}
@endsection
@section('content')
<div>
    <div class="row" ng-controller="Nations" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    {{-- <div class="button-tool text-right">
                        <a data-toggle="modal" href="javascript:void(0)" data-target="#createNation" class="btn btn-info" ng-click="errors = null">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                    </div> --}}
                    <table id="nation_list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="editNation" tabindex="-1" role="dialog" aria-hidden="true">
            <form action="#" method="POST" role="form" id="editNationForm">
                @method('PUT')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Sửa Quốc gia</h4>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Tên Quốc gia</label>
                                <span class="text-danger">(*)</span>
                                <span class="help">VD: "Việt Nam"</span>
                                <input class="form-control" type="text" name="name" ng-model="editingNation.name" ng-class="{'is-invalid': errors && errors.name}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                    <strong>
                                        <% errors.name[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mã Quốc gia</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" name="country_code" ng-model="editingNation.country_code" ng-class="{'is-invalid': errors && errors.country_code}">
                                <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.country_code">
                                    <strong>
                                        <% errors.country_code[0] %>
                                    </strong>
                                </span>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mã bưu chính</label>
                                <input class="form-control" type="text" name="postal_code" ng-model="editingNation.postal_code">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" ng-model="editingNation.status_value" ng-class="{'is-invalid': errors && errors.status}">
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
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading"><i class="fa fa-save"></i> Lưu</button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i> Hủy
                            </button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </form>
        </div>


        <!-- Modal import -->
        <div class="modal fade" id="importNation" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importQuotationModalLabel">dxz</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mt-2">
                                <label class="form-label">File báo giá</label>
                                <input type="file" name="file" id="file" accept="application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['file']">
                                    <strong><% errors['file'][0] %></strong>
                                </span>
                            </div>
                            <div class="col-md-12 mt-2">
                                <strong>
                                    <i>Bấm vào đây để tải file mẫu:
                                        <a class="text-primary" ng-href="<% urlDownload %>">
                                            Mẫu
                                        </a>
                                    </i>
                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" ng-disabled="loading" ng-click="import()">
                            <i ng-if="!loading" class="fa fa-save"></i>
                            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="invalidRows" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="form">
                @csrf
                <div class="modal-dialog modal-lg modal-dialog-large">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Lỗi dữ liệu</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">

                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Dòng</th>
                                    <th>Loại</th>
                                    <th>Chi tiết</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in invalid_rows  track by $index">
                                    <td><% $index + 1 %></td>
                                    <td><% row.line %></td>
                                    <td><% row.type %></td>
                                    <td><% row.detail %></td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa fa-remove"></i> Đóng
                            </button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </form>
            <!-- /.modal-dialog -->
        </div>
    </div>
    @include('partials.sale.createNation')
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
    let table = new DATATABLE('nation_list', {
        ajax: {
            url: '{!! route('nations.searchData') !!}',
            data: function (d, context) {
                DATATABLE.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: 'STT', className: 'text-center'},
            {data: 'name', title: 'Tên quốc gia'},
            {data: 'country_code', title: 'Mã quốc gia'},
            {data: 'postal_code', title: 'Mã bưu chính'},
            {data: 'status', title: 'Trạng thái', className: 'text-center'},
            {data: 'action', orderable: false, title: 'Hành động', className: 'text-center'},
        ],
        search_columns: [
            {data: 'name', search_type: "text", placeholder: "Tên"},
            {data: 'status', search_type: "select", placeholder: "Trạng thái", column_data: [{id: 1, name: "Hoạt động"}, {id: 0, name: "Khóa"}]},
        ],
        create_link: "javascript:void(0)"
    }).datatable;
    app.controller('Nations', function ($scope, $http) {
        $(document).on('click', '.btn-add', function(event) {
            event.preventDefault();
            $('#createNation').modal('show');
        })

        $scope.editingNation = {};

        $('#nation_list').on('click', '.edit', function () {
            $scope.editingNation = table.row($(this).parents('tr')).data();
            console.log($scope.editingNation)
            $scope.errors = null;
            $scope.$apply();
            $('#editNation').modal('show');
        });

        $('#editNationForm').submit(function (e) {
            e.preventDefault();
            var url = "/admin/nations/" + $scope.editingNation.id;
            var data = $('#editNationForm').serialize();
            console.log(data);
            $scope.loading = true;
            $scope.$apply();
            $.post(url, data, function (response) {
                if (response.success) {
                    $('#editNation').modal('hide');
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


        $(document).on('click', '.import-excel', function() {
            $('#importNation').modal('show');
        })

        $scope.import = function() {
            // if (!$scope.form || !$scope.form.id) return;
            // $scope.loading.submit = true;
            $scope.errors = null;
            let data = new FormData();
            data.append('file', $('#file').get(0).files[0]);
            $.ajax({
                type: 'POST',
                url: "{{ route('nations.import') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                processData: false,
                contentType: false,
                data: data,
                success: function(response) {
                    if(response.invalid_rows && response.invalid_rows.length) {
                        $scope.invalid_rows = response.invalid_rows;
                        $('#importNation').modal('show');
                    }
                    if (response.success) {
                        toastr.success(response.message);
                        $('#importNation').modal('hide');
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.submit = false;
                    $scope.$applyAsync();
                }
            });
        }

    })
</script>
@include('partials.confirm')
@endsection
