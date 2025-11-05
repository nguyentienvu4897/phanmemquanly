@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<style>
    .range-radio {
        width: 160px;
    }
</style>
@endsection

@section('title')
Chương trình khuyến mại {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Sale">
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
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#thong_tin" role="tab" aria-expanded="true">
                            Thông tin khuyến mại
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#pham_vi" role="tab" aria-expanded="false">
                                Phạm vi áp dụng
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="thong_tin">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Mã chương trình</label>
                                        <input type="text" class="form-control" ng-model="form.code" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tên chương trình</label>
                                        <input type="text" class="form-control" ng-model="form.name" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Từ ngày</label>
                                        <input type="text" class="form-control date" ng-model="form.from_date" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Đến ngày</label>
                                        <input type="text" class="form-control date" ng-model="form.to_date" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Trạng thái</label>
                                        <select class="form-control" ng-model="form.status" disabled>
                                            <option value="1">Kích hoạt</option>
                                            <option value="2">Chưa áp dụng</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Ghi chú</label>
                                        <input type="text" class="form-control" ng-model="form.note" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="pham_vi">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="form.scope" value="1" disabled>
                                                <i class="helper"></i> Toàn hệ thống
                                            </label>
                                        </div>
                                        <div class="radio radio-inverse d-flex align-items-center">
                                            <label class="range-radio">
                                                <input type="radio" ng-model="form.scope" value="2" disabled>
                                                <i class="helper"></i> Công ty
                                            </label>
                                            <select class="form-control select2-dynamic" ng-if="form.scope == 2" ng-model="form.company_id" disabled>
                                                <option value="">Chọn công ty</option>
                                                <option ng-repeat="c in companies" value="<% c.id %>" ng-selected="c.id == form.company_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="form.customers" value="1" disabled>
                                                <i class="helper"></i> Toàn bộ khách hàng
                                            </label>
                                        </div>
                                        <div class="radio radio-inverse d-flex align-items-center">
                                            <label class="range-radio">
                                                <input type="radio" ng-model="form.customers" value="2" disabled>
                                                <i class="helper"></i> Nhóm khách hàng
                                            </label>
                                            <select class="form-control select2-dynamic" ng-if="form.customers == 2" ng-model="form.customer_group_id" disabled>
                                                <option value="">Chọn nhóm khách hàng</option>
                                                <option ng-repeat="c in customer_groups" value="<% c.id %>" ng-selected="c.id == form.customer_group_id">
                                                    <% c.name %>
                                                </option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-radio mt-2">
                                        <div class="radio radio-inverse">
                                            <label>
                                                <input type="radio" ng-model="form.sellers" value="1" disabled>
                                                <i class="helper"></i> Toàn bộ nhân viên
                                            </label>
                                        </div>
                                        <div class="radio radio-inverse d-flex align-items-center">
                                            <label class="range-radio">
                                                <input type="radio" ng-model="form.sellers" value="2" disabled>
                                                <i class="helper"></i> Phòng ban
                                            </label>
                                            <select class="form-control select2-dynamic" ng-if="form.sellers == 2" ng-model="form.department_id" disabled>
                                                <option value="">Chọn phòng ban</option>
                                                <option ng-repeat="d in getDepartments()" value="<% d.id %>" ng-selected="d.id == form.department_id">
                                                    <% d.name %>
                                                </option>
                                            </select>
                                        </div>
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
                    <div class="table-responsive">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Hàng hóa</th>
                                    <th class="cost-cell">Số lượng</th>
                                    <th>ĐVT</th>
                                    <th>Hàng khuyến mãi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr ng-repeat-start="product in form.products">
                                    <td class="v-align-middle text-center" rowspan="<% product.rowspan %>"><% $index + 1 %></td>
                                    <td class="v-align-middle" rowspan="<% product.rowspan %>">
                                        <div><% product.product_name %></div>
                                        <b>Model: </b><% product.model_name %><br>
                                        <b>Mã hàng: </b><% product.code %>
                                    </td>
                                    <td colspan="3" class="p-0"></td>
                                </tr>
                                <tr ng-repeat="c in product.checkpoints">
                                    <td class="text-center v-align-middle"><% c.qty %></td>
                                    <td class="v-align-middle"><% c.unit_name %></td>
                                    <td style="min-width: 600px">
                                        <div class="border mb-2 promo-group p-2" ng-repeat="g in c.groups">
                                            <div ng-repeat="o in g.options">
                                                <div class="d-flex promo-group-item m-1 align-items-center">
                                                    <span ng-if="$index == 0">Nhận: </span>
                                                    <span ng-if="$index > 0">Hoặc: </span>
                                                    <div class="promo-group-item-name ml-2"><b><% o.code %></b> - <% o.product_name %></div>
                                                    <div class="ml-2"><% o.qty %></div>
                                                    <div class="ml-2"><% o.unit_name %></div>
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
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canEdit())
        <a href="{{ route('promoCampaign.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('promoCampaign.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.PromoCampaignProductCheckpointGroupOption')
@include('partials.classes.sale.PromoCampaignProductCheckpointGroup')
@include('partials.classes.sale.PromoCampaignProductCheckpoint')
@include('partials.classes.sale.PromoCampaignProduct')
@include('partials.classes.sale.PromoCampaign')
<script>
app.controller('Sale', function($scope, $http, $location) {
    $scope.form = new PromoCampaign(@json($data));
    $scope.companies = @json(\App\Model\Common\Company::getAll());
    $scope.customer_groups = @json(\App\Model\Sale\CustomerGroup::getForSelect());
    $scope.departments = @json(\App\Model\Common\Department::getForSelect());

    $scope.getDepartments = function() {
        if ($scope.form.scope == 1 || !$scope.form.company_id) return $scope.departments;
        return $scope.departments.filter(val => val.company_id == $scope.form.company_id);
    }
})
</script>
@endsection
