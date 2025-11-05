@extends('layouts.app')

@section('css')
@endsection

@section('title')
Hợp đồng vận chuyển {{ $object->code }}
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
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Nhà cung cấp</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.supplier_id" ng-change="getSupplier()" disabled>
                                    <option value="">Chọn NCC</option>
                                    <option ng-repeat="s in form.suppliers" ng-value="s.id" ng-selected="s.id == form.supplier_id">
                                        <% s.code + ' - ' + s.fullname %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.supplier_id[0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Số km tính cước vượt trội</label>
                                <span class="text-danger">(*)</span>
                                <input type="number" class="form-control" ng-model="form.min_extra_km" disabled>
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.min_extra_km[0] %></strong>
                            </span>
                            </div>
                        </div>
                        {{--                    <div class="col-md-4">--}}
                        {{--                        <div class="form-group">--}}
                        {{--                            <label class="form-label">Kho xuất phát</label>--}}
                        {{--                            <span class="text-danger">(*)</span>--}}
                        {{--                            <select class="form-control select2" ng-model="form.warehouses" multiple ng-disabled="! form.price_list_valid_id">--}}
                        {{--                                <option ng-repeat="w in form.all_warehouses" ng-value="w.id" ng-selected="arrayInclude(form.warehouses, w.id)">--}}
                        {{--                                    <% w.name %>--}}
                        {{--                                </option>--}}
                        {{--                            </select>--}}
                        {{--                            <span class="invalid-feedback d-block" role="alert">--}}
                        {{--                                <strong><% errors.warehouses[0] %></strong>--}}
                        {{--                            </span>--}}
                        {{--                        </div>--}}
                        {{--                    </div>--}}

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Bảng giá hiệu lực</label>
                                <span class="text-danger">(*)</span>
                                <br>
                                <span><a href="/admin/price-list-valid-deliveries/<% form.price_list_valid_id %>" target="_blank"><% form.price_list_valid.code %></a></span>


                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.price_list_valid_id[0] %></strong>
                            </span>
                            </div>
                        </div>

                    </div>
                    <div class="row" ng-if="form.supplier.type == 1">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">CMT</label>
                                <span class="text-danger">(*)</span>
                                <input type="text" class="form-control" ng-model="form.identity_card_number disabled">
                                <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.identity_card_number[0] %></strong>
							</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Ngày cấp</label>
                                <span class="text-danger">(*)</span>
                                <input type="text" date-form class="form-control" ng-model="form.identity_card_date" disabled>
                                <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.identity_card_date[0] %></strong>
							</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Nơi cấp</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-dynamic" ng-model="form.identity_card_place" disabled>
                                    <option value="">Nơi cấp</option>
                                    <option ng-repeat="p in form.provinces" value="<% p.id %>" ng-selected="p.id == form.identity_card_place">
                                        <% p.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.identity_card_place[0] %></strong>
							</span>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.supplier.type == 2" disabled>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">MST</label>
                                <span class="text-danger">(*)</span>
                                <input type="text" class="form-control" ng-model="form.tax_code">
                                <span class="invalid-feedback d-block" role="alert">
								<strong><% errors.tax_code[0] %></strong>
							</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Người đại diện</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2-dynamic" ng-model="form.deputy_id" disabled>
                                    <option value="">Chọn người đại diện</option>
                                    <option ng-repeat="deputy in form.supplier.deputies"
                                            ng-value="deputy.id"
                                            ng-selected="form.deputy_id == deputy.id">
                                        <% deputy.name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
								<strong><% errors['deputy_id'][0] %></strong>
							</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Chức vụ</label>
                                <span class="text-danger">(*)</span>
                                <input class="form-control" type="text" ng-value="form.deputy_role" disabled>
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['deputy_role'][0] %></strong>
                            </span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tài khoản công ty</label>
                                <span class="text-danger">(*)</span>
                                <select class="form-control select2" ng-model="form.company_account_id" disabled>
                                    <option value="">Chọn tài khoản</option>
                                    <option ng-repeat="acc in form.accounts" value="<% acc.id %>" ng-selected="form.company_account_id == acc.id">
                                        <% acc.account_number %> tại <% acc.bank_name %> chi nhánh <% acc.bank_branch %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert">
								<strong><% errors['company_account_id'][0] %></strong>
							</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Ghi chú</label>
                                <input type="text" class="form-control" ng-model="form.note">
                                <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors.approver_comment[0] %></strong>
                            </span>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <hr>
                            <div class="form-group">
                                <label>File đính kèm (PDF) </label>
                                <span class="text-danger">(*)</span>
                                <div class="d-flex">
                                    <div class="document-item" ng-repeat="d in form.documents" >
                                        <a href="javascript:void(0)" class="remove" ng-click="deleteFile(d)">
                                            <i class="fa fa-times"></i>
                                        </a>
                                        <a href="<% d %>" target="blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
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
            <a href="{{ route('deliveryContract.all') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        @else
            @if ($object->canEdit())
                <a href="{{ route('deliveryContract.edit', $object->id) }}" class="btn btn-info btn-cons">
                    <i class="fa fa-pencil"></i> Sửa
                </a>
            @endIf
            @if ($object->canAnnexEdit())
                <a href="{{ route('deliveryContract.annexEdit', $object->id) }}" class="btn btn-info btn-cons">
                    <i class="fa fa-pencil"></i> Sửa
                </a>
            @endIf
            @if ($object->canUpdateWarehouse())
                <button ng-click="updateWarehouse()" class="btn btn-success btn-cons" ng-disabled="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-check"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Cập nhật
                </button>
            @endIf
            <a href="{{ route('deliveryContract.all') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        @endIf
    </div>
</div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
@include('partials.classes.common.DeliveryContract')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = new DeliveryContract(@json($object));
    $scope.form.warehouses = $scope.form.warehouses.map(val => val.id)
    $scope.arrayInclude = arrayInclude;
    @include('common.delivery_contracts.formJs')

    $scope.approve = function(status) {
        let data = {
            approver_comment: $scope.form.note,
            status: status
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryContract.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deliveryContract.all') }}";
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

    $scope.updateWarehouse = function() {
        let data = {
            warehouses: $scope.form.warehouses
        };
        $scope.loading.submit = true;
        $.ajax({
            type: 'POST',
            url: "{{ route('deliveryContract.updateWarehouse', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('deliveryContract.all') }}";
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
})
</script>
@endsection
