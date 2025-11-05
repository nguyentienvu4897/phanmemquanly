@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu duyệt kết quả
@endsection

@section('content')
<div ng-controller="WarrantyRepairInformationRequest">
    @include('customercare.wr_approve_results.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('customercare.wr_approve_results.WrApproveResult')
<script>
app.controller('WarrantyRepairInformationRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.form = new WrApproveResult(@json($data), {scope: $scope, mode: 'create'});
    $wr_assign_task = @json($object);
    $scope.form.wr_assign_task_timesheet = $wr_assign_task.timesheets;

    console.log($scope.form);

    @include('customercare.wr_approve_results.formJS')

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        if (status) data.status = status;
        product_repair_is_completed = data.product_repairs.filter(p =>
            p.is_completed == 1 ||
            (p.services && p.services.find(s => s.is_completed == 1)) ||
            (p.products && p.products.find(s => s.is_completed == 1))
        );
        product_warranty_is_completed = data.product_warrantys.filter(p =>
            p.is_completed == 1 ||
            (p.services && p.services.find(s => s.is_completed == 1)) ||
            (p.products && p.products.find(s => s.is_completed == 1))
        );
        product_extend_is_completed = data.extend_products.filter(p =>
            (p.services && p.services.find(s => s.is_completed == 1)) ||
            (p.products && p.products.find(s => s.is_completed == 1))
        );
        product_assembly_length = data.assembly.length;
        revenue_cost_is_completed = data.revenue_costs.filter(p => p.is_completed == 1);
        is_completed = product_repair_is_completed.concat(product_warranty_is_completed).concat(revenue_cost_is_completed).concat(product_extend_is_completed);

        if (is_completed.length == 0 && data.assembly.length == 0 && status != 3) {
            data.status = 2;
        }

        data.assembly = JSON.stringify(data.assembly);
        data.product_repairs = JSON.stringify(data.product_repairs);
        data.product_warrantys = JSON.stringify(data.product_warrantys);
        data.extend_products = JSON.stringify(data.extend_products);
        data = jsonToFormData(data);

        Object.keys($scope.addition_attachments).forEach((key) => {
            $scope.addition_attachments[key].forEach (function (val, index) {
                data.append(`attachments[${key}][]`, $(`#${key}_document` + index).get(0).files[0]);
            })
        });

        $scope.form.delivery_costs.forEach((val, index) => {
            if (val.file_name) data.append(`delivery_costs[${index}][attachment]`, $('#dcost_document' + index).get(0).files[0]);
        });
        $scope.form.other_costs.forEach((val, index) => {
            if (val.file_name) data.append(`other_costs[${index}][attachment]`, $('#ocost_document' + index).get(0).files[0]);
        });

        $scope.loading = true;
        const url = "{{ route('WrApproveResults.store') }}";

        if (is_completed.length == 0 && product_assembly_length == 0 && status != 3) {
            swal({
                    title: "Xác nhận!",
                    text: 'Phiếu không hoàn thành công việc, bạn có đồng ý không?',
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function (isConfirm) {
                    if (isConfirm) {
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
                                    window.location.href = "{{ route('WrApproveResults.index') }}?type=all";
                                    toastr.success('Thao tác thành công!');
                                } else {
                                    $scope.errors = response.errors;
                                    $scope.hasErr = true;
                                    toastr.warning(response.message);
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function() {
                                $scope.loading = false;
                                $scope.$applyAsync();
                            }
                        })
                    } else {
                        $scope.loading = false;
                        $scope.$applyAsync();
                    }
                })
        } else {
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
                        window.location.href = "{{ route('WrApproveResults.index') }}?type=all";
                        toastr.success('Thao tác thành công!');
                    } else {
                        if (response.type == 'check_product_export') {
                            $scope.data_errors = response.data;
                            $('#checkProductExportError').modal('show');
                        } else {
                            $scope.errors = response.errors;
                            $scope.hasErr = true;
                            toastr.warning(response.message);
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
    }

    $scope.reject = function () {
        $scope.loading = true;
        const url = "{{ route('WrApproveResults.unApprove') }}";
        sendRequest({
            type: 'POST',
            url: url,
            data: {
                wr_import_result_id: $scope.form.wr_import_result_id,
                approve_comment: $scope.form.approve_comment
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('WrImportResults.index') }}?type=wait_approve_result";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading = false;
                }
            },
            error: function () {
                $scope.loading = false;
                toastr.error('Đã có lỗi xảy ra');
            },
        }, $scope)
    }

})
</script>
@endsection
