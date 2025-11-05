@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
@endsection
@section('title')
    Duyệt hiệu lực hợp đồng dự án
@endsection
@section('content')
    <div ng-controller="ContractShow">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin chung</h4>
                        <div class="ml-auto">
                            <% form.creator %> - <% form.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số hợp đồng</label>
                                    <div class="input-group margin-bottom-10">
                                        <input type="text" class="form-control" placeholder="Báo giá..." value="{{ $project_contract->code }}"
                                               disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng </label>
                                    <input class="form-control" type="text" value="{{ $project_contract->customer_name }}" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        @if($project_contract->contract_type == 1)
                        <div class="row">
                            @include('sale.project_analysis.accounting.index', ['object_name' => 'form.accounting', 'is_preview' => true])
                        </div>
                        @else
                        <div class="row">
                            @include('partials.sale.support_accounting.index', ['object_name' => 'form.accounting', 'is_preview' => true])
                        </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h4>Lịch sử duyệt</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>Tài khoản</th>
                                <th>Nội dung</th>
                                <th>Hành động</th>
                                <th>Thời gian</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="l in form.log_approves">
                                <td>
                                    <% l.employee_create.info.department.code %> - <%l.employee_create.info.fullname %>
                                </td>
                                <td>
                                    <% l.note %>
                                </td>
                                <td>
                                    <% l.type %>
                                </td>
                                <td>
                                    <% l.created_date %>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    <br>
                </div>

                <div class="card" ng-if="form.approve_comment">
                    <div class="card-header">
                        <h4>Ghi chú của người duyệt</h4>
                    </div>
                    <div class="card-block" ng-cloak>
                        <div class="form-group">
                    <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment" disabled>
                    </textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Ghi chú duyệt</label>
                    <textarea class="text-editor form-control" rows="3" ng-model="form.approve_comment">

                    </textarea>
                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                        <strong><% errors.comment[0] %></strong>
                    </span>
                </div>
            </div>
        </div>

        <div class="text-right">
            @if ($project_contract->canApprove())
                <button type="button" class="btn btn-success btn-cons"
                        ng-click="submitData('accept')" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Duyệt hiệu lực
                </button>
                <button type="button" class="btn btn-danger btn-cons"
                        ng-click="submitData()" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endIf
            <a href="{{ route('projectContracts.index') }}" class="btn btn-default btn-cons">
                <i class="fa fa-remove"></i> Đóng
            </a>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ProjectContract')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.loading = {};
            $scope.form = new ProjectContract(@json($data), 'show', $scope);
            $scope.isPreview = true;
            $scope.form.accounting = @json($support_accounting);
            $scope.form.log_approves = @json($data['log_approves']);
            $scope.submitData = function (type) {
                let status = 4;
                let dataSubmit = {
                    _token: "{{ csrf_token() }}",
                    status: status,
                    comment: $scope.form.approve_comment
                };

                if (type === 'accept') {
                    dataSubmit.status = 6;
                    let accountingData = $scope.form.accounting.submit_data;
                    $scope.errors = $scope.form.accounting.validateBeforeSubmit(accountingData, $scope.isBigBoss)
                    if ($scope.errors === false || Object.keys($scope.errors).length !== 0
                        || ($scope.errors.department_request && Object.keys($scope.errors.department_request).length !== 0)) {
                        return false;
                    }
                    dataSubmit = {...dataSubmit, ...accountingData}
                }

                $scope.loading.submit = true;
                $scope.errors = {};

                var url = "{{ route('projectContracts.approve', $project_contract->id) }}";
                $.post(url, dataSubmit, function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('projectContracts.index') }}?type=approved&contract_type={{$project_contract->contract_type}}";
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                    $scope.loading.submit = false;
                    $scope.$apply();
                })
            }
        });
        $(document).on('click', '.nav-quotation-detail .nav-link', function () {
            let href = $(this).attr('href');
            if ($(`${href} .nav-item`).length) {
                $(`${href} .nav-link:first`).addClass('active')
                $(`${href} .tab-pane:first`).addClass('active')
            }
        })
    </script>
@endsection
