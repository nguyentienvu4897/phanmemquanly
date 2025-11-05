@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
    href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #revenue-by-customer-list_filter {
        display: none;
    }
</style>
@include('analytics.partials.css')
@endsection

@section('title')
Doanh thu theo khách hàng
@endsection

@section('content')
<div ng-controller="Analytic">
    <div class="row mb-3">
        <div class="col-md-3">
            <input class="form-control" type="text" id="daterange" placeholder="Chọn khoảng thời gian"/>
        </div>
        <div class="col-md-3">
            <select class="form-control select2" ng-model="filter.type" ng-change="reloadData()">
                <option value=''>Lọc theo đối tượng</option>
                <option value='1'>Cá nhân</option>
                <option value='2'>Tổ chức</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-control select2" ng-model="filter.group" ng-change="reloadData()">
                <option value=''>Lọc theo nhóm</option>
                <option ng-repeat="g in groups" ng-value="g.id"><% g.name %></option>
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
                    <div id="revenue-by-customer-chart" class="mb-2" style="height:400px"></div>
                </div>
            </div>
            <div class="card mb-60">
                <div class="card-block">
                    <table class="table table-hover table-condensed table-bordered table-head-border"
                        id="revenue-by-customer-list">
                        <thead>
                            <tr>
                                <th>Tên khách hàng</th>
                                <th>Mã khách hàng</th>
                                <th>Email</th>
                                <th>Số điện thoại</th>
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
        <div></div>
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

    <div class="modal fade" id="employee-list" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Danh sách người báo giá</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div ng-if="loading_employee">
                        <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                    </div>
                    <div ng-if="!loading_employee && employees && !employees.length">
                        Không có dữ liệu
                    </div>
                    <div ng-if="!loading_employee && employees && employees.length">
                        <table class="table table-bordered no-more-tables table-head-border hover">
                            <thead>
                                <tr>
                                    <th class="text-center v-align-middle">STT</th>
                                    <th class="text-center v-align-middle">Tên nhân viên</th>
                                    <th class="text-center v-align-middle">Số điện thoại</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat="employee in employees">
                                    <td class="text-center v-align-middle"><% $index + 1 %></td>
                                    <td class="text-center v-align-middle"><% employee.info.fullname %></td>
                                    <td class="text-center v-align-middle"><% employee.info.telephone %></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">
                        <i class="fa fa-remove"></i>   Đóng
                    </button>
                </div>
            </div>
            <!-- /.modal-content -->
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
            type: '',
            group: ''
        };
        $scope.groups = @json($groups);

        $scope.reloadData = function() {
            if (datatable) datatable.draw();
        }

        function getParams() {
            return {
                startDate: $scope.startDate,
                endDate: $scope.endDate,
                type: $scope.filter.type,
                group: $scope.filter.group,
            };
        }

        $scope.exportExcel = function() {
            window.location = "{{ route('revenueByCustomer.exportExcel') }}?" +
                $.param(getParams());
        }

        $scope.exportPDF = function() {
            window.location = "{{ route('revenueByCustomer.exportPDF') }}?" +
                $.param(getParams());
        }

        function drawChart(data) {
            Highcharts.chart('revenue-by-customer-chart', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Biểu đồ doanh thu theo khách hàng'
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
                        name: "Khách hàng",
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
                    name: val.name + " - " + val.code,
                    y: parseNumberString(val.tong_gt_bao_gia)
                }
            });
        }

        function getSummary() {
            $scope.loading = true;
            $scope.$applyAsync();
            $.ajax({
                type: 'GET',
                url: "{{ route('revenueByCustomer.summary') }}",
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

            var tableElement = $('#revenue-by-customer-list');
            datatable = tableElement.DataTable({
                responsive: true,
                processing: true,
                serverSide: true,
                order: [],
                ajax: {
                    url: "{!! route('revenueByCustomer.searchData') !!}",
                    data: function(d) {
                        d.startDate = $scope.startDate;
                        d.endDate = $scope.endDate;
                        d.type = $scope.filter.type;
                        d.group = $scope.filter.group;
                    }
                },
                language: i18nDataTable,
                columns: [
                    { data: 'name' },
                    { data: 'code' },
                    { data: 'email' },
                    { data: 'mobile' },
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

        $(document).on('click', '.sl-bao-gia', function() {
            let customer_id = $(this).data('customer');
            $scope.loading_employee = true;
            $('#employee-list').modal('show');
            $.ajax({
                type: 'GET',
                url: "/admin/analytics/revenue_by_customer/" + customer_id + "/employees",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: getParams(),
                success: function(response) {
					$scope.employees = response.data;
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading_employee = false;
					$scope.$applyAsync();
                }
            });
        })

        const config = { attributes: true, childList: true, subtree: true };

        const callback = function(mutationsList, observer) {
            calculateFooterWidth();
        };

        const observer = new MutationObserver(callback);

        observer.observe(document.getElementById('revenue-by-customer-list'), config);

        function calculateFooterWidth() {
            var div = document.querySelectorAll("#custom-footer > div");
            div.forEach(function(e, index) {
                // border 1 ở 2 phía
                e.style.width = $("#revenue-by-customer-list thead th").eq(index)[0].offsetWidth - 2 + "px";
            })
        }
    })
</script>
@endsection
