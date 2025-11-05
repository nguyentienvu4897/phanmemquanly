@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Duyệt phiếu giao việc bảo hành
@endsection

@section('content')
    <style>
        .employee-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .employee-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
    </style>
    <div class="row" ng-controller="warrantyWorkShow">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin khách hàng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Trạng thái: {!! $warranty_work->status_label !!}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Khách hàng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                           value="{{ $warranty_work->customer_name }}" disabled>
                                    <span class="input-group-btn">
                                </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại liên hệ</label>
                                <input class="form-control" type="text" value="{{ $warranty_work->customer_mobile }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control" type="text" value="{{ $warranty_work->customer_address }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Nội dung yêu cầu</label>
                            <textarea class="form-control" rows="5" readonly>{!! $warranty_work->description !!}</textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Ghi chú</label>
                            <textarea class="form-control" rows="5" readonly>{!! $warranty_work->note !!}</textarea>
                        </div>
                        @if($warranty_work->description_problem)
                        <div class="col-md-12">
                            <label class="form-label">Mô tả hiện tượng</label>
                            <textarea class="form-control" rows="5" readonly>{!! $warranty_work->description_problem !!}</textarea>
                        </div>
                        @endif
                        @if($warranty_work->reason)
                        <div class="col-md-12">
                            <label class="form-label">Phân tích nguyên nhân</label>
                            <textarea class="form-control" rows="5" readonly>{!! $warranty_work->reason !!}</textarea>
                        </div>
                        @endif

                        <div class="col-md-12">
                            <label class="form-label">Nhân viên phụ trách</label>
                            <div class="p-2 employee-area d-flex flex-wrap align-items-center">
                                @foreach($warranty_work->employees as $employee)
                                <div class="m-1 employee-item px-2 py-1">
                                    <a class="text-light" href="#">{{ $employee->info->fullname }} - {{ $employee->info->code }}</a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Trưởng nhóm</label>
                            <span class="text-danger">(*)</span>
                            <select class="form-control select2" ng-model="form.leader_id" disabled>
                                <option value="">Chọn trưởng nhóm</option>
                                <option ng-repeat="e in form.employees" value="<% e.id %>" ng-selected="e.id == form.leader_id">
                                    <% e.name || e.fullname %> - <% e.code %>
                                </option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Thời gian yêu cầu</label>
                            <input class="form-control date" readonly type="text" value="{{ $warranty_work->request_time }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                            <tr>
                                <th style="width: 60px">STT</th>
                                <th style="width: 350px">Bộ</th>
                                <th style="width: 350px">Tên hàng</th>
                                <th>Mã hàng hóa</th>
                                <th>Model</th>
                                <th>Serial</th>
                                <th>Số HĐ</th>
                                <th>Ngày bàn giao</th>
                                <th>Thời gian BH của SP (ngày)</th>
                                <th>Ngày hết hạn bảo hành</th>
                            </tr>
                        </thead>
                        <!--  ui-sortable ng-model="quotation.quotation_products"> -->
                        <tbody >
                            <tr ng-repeat-start="product in form.products track by $index" ng-init="pi = $index">
                                <td class="text-center v-align-middle" rowspan="<% product.recipe_products.length %>"><% pi + 1 %></td>
                                <td class="v-align-middle" rowspan="<% product.recipe_products.length %>"><% product.base_product_name %></td>
                                <td><% product.recipe_products[0].product_name %></td>
                                <td><% product.recipe_products[0].product_code %></td>
                                <td><% product.recipe_products[0].model_name %></td>
                                <td><% product.recipe_products[0].serial_number %></td>
                                <td><% product.recipe_products[0].contract_code %></td>
                                <td><% product.recipe_products[0].handover_date %></td>
                                <td><% product.recipe_products[0].guarantee_day %></td>
                                <td><% product.recipe_products[0].guarantee_date_expired %></td>
                            </tr>
                            <tr ng-repeat="recipe_product in product.recipe_products track by $index" ng-if="$index > 0">
                                <td><% recipe_product.product_name %></td>
                                <td><% recipe_product.product_code %></td>
                                <td><% recipe_product.model_name %></td>
                                <td><% recipe_product.serial_number %></td>
                                <td><% recipe_product.contract_code %></td>
                                <td><% recipe_product.handover_date %></td>
                                <td><% recipe_product.guarantee_day %></td>
                                <td><% recipe_product.guarantee_date_expired %></td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="text-right">
                @if(\Auth::user()->isRole('Chăm sóc khách hàng') && ($warranty_work->status == 2 || $warranty_work->status == 4))
                    <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Phê duyệt
                    </button>
                    <button type="button" class="btn btn-danger btn-cons" ng-click="submitData(4)" ng-disabled="loading">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Từ chối
                    </button>
                @endif
                <a href="{{ route('warrantyWork.index') }}" class="btn btn-default btn-cons">
                     Quay lại
                </a>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script>
        app.controller('warrantyWorkShow', function($scope, $http, $location) {
            $scope.loading = false;
            $scope.form = @json($warranty_work);
            $scope.form.products = @json($products);
            $scope.form.employees = @json($employees);

            $scope.submitData = function (status) {

                $scope.loading = true;
                $scope.errors = {};

                let dataSubmit = {
                    status: status,
                    // comment: $scope.form.approve_comment
                };

                var url = "{{ route('warrantyWork.approve', $warranty_work->id) }}";

                $.ajax({
                    type: 'PUT',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: dataSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('warrantyWork.index') }}";
                            toastr.success('Phê duyệt thành công.');
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                        $scope.loading = false;
                        $scope.$apply();
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                    }
                });
            }
        })
    </script>
@endsection
