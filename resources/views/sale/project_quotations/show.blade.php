@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết báo giá {{ $object->quotation_type == 4 ? 'hãng' : 'dự án' }}
@endsection
@section('content')
    <div ng-controller="Sale">
        <div class="row">
            <div ng-class="{'col-md-6': !form.is_template, 'col-md-12': form.is_template}">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin chung</h4>
                        <div class="ml-auto">
                            Ngày tạo: {{ \Carbon\Carbon::parse($object->created_at)->format("d/m/Y - H:i") }}
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12" ng-if="!form.is_template">
                                <div class="form-group">
                                    <label class="form-label">Trạng thái: {!! getStatus($object->status, \App\Model\Sale\ProjectQuotation::STATUSES) !!}</label>
                                    @if($object->approved_comment)
                                    <br>
                                    <strong>
                                        <label class="form-label">Lý do không duyệt: {{ $object->approved_comment }}</label>
                                    </strong>
                                    @endif
                                    @if($object->valid_comment)
                                        <br>
                                        <strong>
                                            <label class="form-label">Lý do không duyệt hiệu lực: {{ $object->valid_comment }}</label>
                                        </strong>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Số báo giá</label>
                                    <div class="form-control"><% form.code %></div>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="!form.is_template">
                                <div class="form-group">
                                    <label class="form-label">Số ngày hiệu lực</label>
                                    <input class="form-control" type="number" ng-model="form.date_of_entering" disabled>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.is_template">
                                <div class="form-group">
                                    <label class="form-label">Tên mẫu báo giá <span class="text-danger">(*)</span></label>
                                    <input class="form-control" type="text"
                                           ng-model="form.template_quotation_name" disabled>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="!form.is_template">
                                <div class="form-group">
                                    <label class="form-label">Giá áp dụng</label>
                                    <select class="form-control" ng-model="form.price_type" disabled>
                                        <option ng-repeat="p in form.price_types" ng-value="p.id" ng-selected="form.price_type == p.id"><% p.name %></option>
                                    </select>
                                </div>
                            </div>
                            @if(isset($object['project_quotation_template']['template_attachments']) && count($object['project_quotation_template']['template_attachments']))
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>File báo giá đính kèm: </label>
                                        <div class="d-flex">
                                            @foreach($object['project_quotation_template']['template_attachments'] as $attachment)
                                                <div class="document-item">
                                                    <a href="{{ $attachment['path'] }}" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                    <a href="{{ $attachment['path'] }}" target="_blank" class="mt-1 text-ellipsis" title="{{ $attachment['name'] }}">
                                                        {{ $attachment['name'] }}
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if(isset($object['valid_approve_documents']) && count($object['valid_approve_documents']))
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>File duyệt hiệu lực đính kèm: </label>
                                    <div class="d-flex">
                                        @foreach($object['valid_approve_documents'] as $attachment)
                                            <div class="document-item">
                                                <a href="{{ $attachment['path'] }}" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                <a href="{{ $attachment['path'] }}" target="_blank" class="mt-1 text-ellipsis" title="{{ $attachment['name'] }}">
                                                    {{ $attachment['name'] }}
                                                </a>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6" ng-if="!form.is_template">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin khách hàng</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Khách hàng</label>
                                    <input class="form-control" type="text" ng-model="form.customer_name" disabled>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type != 1">
                                <label class="form-label">Người liên hệ</label>
                                <input type="text" class="form-control" ng-model="form.customer_contact_name" disabled>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Địa chỉ</label>
                                    <input class="form-control" type="text" ng-model="form.customer_address" disabled>
                                </span>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.customer_type != 1">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại người liên hệ</label>
                                    <input class="form-control" type="text" ng-model="form.customer_contact_phone" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số điện thoại</label>
                                    <input class="form-control" type="text" ng-model="form.customer_mobile" disabled>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Địa chỉ giao hàng</label>
                                    <input class="form-control" type="text" ng-model="form.delivery_place" disabled>
                                </div>
                            </div>

                            <div class="col-md-6" ng-if="form.customer_type == 1">
                                <div class="form-group">
                                    <label class="form-label">Tên gara</label>
                                    <input class="form-control" type="text" ng-model="form.gara_name" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex align-items-center">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <ul class="nav nav-tabs tabs nav-quotation nav-quotation-detail" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" data-toggle="tab" href="#tabs" ng-click="form.active_tab = 0"
                                    role="tab" aria-expanded="false">
                                    Nhóm
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#gui_gia" ng-click="form.active_group = 0"
                                    role="tab" aria-expanded="false">
                                    Tổng hợp theo VAT
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="false">
                                    Dịch vụ đi kèm
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="false">
                                    Chi phí khác
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                                    Tổng hợp
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#implement_employees"
                                   role="tab" aria-expanded="false" >
                                    Nhân sự tham gia
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content p-2 border">
                            <div class="tab-pane p-0 active" id="tabs">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="tab in form.tabs track by $index">
                                        <a class="nav-link d-flex" data-toggle="tab" href="#tab<% $index %>" role="tab" aria-expanded="true"
                                            ng-class="{'active': form.active_tab == $index}" ng-click="form.active_tab = $index">
                                            <% tab.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="tab in form.tabs track by $index" id="tab<% $index %>"
                                        ng-class="{'active': form.active_tab == $index}">
										<div ng-if="tab.quotation_template && tab.quotation_template.attachments && tab.quotation_template.attachments.length">
											@include('partials.upload_files.v2.show', ['title' => 'Tài liệu đính kèm', 'object_name' => 'tab.quotation_template', 'field_name' => 'attachments'])
										</div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 60px">STT</th>
                                                                <th style="width: 350px">Tên hàng</th>
                                                                <th>ĐVT</th>
                                                                <th>Số lượng</th>
                                                                <th>Đơn giá</th>
                                                                <th>Thành tiền</th>
                                                                <th>Doanh số vượt trội</th>
                                                                <th>Đơn giá bán</th>
                                                                <th>Thành tiền bán</th>
                                                                <th>Ảnh</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr ng-repeat="product in tab.products" ng-class="{'odd-row': $index % 2 == 0}">
                                                                <td class="text-center"><% $index + 1 %></td>
                                                                <td style="width: 350px; max-width: 350px">
                                                                    <% product.product_name %>
                                                                    <div ng-if="product.note"><b>Ghi chú: </b><% product.note %></div>
                                                                    <div><b>Mã: </b><% product.code %></div>
                                                                    <div><b>Model: </b><% product.model_name %></div>
                                                                    <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                                </td>
                                                                <td><% product.unit_name %></td>
                                                                <td class="text-center"><% product.qty %></td>
                                                                <td class="text-right no-wrap"><% product.price | number:0 %></td>
                                                                <td class="text-right"><% product.total_cost | number:0 %></td>
                                                                <td class="text-right"><% product.extra_cost %></td>
                                                                <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                                <td class="text-right"><% product.cost_after_extra | number:0 %></td>
                                                                <td class="text-center">
                                                                    <img ng-src="<% product.avatar %>" alt="" style="max-width: 50px">
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Doanh số vượt trội
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.total_extra_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau điều chỉnh
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.cost_after_extra | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Giảm giá đơn hàng
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.sale_invoice %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau giảm giá
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.cost_after_sale | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" value="<% tab.vat_percent | my_number %>" disabled>
                                                    <span class="input-group-addon">
                                                        %
                                                    </span>
                                                    <input class="form-control text-right" type="text" value="<% tab.vat_cost | number:0 %>"disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% tab.cost_after_vat | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="gui_gia">
                                <ul class="nav nav-tabs tabs nav-quotation" role="tablist">
                                    <li class="nav-item" ng-repeat="group in form.groups track by $index">
                                        <a class="nav-link" data-toggle="tab" href="#group<% $index %>" role="tab" aria-expanded="true"
                                            ng-class="{'active': form.active_group == $index}" ng-click="form.active_group = $index">
                                            <% group.name %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <div class="tab-pane p-0" ng-repeat="group in form.groups track by $index" id="group<% $index %>"
                                        ng-class="{'active': form.active_group == $index}">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered no-more-tables table-head-border">
                                                        <thead>
                                                            <tr>
                                                                <th style="width: 60px">STT</th>
                                                                <th style="min-width: 350px">Tên hàng</th>
                                                                <th>Mã hàng</th>
                                                                <th>ĐVT</th>
                                                                <th>Số lượng</th>
                                                                <th>Đơn giá</th>
                                                                <th>Thành tiền</th>
                                                                <th>Doanh số vượt trội</th>
                                                                <th>Đơn giá bán</th>
                                                                <th>Thành tiền bán</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr ng-repeat="product in group.products">
                                                                <td class="text-center"><% $index + 1 %></td>
                                                                <td style="width: 350px">
                                                                    <% product.product_name %>
                                                                </td>
                                                                <td><% product.code %></td>
                                                                <td><% product.unit_name %></td>
                                                                <td class="text-center"><% product.qty %></td>
                                                                <td class="text-right"><% product.price | number:0 %></td>
                                                                <td class="text-right"><% product.total_cost | number:0 %></td>
                                                                <td class="text-right"><% product.extra_cost | number:0 %></td>
                                                                <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                                <td class="text-right"><% product.cost_after_extra | number:0 %></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Doanh số vượt trội
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.total_extra_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau điều chỉnh
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.cost_after_extra | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Giảm giá đơn hàng
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.sale_invoice | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau giảm giá
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.cost_after_sale | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" value="<% group.vat_percent | my_number %>" disabled>
                                                    <span class="input-group-addon">
                                                        %
                                                    </span>
                                                    <input class="form-control text-right" type="text" value="<% group.vat_cost | number:0 %>"disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="offset-md-6 col-md-3 text-right">
                                                Thành tiền sau VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <input class="form-control text-right" value="<% group.cost_after_vat | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="tong_hop">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered no-more-tables table-head-border">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 60px">STT</th>
                                                        <th style="min-width: 350px">Tên hàng</th>
                                                        <th>Mã hàng</th>
                                                        <th>ĐVT</th>
                                                        <th>Số lượng</th>
                                                        <th>Đơn giá niêm yết</th>
                                                        <th>Đơn giá bán</th>
                                                        <th>Thành tiền bán</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr ng-repeat="product in form.products">
                                                        <td class="text-center"><% $index + 1 %></td>
                                                        <td style="width: 350px"><% product.product_name %></td>
                                                        <td><% product.code %></td>
                                                        <td><% product.unit_name %></td>
                                                        <td class="text-center"><% product.qty %></td>
                                                        <td class="text-right"><% product.price | number:0 %></td>
                                                        <td class="text-right"><% product.price_with_extra | number:0 %></td>
                                                        <td class="text-right"><% product.cost_after_extra | number:0 %></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="card-header">
                                    <h4>Thông tin thanh toán</h4>
                                </div>
                                @include('sale.project_quotations.payment-info')
                            </div>
                            <div class="tab-pane p-0" id="implement_employees">
                                <implement-employees departments="departments"
                                                     department="form.department_main"
                                                     disabled="true"
                                                     departments-support="form.departments_support"></implement-employees>
                            </div>
                            <div class="tab-pane p-0" id="dich_vu_sua_chua">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Doanh số vượt trội</th>
                                        <th rowspan="2">TT sau điều chỉnh</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm)</th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                        <th rowspan="2">Ghi chú</th>
                                    </tr>
                                    <tr>
                                        <th class="cost-cell">%</th>
                                        <th class="cost-cell">Giá trị</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr ng-repeat="cost in form.revenue_costs">
                                        <td class="text-center"><% $index + 1 %></td>
                                        <td> <% cost.name %></td>
                                        <td class="text-right"><% cost.price %></td>
                                        <td class="text-right"><% cost.value_extra%></td>
                                        <td class="text-right"><% cost.value_after_extra | number:0  %></td>
                                        <td class="text-right"><% cost.value_discount %></td>
                                        <td class="text-right"><% cost.value_before_vat | number:0  %></td>
                                        <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                        <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                        <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                        <td><% cost.note %></td>
                                    </tr>
                                    <tr ng-if="!form.costs.length">
                                        <td colspan="7">Không có chi phí</td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="tab-pane p-0" id="chi_phi">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2">Đơn giá</th>
                                        <th rowspan="2">Doanh số vượt trội</th>
                                        <th rowspan="2">TT sau điều chỉnh</th>
                                        <th rowspan="2">Giảm giá</th>
                                        <th rowspan="2" class="cost-cell">Giá trị trước VAT (thành tiền sau giảm)</th>
                                        <th colspan="2">VAT</th>
                                        <th rowspan="2" class="cost-cell">Giá trị sau VAT</th>
                                        <th rowspan="2">Ghi chú</th>
                                    </tr>
                                    <tr>
                                        <th class="cost-cell">%</th>
                                        <th class="cost-cell">Giá trị</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td> <% cost.name %></td>
                                            <td class="text-right"><% cost.price %></td>
                                            <td class="text-right"><% cost.value_extra%></td>
                                            <td class="text-right"><% cost.value_after_extra | number:0  %></td>
                                            <td class="text-right"><% cost.value_discount %></td>
                                            <td class="text-right"><% cost.value_before_vat | number:0  %></td>
                                            <td  class="text-right"><% cost.vat_percent | my_number %></td>
                                            <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                            <td class="text-right"><% cost.value_after_vat | number:0 %></td>
                                            <td><% cost.note %></td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="7">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Điều khoản báo giá</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#footer" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="footer">
                        <div class="form-group" ng-bind-html="trustAsHtml(form.footer)">
                        </div>
                    </div>
                </div>

                <div class="card" ng-if="form.approve_comment">
                    <div class="card-header">
                        <h4>Ghi chú của người duyệt</h4>
                    </div>
                    <div class="card-block" ng-cloak>
                        <div class="form-group">
                            <textarea class="text-editor form-control" rows="3"
                                ng-model="form.approve_comment" disabled>
                            </textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div ng-controller="footer_sale" >
        <div class="text-right">
            @if($object->canCreateAnalysis())
                <a href="{{route('ProjectAnalysis.create')}}?project_quotation_id={{ $object->id }}" class="btn btn-primary btn-cons">
                    <i class="fa fa-plus"></i> Tạo phân tích giá dự án
                </a>
            @endif

            @if($object->canApproveValid())
                <button type="button" class="btn btn-success btn-cons" ng-click="typeApprove = 'valid'; searchEmployee.open()" ng-readonly="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-save"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Chuyển Duyệt
                </button>
                <a href="{{route('ProjectAnalysis.show', $project_analysis->id)}}" class="btn btn-primary btn-cons" target="_blank">
                    <i class="fa fa-eye"></i> Duyệt phân tích giá dự án
                </a>
            @endif

            @if($object->canApprove() || $object->canApproveValid())
                <button type="button" class="btn btn-danger btn-cons" data-toggle="modal" data-target="#rejectApproveModal" ng-readonly="loading.submit">
                    <i ng-if="!loading.submit" class="fa fa-times"></i>
                    <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                    Không duyệt
                </button>
            @endif
            <a href="{{route('ProjectQuotation.create')}}?copy={{$object->id}}" class="btn btn-primary btn-cons" ng-if="form.is_template">
                <i class="fa fa-copy"></i>
                Sao chép báo giá
            </a>
            <a href="{{ route('ProjectQuotation.index', ['quotation_type' => $object->quotation_type]) }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
        </div>

        <div class="modal fade" id="rejectApproveModal" tabindex="-1" role="dialog" aria-labelledby="rejectApproveLabel"
             aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 id="rejectApproveLabel" class="semi-bold">Không duyệt báo giá</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row mb-2">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">Nhập lý do không duyệt</label>
                                    <span class="text-danger">(*)</span>
                                    <textarea class="form-control" rows="3" ng-model="comment"></textarea>
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong><% errors['comment'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Đóng</button>
                        @if ($object->canApproveValid())
                        <button type="button" class="btn btn-danger" ng-readonly="loading.submit" ng-click="reject(true)">
                            <i ng-if="!loading.submit" class="fa fa-send"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Không duyệt hiệu lực
                        </button>
                        @else
                        <button type="button" class="btn btn-danger" ng-readonly="loading.submit" ng-click="reject()">
                            <i ng-if="!loading.submit" class="fa fa-send"></i>
                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                            Không duyệt
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.sale.ProjectQuotation')
    <script>
        app.controller('Sale', function($scope, $http, $sce) {
            $scope.form = new ProjectQuotation(@json($data), {mode: 'show'});
            $scope.departments = @json(\App\Model\Common\Department::getForSelect());
            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }
        })
        .controller('footer_sale', function ($scope, $http  ) {
            $scope.form = new ProjectQuotation(@json($data), {mode: 'show'});
            $scope.loading = {};
            $scope.errors = {}

            $scope.checkSendApprove = function () {
                @if($project_analysis)
                $scope.searchEmployee.open()
                @else
                toastr.warning('Bạn chưa tạo phân tích giá.');
                @endif
            }

            $scope.comment = '';
            $scope.reject = function (isRejectValid = false) {
                const url = isRejectValid ? "{{ route('ProjectQuotation.rejectValid', $object->id) }}" : "{{ route('ProjectQuotation.rejectApprove', $object->id) }}";
                $scope.submitDataToServer(url, 'POST', jsonToFormData({comment: $scope.comment}))
            }

            $scope.validApprover = null;
            $scope.addition_attachments = []
            $scope.selectValidApprover = function (employee) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển báo giá dự án này cho ${employee.name} duyệt hiệu lực? `,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    showLoaderOnConfirm: true,
                }, function(isConfirm) {
                    if (isConfirm === false) return false;
                    $scope.searchEmployee.close();
                    let data = {
                        valid_approver_id: employee.id
                    }
                    data = jsonToFormData(data);
                    $scope.submitDataToServer("{{ route('ProjectQuotation.sendApproveValid', $object->id) }}", 'POST', data)
                })
            }

            $scope.approveValid = function () {
                $scope.submitDataToServer("{{ route('ProjectQuotation.approveValid', $object->id) }}", 'POST')
            }

            $scope.submitDataToServer = (url, action = 'POST', data) => {
                $scope.loading.submit = true;
                $scope.errors = {};
                $.ajax({
                    url: url,
                    type: action,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            window.location.href = "{{ route('ProjectQuotation.index') }}?type=forApprover";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

            @include('partials.upload_files.formJs')
            @include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hiệu lực báo giá dự án', 'callback' => '$scope.selectValidApprover(obj)', 'title' => 'Người duyệt hiệu lực báo giá'])

        });
        $(document).on('click', '.nav-quotation-detail .nav-link', function () {
            let href = $(this).attr('href');
            if ($(`${href} .nav-item`).length) {
                $(`${href} .nav-link:first`).addClass('active')
                $(`${href} .tab-pane:first`).addClass('active')
            }
        })
    </script>
@endsection
