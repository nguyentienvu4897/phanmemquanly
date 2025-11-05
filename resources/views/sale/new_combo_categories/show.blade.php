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
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label class="form-label">Loại</label>
                                        <div class="checkbox" id="checkboxes">
                                            <div>
                                                <input type="checkbox" name="column-export" id="c.column"
                                                    ng-model="form.is_old_campaign" value="true" disabled/>
                                                <label for="name">Khuyến mãi dầu</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tên chương trình</label>
                                        <input type="text" class="form-control" ng-model="form.name" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Từ ngày</label>
                                        <input type="text" class="form-control date" ng-model="form.from_date" disabled>
                                    </div>
                                </div>
                                <div class="col-md-3">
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
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex">
                    <h4>Mã khuyến mãi</h4>
                </div>
                <div class="card-block">
                    <div class="row" ng-repeat="campaign in form.combo_campaigns track by $index">
                        <div class="col-12 mb-4 d-flex">
                            <h5 class="mb-2"><% $index + 1 %>. Mã khuyến mãi</h5>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Tên mã khuyến mại <span class="text-danger">(*)</span></label>
                                <input type="text" class="form-control"
                                    ng-model="campaign.name" disabled>
                                <span class="invalid-feedback d-block" role="alert"
                                    ng-if="(errors && errors['combo_campaigns.' + $index + '.name'])">
                                    <strong><% errors['combo_campaigns.' + $index + '.name'][0] %></strong>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group custom-group">
                                <label class="form-label">Loại</label>
                                <select class="form-control btn-blank"
                                        ng-model="campaign.type" disabled>
                                    <option value="0">Đơn lẻ</option>
                                    <option value="1">Combo</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12">
                            <h5 class="mb-2"><% campaign.type == '0' ? 'A. Hàng bán được hưởng khuyến mại' : 'A. Hàng bán được hưởng khuyến mại theo Combo' %></h5>
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Hàng hóa</th>
                                        <th>Model</th>
                                        <th>Mã hàng</th>
                                        <th>ĐVT</th>
                                        <th ng-if="campaign.type == '1'">Số lượng mua</th>
                                        <th>SL giới hạn</th>
                                        <th>Ghi chú</th>
                                        <th class="text-center v-align-middle">
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat="product in campaign.products">
                                        <td class="v-align-middle text-center"><% $index + 1 %></td>
                                        <td class="v-align-middle">
                                            <div><% product.product_name %></div>
                                        </td>
                                        <td class="v-align-middle"><% product.model_name || product.model.name %></td>
                                        <td class="v-align-middle"><% product.code %></td>
                                        <td class="v-align-middle">
                                            <select class="form-control select2-dynamic unit-chooser" ng-model="product.unit_id" disabled>
                                                <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="product.unit_id == u.unit_id">
                                                    <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                </option>
                                            </select>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                            </span>
                                        </td>
                                        <td ng-if="campaign.type == '1'" class="v-align-middle">
                                            <input type="number" class="form-control" ng-model="product.buy_qty" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.buy_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="number" class="form-control" ng-model="product.max_qty" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="v-align-middle">
                                            <input type="text" class="form-control" ng-model="product.note" disabled>
                                            <span class="invalid-feedback d-block" role="alert">
                                                <strong><% errors['combo_campaigns.' + $parent.$index + '.products.' + $index + '.note'][0] %></strong>
                                            </span>
                                        </td>
                                        <td class="text-center v-align-middle">
                                        </td>
                                    </tr>
                                    <tr ng-if="!campaign.products.length">
                                        <td colspan="6">Không có hàng hóa</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="col-12">
                            <h5 class="mb-2">B. Hàng tặng theo mã khuyến mại</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2"></th>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2" class="cost-cell"><% campaign.type == '0' ? 'Số lượng hàng mua' : 'SL combo' %> <span class="text-danger">(*)</span></th>
                                            <th colspan="6">Hàng khuyến mãi</th>
                                            <th rowspan="2" class="text-center v-align-middle">
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Mã tặng</th>
                                            <th>Hàng hóa tặng</th>
                                            <th>ĐVT</th>
                                            <th>SL được tặng <span class="text-danger">(*)</span></th>
                                            <th>SL giới hạn <span class="text-danger">(*)</span></th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="c in campaign.checkpoints">
                                            <td rowspan="<% c.rowspans %>">
    
                                            </td>
                                            <td rowspan="<% c.rowspans %>" class="text-center align-items-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% c.rowspans %>" class="align-items-center v-align-middle">
                                                
                                                <input class="form-control" type="number" ng-model="c.qty" disabled>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['combo_campaigns.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                                </span>
                                                
                                            </td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                        </tr>
                                        <tr ng-repeat-start="g in c.groups" class="d-none">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr ng-repeat-start="o in g.options">
                                            <td rowspan="<% o.rowspans %>" class="text-center align-items-center v-align-middle">
                                                <p><% $index + 1 %> </p>
                                            </td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                        </tr>
                                        <tr ng-repeat="p in o.products">
                                            <td>
                                                <% p.product_name %> <br>
                                                <b>Mã hàng: </b><% p.code %>
                                            </td>
                                            <td>
                                                <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="p.unit_id" disabled>
                                                    <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="form-group custom-group">
                                                    <input type="text" class="form-control"
                                                        ng-model="p.qty" disabled>
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    ng-model="p.max_qty" disabled>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control"
                                                    ng-model="p.note" disabled>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['combo_campaigns.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.note'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                        {{-- <tr>
                                            <td colspan="4" class="text-center v-align-middle">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['checkpoints'][0] %></strong>
                                                </span>
                                            </td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row" ng-if="form.gifts.length > 0">
                        <div class="col-12">
                            <h5 class="mb-2">HÀNG TẶNG THEO CHƯƠNG TRÌNH KHUYẾN MẠI</h5>
                        </div>
                        <div class="col-12">
                            <div class="table-responsive">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2"></th>
                                            <th rowspan="2">Tên nhóm <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="cost-cell">Các mã khuyến mại <span class="text-danger">(*)</span></th>
                                            <th rowspan="2" class="cost-cell">Số lượng hàng mua <span class="text-danger">(*)</span></th>
                                            <th colspan="6">Hàng khuyến mãi</th>
                                            <th rowspan="2" class="text-center v-align-middle">
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>Mã tặng</th>
                                            <th>Hàng hóa tặng</th>
                                            <th>ĐVT</th>
                                            <th>SL được tặng <span class="text-danger">(*)</span></th>
                                            <th>SL giới hạn <span class="text-danger">(*)</span></th>
                                            <th>Ghi chú</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="campaign in form.gifts">
                                            <td rowspan="<% campaign.rowspans %>" class="text-center v-align-middle">
                                            </td>
                                            <td rowspan="<% campaign.rowspans %>" class="v-align-middle">
                                                <div class="form-group custom-group">
                                                    <input type="text" class="form-control" disabled
                                                        ng-model="campaign.name">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['gifts.' + $index + '.name'][0] %></strong>
                                                    </span>
                                                </div>
                                            </td>
                                            <td rowspan="<% campaign.rowspans %>" class="v-align-middle">
                                                <select class="form-control select2" multiple disabled
                                                    ng-model="campaign.group_ids">
                                                    <option ng-repeat="cc in form.combo_campaigns" value="<% $index %>"
                                                            ng-selected="arrayInclude(campaign.group_ids, $index)">
                                                        Nhóm <% $index + 1 %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $index + '.name'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                        </tr>
    
                                        <tr ng-repeat-start="c in campaign.checkpoints">
                                            <td rowspan="<% c.rowspans %>" class="align-items-center v-align-middle">
                                                
                                                <input class="form-control" type="number" ng-model="c.qty" disabled>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $parent.$index + '.checkpoints.' + $index + '.qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                        </tr>
                                        <tr ng-repeat-start="g in c.groups" class="d-none">
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                        <tr ng-repeat-start="o in g.options">
                                            <td rowspan="<% o.rowspans %>" class="text-center align-items-center v-align-middle">
                                                <p><% $index + 1 %> </p>
                                            </td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                            <td class="d-none"></td>
                                        </tr>
                                        <tr ng-repeat="p in o.products">
                                            <td>
                                                <% p.product_name %> <br>
                                                <b>Mã hàng: </b><% p.code %>
                                            </td>
                                            <td>
                                                <select class="form-control select2-dynamic unit-chooser ml-2" ng-model="p.unit_id" disabled>
                                                    <option ng-repeat="u in p.units" value="<% u.unit_id %>" ng-selected="p.unit_id == u.unit_id">
                                                        <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                                    </option>
                                                </select>
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.unit_id'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="form-group custom-group">
                                                    <input type="text" class="form-control" disabled
                                                        ng-model="p.qty">
                                                    <span class="invalid-feedback d-block" role="alert">
                                                        <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.qty'][0] %></strong>
                                                    </span>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" disabled
                                                    ng-model="p.max_qty">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.max_qty'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" disabled
                                                    ng-model="p.note">
                                                <span class="invalid-feedback d-block" role="alert">
                                                    <strong><% errors['gifts.' + $parent.$parent.$parent.$parent.$index + '.checkpoints.' + $parent.$parent.$parent.$index + '.groups.' + $parent.$parent.$index + '.options.' + $parent.$index + '.products.' + $index + '.note'][0] %></strong>
                                                </span>
                                            </td>
                                            <td>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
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
        <a href="{{ route('newComboCategory.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        <a href="{{ route('newComboCategory.index') }}" class="btn btn-danger btn-cons">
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
