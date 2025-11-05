@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý bảng giá hiệu lực vận chuyển
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="PriceListDelivery">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <table id="table-list">
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="extendDate" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">

                            <h4 class="semi-bold">Gia hạn ngày kết thúc hiệu lực</h4>

                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group custom-group">
                                            <label class="required-label">Ngày kết thúc hiệu lực</label>
                                            <input class="form-control date" ng-model="date_valid_to">
                                            <span class="text-danger">
                                                <strong><% errors['date_valid_to'][0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="modal-body" ng-if="loading.info">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success btn-cons"
                                    ng-click="submitExtend()">
                                Gia hạn
                            </button>
                            <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                                <i class="fa fa-remove"></i> Hủy
                            </a>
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        var datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('price-list-valid-delivery.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'date_valid_from', orderable: false, title: "Ngày bắt đầu hiệu lực"},
                {data: 'date_valid_to', orderable: false, title: "Ngày kết thúc hiệu lực"},
                {data: 'created_by', title: "Người tạo"},
                {data: 'created_at', title: "Ngày tạo"},
                {data: 'action', title: "Hành động"},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã"},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
        }).datatable

        app.controller('PriceListDelivery', function ($scope, $http) {
            $scope.objectId = null;
            $(document).on('click', '.extend-date', function (e) {
                $scope.date_valid_to = null;
                $scope.objectId = $(this).data('object-id');
                $('#extendDate').modal('show');
            })

            $scope.submitExtend = function() {
                $scope.errors = null;
                console.log($scope.objectId);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('price-list-valid-delivery.extendDate') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        priceListValidDeliveryId: $scope.objectId,
                        date_valid_to: moment($scope.date_valid_to, "DD/MM/YYYY").format("YYYY-MM-DD"),
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#extendDate').modal('hide');
                            datatable.ajax.reload();


                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }
        })

    </script>
    @include('partials.confirm')
@endsection
