@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách kế hoạch bán hàng theo năm - Công ty
@endsection
@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list"></table>
                    </div>
                </div>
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
        let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('plan_market_company.searchData') !!}',
                data: function(d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = '{{ $_type }}';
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
                    data: 'company_id',
                    orderable: false,
                    title: "Công ty"
                },
                {
                    data: 'total_order_quantity',
                    title: "SL Báo giá"
                },
                {
                    data: 'total_order_quantity_value',
                    title: "Giá trị báo giá"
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
                    data: 'company_id',
                    search_type: "select",
                    placeholder: "Công ty",
                    column_data: @json(\App\Model\Common\Company::getForSelect())
                },
                {
                    data: 'year',
                    search_type: "select",
                    placeholder: "Năm",
                    column_data: @json($years)
                },
                {
                    data: 'created_by',
                    search_type: "select",
                    placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approved_by',
                    search_type: "select-ajax",
                    placeholder: "Người duyệt",
                    url: '{{ route('employee.searchEmployeeByKeyword') }}'
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(App\Model\Plan\Market\MarketCompanyPlan::STATUSES)
                },
            ],
            search_by_time: false,
            create_link: "{{ route('plan_market_company.create') }}",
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
    </script>
    @include('partials.confirm')
@endsection
