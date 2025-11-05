@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Tạo phiếu đề nghị thanh toán
@endsection

@section('content')
<div ng-controller="Bill">
    @include('income_expenditure.bill_payment_requests.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submitSave()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <button type="button" class="btn btn-success btn-cons" ng-click="submitAndSendTPApprove()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu và gửi duyệt
        </button>
        <a href="{{ route('bill_payment_request.index') }}?_type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>

    <div class="modal fade" id="detailDeliveryTrip" role="dialog" aria-labelledby="detailDeliveryTrip"
         aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-large">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 id="searchProductLabel" class="semi-bold">Chi tiết chuyến xe</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered no-more-tables table-head-border">
                        <thead>
                        <tr>
                            <th rowspan="2">Số chuyến xe</th>
                            <th rowspan="2">Phiếu hạch toán</th>
                            <th rowspan="2">Xe tính cước</th>
                            <th rowspan="2">Số km</th>
                            <th rowspan="2">Km phụ trội</th>
                            <th colspan="2">Cước tính toán</th>
                            <th rowspan="2">Cước thực tế</th>
                            <th rowspan="2">Thuế</th>
                            <th rowspan="2">Cước sau thuế</th>
                            <th rowspan="2">Tuyến đường</th>
                            <th rowspan="2">Xe</th>
                            <th rowspan="2">Nhân viên kinh doanh</th>
                        </tr>
                        <tr>
                            <th>Chính</th>
                            <th>Phụ trội</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td><% delivery_trip.name %></td>
                            <td ng-if="detail.other_delivery_trip_accounting_code"><a href="/admin/warehouse/other_delivery_trip_accounting/<% detail.other_delivery_trip_accounting_id %>/" target="_blank"><% detail.other_delivery_trip_accounting_code %></a></td>
                            <td ng-if="detail.delivery_trip_accounting_code"><a href="/admin/warehouse/delivery_trip_accounting/<% detail.delivery_trip_accounting_id %>/" target="_blank"><% detail.delivery_trip_accounting_code %></a></td>
                            <td><% delivery_trip.vehicle_category.name + ' - ' + delivery_trip.vehicle_payload.name %></td>
                            <td><% delivery_trip.total_km_actual | number %></td>
                            <td><% delivery_trip.km_additional | number %></td>
                            <td><% delivery_trip.delivery_recipe | number %></td>
                            <td><% delivery_trip.price_additional | number %></td>
                            <td><% delivery_trip.total_cost_transition | number %></td>
                            <td><% delivery_trip.delivery_tax | number %></td>
                            <td><% delivery_trip.total_cost_transition_after_vat | number %></td>
                            <td><% delivery_trip.road.name %></td>
                            <td><% delivery_trip.license_plate %> - <% delivery_trip.driver_name %></td>
                            <td><% delivery_trip.employees %></td>
                        </tr>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.IncomeExpenditure.BillPaymentRequest')
<script>
    const TYPE_MONEYS = @json(\App\Model\Accounting\Currency::getForSelect());
    app.controller('Bill', function($scope) {
    $scope.loading = {};
    $scope.form = new BillPaymentRequest({}, {scope: $scope, mode: 'create'});
    $scope.arrayInclude = arrayInclude;
    @include('income_expenditure.bill_payment_requests.formJs');


    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.mode = 'create';
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('bill_payment_request.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('bill_payment_request.index') }}?_type=all";
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                    $scope.loading.submit = false;
                }
            },
            error: function() {
                $scope.loading.submit = false;
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.submitSave = function () {
        $scope.form.status = 1;
        $scope.submit();
    }

    $scope.submitAndSendTPApprove = function () {
        if (!$scope.form.is_valid_money) {
            toastr.warning('Tổng số tiền chi theo phiếu xuất hàng và số tiền đề nghị chi không khớp nhau!');
            return;
        }
        $scope.form.status = 2;
        $scope.submit();
    }

})
</script>
@endsection
