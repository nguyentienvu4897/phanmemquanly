@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phụ lục hợp đồng vận chuyển {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.delivery_contracts.annex_form')

    <div>
        <div class="modal fade" id="importFile" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">

                        <h4 ng-if="!place.id" class="semi-bold">Import</h4>

                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">File</label>
                                        <span class="text-danger">(*)</span>
                                        <input class="form-control" type="file"  id="import_file" name="import_file">
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['import_file']">
                                        <strong><% errors['import_file'][0] %></strong>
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
                                ng-click="import()" ng-disabled="loading.submit">
                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Import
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

        <div class="modal fade" id="invalidRows" role="dialog" aria-hidden="true">
            <form method="POST" role="form" id="form">
                @csrf
                <div class="modal-dialog modal-lg modal-dialog-large">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h4 class="semi-bold">Lỗi dữ liệu</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">

                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Dòng</th>
                                    <th>Loại</th>
                                    <th>Chi tiết</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="row in invalid_rows  track by $index">
                                    <td><% $index + 1 %></td>
                                    <td><% row.row %></td>
                                    <td><% row.type_error %></td>
                                    <td><% row.details %></td>
                                </tr>
                                </tbody>
                            </table>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal"><i
                                    class="fa fa-remove"></i> Đóng
                            </button>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </form>
            <!-- /.modal-dialog -->
        </div>

    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.common.DeliveryContract')
<script>
app.controller('Common', function($scope, $http, $location, $sce) {
    $scope.form = new DeliveryContract(@json($object), $scope);
    $scope.form.warehouses = $scope.form.warehouses.map(val => val.id);
    $scope.loading = {};

    @include('common.delivery_contracts.annex_formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryContract.annexUpdate', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deliveryContract.index') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                    $scope.loading.submit = false;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.deleteFile = function(file) {
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc chắn muốn xóa file này?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                sendRequest({
                    type: 'POST',
                    url: "{{ route('deliveryContract.deleteFile', $object->id) }}",
                    data: {
                        file: file
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $scope.form.attachments = response.data.attachments;
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }
        })
    }

    $(document).on('click', '.import-excel', function() {
        $('#importFile').modal('show');
    })

    $scope.import = function() {
        $scope.loading.submit = true;
        $scope.errors = null;
        $scope.invalid_rows = null;
        let data = new FormData();
        data.append('import_file', $('#import_file').get(0).files[0]);
        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryContract.importExcel', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {

                if(response.invalid_rows && response.invalid_rows.length) {
                    $scope.invalid_rows = response.invalid_rows;
                    $('#invalidRows').modal('show');
                }
                if (response.success) {
                    toastr.success(response.message);
                    $scope.form = new DeliveryContract(response.object, $scope);
                    $scope.form.warehouses = $scope.form.warehouses.map(val => val.id);

                    $('#importFile').modal('hide');
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }



})

</script>
@endsection
