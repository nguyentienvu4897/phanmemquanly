@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    update hàng hóa nhóm chung chưa phân loại
@endsection
@section('breadcrumb')
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="importProduct">
            <div class="button-tool pb-3 text-right">
                <a href="" data-toggle="modal" class="btn btn-info import-vehicle-brand"><i class="fa fa-upload"></i> Import</a>
            </div>

            <div class="modal fade" id="importProduct" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">

                            <h4 ng-if="!place.id" class="semi-bold">Import vat 10</h4>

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
                                    ng-click="import_vat_10()">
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
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('importProduct', function ($scope, $http) {
            $(document).on('click', '.import-vehicle-brand', function() {
                $('#importProduct').modal('show');
            })


            $scope.import_vat_10 = function() {
                $scope.errors = null;
                $scope.invalid_rows = null;
                let data = new FormData();
                data.append('import_file', $('#import_file').get(0).files[0]);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('product.importProductExtend') }}",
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
                            $('#importProduct').modal('hide');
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
