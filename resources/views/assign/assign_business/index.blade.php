@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách phiếu giao công tác
@endsection

@section('content')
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
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('assign-business.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 1;
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số phiếu"},
                {data: 'business_type', orderable: false, title: "Loại công tác"},
                {data: 'leader', title: "Trưởng nhóm"},
                {data: 'customer', title: "Khách hàng"},
                {data: 'contract_code', title: "Hợp đồng"},
                {data: 'created_by', title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {
                    data: 'business_type', search_type: "select", placeholder: "Loại công tác",
                    column_data: [{id: 1, name: "Theo phiếu giao việc"}, {id: 2, name: "Không có phiếu giao việc"}]
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "Đang tạo"}]
                },
                {
                    data: 'company_id', search_type: "select", placeholder: "Công ty",
                    column_data: @json(\App\Model\Common\Company::getForSelect())
                },
                {
                    data: 'department_id', search_type: "select", placeholder: "Phòng ban",
                    column_data: @json(\App\Model\Common\Department::getForSelect())
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            {{--search_by_info: "{{ $type }}" === 'all',--}}
            // search_by_time: true,
        }).datatable;
    </script>
    @include('partials.confirm')
@endsection
