@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách hồ sơ nhập hàng
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="ImportRecord">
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


    <div id="exportContent">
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
            ajax: {
                url: '{!! route('import-record.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số hợp đồng"},
                {data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
                {data: 'payed_cost', title: "Tổng thanh toán"},
                {data: 'created_by', orderable: false, title: "Người lập"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                    column_data: @json(\App\Model\Sale\Supplier::getForSelect())
                },
                {data: 'product', search_type: "text", placeholder: "Hàng hóa"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Order\BuyContract2::STATUSES)
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'pi_number', search_type: "text", placeholder: "Số PI"},
                {data: 'order_code', search_type: "text", placeholder: "Yêu cầu đặt hàng"},
            ],
            search_by_time: true,
            create_link: "{{ route('import-record.create') }}"
        }).datatable;

        app.controller('ImportRecord', function ($scope, $http) {
            $(document).on('click', 'a.export-word', function($event, confirm) {
                $.ajax({
                    type: 'GET',
                    url: "{{ route('import-record.exportWord') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        'id': $(this).data('id')
                    },
                    success: function(response) {
                        window.open('{{route('import-record.renderExportWord')}}', '_blank');
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            })
        })

    </script>


    @include('partials.confirm')
@endsection
