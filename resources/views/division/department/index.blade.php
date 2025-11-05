@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách phiếu phân chia thị trường theo phòng ban
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="Division">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list"></table>
                    </div>
                </div>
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
        app.controller('Division', function ($scope, $http) {
            $scope.search = {};

            let table = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('division_market_department.searchData') !!}',
                    data: function(d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d._type = '{{ $_type }}';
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
                        title: "Số phiếu"
                    },
                    {
                        data: 'division_department_id',
                        orderable: false,
                        title: "Phòng ban"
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
                    }
                ],
                search_columns: [{
                        data: 'company_id',
                        search_type: "select",
                        placeholder: "Công ty",
                        column_data: @json(\App\Model\Common\Company::getForSelect())
                    },
                    {
                        data: 'department',
                        search_type: "select",
                        placeholder: "Phòng ban",
                        column_data: @json(\App\Model\Common\Department::getForSelect(true))
                    },
                    {
                        data: 'province_id',
                        search_type: "select",
                        placeholder: "Tỉnh/TP",
                        column_data: @json(\App\Model\Common\Province::getForSelect())
                    },
                    {
                        data: 'vehicle_manufact_ids',
                        search_type: "select",
                        placeholder: "Hãng xe",
                        column_data: @json(\App\Model\Common\VehicleManufact::getForSelect())
                    },
                    {
                    data: 'status', search_type: 'select', placeholder: "Trạng thái",
                    column_data: @json(App\Model\Division\Department\DivisionMarketDepartment::STATUSES)
                },
                ],
                search_by_time: false,
                @if (auth()->user()->can('Tạo thị trường theo phòng ban'))
                    create_link: "{{ route('division_market_department.create') }}",
                @endif
                print_link_with_params: true,
                export_link_with_params: true,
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

            $(document).on('click', '.print-button2', function(event) {
                let url = "{{ route('division_market_department.printList') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{ route('division_market_department.exportList') }}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $scope.plan_id = 0;
            $(document).on('click', '.print-plan', function (event) {
                event.preventDefault();
                $scope.plan_id = $(this).data('id');
                console.log($scope.plan_id);
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handlePrint = function () {
                let url = "{{ route('division_market_department.print', ['id' => 'plan_id']) }}?";
                url = url.replace('plan_id', $scope.plan_id);

                if ($('#print_total').is(':checked')) {
                    url += '&print_type=total';
                    window.open(url, '_blank').focus();
                }

                if ($('#print_detail').is(':checked')) {
                    url += '&print_type=detail';
                    window.open(url, '_blank').focus();
                }
            }
        })
    </script>
    @include('partials.confirm')
@endsection
