@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Thông báo hoàn thiện hồ sơ
@endsection

@section('content')

    <div ng-controller="BillAssign">
        <style>
            .employee-area {
                border: 1px dashed green !important;
                border-radius: 4px;
            }

            .employee-item {
                background-color: #2ecc71 !important;
                color: white;
                border-radius: 4px;
            }
        </style>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Nhân viên</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group mb-0">
                                        <select name="buyer_id" class="select2 form-control" ng-model="form.employee_id"
                                                ng-change="changeEmployee()" disabled>
                                            <option value="">Chọn nhân viên</option>
                                            @foreach(\App\Employee::getAll() as $e)
                                                <option value="{{ $e->id }}"
                                                        ng-selected="form.employee_id == {{ $e->id }}">{{ $e->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Thời hạn hoàn thành</label>
                                    <span class="text-danger">(*)</span>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" ng-model="form.deadline" disabled>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button">
                                                <i class="fa fa-calendar"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-12">

                                <div class="form-group">
                                    <label class="form-label">Việc cần giải quyết</label>
                                    <span class="text-danger">(*)</span>
                                    <textarea class="text-editor form-control" rows="10" ng-model="form.job"
                                              disabled></textarea>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>File đính kèm: </label>
                                    <div class="d-flex">
                                        <div class="document-item" ng-repeat="d in form.documents">
                                            <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                                <i class="fa fa-times"></i>
                                            </a>
                                            <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                            <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis"
                                               title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                        </div>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert"
                                          ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Phòng ban NVKD: </b><% form.department_name || '_____' %>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <b>Người yêu cầu: </b><% form.employee_request %>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="text-right">
                    @if($billAssign->employee_id == auth()->id())
                        @if($billAssign->status == \App\Model\Customers\BillAssign::STATUS_WAIT_HANDLE)
                            <button type="button" class="btn btn-primary btn-cons" ng-click="submit(3)"
                                    ng-disabled="loading">
                                <i ng-if="!loading" class="fa fa-save"></i>
                                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                Đã giải quyết
                            </button>
                        @elseif($billAssign->status == \App\Model\Customers\BillAssign::STATUS_CLOSED)
                            <button type="button" class="btn btn-danger btn-cons" disabled>
                                <i class="fa fa-remove"></i>
                                Đã đóng
                            </button>
                        @endif

                            <a href="{{ route('bill-assigns.index') }}" class="btn btn-danger btn-cons">
                                <i class="fa fa-remove"></i> Hủy
                            </a>
                    @endif

                    @if($billAssign->employee_request_id == auth()->id())
                        @if($billAssign->status == \App\Model\Customers\BillAssign::STATUS_HANDLED)
                                <button type="button" class="btn btn-danger btn-cons" ng-click="submit(4)"
                                        ng-disabled="loading">
                                    <i ng-if="!loading" class="fa fa-remove"></i>
                                    <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                                    Đóng
                                </button>
                            @elseif($billAssign->status == \App\Model\Customers\BillAssign::STATUS_CLOSED)
                                <button type="button" class="btn btn-danger btn-cons" disabled>
                                    <i class="fa fa-remove"></i>
                                    Đã đóng
                                </button>
                            @endif
                            <a href="{{ route('bill-assigns.index') }}?type=all" class="btn btn-danger btn-cons">
                                <i class="fa fa-remove"></i> Hủy
                            </a>
                    @endif


                </div>
            </div>
        </div>
        <div ng-if="loadingAll" ng-cloak>
            @include('partials.loading')
        </div>

    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.customercare.BillAssign')
    <script>
        app.controller('BillAssign', function ($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.form = new BillAssign(@json($billAssign), {mode: 'edit', scope: $scope});
            $scope.form.department_name = "{{$billAssign->department_name}}";
            $scope.form.employee_request = "{{$billAssign->employee_request}}";
            $scope.arrayInclude = arrayInclude;

            @include('customercare.bill_assign.formJS');

            $scope.submit = function (status) {
                if(status == 4) {
                    swal({
                        title: "Xác nhận đóng",
                        text: `Đồng ý đóng hoàn thiện hồ sơ này?`,
                        type: "warning",
                        html: true,
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                        closeOnConfirm: true
                    }, function (isConfirm) {
                        if (isConfirm) {
                            $scope.sendSubmit(status);
                        } else {
                            $scope.loading = false;
                        }
                        $scope.$apply();
                    })
                } else {
                    $scope.sendSubmit(status);
                }
            }

            $scope.sendSubmit = function (status) {
                $scope.loading = true;
                let data = $scope.form.submit_data;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('bill-assigns.update', ['id' => $billAssign->id]) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            toastr.success(response.message);
                            console.log(response.data.status);
                            if(response.data.status == 4) {
                                window.location.href = "{{ route('bill-assigns.index') }}?type=all";
                            } else {
                                window.location.href = "{{ route('bill-assigns.index') }}";
                            }
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading = false;
                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading = false;
                    },
                    complete: function () {
                        $scope.$applyAsync();
                    }
                });
            }
        })
    </script>
@endsection
