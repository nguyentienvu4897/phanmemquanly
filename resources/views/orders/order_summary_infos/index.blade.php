@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Danh sách thông tin hỏi hàng
@endsection

@section('content')
    <div ng-controller="orderInfo" ng-cloak>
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


        <div class="modal fade" id="addFileModal" tabindex="-1" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="uploadFile">
                @method('POST')
                @csrf
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Thêm file đính kèm</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">File</label>
                                <input class="form-control" type="file" accept="*" id="file">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-success" ng-disabled="loading"><i
                                    class="fa fa-save"></i> Lưu
                            </button>
                            <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i
                                    class="fa fa-remove"></i> Hủy
                            </button>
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
        var table = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('orderSummaryInfo.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'order_summary2_id', title: "Số đơn"},
                {data: 'supplier_id', title: "Nhà cung cấp"},
                {data: 'contact_id', title: "Người liên hệ"},
                {data: 'lang', title: "Ngôn ngữ"},
                {data: 'export_type', orderable: false, title: "Mẫu"},
                {data: 'attachment', orderable: false, title: "Tệp đính kèm"},
                {data: 'created_by', orderable: false, title: "Người tạo"},
                {data: 'action', orderable: false, title: "Hành động"}
            ],
            search_columns: [
            ]
        }).datatable;

        app.controller('orderInfo', function ($scope, $http) {
            $scope.order_id = null;

            $('#table-list').on('click', '.add-file', function () {
                $scope.order_id = $(this).data('id');
                $("#addFileModal").modal('show');
                $("#file").val('');
                $scope.$applyAsync();
            });

            $('#uploadFile').submit(function (e) {
                e.preventDefault();
                var formData = new FormData();
                var file = $('#file').prop('files')[0];
                formData.append('file', file);
                var url = "/admin/orders/order-summary-infos/" + $scope.order_id + "/upload-file";

                if(! file) {
                    toastr.warning('Vui lòng nhập file');
                    return;
                }

                $scope.loading = true;
                $scope.$apply();
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    contentType : false,
                    processData : false,
                    data: formData,
                    success: function (response) {
                        if (response.success) {
                            $('#addFileModal').modal('hide');
                            table.draw();
                            toastr.success('Thêm file đính kèm thành công');
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function () {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                });
            })

        });
    </script>
    @include('partials.confirm')
@endsection
