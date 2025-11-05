@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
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
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
@endsection
@section('title')
    Sửa hợp đồng nguyên tắc mua bảo hiểm: {{ $object['code_input'] }}
@endsection
@section('content')
    <div ng-controller="ContractShow">
        @include('insurance.contracts.principle.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('insurance.contracts.principle.partials.InsurancePrincipleContract')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.price_types = price_types;
            @include('insurance.contracts.principle.formJs')
            $scope.form = new InsurancePrincipleContract(@json($object), {mode: 'edit', scope: $scope});
            $scope.loading = {};
            $scope.form.isEdit = true;
            let code = $scope.form.supplier.code;
            let fullname = $scope.form.supplier.fullname;
            let supplier_id = $scope.form.supplier_id;
            $('.select2-supplier-all').empty();
            // Thêm option mới với giá trị tương ứng và sử dụng ng-value
            var option = $(`<option ng-value="${supplier_id}" selected="selected">${code} - ${fullname}</option>`);
            setTimeout(() => {
                $('.select2-supplier-all').html(option);
            });
            $scope.$applyAsync();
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
                            url: "{{ route('insurance.principleContract.deleteFile', $object['id']) }}",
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
            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                let supplier_id = data.supplier_id;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                let dataSupplier = $scope.dataInsurances.find(i => i.supplier_id === parseInt(supplier_id));
                if (dataSupplier && status == 2) {
                    swal({
                            title: "Nhà cung cấp đã bị trùng với hợp đồng BH đã có. Nếu bạn lưu thì hợp đồng BH đã có sẽ hết hiệu lực!",
                            text: "Bạn có chắc chắn muốn thay đổi?",
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: "btn-danger",
                            confirmButtonText: "Xác nhận",
                            cancelButtonText: "Hủy",
                            closeOnConfirm: false
                        }, function(isConfirm) {
                            if (isConfirm) {
                                $.ajax({
                                    type: 'POST',
                                    url: "{{ route('insurance.principleContract.update', $object->id) }}",
                                    headers: {
                                        'X-CSRF-TOKEN': CSRF_TOKEN
                                    },
                                    processData: false,
                                    contentType: false,
                                    data: data,
                                    success: function(response) {
                                        if (response.success) {
                                            toastr.success(response.message);
                                            window.location.href = "{{ route('insurance.principleContract.index') }}?type=all";
                                        } else {
                                            $scope.errors = response.errors;
                                            toastr.warning(response.message);
                                        }
                                    },
                                    error: function() {
                                        toastr.error('Đã có lỗi xảy ra');
                                    },
                                    complete: function() {
                                        $scope.loading.submit = false;
                                        $scope.$applyAsync();
                                    }
                                });
                                swal.close();
                                $scope.$applyAsync()
                            } else {
                                $scope.loading.submit = false;
                                swal.close();
                                $scope.$applyAsync();
                            }
                        })
                } else {
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('insurance.principleContract.update', $object->id) }}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        processData: false,
                        contentType: false,
                        data: data,
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                window.location.href = "{{ route('insurance.principleContract.index') }}";
                            } else {
                                $scope.errors = response.errors;
                                toastr.warning(response.message);
                            }
                        },
                        error: function() {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function() {
                            $scope.loading.submit = false;
                            $scope.$applyAsync();
                        }
                    });
                }
            }
        });

    </script>
@endsection
