@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
    href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #revenue-by-employee-list_filter {
        display: none;
    }
</style>
@include('analytics.partials.css')
@endsection

@section('title')
Doanh thu theo nhân viên
@endsection

@section('content')
<div ng-controller="Analytic">
    <div class="row mb-3">
        <div class="col-md-3">
            <input class="form-control" type="text" id="daterange" placeholder="Chọn khoảng thời gian"/>
        </div>
        <div class="col-md-3">
            <select class="form-control select2" ng-model="filter.department" ng-change="filter.employee = ''; reloadData()">
                <option value=''>Lọc theo phòng ban</option>
                <option ng-repeat="d in departments" ng-value="d.id"><% d.name %></option>
            </select>
        </div>
        <!-- <div class="col-md-3">
            <select class="form-control select2" ng-model="filter.role" ng-change="reloadData()">
                <option value=''>Lọc theo chức vụ</option>
                <option ng-repeat="r in roles" ng-value="r.id"><% r.name %></option>
            </select>
        </div> -->
        <div class="col-md-3">
            <select class="form-control select2" ng-model="filter.employee" ng-change="reloadData()">
                <option value=''>Lọc theo nhân viên</option>
                <option ng-repeat="e in employees[filter.department]" ng-value="e.account.id"><% e.fullname %></option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-white h-100" ng-click="exportExcel()"><i class="fa fa-download"></i> Xuất Excel</button>
            <button class="btn btn-white h-100" ng-click="exportPDF()"><i class="fa fa-download"></i> Xuất PDF</button>
        </div>

    </div>
    <div class="row" ng-cloak>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <div id="revenue-by-employee-chart" class="mb-2" style="height:400px"></div>
                </div>
            </div>
            <div class="card mb-60">
                <div class="card-block">
                    <table class="table table-hover table-condensed table-bordered table-head-border"
                        id="revenue-by-employee-list">
                        <thead>
                            <tr>
                                <th>Tên nhân viên</th>
                                <th>Email</th>
                                <th>SL báo giá</th>
                                <th>Tổng giá trị báo giá</th>
                                <th>Tổng giảm giá</th>
                                <th>Tổng Doanh số vượt trội</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div id="custom-footer">
        <div class="d-flex align-items-center justify-content-start">Tổng</div>
        <div></div>
        <div class="d-flex align-items-center">
            <span ng-if="!loading && summary"><% summary.sl_bao_gia %></span>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        </div>
        <div class="d-flex align-items-center">
            <span ng-if="!loading && summary"><% summary.tong_gt_bao_gia %></span>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        </div>
        <div class="d-flex align-items-center">
            <span ng-if="!loading && summary"><% summary.tong_giam_gia %></span>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        </div>
        <div class="d-flex align-items-center">
            <span ng-if="!loading && summary"><% summary.tong_gui_gia %></span>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
        </div>
	</div>
</div>
@endsection

