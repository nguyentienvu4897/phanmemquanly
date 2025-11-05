@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách thông báo hoàn thiện hồ sơ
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
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('bill-assigns.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{$type}}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'code', title: 'Mã phiếu'},
                {data: 'employee_id', title: 'NVKD'},
                {data: 'department', title: 'Phòng ban'},
                {data: 'deadline', title: 'Hạn hoàn thành'},
                {data: 'employee_request_id', title: 'Người yêu cầu'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\BillAssign::STATUSES)
                },
                    @if($type == 'all')
                {
                    data: 'employee_id', search_type: "select-ajax", placeholder: "NVKD",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'department', search_type: "select", placeholder: "Phòng ban",
                    column_data: @json(\App\Model\Common\Department::where('status', '1')->get()),
                },
                @endif
            ],
            @if($type == 'all' && Auth::user()->can('Tạo thông báo hoàn thiện hồ sơ'))
            create_link: "{{ route('bill-assigns.create') }}"
            @endif
        }).datatable;

        $('#table-list').on('click', '.close-bill', function () {
            let data = datatable.row($(this).parents('tr')).data();
            swal({
                title: "Xác nhận đóng!",
                text: "Bạn chắc chắn muốn đóng phiếu này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    url = "{{ route('bill-assigns.close', ['id' => 'id']) }}";
                    url = url.replace('id', data.id);
                    sendRequest({
                        type: 'POST',
                        url: url,
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                location.reload();
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                    });
                }
            })
        });
    </script>
    @include('partials.confirm')
@endsection
