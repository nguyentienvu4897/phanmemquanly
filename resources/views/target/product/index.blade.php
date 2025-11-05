@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    DANH SÁCH PHIẾU GIAO CHỈ TIÊU PHÁT TRIỂN SẢN PHẨM
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="Target">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list"></table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg" style="width: 35%">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Chọn in kế hoạch bán hàng của công ty</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <div class="border-checkbox-section">
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_total">
                                                <label class="border-checkbox-label m-0" for="print_total">In tổng hợp</label>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" name="type_check" type="radio" id="print_detail">
                                                <label class="border-checkbox-label m-0" for="print_detail">In chi tiết</label>
                                            </div>
                                        </div>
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
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('Target', function ($scope, $http) {
            $scope.search = {};

            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('targetDevelopProduct.searchData') !!}',
                    data: function(d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = '{{ $type }}';
                        $scope.search = d;
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        orderable: false,
                        title: "STT"
                    },
                    {
                        data: 'code',
                        orderable: false,
                        title: "Mã"
                    },
                    {
                        data: 'manufacture',
                        orderable: false,
                        title: "Hãng sản xuất"
                    },
                    {
                        data: 'year',
                        orderable: false,
                        title: "Năm"
                    },
                    {
                        data: 'created_by',
                        orderable: false,
                        title: "Người lập"
                    },
                    {
                        data: 'created_at',
                        orderable: false,
                        title: "Ngày lập"
                    },
                    {
                        data: 'status',
                        orderable: false,
                        title: "Trạng thái"
                    },
                    {
                        data: 'action',
                        orderable: false,
                        title: "Hành động"
                    },

                ],
                search_columns: [
                    {
                        data: 'manufacture_id',
                        search_type: "select",
                        placeholder: "Hãng sản xuất",
                        column_data: @json(\App\Model\Product\Manufacture::getForSelect())
                    },

                    {
                        data: 'year',
                        search_type: "select",
                        placeholder: "Năm",
                        column_data: @json($years)
                    },
                    {
                        data: 'status', search_type: 'select', placeholder: "Trạng thái",
                        column_data: @json(App\Model\Target\Product\TargetDevelopProduct::STATUSES)
                    },
                ],
                search_by_info: true,
                create_link: "{{ route('targetDevelopProduct.create') }}",
                print_link: "{{ route('targetDevelopProduct.printList') }}",
                export_link: "{{ route('targetDevelopProduct.exportList') }}",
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
            $(document).on('click', '.export-button', function(event) {
                event.preventDefault();
                let data = {};
                mergeSearchV2(data);
                window.location.href = $(this).attr('href') + "?" + $.param(data);
            })

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                let data = {};
                mergeSearchV2(data);
                window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
            })
        })
    </script>
    @include('partials.confirm')
@endsection
