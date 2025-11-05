@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
DANH SÁCH TỔNG HỢP VẬN CHUYỂN QUỐC TẾ
@endsection

@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="DeliveryInternationalGeneral">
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
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Mẫu in</label>
                                <select class="form-control" id="select2-print-template" ng-model="template_id">
                                    <option value="">Chọn mẫu in</option>
                                    <option ng-value="1">Chi tiết</option>
                                    <option ng-value="0">Tổng hợp</option>
                                </select>
                            </div>

                            <div class="form-group custom-group" ng-if="template_id == 1 && listSupplier.length > 0">
                                <label class="form-label required-label">Chọn nhà cung cấp</label>
                                <select class="form-control" ng-model="supplier" ng-change="changeSupplier(supplier)">
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in listSupplier" ng-value="s.supplier_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint('print')">
                                    <i class="fa fa-print"></i> In
                                </button>
                                <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint('export')">
                                    <i class="fa fa-print"></i> Xuất excel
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
        app.controller('DeliveryInternationalGeneral', function ($scope, $http) {
            $scope.search = {};
            $scope.request_id = 0;
            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('delivery_international_general.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = 'employee';
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', orderable: false, title: "Số phiếu"},
                    {data: 'shipping_quote_link', orderable: false, title: "Yêu cầu vận chuyển"},
                    {data: 'contractable_link', orderable: false, title: "Hợp đồng"},
                    {data: 'invoice_link', orderable: false, title: "Invoice"},
                    {data: 'created_by', orderable: false, title: "Người lập"},
                    {data: 'received_time', orderable: false, title: "Ngày gửi"},
                    {data: 'approved_by', orderable: false, title: "Người duyệt"},
                    {data: 'approved_time', orderable: false, title: "Ngày duyệt"},
                    {data: 'status', orderable: false, title: "Trạng thái"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {
                        data: 'code', search_type: "select", placeholder: "Số phiếu",
                        column_data:@json($delivery_general_contracts)
                    },
                    {
                        data: 'shipping_quote_id', search_type: "select", placeholder: "Yêu cầu vận chuyển",
                        column_data:@json($delivery_request_contracts)
                    },
                    {
                        data: 'contract_id', search_type: "select", placeholder: "Hợp đồng",
                        column_data:@json($contracts)
                    },
                    {
                        data: 'invoice_id', search_type: "select", placeholder: "Invoice",
                        column_data:@json($invoices)
                    },
                    {
                        data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                        column_data:@json($supplier_ids)
                    },
                    {
                        data: 'status', search_type: 'select', placeholder: "Trạng thái",
                        column_data: @json(App\Model\ShippingQuote\SummaryShippingPrice::STATUSES)
                    },
                    {
                        data: 'company_id',search_type: "select",placeholder: "Công ty",
                        column_data: @json(\App\Model\Common\Company::getForSelect())
                    },
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người lập",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'approved_by', search_type: "select", placeholder: "Người duyệt",
                        column_data: EMPLOYEES
                    },
                ],
                search_by_info: '{{$_type}}' === 'all',
                search_by_time: true,
                create_link: "{{ route('delivery_international_general.create') }}",
                print_link: "{{ route('delivery_international_general.printList') }}",
                export_link: "{{ route('delivery_international_general.exportList') }}",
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
                $.ajax({
                    type: 'POST',
                    url: "{{ route('delivery_international_general.getListSupplier') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {id: $scope.request_id},
                    success: function (response) {
                        if (response.success) {
                            $scope.listSupplier = response.data
                            console.log($scope.listSupplier);
                            $scope.$apply();
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.changeSupplier = function(s) {
                $scope.supplier = s;
            }

            $scope.handlePrint = function (type = 'print') {
                let url = "{{ route('delivery_international_general.print', ['id' => 'request_id']) }}?";
                url = url.replace('request_id', $scope.request_id);
                if ($scope.template_id) {
                    if ($scope.template_id == 1) {
                        if ($scope.supplier) {
                            url += '&type=' + type + '&template=' + $scope.template_id + '&supplier_id=' + $scope.supplier;
                            window.open(url, '_blank').focus();
                        } else {
                            toastr.warning('Vui lòng chọn nhà cung cấp')
                        }
                    } else {
                        url += '&type=' + type + '&template=' + $scope.template_id;
                        window.open(url, '_blank').focus();
                    }
                } else {
                    toastr.warning('Vui lòng chọn mẫu in')
                }
            }
        })

    </script>
    @include('partials.confirm')
@endsection
