@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .select2-container {
            z-index: 9999 !important;
        }
    </style>
@endsection
@section('title')
    Quản lý tổng hợp giá vận chuyển đề xuất
@endsection
@section('content')
    <div ng-controller="DeliveryCostSummary">
        <div ng-cloak>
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
        </div>
        <!-- Modal -->
        <div class="modal fade" id="importQuotationModal" role="dialog" aria-labelledby="exampleModalLabel"
             aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importQuotationModalLabel"><% modalTitle %></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12">
                                <label class="form-label">Chọn nhà cung cấp</label>
                                <select class="form-control select2"  ng-model="form.supplier_id" id="supplier_id">
                                    <option value="">Nhà cung cấp</option>
                                    @foreach($supploers = \App\Model\Sale\Supplier::getForSelect() as $supplier)
                                        <option value="{{ $supplier['id'] }}">{{$supplier['name']}}</option>
                                    @endforeach
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['supplier_id']">
                                    <strong><% errors['supplier_id'][0] %></strong>
                                </span>
                            </div>

                            <div class="col-md-12 mt-2">
                                <label class="form-label">File báo giá</label>
                                <input type="file" name="quotation_file" id="quotation_file" accept="application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet">
                                <span class="invalid-feedback d-block" role="alert"
                                              ng-if="errors && errors['quotation_file']">
                                    <strong><% errors['quotation_file'][0] %></strong>
                                </span>
                            </div>
                            <div class="col-md-12 mt-2">
                                <strong>
                                    <i>Bấm vào đây để tải file báo giá mẫu về:
                                        <a class="text-primary" ng-href="<% urlDownload %>">
                                            Mẫu báo giá
                                        </a>
                                    </i>
                                </strong>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" ng-disabled="loading" ng-click="submitImportQuotation()">
                            <i ng-if="!loading" class="fa fa-save"></i>
                            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="importQuotationErrorsModal" role="dialog" aria-labelledby="importQuotationErrorsModal"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importQuotationModalLabel">Lỗi</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive w-100">
                            <p class="text-danger"><% quotationImportErrorMessage %></p>
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th>Dòng</th>
                                    <th>Chi tiết lỗi</th>
                                    <th>Dữ liệu lỗi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in row_errors.data">
                                    <td><% row.line %></td>
                                    <td><% row.message %></td>
                                    <td><% row.data %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="validRoads" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="createRoadForm">
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Dữ liệu đã tồn tại</h4>
                        </div>
                        <div class="modal-body">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th style="min-width: 250px">Tên</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="r in validRoads">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td><% r %></td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </form>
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
        app.controller('DeliveryCostSummary', function ($scope, $http) {
            $scope.errors = {};
            $scope.form = {};
            $scope.modalTitle = '';
            $scope.urlDownload = '#';
            $scope.row_errors = [];
            $scope.quotationImportErrorMessage = '';

            let datatable = new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('DeliveryCostSummary.searchData') !!}',
                    data: function (d, context) {
                        DATATABLE.mergeSearch(d, context);
                        d.type = '{{ $type }}';
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'code', title: "Mã"},
                    {data: 'note', orderable: false, title: "Ghi chú"},
                    {data: 'approver_id', title: "Người duyệt"},
                    {data: 'approved_time', title: "Ngày duyệt"},
                    {data: 'created_by', title: "Người tạo"},
                    {data: 'created_at', title: "Ngày tạo"},
                    {data: 'send_time', title: "Ngày gửi"},
                    {data: 'status', title: "Trạng thái"},
                    {data: 'base_quotation', orderable: false, title: "Mẫu báo giá"},
                    {data: 'action', orderable: false, title: "Hành động"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Mã"},
                    {data: 'note', search_type: "text", placeholder: "Ghi chú"},
                    {
                        data: 'created_by', search_type: "select", placeholder: "Người tạo",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'approver_id', search_type: "select", placeholder: "Người duyệt",
                        column_data: EMPLOYEES
                    },
                    {
                        data: 'status', search_type: "select", placeholder: "Trạng thái",
                        column_data: @json(\App\Model\Common\DeliveryCostSummary::STATUSES),
                    },
                ],
                search_by_info: "{{ $type }}" == 'all',
                is_big_boss: @json(Auth::user()->can('Xem tổng hợp giá vận chuyển đề xuất theo tổng công ty')),
                is_boss: @json(Auth::user()->can('Xem tổng hợp giá vận chuyển đề xuất theo công ty')),
                is_manager: @json(Auth::user()->can('Xem tổng hợp giá vận chuyển đề xuất theo phòng ban')),
            })

            $(document).on('click', '.import-quotation', function (e) {
                e.preventDefault();
                const id = $(this).data('id');
                const deliveryQuotationId = $(this).data('delivery-quotation-id')
                $scope.form.delivery_cost_summary_id = id;
                $scope.form.supplier_id = '';
                $scope.errors = {};
                $scope.row_errors = [];
                $scope.modalTitle = 'Nhập báo giá của NCC cho tổng hợp báo giá số: ' + $(this).data('code');
                $scope.urlDownload = '{{ route('DeliveryQuotation.exportExcel', 'deliveryQuotationId') }}'.replace('deliveryQuotationId', deliveryQuotationId);
                reinitSelect2('#supplier_id')
                $scope.$apply()
            });

            $scope.submitImportQuotation = function () {
                $scope.errors = {};
                $scope.loading = true;
                if (!$scope.form.supplier_id) {
                    $scope.errors['supplier_id'] = ['Vui lòng chọn một nhà cung cấp'];
                    $scope.loading = false;
                } else if (!$('#quotation_file').val()) {
                    $scope.errors['quotation_file'] = ['Vui lòng chọn file báo giá bạn muốn tải lên'];
                    $scope.loading = false;
                } else {
                    $.ajax({
                        type: 'GET',
                        url: '{{ route('DeliveryCostSummary.checkQuotationImport') }}',
                        data: {
                            delivery_cost_summary_id: $scope.form.delivery_cost_summary_id,
                            supplier_id: $scope.form.supplier_id
                        },
                        success: function(response) {
                            if (response.success && response.data) {
                                $scope.errors['supplier_id'] = ['Bạn đã tải báo giá cho nhà cung cấp này'];
                                swal({
                                    title: "Đã nhập báo giá",
                                    text: "Bạn đã nhập báo giá cho nhà cung cấp này. Bạn có muốn tiếp tục và thay thế báo giá đã nhập",
                                    type: "warning",
                                    showCancelButton: true,
                                    confirmButtonClass: "btn-danger",
                                    confirmButtonText: "Xác nhận",
                                    cancelButtonText: "Hủy",
                                    closeOnConfirm: true
                                }, function(isConfirm) {
                                    if (isConfirm) {
                                        $scope.handleQuotationImport();
                                    }
                                })
                            } else {
                                $scope.handleQuotationImport();
                            }
                        },
                        error: function() {

                        },
                        complete: function() {
                            $scope.loading = false;
                            $scope.$applyAsync();
                        }
                    });
                }
            }

            $scope.handleQuotationImport = function () {
                $scope.errors = {};
                $scope.loading = true;
                $scope.$apply();
                let data = {
                    delivery_cost_summary_id: $scope.form.delivery_cost_summary_id,
                    supplier_id: $scope.form.supplier_id,
                }
                data = jsonToFormData(data);
                data.append('quotation_file', $('#quotation_file').get(0).files[0]);
                const url = "{{ route('DeliveryCostSummary.quotationImport') }}";
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success('Nhập báo giá thành công');
                            $('#importQuotationModal').modal('hide');
                        } else {
                            $scope.errors['quotation_file'] = [response.message];
                            $scope.quotationImportErrorMessage = response.message;
                            $scope.hasErr = true;
                            toastr.warning(response.message);
                            if(response.type_error && response.type_error == 'valid_road') {
                                $scope.validRoads = response.data;
                                $('#validRoads').modal('show');
                            } else {
                                if (response.errors) {
                                    $scope.row_errors = response.errors;
                                    $('#importQuotationErrorsModal').modal('show');
                                }
                            }

                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
    @include('partials.confirm')
@endsection
