@extends('layouts.app')

@section('css')
    <style>
        .basic-table .head-col-1 {
            min-width: 60px;
            position: sticky;
            left: 0;
            z-index: 1;
            box-shadow: 0 0 0 0;
            background-color: #fafafa;
        }
    </style>

@endsection

@section('title')
Tổng hợp giá vận chuyển đề xuất {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Common">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12" ng-if="form.documents && form.documents.length">
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link h-100 d-flex align-items-center active" data-toggle="tab"
                                href="#summary" role="tab">
                                <span>Tổng hợp</span>
                            </a>
                        </li>
                        <li class="nav-item" ng-repeat="q in form.quotations">
                            <a class="nav-link h-100 d-flex align-items-center" data-toggle="tab"
                                href="#quotation<% $index %>" role="tab">
                                <span><% q.supplier_name %></span>
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="summary">
                            <div class="basic-table" >
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead >
                                        <tr>
                                            <th rowspan="2" class="head-col-1">Tuyến đường</th>
                                            <th rowspan="2">Số km</th>
                                            <th ng-repeat="v in form.base.vehicles" colspan="<% v.payloads.length * (form.quotations.length + 1) %>">
                                                <% v.vehicle_category.name %>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th ng-repeat="p in form.base.payloads" colspan="<% form.quotations.length + 1 %>">
                                                <% p.vehicle_payload.name %>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="head-col-1">Nhà cung cấp</th>
                                            <th>-</th>
                                            <th ng-repeat-start="p in form.base.payloads" class="d-none"></th>
                                            <th ng-repeat="q in form.quotations">
                                                <% q.supplier_name %>
                                            </th>
                                            <th>Duyệt</th>
                                            <th ng-repeat-end class="d-none"></th>
                                        </tr>
                                        <tr>
                                            <th class="head-col-1">Giá cước vượt trội</th>
                                            <th>-</th>
                                            <th ng-repeat-start="p in form.base.payloads" class="d-none"></th>
                                            <th ng-repeat="q in form.quotations" class="text-right" ng-class="{'text-success': q.payloads[$parent.$index]._extra_price == form.getMinExtraPrice($parent.$index)}">
                                                <% q.payloads[$parent.$index].extra_price %>
                                            </th>
                                            <th class="text-right">
                                                @if ($object->canApprove())
                                                <input class="form-control" ng-model="form.quotations[0].payloads[$index].approve_extra_price" style="width: 100px">
                                                @else
                                                <span ng-if="form.status == 2 || form.status == 3">-</span>
                                                <span ng-if="form.status == 1 || form.status == 4 || form.status == 5">
                                                    <% form.quotations[0].payloads[$index].approve_extra_price %>
                                                </span>
                                                @endIf
                                            </th>
                                            <th ng-repeat-end class="d-none"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="(indexR, r) in form.base.roads" >
                                            <td class="head-col-1">
                                              <% indexR %> - <%  r.road.name %>
                                            </td>
                                            <td class="text-center">
                                                <% r.km %>
                                            </td>
                                            <td ng-repeat-start="(indexP, p) in form.base.payloads" class="d-none"></td>
                                            <td ng-repeat="q in form.quotations" class="text-right"
                                                ng-class="{'text-success': q.payloads[indexP].roads[indexR]._cost == form.getMinCost(indexP, indexR), 'odd-col': ip % 2 != 0}">
                                                <% q.payloads[indexP].roads[indexR].cost %>
                                           </td>
                                            <td class="text-right" ng-class="{'odd-col': ip % 2 != 0}">
                                                @if ($object->canApprove())
                                                <input class="form-control" ng-model="form.quotations[0].payloads[indexP].roads[indexR].approve_cost">
                                                @else
                                                <span ng-if="form.status == 2 || form.status == 3">-</span>
                                                <span ng-if="form.status == 1 || form.status == 4 || form.status == 5">
                                                    <% form.quotations[0].payloads[indexP].roads[indexR].approve_cost %>
                                                </span>
                                                @endIf
                                            </td>
                                            <td ng-repeat-end class="d-none"></td>
                                        </tr>
                                        <tr ng-repeat-end class="d-none"></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" ng-repeat="q in form.quotations" id="quotation<% $index %>">
                            <div class="form-group" ng-if="q.attachment">
                                <label>File báo giá</label>
                                <a ng-href="<% q.attachment.path %>"><% q.attachment.name %></a>
                            </div>
                            <div class="basic-table table-responsive w-100">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead class="sticky-thead">
                                        <tr>
                                            <th rowspan="2" class="head-col-1">Tuyến đường</th>
                                            <th rowspan="2">Số km</th>
                                            <th ng-repeat="v in q.vehicles" colspan="<% v.payloads.length %>">
                                                <% v.vehicle_category.name%>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th ng-repeat="p in q.payloads">
                                                <% p.vehicle_payload.name %>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th class="head-col-1">Giá cước vượt trội</th>
                                            <th>-</th>
                                            <th ng-repeat="p in q.payloads" class="text-right">
                                                <% p.extra_price %>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="r in q.roads">
                                            <td class="head-col-1">
                                                <% r.road.name %>
                                            </td>
                                            <td class="text-center">
                                                <% r.km %>
                                            </td>
                                            <td ng-repeat="p in q.payloads" class="text-right">
                                                <% p.roads[$parent.$index].cost %>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            @if (Auth::user()->id == $object->created_by)
                            <div class="mt-1 text-right" ng-if="q.status == 1">
                                <a href="{{ route('deliveryContract.create') }}?delivery_cost_summary_quotation_id=<% q.id %>" class="btn btn-success btn-cons">
                                    <i class="fa fa-check"></i> Lập hợp đồng
                                </a>
                            </div>
                            @endIf
                        </div>
                    </div>
                </div>
            </div>

            @if ($object->canApprove())
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt <span class="text-danger">(*)</span></h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors.approver_comment[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            @else
            <div class="card" ng-if="form.approver_comment">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <textarea class="form-control" rows="3" ng-model="form.approver_comment" disabled></textarea>
                    </div>
                </div>
            </div>
            @endIf
        </div>
    </div>

    <div class="modal fade" id="validRoads" tabindex="-1" role="dialog" aria-hidden="true">
        <form method="POST" role="form" id="createRoadForm">
            @csrf
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Dữ liệu đã tồn tại</h4>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th style="min-width: 250px">Tên</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="r in validRoads">
                                    <td class="text-center"><% $index + 1 %></td>
                                    <td><% r %></td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>

    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button ng-click="approve(1)" class="btn btn-success btn-cons" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-check"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button ng-click="approve(3)" class="btn btn-danger btn-cons" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        <a href="{{ route('DeliveryCostSummary.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @else
        @if ($object->canEdit())
        <a href="{{ route('DeliveryCostSummary.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('DeliveryCostSummary.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
        @endIf
    </div>
</div>
@endsection

@section('script')
@include('partials.classes.common.DeliveryCostSummary')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = new DeliveryCostSummary(@json($object));
    console.log($scope.form.quotations)
    $scope.arrayInclude = arrayInclude;
    $scope.getFileName = getFileName;

    $scope.approve = function(status) {
        let data = $scope.form.approve_data;
        data.status = status;
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('DeliveryCostSummary.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('DeliveryCostSummary.forApprover') }}";
                } else {
                    toastr.warning(response.message);

                    if(response.type_error && response.type_error == 'valid_road') {
                        $scope.validRoads = response.data;
                        $('#validRoads').modal('show');
                    }

                    $scope.errors = response.errors;
                    $scope.loading.submit = false;

                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
