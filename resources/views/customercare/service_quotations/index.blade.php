@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
@if ($type == 'warranty')
Danh sách báo giá dịch vụ SC - BH chờ tạo phiếu bảo hành
@else
Danh sách báo giá dịch vụ SC - BH
@endif
@endsection

@section('content')
    <div class="row" ng-controller="ServiceQuotationIndex">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="width: 20%">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Chọn in báo giá</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <div class="mb-4">
                                <label class="form-label">Mẫu in</label>
                                <select class="form-control" id="select2-print-template" ng-model="template_id">
                                    <option value="">Chọn mẫu in</option>
                                    <option ng-value="1">In báo giá mẫu 1</option>
                                    <option ng-value="2">In báo giá mẫu 2</option>
                                </select>
                            </div>
                            <div class="border-checkbox-section">
                                {{-- <div class="border-checkbox-group border-checkbox-group-primary mr-4">
                                    <input class="border-checkbox" type="radio" name="type_contract" id="print_contract_1">
                                    <label class="border-checkbox-label m-0" for="print_contract_1">In báo giá mẫu 1</label>
                                </div>

                                <div class="border-checkbox-group border-checkbox-group-primary mr-4">
                                    <input class="border-checkbox" type="radio" name="type_contract" id="print_contract_2">
                                    <label class="border-checkbox-label m-0" for="print_contract_2">In báo giá mẫu 2</label>
                                </div> --}}

                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="print_check_list">
                                    <label class="border-checkbox-label m-0" for="print_check_list">In kèm checklist</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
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
                url: '{!! route('WarrantyRepairServiceQuotations.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.permission = '{{ $permission }}';
                    d.type = '{{ $type }}';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'code', title: 'Số báo giá'},
                {data: 'customer', orderable: false, title: 'Khách hàng'},
                {data: 'customer_mobile', orderable: false, title: 'Số điện thoại'},
                {data: 'total_after_vat', orderable: false, title: 'Tổng thanh toán'},
                {data: 'created_by', title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                @if ($type != 'warranty')
                {data: 'approved_time', title: 'Ngày duyệt'},
                {data: 'warranty_status', title: 'Trạng thái bảo hành'},
                @endif
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                {data: 'product_name', search_type: "text", placeholder: "Hàng hóa"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\WrServiceQuotation::STATUSES_QUOTATIONS)
                },
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'employee_id', search_type: "select", placeholder: "Nhân viên",
                    column_data: EMPLOYEES
                },
                @if ($type != 'warranty')
                {
                    data: 'approved_id', search_type: "select-ajax", placeholder: "Người duyệt",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                @endif
                {data: 'service', search_type: "text", placeholder: "Dịch vụ"},
            ],
            search_by_info: true,
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem báo giá dịch vụ SC - BH theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem báo giá dịch vụ SC - BH theo công ty')),
            is_manager: @json(Auth::user()->can('Xem báo giá dịch vụ SC - BH theo phòng ban')),
            create_link: '{{ route('WarrantyRepairServiceQuotations.create') }}'
        })

        app.controller('ServiceQuotationIndex', function ($scope) {
            $scope.quotationId = 0;
            $scope.template_id = '';
            $scope.handlePrint = function () {
                let url = "{{ route('WarrantyRepairServiceQuotations.print', ['id' => 'quotationId']) }}?";
                url = url.replace('quotationId', $scope.quotationId);

                if ($scope.template_id) {
                    if ($('#print_check_list').is(':checked')) {
                        url += '&check_list=1';
                    }

                    if ($scope.template_id == 1) {
                        url += '&print_type=contract_1';
                    }

                    if ($scope.template_id == 2) {
                        url += '&print_type=contract_2';
                    }
                    window.open(url, '_blank').focus();
                } else {
                    toastr.warning('Vui lòng chọn mẫu in');
                }
            }

            $(document).on('click', '.print-quotation', function (event) {
                event.preventDefault();
                $scope.quotationId = $(this).data('id');
                console.log($scope.quotationId);
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })
        })


    </script>
    @include('partials.confirm')
@endsection
