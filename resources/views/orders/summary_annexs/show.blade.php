@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<style>
    .no-adjusted {
        opacity: 0.4;
        background-color: #eee!important;
    }
</style>
@endsection

@section('title')
Phiếu điều chỉnh đơn hàng hãng {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Đơn hàng</label>
                                <div class="form-control">
                                    <a href="/admin/orders/order_summaries/<% form.parent.id %>/show"><% form.parent.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Hợp đồng</label>
                                <div class="form-control">
                                    <a href="/admin/orders/buy_contracts/<% form.contract.id %>/show"><% form.contract.code %></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Người duyệt</label>
                                <span class="text-danger">(*)</span>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Người duyệt..."
                                        ng-value="form.first_approver.info.fullname || form.first_approver.name" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Người tiếp nhận <span class="text-danger">(*)</span></label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" placeholder="Người tiếp nhận..."
                                        ng-value="form.approver.info.fullname || form.approver.name" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Tên hàng hóa</th>
                                <th rowspan="2">Model</th>
                                <th rowspan="2">Code đặt hàng</th>
                                <th rowspan="2">ĐVT</th>
                                <th rowspan="2">SL đặt</th>
                                <th rowspan="2">SL bổ sung</th>
                                <th rowspan="2">SL giảm</th>
                                <th colspan="3" style="width: 500px">Chi tiết giảm</th>
                                <th rowspan="2">SL sau điều chỉnh</th>
                                <th rowspan="2">SL trên hợp đồng</th>
                            </tr>
                            <tr>
                                <th>Yêu cầu</th>
                                <th>SL yêu cầu</th>
                                <th>Giảm</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat-start="product in form.products track by $index" ng-class="{'no-adjusted': !product.is_adjusted}">
                                <td rowspan="<% product.rowspan %>" class="text-center"><% $index + 1 %></td>
                                <td rowspan="<% product.rowspan %>"><% product.product_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.model_name %></td>
                                <td rowspan="<% product.rowspan %>"><% product.all_barcodes %></td>
                                <td rowspan="<% product.rowspan %>"><% product.unit_name %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.qty | number %></td>
                                <td rowspan="<% product.rowspan %>"><% product.addition %></td>
                                <td rowspan="<% product.rowspan %>" class="text-center"><% product.sum_reduction %></td>
                                <td colspan="3" class="p-0"></td>
                                <td rowspan="<% product.rowspan %>" class="text-center">
                                    <span ng-if="product.total_qty > 0"><% product.total_qty %></span>
                                    <span ng-if="product.total_qty == 0" class="text-danger"><b>Hủy</b></span>
                                </td>
                                <td rowspan="<% product.rowspan %>" class="text-center">
                                    <span ng-if="product.contract_qty"><% product.contract_qty | number %></span>
                                    <span ng-if="!product.contract_qty" class="text-danger">
                                        <b>Hủy</b>
                                    </span>
                                </td>
                            </tr>
                            <tr ng-repeat-start="d in product.details" ng-class="{'no-adjusted': !product.is_adjusted}">
                                <td>
                                    <a href="/admin/orders/order_requests/<% req.id %>/show"><% d.order_request.code %></a>
                                    - <% d.order_request.employee_create.info.fullname %> - <% d.order_request.employee_create.info.department.code %>
                                </td>
                                <td class="text-center"><% d.qty %></td>
                                <td>
                                    <% d.reduction %>
                                    <a data-toggle="collapse" href="#details-<% $parent.$index %>-<% $index %>" role="button"
                                        aria-expanded="false" title="Chi tiết">
                                        <i class="fa fa-info-circle"></i>
                                    </a>
                                </td>
                            </tr>
                            <tr ng-repeat-end>
                                <td colspan="3" id="details-cell-<% $parent.$index %>-<% $index %>" class="d-none">
                                    <div id="details-<% $parent.$index %>-<% $index %>"
                                        data-index="<% $parent.$index %>-<% $index %>" class="details collapse">
                                        <div ng-repeat="c in d.customers" class="d-flex align-items-center border-bottom py-1">
                                            <div class="w-75"><b><% c.customer_name %></b> cần <b><% c.qty | number %></b></div>
                                            <div class="ml-auto">
                                                Giảm:
                                                <input class="form-control d-inline-block short-quantity" ng-model="c.reduction">
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr ng-repeat-end></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    @if ($object->canApprove())
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        <textarea class="form-control" ng-model="form.comment" rows="3"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                    </div>
                    @else
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        <textarea class="form-control" ng-model="form.comment" rows="3" disabled></textarea>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve(2)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Không duyệt
        </button>
        <a href="{{ route('summaryAnnex.forFirstApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @elseif ($object->canAnnexContract())
        <a class="btn btn-info btn-cons" href="{{ route('summaryAnnex.annexContract', $object->id) }}">
            <i class="fa fa-pencil"></i>
            Tạo phụ lục hợp đồng
        </a>
        <a href="{{ route('summaryAnnex.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($object->canEdit())
            <a class="btn btn-info btn-cons" href="{{ route('summaryAnnex.edit', $object->id) }}">
                <i class="fa fa-pencil"></i>
                Sửa
            </a>
            @endIf
        <a href="{{ route('summaryAnnex.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @endIf
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.SummaryAnnexProductCustomerDetail')
@include('partials.classes.order.SummaryAnnexProductDetail')
@include('partials.classes.order.SummaryAnnexProduct')
@include('partials.classes.order.SummaryAnnex')
<script>
    $(document).on('show.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).removeClass('d-none');
    })

    $(document).on('hidden.bs.collapse', '.details', function () {
        let index = $(this).data('index');
        $("#details-cell-" + index).addClass('d-none');
    })
</script>
<script>
app.controller('Order', function($scope, $sce) {
    $scope.form = new SummaryAnnex(@json($data));
    $scope.loading = {};

    $scope.approve = function(status) {
        let data = {
            comment: $scope.form.comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('summaryAnnex.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('summaryAnnex.forFirstApprover') }}";
                } else {
                    toastr.warning(response.message);
                    $scope.errors = response.errors;
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.submit = false;
                $scope.$applyAsync();
            }
        });
    }
})
</script>
@endsection
