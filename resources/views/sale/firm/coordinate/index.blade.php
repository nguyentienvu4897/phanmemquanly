@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách hợp đồng phối hợp thực hiện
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
                                <i class="fa fa-print"></i> IN TỔNG HỢP
                            </button>

                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrintDetail()">
                                <i class="fa fa-print"></i> IN CHI TIÊT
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>

        app.controller('FirmContract', function ($scope, $http) {
            $scope.search = {};
            const urlPrint = '{{ route('firmContract.printAcceptanceDeliveryReport', 'objectId') }}';
            let datatableColumns = [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Số hợp đồng"},
                {data: 'customer_id', orderable: false, title: "Khách hàng"},
                {data: 'payed_cost', title: "Tổng thanh toán"},
                {data: 'department_name', title: "Phòng thực hiện"},
                {data: 'department_support_name', title: "Phòng hỗ trợ"},
                {data: 'created_at', title: "Ngày lập"},
                {data: 'status', title: "Trạng thái"},
                {data: 'action', orderable: false, title: "Hành động"}
            ];
            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('coordinate.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        $scope.search = d;
                    }
                },
                columns: datatableColumns,
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                    {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(\App\Model\Sale\Firm\Contract\FirmContract::STATUSES)
                    },
                    {
                        data: 'support_department_id', search_type: "select", placeholder: "Phòng ban hỗ trợ",
                        column_data: @json(\App\Model\Common\Department::getForSelect())
                    }
                ],
                search_by_info: "{{ $type }}" === 'all',
                is_big_boss: @json(Auth::user()->can('Xem tất cả hợp đồng')),
                is_boss: @json(Auth::user()->can('Xem hợp đồng công ty')),
                is_manager: @json(Auth::user()->can('Xem hợp đồng phòng')),
                print_link: "{!! route('coordinate.printList') !!}",
                export_link: "{!! route('coordinate.exportList') !!}",
                search_by_time: true
            }).datatable;
            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId);
                    window.open(url, '_blank').focus();
                }
            }

            $scope.handlePrintDetail = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId)+'?print_group=1';
                    window.open(url, '_blank').focus();
                }
            }

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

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
