@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách kế hoạch bán hàng theo phòng ban
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="PlanSaleDepartment">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list"></table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="width: 35%">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Chọn in kế hoạch bán hàng của phòng</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <div class="border-checkbox-section">
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_total">
                                                <label class="border-checkbox-label m-0" for="print_total">In tổng hợp</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_detail">
                                                <label class="border-checkbox-label m-0" for="print_detail">In chi tiết</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_total_province">
                                                <label class="border-checkbox-label m-0" for="print_total_province">In tổng hợp theo thị trường</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_province">
                                                <label class="border-checkbox-label m-0" for="print_province">In chi tiết theo thị trường</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_total_month">
                                                <label class="border-checkbox-label m-0" for="print_total_month">In tổng hợp theo tháng</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_month">
                                                <label class="border-checkbox-label m-0" for="print_month">In chi tiết theo tháng</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                    <i class="fa fa-print"></i> IN
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('PlanSaleDepartment', function ($scope, $http) {
            $scope.search = {};

            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('plan_sale_department.searchData') !!}',
                    data: function(d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d._type = '{{ $_type }}';
                        $scope.search = d;
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        title: "STT"
                    },
                    {
                        data: 'code',
                        orderable: false,
                        title: "Số phiếu"
                    },
                    {
                        data: 'year',
                        orderable: false,
                        title: "Năm"
                    },
                    {
                        data: 'department_id',
                        orderable: false,
                        title: "Phòng ban"
                    },
                    {
                        data: 'total_quantity',
                        orderable: false,
                        title: "SL hợp đồng"
                    },
                    {
                        data: 'total_standard_sale',
                        orderable: false,
                        title: "DS tiêu chuẩn"
                    },
                    {
                        data: 'created_by',
                        orderable: false,
                        title: "Người lập"
                    },
                    {
                        data: 'created_at',
                        orderable: false,
                        title: "Ngày lập"
                    },
                    {
                        data: 'approved_by',
                        orderable: false,
                        title: "Người duyệt"
                    },
                    {
                        data: 'approved_time',
                        orderable: false,
                        title: "Ngày duyệt"
                    },
                    {
                        data: 'status',
                        orderable: false,
                        title: "Trạng thái"
                    },
                    {
                        data: 'action',
                        orderable: false,
                        title: "Hành động"
                    }
                ],
                search_columns: [{
                        data: 'company',
                        search_type: "select",
                        placeholder: "Công ty",
                        column_data: @json($company)
                    },
                    {
                        data: 'department',
                        search_type: "select",
                        placeholder: "Phòng ban",
                        column_data: @json($departments)
                    },

                    {
                        data: 'year',
                        search_type: "select",
                        placeholder: "Năm",
                        column_data: @json($years)
                    },
                    {
                        data: 'approved_by',
                        search_type: "select-ajax",
                        placeholder: "Người duyệt",
                        url: '{{ route('employee.searchEmployeeByKeyword') }}'
                    },
                    {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(App\Model\Plan\SalesDepartmentPlan::STATUSES)
                },
                ],
                search_by_info: false,
                search_by_time: false,
                create_link: "{{ route('plan_sale_department.create') }}",
                print_link_with_params: true,
                export_link_with_params: true,
            }).datatable;
            let popOverSettings = {
                placement: 'right',
                container: 'body',
                html: true,
                selector: '.product-name',
                trigger: 'hover',
                content: function() {
                    return $(this).next('.product-attributes').html();
                }
            }

            $('body').popover(popOverSettings);

            $(document).on('click', '.print-button2', function(event) {
                let url = "{{ route('plan_sale_department.printList') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{ route('plan_sale_department.exportList') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $scope.plan_id = 0;
            $(document).on('click', '.print-plan', function (event) {
                event.preventDefault();
                $scope.plan_id = $(this).data('id');
                console.log($scope.plan_id);
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handlePrint = function () {
                let url = "{{ route('plan_sale_department.print', ['id' => 'plan_id']) }}?";
                url = url.replace('plan_id', $scope.plan_id);

                if ($('#print_total').is(':checked')) {
                    url += '&print_type=total';
                    window.open(url, '_blank').focus();
                }

                if ($('#print_detail').is(':checked')) {
                    url += '&print_type=detail';
                    window.open(url, '_blank').focus();
                }

                if ($('#print_province').is(':checked')) {
                    url += '&print_type=province&expand=true';
                    window.open(url, '_blank').focus();
                }

                if ($('#print_month').is(':checked')) {
                    url += '&print_type=month&expand=true';
                    window.open(url, '_blank').focus();
                }

                if ($('#print_total_province').is(':checked')) {
                    url += '&print_type=province';
                    window.open(url, '_blank').focus();
                }

                if ($('#print_total_month').is(':checked')) {
                    url += '&print_type=month';
                    window.open(url, '_blank').focus();
                }
            }
        })
    </script>
    @include('partials.confirm')
@endsection
