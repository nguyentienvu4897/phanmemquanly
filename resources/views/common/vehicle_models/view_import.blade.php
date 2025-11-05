@extends('layouts.app')
@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection
@section('title')
    Quản lý danh mục Model xe
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('vehicleModels') }}
@endsection
@section('content')
    <div ng-cloak>
        <div class="row" ng-controller="vehicleModels">
            <div class="button-tool pb-3 text-right">
                <a href="" data-toggle="modal" class="btn btn-info import-vehicle-brand"><i class="fa fa-upload"></i> Import loại xe</a>
                <a href="" data-toggle="modal" class="btn btn-info import-vehicle-model"><i class="fa fa-upload"></i> Import model xe</a>
            </div>

            <div class="modal fade" id="importFileBrand" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">

                            <h4 ng-if="!place.id" class="semi-bold">Import Loại xe</h4>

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
                                    ng-click="import()">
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

            <div class="modal fade" id="importFileModel" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">

                            <h4 ng-if="!place.id" class="semi-bold">Import Model Xe</h4>

                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <form id="">
                                <div class="row">

                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="form-label">File</label>
                                            <span class="text-danger">(*)</span>
                                            <input class="form-control" type="file"  id="import_file_2" name="import_file_2">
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
                                    ng-click="import2()">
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

        </div>
    </div>


@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
        app.controller('vehicleModels', function ($scope, $http) {
            $(document).on('click', '.import-vehicle-brand', function() {
                $('#importFileBrand').modal('show');
            })
            $(document).on('click', '.import-vehicle-model', function() {
                $('#importFileModel').modal('show');
            })

            $scope.import = function() {
                $scope.errors = null;
                $scope.invalid_rows = null;
                let data = new FormData();
                data.append('import_file', $('#import_file').get(0).files[0]);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('vehicleModel.importVehicleBrand') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);

                            $('#importFileBrand').modal('hide');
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

            $scope.import2 = function() {
                $scope.errors = null;
                $scope.invalid_rows = null;
                let data = new FormData();
                data.append('import_file_2', $('#import_file_2').get(0).files[0]);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('vehicleModel.importVehicleModel') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);

                            $('#importFileModel').modal('hide');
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
