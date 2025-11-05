@extends('layouts.app')
@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .select2-dropdown {
            z-index: 10000;
        }

        .basic-table {
            max-height: calc(100vh - 50px);
            width: 100%;
            overflow: scroll;
        }

        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }

        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }

        .basic-table thead {
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }

        .fix-footer {
            position: sticky;
            bottom: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.4);
            background-color: #F9FAFB;
            z-index: 3;
        }

        .fix-header {

        }

        .is-exists {
            background-color: rgb(28 128 0 / 21%);
        }

    </style>

@endsection
@section('title')
    Danh mục cần đồng bộ
@endsection

@section('breadcrumb')
@endsection
@section('content')

    <div ng-controller="SyncCategory">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4></h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="required-label">Danh mục</label>
                                    <select class="form-control select2" ng-model="type" ng-change="filter(1)">
                                        <option ng-repeat="t in types" value="<% t.value %>"><% t.name %></option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="sync()">
                                <div ng-if="loading.sync">
                                    <i class="fa fa-spin fa-spinner"></i> Đang đồng bộ
                                </div>

                                <div ng-if="!loading.sync">
                                    Đồng bộ
                                </div>

                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="table-responsive">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th style="width: 30px !important; text-align: left">
                                        <input class="border-checkbox" type="checkbox" ng-model="checkall">
                                    </th>
                                    <th style="width: 30px">STT</th>
                                    <th style="width: 100px" >Tên</th>
                                    <th ng-if="type == 'manufacture'">Mã</th>
                                    <th>Đồng bộ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in rows track by $index" ng-class="{'is-exists': row.exist}" ng-disabled="row.exist">
                                    <td>
                                        <input class="border-checkbox" type="checkbox" id="row<% $index %>" ng-model="row.checked" ng-disabled="row.exist">
                                    </td>
                                    <td><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="v-align-middle" ><% row.name %></td>
                                    <td class="v-align-middle" ng-if="type == 'manufacture'" style="width: 100px"><% row.code  %></td>
                                    <td class="v-align-middle" ng-if="row.exist" style="width: 50px"><span class="bg-success status-span">Đã đồng bộ</span></td>
                                    <td class="v-align-middle" ng-if="! row.exist" style="width: 50px"><span class="bg-warning status-span">Chưa đồng bộ</span></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="resultSync" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="form">
                @csrf
                <div class="modal-dialog modal-lg modal-dialog-large">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Kết quả đồng bộ</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p>Số bản ghi vừa được đồng bộ: <% row_sync_qty %> </p>
                            <p>Danh sách chi tiết: </p>
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Giá trị</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in row_sync track by $index">
                                    <td><% $index + 1 %></td>
                                    <td><% row.name %></td>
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

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>

    <script !src="">
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('SyncCategory', function ($scope) {
            $scope.type = null;
            $scope.types = [
                {id: 1, name: "Xuất xứ", value: 'origin'},
                {id: 2, name: "Thương hiệu", value: 'brand'},
                {id: 3, name: "Hãng sản xuất", value: 'manufacture'},
                {id: 4, name: "Model", value: 'model'},
                {id: 5, name: "Nhóm hàng hóa", value: 'group'},
                {id: 6, name: "Code đặt hàng", value: 'barcode'},
                {id: 7, name: "Đơn vị", value: 'unit'},
            ]
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 20;
            $scope.row_exists = null;
            $scope.row_sync_qty = null;
            $scope.row_sync = null;
            $scope.loading = {};

            // chọn tất cả bản ghi trên danh sách
            $scope.$watch('checkall', function () {
                if($scope.rows) {
                    if($scope.checkall) {
                        $scope.rows = $scope.rows
                            .map(val => {
                                if(! val.exist) {
                                    return {...val, checked: true}
                                } else {
                                    return {...val, checked: false}
                                }
                        });
                    } else {
                        $scope.rows = $scope.rows.map(val => {
                            return {...val, checked: false}
                        });
                    }
                }
                console.log($scope.rows)

            })

            // lọc
            $scope.filter = (page = 1) => {
                $scope.current.page = page;
                $scope.loading.search = true;
                $scope.$applyAsync();

                $.ajax({
                    url: "{{route('sync-category-info.searchData') }}",
                    type: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        type: $scope.type,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.rows = response.data.data;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            console.log($scope.rows);

                            $scope.checkall = true;
                            $scope.$watch('checkall', function () {
                                if($scope.rows) {
                                    if($scope.checkall) {
                                        $scope.rows = $scope.rows
                                            .map(val => {
                                                if(! val.exist) {
                                                    return {...val, checked: true}
                                                } else {
                                                    return {...val, checked: false}
                                                }
                                            });
                                    } else {
                                        $scope.rows = $scope.rows.map(val => {
                                            return {...val, checked: false}
                                        });
                                    }
                                }
                                console.log($scope.rows)

                            })

                            $scope.loading.search = false;
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);

                $scope.checkall = false;
            };

            // click đồng bộ danh mục
            $scope.sync = function () {
                let rows = {};

                if(! $scope.rows) {
                    toastr.warning('Chưa chọn bản ghi đồng bộ');
                    return;
                }

                if($scope.rows) {
                    rows = $scope.rows.filter(val => val.checked);
                }

                if($scope.rows && ! rows.length) {
                    toastr.warning('Chưa chọn bản ghi đồng bộ');
                    return;
                }

                $scope.loading.sync = true;

                let data = {
                    rows : rows,
                    type: $scope.type
                }

                $.ajax({
                    type: 'POST',
                    url: "{{ route('sync-category-info.sync') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify(data),
                    contentType: "application/json; charset=utf-8",
                    dataType: "json",
                    success: function(response) {
                        if (response.success) {
                            console.log(response);

                            $scope.row_exists = response.data.row_exists;
                            $scope.row_sync = response.data.row_sync;
                            $scope.row_sync_qty = response.data.row_sync_qty;

                            $("#resultSync").modal('show');
                            console.log($scope.row_exists);

                            $scope.filter($scope.current.page);

                            toastr.success(response.message);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.sync = false;
                        $scope.$applyAsync();
                    }
                });
                console.log(rows);
            }

        });
    </script>
    @include('partials.confirm')
@endsection
