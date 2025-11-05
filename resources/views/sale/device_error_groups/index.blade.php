@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh mục lỗi thiết bị
@endsection

@section('content')
    <div ng-controller="deviceErrorGroups">
        <div class="row" >
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list">

                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="showDetailGroup" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 1024px">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Danh sách lỗi <% group_name %></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="basic-table">
                                <table class="table table-condensed table-bordered table-head-border table-hover">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Tên lỗi</th>
                                        <th>Công định mức</th>
                                        <th>Hiện tượng</th>
                                        <th>Nguyên nhân</th>
                                        <th>Xử lý</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat ="error in errors track by $index">
                                        <td class="text-left v-align-middle"><% $index + 1 %></td>
                                        <td class="text-left v-align-middle"><% error.name %></td>
                                        <td class="text-left v-align-middle"><% error.recipe_work_norm | number %></td>
                                        <td class="text-left v-align-middle"><% error.description %></td>
                                        <td class="text-left v-align-middle"><% error.reason %></td>
                                        <td class="text-left v-align-middle"><% error.solution %></td>
                                    </tr>

                                    <tr ng-if="!errors || !errors.length">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        app.controller('deviceErrorGroups', function($scope) {
            $scope.errors = {};

            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('deviceErrorGroup.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'name', title: 'Nhóm lỗi'},
                    {data: 'count_error', title: 'Số lỗi'},
                    {data: 'updated_by', title: 'Người sửa'},
                    {data: 'updated_at', title: 'Ngày sửa'},
                    {data: 'action', orderable: false, title: 'Hành động'},
                ],
                search_columns: [
                    {data: 'group_name', search_type: "text", placeholder: "Nhóm lỗi"},
                    {data: 'error_name', search_type: "text", placeholder: "Tên lỗi"},
                    {
                        data: 'brand', search_type: 'select', placeholder: "Thương hiệu",
                        column_data: @json(\App\Model\Product\Brand::getForSelect())
                    },
                    {
                        data: 'manufacture', search_type: 'select', placeholder: "Hãng sản xuất",
                        column_data: @json(\App\Model\Product\Manufacture::getForSelect())
                    },
                    {
                        data: 'group', search_type: 'select', placeholder: "Nhóm hàng hóa",
                        column_data: @json(\App\Model\Product\Group::getForSelect())
                    },
                    {data: 'product_code', search_type: "text", placeholder: "Mã hàng hóa"},
                    {
                        data: 'updated_by', search_type: "select-ajax", placeholder: "Người sửa",
                        url: '{{ route("employee.searchEmployeeByKeyword") }}'
                    },
                ],
                create_link: "{{ route('deviceErrorGroup.create') }}"
            }).datatable;

            $('#table-list').on('click', '.show-detail', function () {
               let data = datatable.row($(this).parents('tr')).data();
                $scope.group_name = data.name;
                $scope.errors = data.device_errors;
                console.log( $scope.errors);
                console.log( data);
                $scope.$applyAsync();
                $('#showDetailGroup').modal('show');
            });
        })

    </script>


    @include('partials.confirm')
@endsection
