@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    .select2-dropdown {
        z-index: 10000;
    }
</style>
@endsection
@section('title')
Danh sách loại công nợ
@endsection
@section('content')
<div class="row" ng-controller="TypeDept" ng-cloak>
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a data-toggle="modal" href="javascript:void(0)" class="btn btn-info" ng-click="onAdd()">
                        <i class="fa fa-plus"></i> Thêm mới
                    </a>
                </div>
                <table id="table-list">

                </table>
            </div>
        </div>
    </div>


    <div class="modal fade" id="form-modal" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="form">
            @csrf
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">
                            <% editing.id ? 'Chỉnh sửa loại công nợ' : 'Thêm mới loại công nợ' %>
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Tên loại công nợ</label>
                            <input class="form-control" ng-model="editing.name" type="text">
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                <strong>
                                    <% errors.name[0] %>
                                </strong>
                            </span>
                        </div>
                        <div class="form-group custom-group">
                            <label class="form-label required-label">Trạng thái</label>
                            <select class="form-control" ng-model="editing.status">
                                <option value="">Chọn trạng thái</option>
                                <option value="1" ng-selected="editing.status == 1">Hoạt động</option>
                                <option value="0" ng-selected="editing.status.length > 0 && editing.status == 0">Khóa</option>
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
    let table = new DATATABLE('table-list', {
		ajax: {
			url: '{!! route('type-dept.searchData') !!}',
			data: function (d, context) {
				DATATABLE.mergeSearch(d, context);
			}
		},
		columns: [
			{data: 'DT_RowIndex', orderable: false, title: "STT"},
			{data: 'name',orderable: false, title: "Tên loại công nợ"},
			{data: 'status_text',orderable: false, title: "Trạng thái"},
			{data: 'action', orderable: false, title: "Hành động"}
		],
		search_columns: [
			{data: 'name', search_type: "text", placeholder: "Tên loại công nợ"},
		],
	}).datatable;

    app.controller('TypeDept', function ($scope, $http) {
        $scope.editing = {
            name: '',
            status: 1
        };

        $scope.clearData = () => {
            for(const item in $scope.editing) {
                $scope.editing[item] = '';
            }
            $scope.errors = null;
        }

        $scope.onAdd = () => {
            $scope.clearData();
            $('#form-modal').modal('show');
        }

        $scope.mappingData = (data, dataNew) => {
            for(let key in data) {
                console.log(key);
                data[key] = dataNew[key]
            }
            return data;
        }

        $('#table-list').on( 'click', '.edit', function () {
            $scope.clearData();
            let dataEdit = table.row( $(this).parents('tr') ).data();
            $scope.mappingData($scope.editing, dataEdit);
            $scope.editing = {
                ...$scope.mappingData($scope.editing, dataEdit),
                id: dataEdit.id,
            };
            $scope.$apply();
            $('#form-modal').modal('show');
        });

        $('#form').submit(function(e) {
            e.preventDefault();

            let url = $scope.editing.id ? "/admin/accounting/type-depts/" + $scope.editing.id : "{!! route('type-dept.store') !!}";
            let method = $scope.editing.id ? 'put' : 'post';

            $scope.loading = true;
            $scope.$apply();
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
                        $scope.editing.id  ? table.draw(false) : table.draw();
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