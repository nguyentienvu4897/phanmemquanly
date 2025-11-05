@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}"/>
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu yêu cầu bảo hành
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

    <!-- Modal -->
    <div class="modal fade" id="supportViaMobileModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="supportViaMobileModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="post" action="{{ route('warrantyRequest.markSupportViaMobile') }}">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="warranty_request_id" id="warranty_request_id">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Mô tả hiện tượng</label>
                                <textarea class="form-control" rows="5" name="description_problem"></textarea>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Phân tích nguyên nhân</label>
                                <select class="form-control" id="selectReason">
                                    <option value="1">Do nhân viên lắp đặt bàn giao</option>
                                    <option value="2">Do thiết bị</option>
                                    <option value="3">Do nhân viên thiết kế giám sát</option>
                                    <option value="4">Do khách hàng</option>
                                    <option value="5">Nguyên nhân khác</option>
                                </select>
                                <textarea class="form-control mt-2 d-none" id="reason" rows="2" name="reason"
                                          placeholder="Nhập nguyên nhân khác"></textarea>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Cách khắc phục</label>
                                <textarea class="form-control" rows="5" name="how_to_fix"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Lưu lại</button>
                    </div>
                </form>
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
                url: '{!! route('warrantyRequest.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'all';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Mã phiếu'},
                {data: 'customer_name', orderable: false, title: 'Khách hàng'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'created_by', orderable: false, title: 'Ngời lập'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},

                {data: 'customer', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\WarrantyRequest::STATUSES)
                },

                {data: 'created_by', search_type: "select-ajax", placeholder: "Người lập", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
            ],
            search_by_time: true,
            search_by_info: true,
            create_link: '{{ route('warrantyRequest.create') }}'
        })
        const reasons = {
            '1': 'Do nhân viên lắp đặt bàn giao',
            '2': 'Do thiết bị',
            '3': 'Do nhân viên thiết kế giám sát',
            '4': 'Do khách hàng'
        };

        $(document).ready(function () {
            $(document).on('click', '.support-via-mobile', function (e) {
                e.preventDefault();
                $('#selectReason').val('1');
                $('#reason').val(reasons['1']).addClass('d-none');
                const id = $(this).data('id');
                $('#warranty_request_id').val(id);
                $('#supportViaMobileModalLabel').text('Hỗ trợ qua điện thoại phiếu: ' + $(this).data('code'));
            });

            $('#selectReason').change(function () {
                if (this.value === '5') {
                    $('#reason').val('').removeClass('d-none');
                } else {
                    $('#reason').val(reasons[this.value]).addClass('d-none');
                }
            })
        });

    </script>
    @include('partials.confirm')
@endsection
