@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
DANH SÁCH YÊU CẦU VẬN CHUYỂN QUỐC TẾ
@endsection

@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="DeliveryInternationalRequests">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">

                        <table id="table-list">

                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="width: 30%">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Chọn in báo giá</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label class="form-label">Mẫu in</label>
                                <select class="form-control" id="select2-print-template" ng-model="template_id">
                                    <option value="">Chọn mẫu in</option>
                                    <option ng-value="1">Tiếng việt</option>
                                    <option ng-value="0">Tiếng Anh</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                    <i class="fa fa-print"></i> In
                                </button>
                                {{-- <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                                    <i class="fa fa-print"></i> Xuất excel
                                </button> --}}
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
                <!-- /.modal-dialog -->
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
        app.controller('DeliveryInternationalRequests', function ($scope, $http) {
            $scope.search = {};
            $scope.request_id = 0;
            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('delivery_international_requests.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d._type = '{{$_type}}';
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Số phiếu"},
                    {data: 'contractable_link', orderable: false, title: "Hợp đồng"},
                    {data: 'invoice_link', orderable: true, title: "Invoice"},
                    {data: 'delivery_time', orderable: true, title: "Thời gian giao"},
                    {data: 'deadline_quote', orderable: true, title: "Hạn báo giá"},
                    {data: 'created_at', orderable: false, title: "Ngày lập"},
                    {data: 'created_by', orderable: false, title: "Người lập"},
                    {data: 'status', orderable: false, title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {
                        data: 'contract_id', search_type: "select", placeholder: "Hợp đồng",
                        column_data:@json($contracts)
                    },
                    {
                        data: 'invoice_id', search_type: "select", placeholder: "Invoice",
                        column_data:@json($invoices)
                    },
                    {
                        data: 'company_id',search_type: "select",placeholder: "Công ty",
                        column_data: @json(\App\Model\Common\Company::getForSelect())
                    },
                    {
                        data: 'status', search_type: 'select', placeholder: "Trạng thái",
                        column_data: @json(App\Model\ShippingQuote\ShippingQuote::STATUSES)
                    },
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                ],
                search_by_info: '{{$_type}}' === 'all',
                search_by_time: true,
                create_link: "{{ route('delivery_international_requests.create') }}",
                print_link: "{{ route('delivery_international_requests.printList') }}",
                export_link: "{{ route('delivery_international_requests.exportList') }}",
            }).datatable;

            let popOverSettings = {
                    placement: 'right',
                    container: 'body',
                    html: true,
                    selector: '.product-name',
                    trigger: 'hover',
                    content: function() {
                        return $(this).next('.product-attributes').html();
                    }
                }

            $('body').popover(popOverSettings);

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" +  $.param($scope.search), '_blank');
            })

            $(document).on('click', '.print-delivery-national', function (event) {
                event.preventDefault();
                $scope.request_id = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handlePrint = function () {
                let url = "{{ route('delivery_international_requests.print', ['id' => 'request_id']) }}?";
                url = url.replace('request_id', $scope.request_id);

                if ($scope.template_id) {
                    url += '&template=' + $scope.template_id;
                    window.open(url, '_blank').focus();
                } else {
                    toastr.warning('Vui lòng chọn mẫu in')
                }
            }
        })
    </script>
    @include('partials.confirm')
@endsection
