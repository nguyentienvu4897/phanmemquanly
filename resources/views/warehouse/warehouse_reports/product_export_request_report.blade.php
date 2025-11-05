@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Báo cáo danh sách khách hàng cần liên hệ chăm sóc
@endsection

@section('content')
    <div class="row" ng-controller="productExportRequest">
        <div class="col-lg-12">
            <div class="text-right">

            </div>
            <div class="card">
                <div class="card-block">
                    <div class="row mb-1">
                    </div>
                    <table id="table-list">

                    </table>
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
    <script>
        app.controller('productExportRequest', function ($scope, $http, $sce, $rootScope) {
            $scope.search = {};
            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('productExportRequest.searchDataReportProductExportRequest') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'approved_time', title: "Ngày xuất hàng"},
                    {data: 'code', orderable: false, title: "Số PYCXH"},
                    {data: 'contract_code', orderable: false, title: "Số hợp đồng"},
                    {data: 'product_name', title: "Tên hàng hóa"},
                    {data: 'product_code', title: "Mã hàng hóa"},
                    {data: 'exported_qty', orderable: false, title: "Số lượng"},
                    {data: 'customer_name', orderable: false, title: "Tên khách hàng"},
                    {data: 'delivery_place', title: "Địa chỉ giao hàng"},
                    {data: 'contract_employee_create', title: "NVKD"},
                    {data: 'customer_contact_name', title: "Người liên hệ"},
                    {data: 'customer_contact_phone', orderable: false, title: "SĐT người liên hệ"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số PYCXH"},
                    {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'product_name', search_type: "text", placeholder: "Tên hoặc mã hàng hóa"},
                    {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                    {data: 'phone', search_type: "text", placeholder: "SĐT người liên hệ"},
                    {
                        data: 'product_type', search_type: "select", placeholder: "Loại hàng hóa",
                        column_data: PRODUCT_TYPES
                    },
                    {
                        data: 'province', search_type: "select", placeholder: "Tỉnh/TP",
                        column_data: @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get())
                    },
                    {
                        data: 'customer_group', search_type: "select", placeholder: "Nhóm khách hàng",
                        column_data: @json(\App\Model\Sale\CustomerGroup::getForSelect())
                    },
                    // {
                    //     data: 'contract_department_create', search_type: "select", placeholder: "Phòng ban",
                    //     column_data: @json(\App\Model\Common\Department::getForSelect(true))
                    // },
                    {
                        data: 'contract_employee_create', search_type: "select", placeholder: "NVKD",
                        column_data: EMPLOYEES
                    },
                ],
                search_by_info: true,
                search_by_time: true,
                is_big_boss: @json(Auth::user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty')),
                print_link: "{{ route('productExportRequest.reportProductExportRequest.print') }}",
                // export_link: "{{ route('productExportRequest.reportProductExportRequest.export') }}",
                export_link: "javascript:void(0)",
            }).datatable;

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                let pageInfo = datatable.page.info();
                let totalPages = pageInfo.pages;
                // const startDate = new Date($scope.form.startDate);
                // const endDate = new Date($scope.form.endDate);
                // const threeMonthsLater = new Date(startDate);
                // threeMonthsLater.setMonth(threeMonthsLater.getMonth() + 3);

                // if (endDate < threeMonthsLater) {
                //     window.location.href = $(this).attr('href') + "?" + $.param($scope.search);
                // } else {
                //     toastr.warning('Khoảng thời gian không được quá 3 tháng');
                // }
                if (totalPages > 100) {
                    toastr.warning('Giới hạn xuất không được quá 100 trang');
                } else {
                    window.location.href = '{{ route('productExportRequest.reportProductExportRequest.export') }}' + "?" + $.param($scope.search);
                }

            })

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                let pageInfo = datatable.page.info();
                let totalPages = pageInfo.pages;

                // const startDate = new Date($scope.form.startDate);
                // const endDate = new Date($scope.form.endDate);
                // const threeMonthsLater = new Date(startDate);
                // threeMonthsLater.setMonth(threeMonthsLater.getMonth() + 3);

                // if (endDate < threeMonthsLater) {
                //     window.open($(this).attr('href') + "?" + $.param($scope.search), '_blank');
                // } else {
                //     toastr.warning('Khoảng thời gian không được quá 3 tháng');
                // }
                if (totalPages > 100) {
                    toastr.warning('Giới hạn in không được quá 100 trang');
                } else {
                    window.open($(this).attr('href') + "?" + $.param($scope.search), '_blank');
                }

            })
        })

    </script>
@endsection
