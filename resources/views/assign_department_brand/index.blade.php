@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách phiếu phân công phòng phụ trách thương hiệu - hãng sản xuất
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
                url: '{!! route('assign-department-brand.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số phiếu"},
                {data: 'created_by', title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'approved_by', title: "Người duyệt"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {
                    data: 'brands', search_type: "select-multiple", placeholder: "Thương hiệu",
                    column_data: @json(\App\Model\Product\Brand::getForSelect())
                },
                {
                    data: 'manufactures', search_type: "select-multiple", placeholder: "Hãng sản xuất",
                    column_data: @json(\App\Model\Product\Manufacture::getForSelect())
                },
                {
                    data: 'department_id', search_type: "select", placeholder: "Đại diện hãng",
                    column_data: @json(\App\Model\Common\Department::getForSelect())
                },
                {
                    data: 'buy_department_id', search_type: "select", placeholder: "Phòng mua hàng",
                    column_data: @json(\App\Model\Common\Department::getForSelect())
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Order\AssignDepartmentBallot\AssignDepartmentBallot::STATUSES)
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_time: true,
            create_link: "{{ route('assign-department-brand.create') }}"
        }).datatable;

    </script>
    @include('partials.confirm')
@endsection
