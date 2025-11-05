@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách {{ \App\Model\Sale\Firm\Contract\FirmContract::TITLE[$contract_type] }}
@endsection

@section('content')
    <div class="row" ng-controller="FirmContract">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="selectVatPercentModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold"></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <h4>Chọn theo nhóm VAT</h4>
                        <div class="vat-list">
                            <a href="#" class="btn btn-primary">5%</a>
                            <a href="#" class="btn btn-primary">10%</a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                            <i class="fa fa-remove"></i> Đóng
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In hợp đồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in printOptions"><% t.title %></option>
                            </select>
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
    @include('partials.modals.selectEmployeeForPrintAcceptanceReport')
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        const urlPrint = '{{ route('firmContractAdditionAnnexes.printAcceptanceDeliveryReport', 'objectId') }}';
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('firmContractAdditionAnnexes.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                    d.contract_type = '{{ $contract_type }}'
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'code', title: "Số phụ lục"},
                {data: 'parent_contract_id', title: "Số hợp đồng"},
                {data: 'customer_id', orderable: false, title: "Khách hàng"},
                {data: 'total_after_vat', title: "Tổng thanh toán"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'approver', title: "Người duyệt"},
                {data: 'approved_time', title: "Ngày duyệt"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số phụ lục"},
                {data: 'parent_contract', search_type: "text", placeholder: "Số hợp đồng gốc"},
                {data: 'customer_phone', search_type: "text", placeholder: "Số điện thoại"},
                {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\Firm\Contract\FirmContract::STATUSES)
                },
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {
                    data: 'created_by', search_type: "select", placeholder: "Người tạo",
                    column_data: EMPLOYEES
                },
                {data: 'productCode', search_type: "text", placeholder: "Mã hàng hóa"},
                {data: 'productName', search_type: "text", placeholder: "Tên hàng hóa"},
            ],
            search_by_info: "{{ $type }}" === 'all',
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem tất cả hợp đồng')),
            is_boss: @json(Auth::user()->can('Xem hợp đồng công ty')),
            is_manager: @json(Auth::user()->can('Xem hợp đồng phòng')),
            {{--create_link: "{{ route('firmContractAdditionAnnexes.create') }}"--}}
            export_link: "{{ route('firmContractAdditionAnnexes.exportList') }}"
        }).datatable;

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{ $type }}';
            data.contract_type = '{{ $contract_type }}';
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" + $.param(data), '_blank').focus();
        })

        app.controller('FirmContract', function ($scope) {
            $scope.printOptions = [
                {
                    id: 1,
                    title: 'In hợp đồng',
                    url: '{{ route('firmContract.print', ['id' => 'contractId']) }}'
                },
                {
                    id: 2,
                    title: 'In phụ lục hàng hóa - mẫu 1',
                    url: '{{ route('firmContract.printExtraProduct', ['id' => 'contractId']) }}?template_type=1'
                },
                {
                    id: 3,
                    title: 'In phụ lục hàng hóa - mẫu 2',
                    url: '{{ route('firmContract.printExtraProduct', ['id' => 'contractId']) }}?template_type=1'
                }
            ];
            $scope.contractId = null;
            $(document).on('click', '.print-contract', function (event) {
                event.preventDefault();
                $scope.contractId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId);
                    window.open(url, '_blank').focus();
                }
            }

        });

        $(document).ready(function () {
            $(document).on('click', '.print-extra-product', function (event) {
                event.preventDefault();
                const with_price = $(this).data('with-price');
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                const title = with_price ? 'In phụ lục thông số kỹ thuật có giá' : 'In phụ lục hàng hóa';
                genModalContentAndOpen(url, title, vat_percents, with_price);
            })

            $(document).on('click', '.print-extra-other', function (event) {
                event.preventDefault();
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                if (vat_percents[0]) {
                    genModalContentAndOpen(url, 'In phụ lục chi phí', vat_percents);
                } else {
                    location.href = url;
                }
            })

            $(document).on('click', '.export-extra-product', function (event) {
                event.preventDefault();
                const with_price = $(this).data('with-price');
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                const title = with_price ? 'Xuất excel phụ lục thông số kỹ thuật có giá' : 'Xuất excel phụ lục hàng hóa';
                genModalContentAndOpen(url, title, vat_percents, with_price);
            })

            $(document).on('click', '.export-extra-other', function (event) {
                event.preventDefault();
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                if (vat_percents[0]) {
                    genModalContentAndOpen(url, 'Xuất excel phụ lục chi phí', vat_percents);
                } else {
                    location.href = url;
                }
            })

            function genModalContentAndOpen(url, title, vat_percents, with_price)
            {
                const buttons = vat_percents.map(vat_percent => `<a href="${url}?vat_percent=${vat_percent}&with_price=${with_price || ''}" class="btn btn-primary mr-2"> ${vat_percent}% </a>`)
                $('#selectVatPercentModal h4.semi-bold').text(title);
                $('#selectVatPercentModal .vat-list').html(buttons);
                $('#selectVatPercentModal').modal('show');
            }
        })
    </script>
    @include('partials.confirm')
@endsection
