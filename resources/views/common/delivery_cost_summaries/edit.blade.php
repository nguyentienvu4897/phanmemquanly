@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Sửa tổng hợp giá vận chuyển đề xuất {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.delivery_cost_summaries.form')

    <!-- Modal -->
    <div class="modal fade" id="editRoadPayloadsModal" role="dialog" aria-labelledby="editRoadPayloadsModal"
         aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importQuotationModalLabel"><% modalTitle %></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive w-100">
                        <table class="table table-bordered no-more-tables table-hover table-head-border">
                            <thead>
                            <tr>
                                <th rowspan="2">Tuyến đường</th>
                                <th rowspan="2">Số km</th>
                                <th ng-repeat="v in quotationVehicles" colspan="<% v.payloads.length %>">
                                    <% v.vehicle_category.name%>
                                </th>
                            </tr>
                            <tr>
                                <th ng-repeat="p in quotationPayloads">
                                    <% p.vehicle_payload.name %>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td>
                                    <% roadEdit.road.name %>
                                </td>
                                <td class="text-center">
                                    <% roadEdit.km %>
                                </td>
                                <td ng-repeat="r in quotationPayloadRoads" class="text-right">
                                    <input class="form-control" ng-model="r._cost">
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                    <button type="button" class="btn btn-primary" ng-disabled="loading" ng-click="saveRoadPayloads()">
                        <i ng-if="!loading" class="fa fa-save"></i>
                        <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                        Lưu lại
                    </button>
                </div>
            </div>
        </div>
    </div>

        <div class="modal fade" id="editExtraPriceModal" role="dialog" aria-labelledby="editExtraPriceModal"
             aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="importQuotationModalLabel"><% modalTitle %></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive w-100">
                            <table class="table table-bordered no-more-tables table-hover table-head-border">
                                <thead>
                                <tr>
                                    <th rowspan="2">Tuyến đường</th>
                                    <th ng-repeat="v in quotationVehicles" colspan="<% v.payloads.length %>">
                                        <% v.vehicle_category.name%>
                                    </th>
                                </tr>
                                <tr>
                                    <th ng-repeat="p in quotationPayloads">
                                        <% p.vehicle_payload.name %>
                                    </th>
                                </tr>
                                <tr>
                                    <th>Giá cước vượt trội</th>
                                    <th ng-repeat="p in quotationPayloads" class="text-right">
                                        <input class="form-control" ng-model="p._extra_price">
                                    </th>
                                </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Đóng</button>
                        <button type="button" class="btn btn-primary" ng-disabled="loading" ng-click="saveExtraPrice()">
                            <i ng-if="!loading" class="fa fa-save"></i>
                            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                            Lưu lại
                        </button>
                    </div>
                </div>
            </div>
        </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.common.DeliveryCostSummary')
<script>
app.controller('Common', function($scope) {
    $scope.form = new DeliveryCostSummary(@json($object));
    $scope.form.quotation_deleted_ids = [];
    $scope.quotationUpdate = null;
    $scope.quotationVehicles = [];
    $scope.quotationPayloads = [];
    $scope.quotationPayloadRoads = [];
    $scope.roadEdit = null;
    $scope.roadIndex = null;
    @include('common.delivery_cost_summaries.formJs')

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.addition_attachments.forEach((val, index) => {
            data.append('attachments[]', $('#document' + index).get(0).files[0]);
        });
        $.ajax({
            type: 'POST',
            processData: false,
            contentType: false,
            url: "{{ route('DeliveryCostSummary.update', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: (data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('DeliveryCostSummary.index') }}?type=all";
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
                    url: "{{ route('DeliveryCostSummary.deleteFile', $object->id) }}",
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

    $scope.removeQuotation = function (index, quotation) {
        swal({
            title: "Xóa báo giá",
            text: `Bạn có chắc chắn muốn xóa báo giá của nhà cung cấp:<br> <b>${quotation.supplier_name}</b>`,
            type: "warning",
            html: true,
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function(isConfirm) {
            if (isConfirm) {
                $scope.form.quotation_deleted_ids.push(quotation.id)
                $scope.form.removeQuotation(index);
                $scope.$apply()
            }
        })
    }

    $scope.showEditExtraPrice = function (index, q) {
        $('#editExtraPriceModal').modal('show')
        $scope.loading = false;
        $scope.quotationUpdate = q;
        $scope.modalTitle = 'Cập nhật giá cước vượt trội, NCC: ' + q.supplier_name
        $scope.quotationVehicles = angular.copy(q.vehicles);
        $scope.quotationPayloads = angular.copy(q.payloads);
    }

    $scope.saveExtraPrice = function () {
        $scope.loading = true;
        const data = $scope.quotationPayloads.map(p => {
            return {parent_id: p.parent_id, vehicle_payload_id: p.vehicle_payload_id, extra_price: parseInt(p._extra_price)}
        })
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('DeliveryCostSummary.updateExtraPrice') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify({ extra_prices: data, delivery_cost_summary_id: $scope.form.id }),
            success: function(response) {
                if (response.success) {
                    toastr.success('Cập nhật thành công');
                    // update lại giá trị cost
                    $scope.quotationUpdate.payloads.forEach((p, i) => {
                        p.extra_price = data[i].extra_price
                    })
                    $('#editExtraPriceModal').modal('hide')
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });
    }

    $scope.showEditRoad = function (r, index, q) {
        $('#editRoadPayloadsModal').modal('show')
        $scope.quotationUpdate = q;
        $scope.modalTitle = r.road.name;
        $scope.roadEdit = r;
        $scope.roadIndex = index;
        $scope.quotationVehicles = angular.copy(q.vehicles);
        $scope.quotationPayloads = angular.copy(q.payloads);
        $scope.quotationPayloadRoads = [];
        $scope.loading = false;
        $scope.quotationPayloads.forEach(p => {
            $scope.quotationPayloadRoads.push(Object.assign({}, p.roads[index]))
        })
    }
    $scope.saveRoadPayloads = function () {
        $scope.loading = true;
        const data = $scope.quotationPayloadRoads.map(p => {
            return {parent_id: p.parent_id, road_id: p.road.id, cost: parseInt(p._cost)}
        })
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('DeliveryCostSummary.updatePayLoadRoads') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify({ payload_roads: data, delivery_cost_summary_id: $scope.form.id }),
            success: function(response) {
                if (response.success) {
                    toastr.success('Cập nhật thành công');
                    // update lại giá trị cost
                    $scope.quotationUpdate.payloads.forEach((p, i) => {
                        p.roads[$scope.roadIndex].cost = data[i].cost
                    })
                    $('#editRoadPayloadsModal').modal('hide')
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading = false;
                $scope.$applyAsync();
            }
        });
    }


})
</script>
@endsection
