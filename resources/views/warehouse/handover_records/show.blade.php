@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
    </style>
@endsection

@section('title')
    Biên bản bàn giao, lắp đặt (sơ bộ): {{ $handoverRecord['code'] }}
@endsection

@section('content')
    <div ng-controller="HandoverRecordShow">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-label">Phiếu xuất kho</label>
                                    <div class="p-2 quotation-area d-flex flex-wrap align-items-center">
                                        @foreach($handoverRecord->warehouseExports as $export)
                                            <div class="m-1 quotation-item px-2 py-1">
                                                <a class="text-light" href="#">{{ $export->code }}</a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ngày tính bảo hành</label>
                                    <div class="input-group">
                                        <div class="input-group mb-0">
                                            <input class="form-control date-model date" type="text" readonly
                                                   value="{{ $handoverRecord->start_warranty_date ? $handoverRecord->start_warranty_date->format('d/m/Y') : ''}}">
                                            <span class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                @if($handoverRecord->attachments)
                                    <div class="form-group">
                                        <label>File đính kèm: </label>
                                        <div class="d-flex">
                                            @foreach($handoverRecord->attachments as $attachment)
                                            <div class="document-item">
                                                <a href="{{ $attachment->path }}" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="{{ $attachment->path }}" target="_blank" class="mt-1 text-ellipsis" title="{{ $attachment->name }}">
                                                    {{ $attachment->name }}
                                                </a>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th style="min-width: 250px">Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Mã hàng hóa</th>
                                <th>Thương hiệu</th>
                                <th>Số lượng</th>
                                <th>Đơn vị tính</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($handoverRecord->rows as $k => $row)
                                <tr>
                                    <td class="v-align-middle">
                                        {{ $k + 1 }}
                                    </td>
                                    <td>
                                        {{ $row->product_name }}
                                    </td>
                                    <td>{{ $row->model_name }}</td>
                                    <td>{{ $row->code }}</td>
                                    <td>{{ $row->brand_name }}</td>
                                    <td>{{ $row->qty }}</td>
                                    <td>{{ $row->unit_name }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-right">
            @if($handoverRecord->status == 2 || $handoverRecord->status == 4)
            <button type="button" class="btn btn-success btn-cons" ng-click="submitData(3)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Phê duyệt
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="submitData(4)" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Từ chối
            </button>
            @endif
            <a href="{{ route('handoverRecords.index') }}?type=all" class="btn btn-default btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    @include('partials.classes.warehouse.HandoverRecordProductJs')
    @include('partials.classes.warehouse.HandoverRecordJs')
    <script>
        app.controller('HandoverRecordShow', function($scope, $http, $location) {
            $scope.loading = false;

            $scope.submitData = function (status) {

                $scope.errors = {};

                let dataSubmit = {
                    status: status,
                    // comment: $scope.form.approve_comment
                };

                var url = "{{ route('handoverRecords.approve', $handoverRecord->id) }}";

                sendRequest({
                    type: 'PUT',
                    url: url,
                    data: dataSubmit,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('handoverRecords.index') }}?type=all";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                        $scope.loading = false;
                        $scope.$apply();
                    }
                }, $scope);
            }
        })
    </script>
@endsection