@section('script')
<script src="{{ asset('js/yield-js/highcharts.js') }}"></script>
<script src="{{ asset('js/yield-js/data.js') }}"></script>
<script src="{{ asset('js/yield-js/drilldown.js') }}"></script>
<script src="{{ asset('js/yield-js/exporting.js') }}"></script>
<script src="{{ asset('js/yield-js//export-data.js') }}"></script>
<script src="{{ asset('js/yield-js//accessibility.js') }}"></script>
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    app.controller('Analytic', function ($scope, $http) {
        var datatable;
        $scope.filter = {
            department: '',
            role: '',
            employee: ''
        };
        $scope.departments = @json($departments);
        $scope.roles = @json($roles);
        $scope.employees = $scope.departments.reduce(function(acc, cur) {
            acc[cur.id] = cur.members;
            acc[''] = acc[''].concat(cur.members);
            return acc;
        }, {'' : []})

        $scope.reloadData = function() {
            if (datatable) datatable.draw();
        }

        function getParams() {
            return {
                startDate: $scope.startDate,
                endDate: $scope.endDate,
                department: $scope.filter.department,
                role: $scope.filter.role,
                employee: $scope.filter.employee,
            }
        }

        $scope.exportExcel = function() {
            window.location = "{{ route('revenueByEmployee.exportExcel') }}?" +
                $.param(getParams());
        }

        $scope.exportPDF = function() {
            window.location = "{{ route('revenueByEmployee.exportPDF') }}?" +
                $.param(getParams());
        }

        function drawChart(data) {
            Highcharts.chart('revenue-by-employee-chart', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Biểu đồ doanh thu theo nhân viên'
                },
                accessibility: {
                    announceNewData: {
                        enabled: true
                    }
                },
                xAxis: {
                    type: 'category'
                },
                yAxis: {
                    title: {
                        text: 'Doanh thu'
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    series: {
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true
                        }
                    },
                    column: {
                        maxPointWidth: 80
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:11px">{series.name}</span><br>',
                    pointFormat: '<span>{point.name}</span>: <b>{point.y}đ</b><br/>'
                },
                series: [
                    {
                        name: "Nhân viên",
                        data: data
                    }
                ],
                credits: {
                    enabled: false
                },
                yAxis: {
                    labels: {
                        formatter: function() {
                            if (this.value < 1000000) return this.value;
                            return Math.round(this.value / 1000000) + 'TR';
                        }
                    },
                    title: {
                        text: "Doanh thu"
                    }
                }
            });
        }

        function processData(data) {
            if (!data) return [];
            return data.map(function(val) {
                return {
                    name: val.name,
                    y: parseNumberString(val.tong_gt_bao_gia)
                }
            });
        }

        function getSummary() {
            $scope.loading = true;
            $scope.$applyAsync();
            $.ajax({
                type: 'GET',
                url: "{{ route('revenueByEmployee.summary') }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: getParams(),
                success: function(response) {
					$scope.summary = response.data;
					$scope.loading = false;
					$scope.$applyAsync();
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                }
            });
        }

        $(document).ready(function () {
            $scope.startDate = moment().startOf('month').format('YYYY-MM-DD');
            $scope.endDate = moment().endOf('month').format('YYYY-MM-DD');
            $('#daterange').daterangepicker({
                startDate: moment().startOf('month'),
                endDate: moment().endOf('month'),
                locale: {
                    format: 'DD/MM/YYYY'
                }
            });
            $('#daterange').on('apply.daterangepicker', function(ev, picker) {
                $scope.startDate = picker.startDate.format('YYYY-MM-DD');
                $scope.endDate = picker.endDate.format('YYYY-MM-DD');
                if (datatable) datatable.draw();
            });

            var tableElement = $('#revenue-by-employee-list');
            datatable = tableElement.DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    url: "{!! route('revenueByEmployee.searchData') !!}",
                    data: function(d) {
                        d.startDate = $scope.startDate;
                        d.endDate = $scope.endDate;
                        d.department = $scope.filter.department;
                        d.role = $scope.filter.role;
                        d.employee = $scope.filter.employee;
                    }
                },
                language: i18nDataTable,
                columns: [
                    { data: 'name' },
                    { data: 'email' },
                    { data: 'sl_bao_gia' },
                    { data: 'tong_gt_bao_gia' },
                    { data: 'tong_giam_gia' },
                    { data: 'tong_gui_gia' }
                ],
                drawCallback: function() {
                    drawChart(processData(datatable.rows().data().toArray()));
                    getSummary();
                }
            });
        })

        const config = { attributes: true, childList: true, subtree: true };

        const callback = function(mutationsList, observer) {
            calculateFooterWidth();
        };

        const observer = new MutationObserver(callback);

        observer.observe(document.getElementById('revenue-by-employee-list'), config);

        function calculateFooterWidth() {
            var div = document.querySelectorAll("#custom-footer div");
            div.forEach(function(e, index) {
                // border 1 ở 2 phía
                e.style.width = $("#revenue-by-employee-list thead th").eq(index)[0].offsetWidth - 2 + "px";
            })
        }
    })
</script>
@endsection
