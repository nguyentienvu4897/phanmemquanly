@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Cấu hình kỳ quyết toán công ty {{ $company->name }}
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('companies') }}
@endsection
@section('content')
    <div class="row" ng-controller="config">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">

                    <div ng-repeat="l in lists track by $index">
                        <div class="row pt-2">
                            <div class="col-md-6">
                                <div class="form-group custom-group">
                                    <label class="form-label">Năm</label>
                                    <select class="form-control" ng-select2 ng-model="l.year" ng-disabled="l.disabled">
                                        <option value="">Chọn năm</option>
                                        <option ng-repeat="year in years" ng-selected="l.year == year.id" ng-value="year.id"><% year.name %></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <button type="button" class="btn btn-danger" ng-click="removeConfig($index)">
                                    <i class="fa fa-trash-o"></i>
                                </button>
                            </div>
                        </div>
                        <div ng-repeat="d in l.details track by $index">
                            <h5 class="mb-3">Kỳ <% $index + 1 %></h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ngày bắt đầu</label>
                                        <input class="form-control date" data-year="<% l.year %>" type="text" ng-model="d.date_from" />
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="form-label">Ngày kết thúc</label>
                                        <input class="form-control date" data-year="<% l.year %>" type="text"  ng-model="d.date_to" />
                                    </div>
                                </div>
                                <div class="col-md-1" ng-if="$index != 0">
                                    <span class="text-danger" ng-click="l.removeDetail($index)">
                                        <i class="fa fa-remove"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-success mb-3" ng-click="l.addDetail()">
                            <i class="fa fa-plus"></i>
                            Thêm kì
                        </button>
                    </div>

                    <button type="button" class="btn btn-primary" ng-click="addConfig()">
                        <i class="fa fa-plus"></i>
                        Thêm năm
                    </button>
                    <div class="text-right">
                        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Lưu
                        </button>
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
    @include('partials.classes.common.ConfigSettlementPeriod')
    <script>
        // $(document).ready(function () {
        //     $.datetimepicker.setLocale('vi');
        //     $('body').on('focus', ".date-set-year", function () {
        //         let d = new Date();
        //         let year = $(this).data('year');
        //         d.setFullYear(year);
        //         $(this).datetimepicker({
        //             timepicker: false,
        //             format: 'd/m/Y',
        //             yearRange: '1920:' + year + '', defaultDate: d,
        //             // onGenerate: function (time, el) {
        //             //     if (!el[0].datepicker) el.datetimepicker('show');
        //             //     el[0].datepicker = true;
        //             // },
        //         });
        //     })
        // })

        app.controller('config', function ($scope, $http) {
            $scope.years = @json(\App\Model\Common\Company::getYears());
            $scope.lists = @json($lists).map(val => new ConfigSettlementPeriod(val, {scope: $scope}));
            $scope.loading = {};
            @include('common.companies.config_formjs');
            $scope.submit = function() {
                $scope.loading.submit = true;
                let data = $scope.lists.map(val => val.submit_data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('company.storeConfigSettlementPeriod') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        company_id: "{{$company->id}}",
                        data: data
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('company.list') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function() {
                        $scope.loading.submit = false;
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

        });

    </script>


    @include('partials.confirm')
@endsection
