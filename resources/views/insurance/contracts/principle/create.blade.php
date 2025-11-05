@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Lập hợp đồng nguyên tắc mua bảo hiểm
@endsection

@section('content')
    <div ng-controller="ContractCreate">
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
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new InsurancePrincipleContract({}, {mode: 'edit', scope: $scope});
            $scope.fullName = "{{ $fullName }}";

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                let supplier_id = data.supplier_id;
                data.status = status;
                data = jsonToFormData(data);
                let dataSupplier = $scope.dataInsurances.find(i => i.supplier_id === parseInt(supplier_id));
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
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
                                url: "{{ route('insurance.principleContract.store') }}",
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
                        url: "{{ route('insurance.principleContract.store') }}",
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
                }
            }

            @include('insurance.contracts.principle.formJs')

            const urlParams = new URLSearchParams(window.location.search);
        });
    </script>
@endsection
