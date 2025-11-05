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
Chương trình {{ $object->name }}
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
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tên chương trình</label>
                                        <input type="text" class="form-control" ng-model="form.name" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Từ ngày</label>
                                        <input type="text" class="form-control date" ng-model="form.from_date" disabled>
                                    </div>
                                </div>
                                <div class="col-md-4">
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
                                                <input type="radio" ng-model="form.scope" value="2">
                                                <i class="helper"></i> Công ty
                                            </label>
                                            <select class="form-control select2" disabled ng-model="form.companies" multiple>
                                                <option ng-repeat="c in companies" value="<% c.id %>" ng-selected="arrayInclude(form.companies, c.id)">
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
                                            <select class="form-control select2" disabled ng-model="form.customer_groups" multiple>
                                                <option ng-repeat="c in customer_groups" value="<% c.id %>" ng-selected="arrayInclude(form.customer_groups, c.id)">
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
                                            <select class="form-control select2" disabled ng-model="form.departments" multiple>
                                                <option ng-repeat="d in departments" value="<% d.id %>" ng-selected="arrayInclude(form.departments, d.id)">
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
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canEdit())
        <a href="{{ route('comboCategory.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('comboCategory.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.ComboCategory')
<script>
app.controller('Sale', function($scope, $http, $location) {
    $scope.companies = @json(\App\Model\Common\Company::getAll());
    $scope.customer_groups = @json(\App\Model\Sale\CustomerGroup::getForSelect());
    $scope.departments = @json(\App\Model\Common\Department::getForSelect());
    $scope.categories = @json(\App\Model\Sale\ComboCategory::getForSelect());
    $scope.getFileName = getFileName;

    let data = @json($data);
    data.companies = data.companies.map(val => val.id);
    data.departments = data.departments.map(val => val.id);
    data.customer_groups = data.customer_groups.map(val => val.id);
    $scope.form = new ComboCategory(data);

    $scope.arrayInclude = arrayInclude;

    $scope.getDepartments = function() {
        if ($scope.form.scope == 1 || !$scope.form.company_id) return $scope.departments;
        return $scope.departments.filter(val => val.company_id == $scope.form.company_id);
    }
})
</script>
@endsection
