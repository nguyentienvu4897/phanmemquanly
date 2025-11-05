@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu nhập kết quả {{ $object->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairHandleRequest">
    @include('customercare.warranty_repair_import_results.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('customercare.warranty_repair_import_results.WrImportResult')
<script>
app.controller('WarrantyRepairHandleRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.form = new WrImportResult(@json($object), {scope: $scope, mode: 'edit'});
    $wr_assign_task = @json($wr_assign_task);
    $scope.form.wr_assign_task_timesheet = $wr_assign_task.timesheets;

    @include('customercare.warranty_repair_import_results.formJS')

    $scope.submitData = function (status) {
        $scope.loading = true;
        let data = $scope.form.submit_data;
        data.status = status;

        product_repair_is_completed = data.product_repairs.filter(p => p.is_completed == 1);
        product_warranty_is_completed = data.product_warrantys.filter(p => p.is_completed == 1);
        product_assembly_is_completed = data.product_assembly.filter(p => p.is_completed == 1);
        revenue_cost_is_completed = data.revenue_costs.filter(p => p.is_completed == 1);
        is_completed = product_repair_is_completed.concat(product_warranty_is_completed).concat(product_assembly_is_completed).concat(revenue_cost_is_completed);

        data.product_assembly = JSON.stringify(data.product_assembly);
        data.product_repairs = JSON.stringify(data.product_repairs);
        data.product_warrantys = JSON.stringify(data.product_warrantys);
        data = jsonToFormData(data);
        Object.keys($scope.addition_attachments).forEach((key) => {
            $scope.addition_attachments[key].forEach (function (val, index) {
                data.append(`attachments[${key}][]`, $(`#${key}_document` + index).get(0).files[0]);
            })
        });
        $scope.form.service_warrantys.forEach((val, index) => {
            if (val.file_name) data.append(`service_warrantys[${index}][attachment]`, $('#sw_document' + index).get(0).files[0]);
        });
        $scope.form.service_repairs.forEach((val, index) => {
            if (val.file_name) data.append(`service_repairs[${index}][attachment]`, $('#sr_document' + index).get(0).files[0]);
        });
        $scope.form.delivery_costs.forEach((val, index) => {
            if (val.file_name) data.append(`delivery_costs[${index}][attachment]`, $('#dcost_document' + index).get(0).files[0]);
        });
        $scope.form.other_costs.forEach((val, index) => {
            if (val.file_name) data.append(`other_costs[${index}][attachment]`, $('#ocost_document' + index).get(0).files[0]);
        });
        const url = "{{ route('WrImportResults.update', $object->id) }}";

        if (is_completed.length == 0 && status == 2) {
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
                                    window.location.href = "{{ route('WrImportResults.index') }}?type=all";
                                    toastr.success('Chỉnh sửa phiếu nhập kết quả thành công!');
                                } else {
                                    $scope.errors = response.errors;
                                    $scope.hasErr = true;
                                    toastr.warning(response.message);
                                    $scope.loading = false;
                                }
                            },
                            error: function(err) {
                                toastr.error('Đã có lỗi xảy ra');
                                $scope.loading = false;
                            },
                            complete: function() {
                                $scope.$applyAsync();
                            }
                        });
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
                        window.location.href = "{{ route('WrImportResults.index') }}?type=all";
                        toastr.success('Chỉnh sửa phiếu nhập kết quả thành công!');
                    } else {
                        if (response.type == 'check_product_export') {
                            $scope.data_errors = response.data;
                            $('#checkProductExportError').modal('show');
                        } else {
                            $scope.errors = response.errors;
                            $scope.hasErr = true;
                            toastr.warning(response.message);
                        }
                        $scope.loading = false;
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                    $scope.loading = false;
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        }
    }

    $scope.deleteFile = function(file, position) {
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
                    url: "{{ route('WrImportResults.deleteFile', $object->id) }}",
                    data: {
                        file: file,
                        position: position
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
})
</script>
@endsection
