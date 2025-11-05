@extends('layouts.app')
@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
Quản lý chương trình khuyến mại
@endsection

@section('content')
<div class="row" ng-controller="Combo">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <div class="button-tool text-right">
                    <a href="{{ route('newComboCategory.create') }}" class="btn btn-info"><i class="fa fa-plus"></i> Thêm mới</a>
                </div>
                <table class="table table-hover table-condensed table-bordered table-head-border" id="table-list">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Tên</th>
                            <th>Từ ngày</th>
                            <th>Đến ngày</th>
                            <th>Trạng thái</th>
                            <th>Duyệt</th>
                            <th>Người tạo</th>
                            <th>Ngày tạo</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th class="text-search" data-column="name"></th>
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="status"></th>
                            <th class="select-search" data-column="approved"></th>
                            <th class="select-search" data-column="created_by"></th>
                            <th></th>
                            <th>
                                <div style="width: 75px" class="text-left">
                                    <!-- <button class='btn btn-info' id='search-button' title="Tìm kiếm"><i class='fa fa-search'></i></button> -->
                                    <button class='btn btn-success' id='refresh-button' title="Tất cả"><i class="fa fa-refresh"></i></button>
                                </div>
                            </th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="extendCombo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Gia hạn CTKM <% current_combo.name %>
                    </h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Hạn mới</label>
                        <span class="text-danger">(*)</span>
                        <input class="form-control date" ng-model="current_combo.new_expire_date">
                        <span class="invalid-feedback d-block">
                            <strong>
                                <% errors.new_expire_date[0] %>
                            </strong>
                        </span>
                    </div>
                    <hr>
                    <div class="form-group">
                        <label>File đính kèm: </label>
                        <div class="d-flex">
                            <div class="document-item" ng-repeat="d in current_combo.documents">
                                <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                            </div>
                            <div class="document-item" ng-repeat="d in addition_attachments"
                                title="<% d.name ? d.name : 'Chọn file' %>"
                                ng-class="{'error': errors && errors['attachments.' + $index]}">
                                <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                        class="fa fa-times"></i></a>
                                <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                    for="document<% $index %>" ng-if="!d.name"></label>
                                <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                    for="document<% $index %>" ng-if="d.name"></label>
                                <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                    for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                <input class="d-none attachments" data-index="<% $index %>" type="file"
                                    accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
                            </div>
                            <div class="document-item">
                                <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                    ng-click="addFile()"></a>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                            <strong><% errors['attachments'][0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-disabled="loading.extend" ng-click="extend()">
                        <i class="fa fa-save" ng-if="!loading.extend"></i>
                        <i class="fa fa-spinner fa-spin" ng-if="loading.extend"></i>
                        Gia hạn
                    </button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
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
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

<script>
    column_data = {
            status: [{id: 1, name: "Kích hoạt"}, {id: 2, name: "Chưa áp dụng"}],
            approved: [{id: 1, name: "Đã duyệt"}, {id: 0, name: "Chưa duyệt"}],
            created_by: EMPLOYEES
        }
        initSearchColumn('table-list');
        var datatable;
        var tableElement = $('#table-list');
        datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            ajax: {
                url: '{!! route('newComboCategory.searchData') !!}',
                data: function (d) {
                    mergeSearch(d);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'link_name'},
                {data: 'from_date'},
                {data: 'to_date'},
                {
                    data: 'status',
                    render: function (data) {
                        if(data == 1) {
                            return `Kích hoạt`;
                        } else {
                            return `Chưa áp dụng`;
                        }
                    }
                },
                {
                    data: 'approved',
                    render: function (data) {
                        if(data == 1) {
                            return `Đã duyệt`;
                        } else {
                            return `Chưa duyệt`;
                        }
                    }
                },
                {data: 'created_by', orderable: false},
                {data: 'created_at'},
                {data: 'action', orderable: false}
            ],
            columnDefs: [{
                targets: [0],
                sortable: false,
                searchable: false
            }],
            initComplete: datatableInitComplete(),
            drawCallback: function() {
                saveSearch(datatable);
            }
        });

        $(document).on('click', '#search-button', function() {
		    datatable.draw();
        })

        $(document).on('click', '#refresh-button', function() {
            resetSearch();
            datatable.draw();
        })

        app.controller('Combo', function ($scope, $http) {
            $scope.loading = {};

            $('#table-list').on('click', '.extend', function () {
                let data = datatable.row($(this).parents('tr')).data();
                $scope.current_combo = data;
                $scope.addition_attachments = [];

                $scope.errors = null;
                $scope.$apply();
                $('#extendCombo').modal('show');
            });

            $scope.addFile = function() {
                if (!$scope.addition_attachments) $scope.addition_attachments = [];
                $scope.addition_attachments.push({});
            }

            $scope.removeFile = function(index) {
                $scope.addition_attachments.splice(index, 1);
            }

            $(document).on('change', '.attachments', function (e) {
                let index = $(this).data('index');
                let filename = e.target.files[0].name;
                $scope.addition_attachments[index].name = filename;
                $scope.$apply();
            })

            $scope.extend = function() {
                var url = "/admin/sale/combo_categories/" + $scope.current_combo.id + "/extend";
                $scope.loading.extend = true;
                let data = {
                    new_expire_date: $scope.current_combo.new_expire_date ? moment($scope.current_combo.new_expire_date, 'DD/MM/YYYY').format('YYYY-MM-DD') : null
                }
                data = jsonToFormData(data);
                console.log($scope.addition_attachments);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            $('#extendCombo').modal('hide');
                            toastr.success(response.message);
                            datatable.ajax.reload();
                            $scope.errors = null;
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.extend = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).on('hidden.bs.modal', "#extendCombo", function() {
                $scope.current_combo = null;
                $scope.$applyAsync();
            })
        })
</script>
@include('partials.confirm')
@endsection
