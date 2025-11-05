@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <style>
        .classify-section {
            height: 300px;
            max-height: 300px;
            overflow: auto;
            border: 1px solid #ccc;
            padding: 5px;
        }
        .sticky-thead tr th {
            position: sticky;
            top: 50px;
            z-index: 1;
        }
    </style>
@endsection

@section('title')
    Danh sách thông tin hỏi hàng
@endsection

@section('content')
    <div ng-controller="orderInfo">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Bộ lọc</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group custom-group">
                                    <label>Số đơn:</label>
                                    <input class="form-control" ng-model="form.order_summary_code" ng-keyup="$event.keyCode === 13 && filter(1)">
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group custom-group">
                                    <label>Ngôn ngữ:</label>
                                    <select class="form-control select2" ng-model="form.lang">
                                        <option value="vi">Tiếng Việt</option>
                                        <option value="en">Tiếng Anh</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group custom-group">
                                    <label>Mẫu:</label>
                                    <select class="form-control select2" ng-model="form.export_type">
                                        <option value="1">Cơ bản</option>
                                        <option value="2">Nội bộ</option>
                                        <option value="3">Caltex</option>
                                        <option value="4">Jx</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group custom-group">
                                    <label>Nhà cung cấp:</label>
                                    <select class="form-control select2" ng-model="form.supplier_ids" multiple>
                                        <option ng-repeat="s in suppliers" ng-value="s.id"><% s.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhân viên:</label>
                                    <select class="form-control select2" ng-model="form.employee_id">
                                        <option value="">Chọn nhân viên</option>
                                        <option ng-repeat="e in getEmployees()" value="<% e.id %>"><% e.name %></option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="filter(1)" ng-disabled="loading.search || form.warehouses.length == 0">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Lọc
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Số đơn</th>
                                <th>Nhà cung cấp</th>
                                <th>Ngôn ngữ</th>
                                <th>Mẫu</th>
                                <th>File báo giá</th>
                                <th>File hỏi hàng</th>
                                <th>Nội dung</th>
                                <th>Người gửi</th>
                                <th>Ngày gửi</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-if="loading.search">
                                <td colspan="9" class="text-center"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && data && !data.length">
                                <td colspan="9" class="text-center"> Chưa có dữ liệu</td>
                            </tr>
                            <tr ng-repeat-start="item in data" ng-if="!loading.search">
                                <td rowspan="<% item.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                <td rowspan="<% item.rowspan %>"  class="text-center v-align-middle" ng-bind-html="trustAsHtml(item.order_summary2_id)"></td>
                                <td colspan="9" class="p-0"></td>
                            </tr>
                            <tr ng-repeat="detail in item.details" ng-if="!loading.search">
                                <td  class="text-center v-align-middle" ng-bind-html="trustAsHtml(detail.supplier_id)"></td>
                                <td class="text-center v-align-middle"><% detail.lang %></td>
                                <td class="text-center v-align-middle"><% detail.export_type %></td>
                                <td ng-bind-html="trustAsHtml(detail.path_excel)"></td>
                                <td ng-bind-html="trustAsHtml(detail.attachment)"></td>
                                <td class=""><% detail.note %></td>
                                <td class="text-center v-align-middle"><% detail.created_by %></td>
                                <td class="text-center v-align-middle"><% detail.created_at_format %></td>
                                <td>
                                    <button class="btn btn-primary" type="button" ng-click="addFile(detail)"
                                            ng-if="detail.can_up_file">
                                        <i class="fa fa-plus-circle"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr ng-repeat-end ng-if="!loading.search"></tr>

                            </tbody>
                        </table>
                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="addFileModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="uploadFile">
                @method('POST')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thêm file đính kèm</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">File</label>
                                <input class="form-control" type="file" accept="*" id="file">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading.addFile"><i
                                    class="fa fa-save"></i> Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading.addFile"><i
                                    class="fa fa-remove"></i> Hủy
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
{{--    @include('partials.classes.warehouse.WarehouseReport')--}}
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('orderInfo', function ($scope) {
            $scope.form = {};
            $scope.companies = @json($companies);
            $scope.departments = @json($departments);
            $scope.employees = @json($employees);

            @include('warehouse.warehouse_reports.js')

            $scope.type = "{{$type}}";
            $scope.filter = function(page = 1) {
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                $scope.loading.addFile = false;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('orderSummaryInfo.getData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        type: $scope.type,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        draw: draw
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.data = response.data.data;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                        } else {
                            $scope.data = [];
                            $scope.total_items = 0;
                            $scope.current.page = 1;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }
            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };
            $scope.filter(1);
            $scope.order_id = null;
            $scope.addFile = function (detail) {
                $scope.order_id = detail.id;
                $("#addFileModal").modal('show');
                $("#file").val('');

                console.log($scope.order_id);
                $scope.$applyAsync();
            }

            $('#uploadFile').submit(function (e) {
                e.preventDefault();
                var formData = new FormData();
                var file = $('#file').prop('files')[0];
                formData.append('file', file);
                var url = "/admin/orders/order-summary-infos/" + $scope.order_id + "/upload-file";

                if(! file) {
                    toastr.warning('Vui lòng nhập file');
                    return;
                }

                $scope.loading.addFile = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    contentType : false,
                    processData : false,
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            $('#addFileModal').modal('hide');
                            toastr.success('Thêm file đính kèm thành công');
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }

                        $scope.filter(1);
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading.addFile = false;
                        $scope.$applyAsync();
                    }
                });



            })

            $scope.getEmployees = function() {
                return $scope.employees.filter(e => e.company_id == {{auth()->user()->info->company->id}});
            }
        })
    </script>
@endsection
