@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu nhập kết quả
@endsection

@section('content')
    <div class="row" >
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>

        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('WrImportResults.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số phiếu nhập kết quả'},
                {data: 'assign_task_code', title: 'Số phiếu giao việc'},
                {data: 'wr_contract_code', title: 'Số hợp đồng'},
                {data: 'request_code', title: 'Số phiếu Y/C'},
                {data: 'customer', orderable: false, title: 'Khách hàng'},
                {data: 'created_by', orderable: false, title: 'Người tạo'},
                {data: 'created_at', title: 'Ngày tạo'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu nhập kết quả"},
                {data: 'assign_task_code', search_type: "text", placeholder: "Số phiếu giao việc"},
                {data: 'wr_contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'request_code', search_type: "text", placeholder: "Số phiếu y/c"},
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\WrImportResult::STATUSES)
                },
            ],
            search_by_time: true,
            search_by_info: "{{ $type }}" == 'all',
            is_big_boss: @json(Auth::user()->can('Xem phiếu nhập kết quả theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu nhập kết quả theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu nhập kết quả theo phòng ban')),
            // create_link: '{{ route('warrantyRepairRequest.create') }}'
        })

        $(document).on('click', 'a.un-approve', function($event, confirm) {
            var self = this;
            let text = $(self).data('text');
            if (!text) {
                text = `Bạn chắc chắn không duyệt kết quả này? <br>
                <div class="form-group text-left">
                    <br />
                    <label class="form-label">Lý do không duyệt</label>
                    <span class="text-danger">(*)</span>
                    <textarea rows="3" class="form-control" id="text"></textarea>
                    <span class="invalid-feedback d-none" role="alert" id="required_note">
                        <strong>Bạn phải nhập lý do không duyệt</strong>
                    </span>
                </div>`;
            }
            $event.preventDefault();
            swal({
                title: "Xác nhận không duyệt!",
                text: text,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false,
                html: true,
            }, function(isConfirm) {
                let val = document.getElementById('text').value;
                if (isConfirm === false) return false;
                if (val === "") {
                    $('#required_note').removeClass('d-none').addClass('d-block')
                    return false
                } else {
                    $('#required_note').removeClass('d-block').addClass('d-none')
                    let url = $(self).data("href");
                    sendRequest({
                        type: 'GET',
                        url: url,
                        data: {
                            approve_comment: val
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                window.location.href = "{{ route('WrImportResults.index') }}?type=all";
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                        error: function () {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                    })
                }
            })
        })
    </script>
    @include('partials.confirm')
@endsection
