@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #order_list_filter {
            display: none;
        }
    </style>
@endsection
@section('title')
    Quản lý yêu cầu đặt hàng ngoài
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
                url: "{!! route('inlandOrderRequest.searchData') !!}",
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false,title: "Số phiếu"},
                {data: 'created_at',title: "Ngày tạo"},
                {data: 'received_time',title: "Ngày nhận đơn"},
                {data: 'approved_time',title: "Ngày duyệt giá"},
                {data: 'created_by',title: "Người yêu cầu"},
                {data: 'department',orderable: false,title: "Phòng yêu cầu"},
                {data: 'approver',orderable: false,title: "Người duyệt giá"},
                {data: 'status',orderable: false,title: "Trạng thái"},
                {data: 'action',orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {
                    data: 'product', search_type: "text", placeholder: "Nhập mã hoặc tên hàng hóa..."
                },
                // {
                //     data: 'companies', search_type: "select", placeholder: "Công ty",
                //     column_data: @json(\App\Model\Common\Company::getForSelect())
                // },
                // {
                //     data: 'department', search_type: "select", placeholder: "Phòng ban",
                //     column_data: @json(\App\Model\Common\Department::getForSelect())
                // },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: [{id: 1, name: 'Đã duyệt'}, {id: 2, name: 'Chờ duyệt'}, {id: 3, name: 'Đang tạo'}, {id: 6, name: 'Chờ TP duyệt'}, {id: 4, name: 'Đang lập HĐ'}, {id: 5, name: 'Đã lập HĐ'}]
                },
            ],
            search_by_info: '{{$type}}' == 'all',
            is_big_boss: @json(Auth::user()->can('Xem đặt hàng mua ngoài theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem đặt hàng mua ngoài theo công ty')),
            is_manager: @json(Auth::user()->can('Xem đặt hàng mua ngoài theo phòng ban')),
            search_by_time: true,
            create_link: "{{ route('inlandOrderRequest.create') }}",
            export_link: "{{ route('inlandOrderRequest.export', ['type' => 'all']) }}",
            subject:"request-export"
        }).datatable;
        let popOverSettings = {
            placement: 'right',
            container: 'body',
            html: true,
            selector: '.product-name',
            trigger: 'hover',
            content: function () {
                return $(this).next('.product-attributes').html();
            }
        }

        $('body').popover(popOverSettings);

        $(document).on('click', 'a.cancel', function($event, confirm) {
            var self = this;
            $event.preventDefault();
            swal({
                title: "Xác nhận hủy!",
                text: "Bạn chắc chắn muốn hủy phiếu yêu cầu đặt ngoài?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    window.location.href = $(self).attr("href");
                }
            })
        })
    </script>
    @include('partials.confirm')
@endsection
