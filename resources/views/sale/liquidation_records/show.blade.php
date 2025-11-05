@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Biên bản thanh lý hợp đồng - {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="LiquidationRecordController">
        @include('sale.liquidation_records.form')

        <div class="modal fade" id="denyRequest" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Ghi chú duyệt</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <textarea rows="3" class="form-control" ng-model="form.comment"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-click="approve(4)" ng-disabled="loading.deny">
                            <i ng-if="!loading.deny" class="fa fa-save"></i>
                            <i ng-if="loading.deny" class="fa fa-spinner fa-spin"></i>
                            Xác nhận
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.LiquidationRecord')
    <script>
        app.controller('LiquidationRecordController', function($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new LiquidationRecord(@json($data), {mode: 'show'});

            $scope.approve = function (status) {
                $scope.loading.submit = true;
                let data = {
                    comment: $scope.form.comment,
                    status
                }
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('liquidationRecord.approve', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('liquidationRecord.index') }}?type=all";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
@endsection
