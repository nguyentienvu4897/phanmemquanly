@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Biên bản sửa chữa bào hành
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
    <div class="row" ng-controller="warrantyReportShow">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin khách hàng</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class="form-label">Trạng thái: {!! $warranty_report->status_label !!}</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Khách hàng</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Khách hàng..."
                                           value="{{ $warranty_report->customer_name }}" disabled>
                                    <span class="input-group-btn">
                                </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Số điện thoại liên hệ</label>
                                <input class="form-control" type="text" value="{{ $warranty_report->customer_mobile }}" readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <input class="form-control" type="text" value="{{ $warranty_report->customer_address }}" readonly>
                            </div>
                        </div>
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
                        @if(count($warranty_report->attachments))
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>File đính kèm: </label>
                                    <div class="d-flex">
                                        @foreach($warranty_report->attachments as $attachment)
                                            <div class="document-item">
                                                <a href="{{ $attachment->path }}" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="{{ $attachment->path }}" target="_blank" class="mt-1 text-ellipsis" title="{{ $attachment->name }}">
                                                    {{ $attachment->name }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h4>Chi tiết hàng hóa</h4>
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
                                <th></th>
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
                                <td>
                                    <i class="fa fa-plus red-colors" ng-click="addReportProduct(product.recipe_products[0])"></i>
                                </td>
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
                                <td>
                                    <i class="fa fa-plus red-colors" ng-click="addReportProduct(recipe_product)"></i>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                            <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Chi phí</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12 p-b-15">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Loại chi phí</th>
                                    <th>Số lượng <span class="text-danger">(*)</span></th>
                                    <th>Đơn giá <span class="text-danger">(*)</span></th>
                                    <th>Thành tiền</th>
                                    <th>Ghi chú</th>
                                    <th>Đính kèm</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="cost in form.costs">
                                    <td><% $index + 1 %></td>
                                    <td>
                                        <select class="form-control select2-dynamic" ng-model="cost.cost_id" disabled>
                                            <option value="">Chọn chi phí</option>
                                            <option ng-repeat="t in cost.available_types" ng-value="t.id" ng-selected="cost.cost_id == t.id">
                                                <% t.name %>
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.quantity" readonly>
                                    </td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.price" readonly>
                                    </td>
                                    <td><% formatCurrency(cost.total_price) %></td>
                                    <td>
                                        <input class="form-control" type="text" ng-model="cost.note" readonly>
                                    </td>
                                    <td>
                                        @include('partials.upload_files.v2.form', ['object_name' => 'cost', 'field_name' => 'attachments'])
                                    </td>
                                </tr>
                                <tr ng-if="!form.costs.length">
                                    <td colspan="8">Không có chi phí</td>
                                </tr>
                                <tr ng-if="form.costs.length">
                                    <td colspan="3"></td>
                                    <td>Tổng</td>
                                    <td><% formatCurrency(totalCost()) %></td>
                                    <td colspan="3"></td>
                                </tr>
                                </tbody>
                            </table>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['costs'][0] %></strong>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="text-right">
                @if(\Auth::user()->isRole('Chăm sóc khách hàng') && ($warranty_report->status == 2 || $warranty_report->status == 4))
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
                <a href="{{ route('warrantyReport.index') }}" class="btn btn-default btn-cons">
                     Quay lại
                </a>
            </div>
        </div>
        @include('partials.modals.addWarrantyReportProduct')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    @include('partials.classes.customercare.WarrantyReportCost')
    <script>
        app.controller('warrantyReportShow', function($scope, $http, $location) {
            $scope.loading = false;
            $scope.form = @json($warranty_report);
            $scope.form.costs.forEach((cost, index) => {
                $scope.form.costs[index] = new WarrantyReportCost(cost, $scope);
            })
            $scope.form.products = @json($products);
            $scope.description_tmps = @json($descriptions);
            $scope.external_products_tmps = @json($warranty_report->externalProducts);

            // thay doi
            $scope.form.external_products = [];
            $scope.form.descriptions = $scope.description_tmps;
            $scope.disabled = true;
            

            for(let i = 0; i < $scope.form.products.length; i++) {
                for(let j = 0; j < $scope.form.products[i].recipe_products.length; j++) {
                    let external_products = $scope.external_products_tmps.filter(val=> val.warranty_work_product_id == $scope.form.products[i].recipe_products[j].external_id);
                    $scope.form.external_products.push({
                        warranty_work_product_id: $scope.form.products[i].recipe_products[j].external_id,
                        external_products: external_products
                    });

                }
            }

            $scope.current_external_product_index = 0;
            $scope.current_description_index = 0;

            console.log($scope.form.products);
            console.log($scope.form.descriptions);

            @include('customercare.warranty_reports.formJS')
            if ($scope.form.costs.length) {
                let used = [];
                $scope.form.costs.forEach(val => {
                    if (val.cost_id) used.push(val.cost_id);
                })
                const available_types = $scope.all_costs.filter(val => !arrayInclude(used, val.id));
                $scope.form.costs.forEach((c, i) => {
                    $scope.form.costs[i].available_types = available_types;
                    const cost = $scope.all_costs.find(a => a.id == c.cost_id)
                    $scope.form.costs[i].available_types.push(cost)
                })
            }
            $scope.submitData = function (status) {

                $scope.loading = true;
                $scope.errors = {};

                let dataSubmit = {
                    status: status,
                    // comment: $scope.form.approve_comment
                };

                var url = "{{ route('warrantyReport.approve', $warranty_report->id) }}";

                $.ajax({
                    type: 'PUT',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: dataSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('warrantyReport.index') }}";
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
