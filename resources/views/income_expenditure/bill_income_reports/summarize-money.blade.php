@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
{{--    <link rel="stylesheet" type="text/css"--}}
{{--          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">--}}
@endsection
@section('title')
    Tổng hợp tiền về ngân hàng.
@endsection

@section('content')
    <div ng-cloak>
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">

                        <table id="table-list">

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
{{--    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>--}}
{{--    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>--}}

    <script>
        let array_check_box = [];
        let currentParentId = null;

        let banks =  @json(\App\Model\Common\CompanyAccount::bank_for_select());
        banks = banks.map(b => {
            return {id: b.bank_id, name: b.bank_name}
        })
        let table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('bill_income_report.searchSummarizeMoneyData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', orderable: false, title: "Số báo có"},
                {data: 'date_accounting', orderable: true, title: "Ngày hạch toán"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'customer', orderable: false, title: "Khách hàng"},
                {data: 'note', orderable: false, title: "Diễn giải"},
                {data: 'bank', orderable: true, title: "Ngân hàng"},
                {data: 'account_number', orderable: false, title: "STK ngân hàng"},
                {data: 'money_exchange', orderable: true, title: "Số tiền"},
                {data: 'money_exchange_remain', orderable: true, title: "Số tiền chưa điều chỉnh"},
                {data: 'status', orderable: false, title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Điều chỉnh công nợ"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số báo có"},
                {
                    data: 'customer',
                    search_type: "select-ajax",
                    placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'note', search_type: 'text', placeholder: "Diễn giải",
                },
                {
                    data: 'bank',
                    search_type: 'text',
                    placeholder: "Ngân hàng"
                },
                {
                    data: 'account_number', search_type: 'text', placeholder: "STK ngân hàng",
                },
                {data: 'money_from', search_type: "currency", placeholder: "Số tiền từ"},
                {data: 'money_to', search_type: "currency", placeholder: "Số tiền đến"},
                {
                    data: 'adjusted', search_type: 'select', placeholder: "Lọc phiếu",
                    column_data: [
                        {'id': 1, 'name': 'Đã điều chỉnh hết công nợ'},
                        {'id': 2, 'name': 'Chưa điều chỉnh hết công nợ'}
                    ]
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
            ],
            search_by_time: true,
            create_link: '#',
            create_title: 'Tạo mới điều chỉnh công nợ',
            drawCallback: function () {
                $('.bill_income_report_detail').each(function () {
                    if (array_check_box.includes($(this).data('id'))) {
                        $(this).prop('checked', true);
                        currentParentId = $(this).data('parent-id');
                    }
                })
            },
            scrollX: true,

        }).datatable;

        $(document).ready(function () {
            $(document).on('click', '.btn-add', function () {
                let ids = [];
                $('.bill_income_report_detail').each(function () {
                    if ($(this).is(":checked")) {
                        ids.push($(this).data('id'));
                    }
                })
                if (ids.length) {
                    window.open(`{{route('bill_adjust_dept_request.create')}}?bill_income_report_detail_ids=[${ids.toString()}]`, '_blank');
                } else {
                    toastr.warning('Vui lòng chọn ít nhất một chi tiết báo có.');
                }
            })

            // let currentParentId = null;
            $(document).on('change', '.bill_income_report_detail', function () {
                if ($(this).is(":checked")) {
                    if (!array_check_box.includes($(this).data('id'))) {
                        array_check_box.push($(this).data('id'));
                    }

                    if (!currentParentId) currentParentId = $(this).data('parent-id')
                    if (currentParentId !== $(this).data('parent-id')) {
                        removeItem(array_check_box, $(this).data('id'));
                        toastr.warning('Không thể chọn 2 phiếu báo có khác nhau!');
                        $(this).prop('checked', false);
                    }

                } else {
                    removeItem(array_check_box, $(this).data('id'));

                    let ids = [];
                    $('.bill_income_report_detail').each(function () {
                        if ($(this).is(":checked")) {
                            ids.push($(this).data('id'));
                        }
                    })
                    if (!ids.length) {
                        currentParentId = null;
                    }
                }
            })

            function removeItem(array, item){
                for(var i in array){
                    if(array[i] == item){
                        array.splice(i,1);
                        break;
                    }
                }
            }

        })
    </script>
    @include('partials.confirm')
@endsection
