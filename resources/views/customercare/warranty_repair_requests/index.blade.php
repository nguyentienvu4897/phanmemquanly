@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách yêu cầu đi kiểm tra sửa chữa - bảo hành
@endsection

@section('content')
    <div class="row" ng-controller="WRRequest">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="transferDepartmentReception" tabindex="-1" role="dialog" aria-hidden="true" >
            <div class="modal-dialog modal-lg" style="width: 30%">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Xác nhận chuyển phòng tiếp nhận!</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Chọn phòng tiếp nhận <span class="text-danger">(*)</span></label>
                            <select class="form-control select2-in-modal" ng-model="form.changed_department_reception_id" style="font-size: 15px">
                                <option value="">Chọn phòng tiếp nhận</option>
                                <option ng-repeat="s in departments" value="<% s.id %>" ng-selected="s.id == form.changed_department_reception_id">
                                    <% s.name %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                    ng-if="errors && errors.changed_department_reception_id">
                                    <strong><% errors.changed_department_reception_id[0] %></strong>
                            </span>
                        </div>
                        <div class="form-group text-right">
                            <button type="button" class="btn btn-success btn-cons" ng-click="transferDepartmentReception()">
                                Chuyển phòng tiếp nhận
                            </button>
                            <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                                Hủy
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
        app.controller('WRRequest', function ($scope, $http) {
            $scope.departments = @json(\App\Model\Common\Department::getForSelect());
            $scope.search = {};
            $scope.form = {
                changed_department_reception_id: null
            };

            new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('warrantyRepairRequest.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = '{{ $type }}';
                        $scope.search = d;
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                    {data: 'code', title: 'Mã phiếu'},
                    {data: 'customer_name', orderable: false, title: 'Khách hàng'},
                    {data: 'products', orderable: false, title: 'Tên thiết bị liên quan'},
                    {data: 'delivery_place', orderable: false, title: 'Địa chỉ sửa chữa'},
                    {data: 'created_by', orderable: false, title: 'Người yêu cầu', width: '120px'},
                    {data: 'created_at', orderable: false,  title: 'Ngày yêu cầu'},
                    {data: 'approved_time', orderable: false,  title: 'Ngày xử lý'},
                    {data: 'approver', orderable: false, title: 'Người xử lý', width: '120px'},
                    {data: 'status', title: 'Trạng thái'},
                    {data: 'action', orderable: false, title: 'Hành động'},
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(\App\Model\Customers\WarrantyRepairRequest::STATUSES)
                    },
                    {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                    {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người yêu cầu",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'province_id', search_type: "select", placeholder: "Chọn Tỉnh/TP",
                        column_data: @json(\App\Model\Common\Province::getForSelect())
                    },
                ],
                search_by_time: true,
                search_by_info: true,
                is_big_boss: @json(Auth::user()->can('Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty')),
                is_manager: @json(Auth::user()->can('Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban')),
                print_link_with_params: true,
                export_link_with_params: true,
                create_link: '{{ route('warrantyRepairRequest.create') }}'
            })

            $(document).on('click', '.print-button2', function(event) {
                let url = "{{ route('warrantyRepairRequest.printList')}}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.export-button2', function(event) {
                let url = "{{ route('warrantyRepairRequest.exportList')}}" ;
                window.open( url + "?" + $.param($scope.search), "_blank");
            })

            $(document).on('click', '.transfer-department-reception', function(event) {
                $scope.url = $(this).data('href');
                $scope.form.changed_department_reception_id = null;
                $('.select2-in-modal').val(null).trigger('change');
                $('#transferDepartmentReception').modal('show');
            })

            $scope.transferDepartmentReception = function() {
                $scope.errors = {};
                $.ajax({
                    type: 'GET',
                    url: $scope.url,
                    data: {
                        changed_department_reception_id: $scope.form.changed_department_reception_id
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#transferDepartmentReception').modal('hide');
                        } else {
                            $scope.errors = response.errors;
                            toastr.error(response.message);
                        }
                    },
                    error: function(response) {
                        toastr.error(response.message);
                    },
                    complete: function() {
                        $scope.$apply();
                    }
                })
            }
        })
    </script>
    @include('partials.confirm')
@endsection
