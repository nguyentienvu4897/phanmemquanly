@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Đề xuất duyệt Proforma Invoice: {{ $req->code }}
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                Ngày tạo: <% form.created_at %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                Người tạo: <% form.creator %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                Đặt cho đơn hàng: <a href="/admin/orders/order_summaries/<% form.parent.id %>/show"><% form.parent.code %></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                Thương hiệu: <% form.brand_name %>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Nhà cung cấp</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in suppliers" ng-value="s.id" ng-selected="form.supplier_id == s.id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Người duyệt</label>
                                <span class="text-danger">(*)</span>
                                <input type="text" class="form-control" placeholder="Người duyệt..."
                                    ng-value="form.approver.info.fullname" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Đơn vị tiền tệ</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.currency" disabled>
                                    <option value="">Chọn đơn vị tiền</option>
                                    <option ng-repeat="c in currencies" ng-value="c" ng-selected="form.currency == c">
                                        <% c %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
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
        </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Chi tiết</h4>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa"
                            role="tab" aria-expanded="true" >
                                Hàng hóa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi"
                                role="tab" aria-expanded="false">
                                Chi phí
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom mb-3">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Tên hàng hóa</th>
                                            <th>Model</th>
                                            <th>Code đặt hàng</th>
                                            <th>HS Code</th>
                                            <th>ĐVT</th>
                                            <th>SL đặt</th>
                                            <th>Giá công bố của công ty (VNĐ)</th>
                                            <th>Giá NCC đề xuất <% form.currency ? '(' + form.currency + ')' : '' %></th>
                                            <th>Tổng tiền <% form.currency ? '(' + form.currency + ')' : '' %></th>
                                            <th>Thời gian dự kiến hàng về</th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products track by $index">
                                            <td class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td><% product.product_name %></td>
                                            <td><% product.model_name %></td>
                                            <td><% product.all_barcodes %></td>
                                            <td><% product.hs_code %></td>
                                            <td><% product.unit_name %></td>
                                            <td><% product.qty | number %></td>
                                            <td class="text-right"><% product.price | number %></td>
                                            <td class="text-right"><% product.supplier_price | my_number %></td>
                                            <td class="text-right"><% product.total_amount | my_number %></td>
                                            <td><% product.expected_time %></td>
                                            <td><% product.note %></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Chi phí</th>
                                    <th>Giá trị</th>
                                    <th>File đính kèm</th>
                                </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="cost in form.costs">
                                        <td><% $index + 1 %></td>
                                        <td><% cost.name %></td>
                                        <td><% cost.value %></td>
                                        <td style="width: 150px">
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="document-item">
                                                    <a href="<% cost.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="<% cost.attachment %>" target="_blank" class="mt-1">File</a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="4">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row">
                        <div class="offset-md-6 col-md-3 text-right">
                            Thành tiền <% form.currency ? '(' + form.currency + ')' : '' %>
                        </div>
                        <div class="col-md-3 p-b-10">
                            <input class="form-control text-right" value="<% form.total_product_cost | number %>" type="text"
                                disabled>
                        </div>
                    </div>
                    <div class="row" ng-repeat="cost in form.costs">
                        <div class="offset-md-6 col-md-3 text-right">
                            <% cost.name %> <% form.currency ? '(' + form.currency + ')' : '' %>
                        </div>
                        <div class="col-md-3 p-b-10">
                            <input class="form-control text-right" value="<% cost.value %>" type="text"
                                disabled>
                        </div>
                    </div>
                    <div class="row">
                        <div class="offset-md-6 col-md-3 text-right">
                            Tổng thanh toán <% form.currency ? '(' + form.currency + ')' : '' %>
                        </div>
                        <div class="col-md-3 p-b-10">
                            <input class="form-control text-right" value="<% form.payed_cost | number %>" type="text"
                                disabled>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                @if ($req->canApprove())
                    <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                    <span class="invalid-feedback d-block" role="alert"
                        ng-if="errors && errors['comment']">
                        <strong><% errors['comment'][0] %></strong>
                    </span>
                @else
                    <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                @endIf
                </div>
            </div>
        </div>
    </div>

    <hr>
    <div class="text-right">
        <a href="{{ route('buyRequest.print', $req->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-print"></i> Xem mẫu in
        </a>
        @if ($req->canApprove())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="submit(3)">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        <a href="{{ route('buyRequest.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @elseif ($req->canCreateBuyContract())
        <a href="{{ route('buyContract.create') }}?request={{$req->id}}" class="btn btn-success btn-cons">
            <i class="fa fa-check"></i> Tạo hợp đồng
        </a>
        <a href="{{ route('buyRequest.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
        <a href="{{ route('buyRequest.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @endIf
    </div>

    @include('partials.modals.searchEmployee')
    @include('orders.buy_requests.previousPriceModal')

</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
@include('partials.classes.order.BuyRequestCost')
@include('partials.classes.order.BuyRequestProduct')
@include('partials.classes.order.BuyRequest')
<script>
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new BuyRequest(@json($req), 'show');
    $scope.loading = {};

    $scope.suppliers = @json($suppliers);
    $scope.currencies = currencies;
    $scope.getFileName = getFileName;

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = {
            status: status,
            comment: $scope.form.comment
        };
        $.ajax({
            type: 'POST',
            url: "{{ route('buyRequest.approve', $req->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('buyRequest.forApprover') }}";
                } else {
                    toastr.warning(response.message);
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

    @include('orders.buy_requests.previousPriceModalJs')

})
</script>
@endsection
