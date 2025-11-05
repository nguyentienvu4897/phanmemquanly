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
Mã khuyến mại {{ $object->code }}
@endsection

@section('content')
<div ng-controller="Sale">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Chi tiết</h4>
                    <div class="ml-auto">
                        <% form.creator %> - <% form.created_time %>
                    </div>
                </div>
                <div class="card-block">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tên</label>
                                <input class="form-control" ng-model="form.name" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Chương trình</label>
                                <select class="form-control select2-dynamic" ng-model="form.combo_category_id" disabled>
                                    <option value="">Chọn chương trình</option>
                                    <option ng-repeat="c in categories" value="<% c.id %>" ng-selected="c.id == form.combo_category_id">
                                        <% c.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true">
                                Danh sách hàng áp dụng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_tiet" role="tab" aria-expanded="false">
                                Các mốc khuyến mại
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#hang_km" role="tab" aria-expanded="false">
                                Danh sách hàng khuyến mại
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Hàng hóa</th>
                                            <th>Model</th>
                                            <th>Mã hàng</th>
                                            <th>ĐVT</th>
                                            <th>SL khuyến mại</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.products">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <div><% product.product_name %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.model_name || product.model.name %></td>
                                            <td class="v-align-middle"><% product.code %></td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle"><% product.qty %></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="chi_tiet">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Số lượng</th>
                                            <th>Hàng khuyến mãi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="c in form.checkpoints">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="text-center"><% c.qty %></td>
                                            <td style="min-width: 600px">
                                                <div class="border mb-2 promo-group p-2" ng-repeat="g in c.groups">
                                                    <div ng-repeat="o in g.options" class="d-flex align-items-center">
                                                        <b ng-if="$index == 0" style="width: 50px">Nhận: </b>
                                                        <b ng-if="$index > 0" style="width: 50px">Hoặc: </b>
                                                        <div class="border mb-2 p-2">
                                                            <div ng-repeat="p in o.products">
                                                                <div class="d-flex promo-group-item m-1 align-items-center">
                                                                    <span ng-if="$index == 0" style="width: 100px">Nhận: </span>
                                                                    <span ng-if="$index > 0" style="width: 100px">Và: </span>
                                                                    <div class="promo-group-item-name ml-2"><b><% p.code %></b> - <% p.product_name %></div>
                                                                    <div class="ml-2"><% p.qty %></div>
                                                                    <div class="ml-2"><% p.unit_name %></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="hang_km">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Mã hàng</th>
                                        <th>Tên hàng</th>
                                        <th>ĐVT</th>
                                        <th>SL khuyến mại <span class="text-danger">(*)</span></th>
                                        <th>Ghi chú</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="promotion in form.promotions track by $index">
                                        <td><% $index + 1 %></td>
                                        <td><% promotion.code %></td>
                                        <td><% promotion.product_name %></td>
                                        <td><% promotion.unit_name %></td>
                                        <td>
                                            <% promotion.qty %>
                                        </td>
                                        <td>
                                            <% promotion.note %>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        @if ($object->canEdit())
        <a href="{{ route('comboCampaign.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('comboCampaign.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
@include('partials.classes.sale.ComboCampaignPromotion')
@include('partials.classes.sale.ComboCampaignCheckpointGroupOptionProduct')
@include('partials.classes.sale.ComboCampaignCheckpointGroupOption')
@include('partials.classes.sale.ComboCampaignCheckpointGroup')
@include('partials.classes.sale.ComboCampaignCheckpoint')
@include('partials.classes.sale.ComboCampaignProduct')
@include('partials.classes.sale.ComboCampaign')
<script>
app.controller('Sale', function($scope, $http, $location) {
    $scope.form = new ComboCampaign(@json($data));
    $scope.categories = @json(\App\Model\Sale\ComboCategory::getForSelect());
})
</script>
@endsection
