@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Phiếu yêu cầu đi kiểm tra sửa chữa - bảo hành: {{ $warranty_repair_request->code }}
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    @include('customercare.warranty_repair_requests.form')

    <div class="modal fade" id="transferDepartmentReception" tabindex="-1" role="dialog" aria-hidden="true" >
        <div class="modal-dialog modal-lg" style="width: 30%">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Xác nhận chuyển phòng tiếp nhận!</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Chọn phòng tiếp nhận <span class="text-danger">(*)</span></label>
                        <select class="form-control select2-in-modal" ng-model="form.changed_department_reception_id" style="font-size: 15px">
                            <option value="">Chọn phòng tiếp nhận</option>
                            <option ng-repeat="s in departments" value="<% s.id %>" ng-selected="s.id == form.changed_department_reception_id">
                                <% s.name %>
                            </option>
                        </select>
                        <span class="invalid-feedback d-block" role="alert"
                                ng-if="errors && errors.changed_department_reception_id">
                                <strong><% errors.changed_department_reception_id[0] %></strong>
                        </span>
                    </div>
                    <div class="form-group text-right">
                        <button type="button" class="btn btn-success btn-cons" ng-click="transferDepartmentReception()">
                            Chuyển phòng tiếp nhận
                        </button>
                        <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                            Hủy
                        </button>
                    </div>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>

@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

<script>
angular.module("App").requires.push('ui.bootstrap');
app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.show = true;
    $scope.loading = false;
    $scope.form = @json($warranty_repair_request);
    $scope.departments = @json(\App\Model\Common\Department::getForSelect());

    console.log($scope.form);

    $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;
    $scope.form.creator = $scope.form.employee_create ? $scope.form.employee_create.info.fullname : DEFAULT_USER.fullname;
    $scope.form.created_time = $scope.form.created_at ? moment($scope.form.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY') : moment().format('DD/MM/YYYY');

    @include('customercare.warranty_repair_requests.formJS')
    $scope.getListCustomerProducts(1);

    $scope.reject = function () {
        $scope.loading = true;
        const url = "{{ route('warrantyRepairRequest.reject', $warranty_repair_request->id) }}";
        $.ajax({
            type: 'POST',
            url: url,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                comment: $scope.form.comment
            },
            success: function(response) {
                if (response.success) {
                    window.location.href = "{{ route('warrantyRepairRequest.index') }}?type=all";
                    toastr.success('Thao tác thành công');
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
        });
    }

    $(document).on('click', '.transfer-department-reception', function(event) {
        $scope.form.changed_department_reception_id = null;
        $('.select2-in-modal').val(null).trigger('change');
        $('#transferDepartmentReception').modal('show');
    })

    $scope.transferDepartmentReception = function() {
        $scope.errors = {};
        $.ajax({
            type: 'GET',
            url: "{{ route('warrantyRepairRequest.transferDepartmentReception', $warranty_repair_request->id) }}",
            data: {
                changed_department_reception_id: $scope.form.changed_department_reception_id
            },
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    $('#transferDepartmentReception').modal('hide');
                    $scope.form.department_reception_id = $scope.form.changed_department_reception_id;
                    $('.department-reception').val($scope.form.changed_department_reception_id).trigger('change');
                } else {
                    $scope.errors = response.errors;
                    toastr.error(response.message);
                }
            },
            error: function(response) {
                toastr.error(response.message);
            },
            complete: function() {
                $scope.$applyAsync();
            }
        })
    }
})
</script>
@endsection
