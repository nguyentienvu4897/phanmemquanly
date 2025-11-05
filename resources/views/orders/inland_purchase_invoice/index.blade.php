@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
@if ($type == 'firm')
Danh sách PI trong nước theo hãng
@else
Danh sách PI trong nước tự do
@endif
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
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        let datatable = new DATATABLE('table-list', {
            drawCallback: function (settings) {
                clearErrorMessages();
            },
            ajax: {
                url: '{!! route('inlandPurchaseInvoice.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d._type = "{{ $_type }}";
                    d.type = "{{ $type }}";
                },
                error: function (xhr, status, error) {
                    if (xhr.status === 422) { // Lỗi validation từ server
                        var response = JSON.parse(xhr.responseText);
                        errors = response.errors;
                        updateErrorMessages();
                        var message = response.message;
                        toastr.warning(message); // Hiển thị thông báo lỗi từ server
                    } else {
                        toastr.error('Có lỗi xảy ra khi tải dữ liệu.'); // Lỗi không xác định
                    }
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'pi_number', title: "Số PI"},
                {data: 'pi_date', title: "Ngày PI"},
                {data: 'inland_order_summary_new_code', title: "Số PO"},
                {data: 'brand', orderable: false, title: "Thương hiệu"},
                {data: 'created_by', orderable: false, title: "Người tạo"},
                {data: 'created_at', orderable: false, title: "Ngày tạo"},
                {data: 'approver', orderable: false, title: "Người duyệt"},
                {data: 'buyer', orderable: false, title: "Người mua hàng"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"},
            ],
            search_columns: [
                {
                    data: 'type_date', search_type: "select", placeholder: "Chỉ tiêu thời gian", default_value: 1,
                    column_data: [
                        {id: 1, name: "Thời gian - Theo ngày PI"},
                        {id: 2, name: "Thời gian - Theo ngày tạo"},
                    ]
                },
                {data: 'inland_order_summary_new_code', search_type: "text", placeholder: "Số PO"},
                {data: 'pi_number', search_type: "text", placeholder: "Số PI"},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {
                    data: 'buyer', search_type: "select", placeholder: "Người mua hàng",
                    column_data: EMPLOYEES
                },
                {
                    data: 'approver', search_type: "select", placeholder: "Người duyệt",
                    column_data: EMPLOYEES
                },
                {
                    data: 'brand', search_type: "select", placeholder: "Thương hiệu",
                    column_data: @json(App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'manufacture', search_type: "select", placeholder: "Hãng sản xuất",
                    column_data: @json(App\Model\Product\Manufacture::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(App\Model\Order\InlandPurchaseInvoice::STATUSES)
                },
            ],
            search_by_info: '{{$_type}}' == 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem PI trong nước theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem PI trong nước theo công ty')),
            is_manager: @json(Auth::user()->can('Xem PI trong nước theo phòng ban')),
        })

        function updateErrorMessages() {
            // Xóa các thông báo lỗi cũ
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            // Duyệt qua từng lỗi và cập nhật giao diện
            for (let key in errors) {
                let message = errors[key][0]; // Lấy thông báo lỗi đầu tiên cho mỗi trường
                let selectElement = $(`select[data-column="${key}"]`);

                // Thêm class 'is-invalid' để hiển thị trạng thái lỗi
                selectElement.addClass('is-invalid');

                // Tạo và thêm thông báo lỗi ngay sau thẻ select
                let errorFeedback = $('<span>').addClass('invalid-feedback d-block pl-2').attr('role', 'alert');
                let strongMessage = $('<strong>').text(message);
                errorFeedback.append(strongMessage);
                selectElement.next().after(errorFeedback);
            }
        }

        function clearErrorMessages() {
            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');
        }

    </script>
    @include('partials.confirm')
@endsection
