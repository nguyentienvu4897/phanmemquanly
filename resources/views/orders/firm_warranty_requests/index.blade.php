@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Yêu cầu hãng bảo hành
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
                url: '{!! route('firmWarrantyRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code',orderable: false,title: "Số phiếu"},
                {data: 'brand',orderable: false ,title: "Thương hiệu"},
                {data: 'manufacture_name',orderable: false,title: "Hãng sản xuất"},
                {data: 'created_at',title: "Ngày tạo"},
                {data: 'approved_time',title: "Ngày duyệt"},
                {data: 'created_by',title: "Người yêu cầu"},
                {data: 'department_name',orderable: false,title: "Phòng yêu cầu"},
                {data: 'approver',orderable: false,title: "Người duyệt"},
                {data: 'status',orderable: false,title: "Trạng thái"},
                {data: 'action',orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},

                {
                    data: 'approver', search_type: "select", placeholder: "Người nhận",
                    column_data: EMPLOYEES
                },
                {
                    data: 'brand', search_type: "select", placeholder: "Thương hiệu",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'department', search_type: "select", placeholder: "Phòng ban",
                    column_data: @json(\App\Model\Common\Department::getForSelect())
                },
                {
                    data: 'manufacture_id', search_type: "select", placeholder: "Hãng sản xuất",
                    column_data: @json(App\Model\Product\Manufacture::getForSelect())
                },
                {
                    data: 'product', search_type: "text", placeholder: "Nhập mã hoặc tên hàng hóa..."
                },
                {
                    data: 'model_name', search_type: "text", placeholder: "Model",
                },
                {
                    data: 'all_barcodes', search_type: "text", placeholder: "Code đặt hàng",
                },
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest::STATUSES)
                },
            ],
            search_by_info: '{{$type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem phiếu yêu cầu hãng bảo hành - theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu yêu cầu hãng bảo hành - theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu yêu cầu hãng bảo hành - theo phòng ban')),
            create_link: "{{ route('firmWarrantyRequest.create') }}",
            print_link: "{{ route('firmWarrantyRequest.printList') }}",
            export_link: "{{ route('firmWarrantyRequest.exportList') }}"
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

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{$type}}';
            mergeSearchV2(data);
            window.location.href = $(this).attr('href') + "?" + $.param(data);
        })

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{$type}}';
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })

        $('body').popover(popOverSettings);
    </script>
    @include('partials.confirm')
@endsection
