@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
@endsection

@section('title')
Phụ lục hợp đồng
@endsection

@section('content')
<div ng-controller="Order">
    <div class="row">
        <div class="col-md-9">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Chi tiết</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_at %>
                    </div>
                </div>
                <div class="card-block">
                    <table class="table table-hover table-condensed table-bordered table-head-border">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên hàng hóa</th>
                                <th>Model</th>
                                <th>Code đặt hàng</th>
                                <th>ĐVT</th>
                                <th>SL trên hợp đồng</th>
                                <th>SL sau điều chỉnh</th>
                                <th>Giá thay đổi (<% form.contract.currency %>)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in form.products track by $index">
                                <td class="text-center"><% $index + 1 %></td>
                                <td><% product.product_name %></td>
                                <td><% product.model_name %></td>
                                <td><% product.all_barcodes %></td>
                                <td><% product.unit_name %></td>
                                <td class="text-center"><% product.contract_qty | number %></td>
                                <td class="text-center"><% product.total_qty | number %></td>
                                <td class="text-right"><% product.price_change | number %></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="7" class="text-center"><b>Giá trị tăng</b></td>
                                <td class="text-right"><b><% form.sum_addition | number %></b></td>
                            </tr>
                            <tr>
                                <td colspan="7" class="text-center"><b>Giá trị giảm</b></td>
                                <td class="text-right"><b><% -form.sum_reduction | number %></b></td>
                            </tr>
                            <tr>
                                <td colspan="7" class="text-center"><b>Giá trị thay đổi</b></td>
                                <td class="text-right"><b><% (form.sum_addition + form.sum_reduction) | number %></b></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex">
                    <h4>Điều khoản thay đổi</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        {!! $object->term !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Thông tin chung</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label>Điều chỉnh cho hợp đồng</label>
                        <div class="form-control">
                            <a href="/admin/orders/buy_contracts/<% form.contract.id %>/show"><% form.contract.code %></a>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Người duyệt</label>
                        <span class="text-danger">(*)</span>
                        <div class="input-group mb-0">
                            <input type="text" class="form-control" placeholder="Người duyệt..."
                                ng-value="form.approver.info.fullname || form.approver.name" disabled>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Ghi chú duyệt</h4>
                </div>
                <div class="card-block">
                    <div class="form-group">
                        <label>Ghi chú duyệt</label>
                        @if ($object->canApprove())
                        <textarea class="form-control" rows="3" ng-model="form.comment"></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                        @else
                        <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                        @endIf
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canApprove())
        <button type="button" class="btn btn-success btn-cons" ng-click="approve(1)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            Duyệt
        </button>
        <button type="button" class="btn btn-danger btn-cons" ng-click="approve(3)" ng-disabled="loading.submit">
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            Không duyệt
        </button>
        <a href="{{ route('buyContractAnnex.forApprover') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
        @else
            @if ($object->canEdit())
            <a class="btn btn-info btn-cons" href="{{ route('buyContractAnnex.edit', $object->id) }}">
                <i class="fa fa-pencil"></i>
                Sửa
            </a>
            @endIf
        <a href="{{ route('buyContractAnnex.index') }}" class="btn btn-danger btn-cons">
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
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.order.BuyContractAnnexProduct')
@include('partials.classes.order.BuyContractAnnex')
<script>
app.controller('Order', function($scope, $sce) {
    let data = @json($object);
    $scope.form = new BuyContractAnnex(data);
    $scope.loading = {};

    $scope.approve = function(status) {
        let data = {
            comment: $scope.form.comment,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('buyContractAnnex.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('buyContractAnnex.forApprover') }}";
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
