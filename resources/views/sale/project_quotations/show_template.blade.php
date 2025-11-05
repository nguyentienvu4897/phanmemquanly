@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">
@endsection

@section('title')
    Chi tiết báo giá mẫu tổng hợp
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Số báo giá</label>
                                    <div class="form-control"><% form.code %></div>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.is_template">
                                <div class="form-group">
                                    <label class="form-label">Tên mẫu báo giá</label>
                                    <div class="form-control"><% form.template_quotation_name %></div>
                                </div>
                            </div>
                            <div class="col-md-6" ng-if="form.is_template">
                                <div class="form-group">
                                    <label class="form-label">Ghi chú</label>
                                    <div class="form-control"><% form.note %></div>
                                </div>
                            </div>
                            @if(isset($object['template_attachments']) && count($object['template_attachments']))
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>File đính kèm: </label>
                                    <div class="d-flex">
                                        @foreach($object['template_attachments'] as $attachment)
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
                                <a class="nav-link" data-toggle="tab" href="#chi_phi" role="tab" aria-expanded="false">
                                    Chi phí khác
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-toggle="tab" href="#tong_hop" role="tab" aria-expanded="false">
                                    Tổng hợp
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
                                                                    <div><b>Model: </b><% product.model.name %></div>
                                                                    <div ng-bind-html="trustAsHtml(product.getAttribute())"></div>
                                                                </td>
                                                                <td><% product.unit_name %></td>
                                                                <td class="text-center"><% product.qty %></td>
                                                                <td class="text-right no-wrap"><% product.price | number:0 %></td>
                                                                <td class="text-right"><% product.total_cost | number:0 %></td>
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
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" value="<% tab.vat_percent %>" disabled>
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
                                                VAT
                                            </div>
                                            <div class="col-md-3 p-b-10">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" value="<% group.vat_percent %>" disabled>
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
                                                        <th>Thành tiền</th>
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
                                                        <td class="text-right"><% product.cost_after_extra | number:0 %></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-6 text-right">
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">Chi phí vận chuyển</label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" ng-model="form.delivery_cost" type="text" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                VAT vận chuyển
                                            </label>
                                            <div class="col-sm-6">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text" ng-model="form.delivery_vat_percent" disabled>
                                                    <span class="input-group-addon">%</span>
                                                    <input class="form-control text-right" type="text" value="<% form.delivery_vat_cost | number:0 %>"disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">Hoa hồng</label>
                                            <div class="col-sm-6">
                                                <div class="input-group mb-0">
                                                    <input class="form-control text-right" type="text"
                                                           ng-model="form.commission_cost_percent" disabled>
                                                    <span class="input-group-addon">%</span>
                                                    <input class="form-control text-right" type="text"
                                                           ng-model="form.commission_cost" disabled>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Thành tiền hàng hóa
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.total_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                VAT hàng hóa
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.vat_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Thành tiền hàng hóa sau thuế
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.cost_after_vat | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Thành tiền chi phí
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.total_other_cost_before_discount | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                VAT chi phí
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.total_other_cost_vat| number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Thành tiền chi phí sau VAT
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.total_other_cost_after_vat | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Tổng giá trị hđ trước thuế
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.total_without_vat | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Tổng thuế
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.total_vat_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <label for="staticEmail" class="col-sm-6 col-form-label">
                                                Tổng thanh toán
                                            </label>
                                            <div class="col-sm-6">
                                                <input class="form-control text-right" value="<% form.payed_cost | number:0 %>" type="text" disabled>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane p-0" id="chi_phi">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">STT</th>
                                        <th rowspan="2">Chi phí</th>
                                        <th rowspan="2">Đơn giá</th>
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
                                            <td class="text-right"><% cost.value_before_discount %>

                                            </td>
                                            <td  class="text-right"><% cost.vat_percent %>

                                            </td>
                                            <td class="text-right"><% cost.vat_cost | number:0 %></td>
                                            <td class="text-right"><% cost.value | number:0 %></td>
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


        {{-- modal in bao gia --}}
        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In báo giá</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in templateOptions"><% t.name %></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="extend">
                                    <label class="border-checkbox-label m-0" for="extend">In thông số mở rộng</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary mr-2">
                                    <input class="border-checkbox" type="checkbox" id="print_specifications">
                                    <label class="border-checkbox-label m-0" for="print_specifications">In kèm bản thông số kỹ thuật</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="print_landscape" ng-model="print_landscape">
                                    <label class="border-checkbox-label m-0" for="print_landscape">In khổ ngang</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="print_group" ng-model="print_group">
                                    <label class="border-checkbox-label m-0" for="print_group">In theo nhóm</label>
                                </div>
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="print_short" ng-model="print_short">
                                    <label class="border-checkbox-label m-0" for="print_short">In rút gọn</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{-- end modal in bao gia --}}
    </div>

    <div ng-controller="footer_sale" >
        <div class="text-right">
            <a href="{{route('ProjectQuotation.create')}}?copy={{$object->id}}" class="btn btn-primary btn-cons" ng-if="form.is_template">
                <i class="fa fa-copy"></i>
                Sao chép báo giá
            </a>
            <button type="button" class="btn btn-success btn-cons print-project-quotation" data-id="{{$data['id']}}">
                In
            </button>
            <button type="button" class="btn btn-danger btn-cons" ng-click="delete()">
                Xóa
            </button>
            @if ($object->canEdit())
                <a href="{{ route('ProjectQuotation.edit', $object->id) }}" class="btn btn-info btn-cons">
                    Sửa
                </a>
            @endif
            <a href="{{ route('ProjectQuotation.index') }}" class="btn btn-default btn-cons">
                <i class="fa fa-remove"></i> Quay lại
            </a>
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
            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }
            $scope.show = true;
            // in, sao chép, xóa trong màn xem - sửa (đối với báo giá mẫu)
            $scope.templateOptions = @json($merchandiseTemplates);
            $scope.printTemplateOptions = {
                '197': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
                '198': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}',
            }
            $scope.quotationId = null;
            $scope.isTemplate = null;
            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    console.log($scope.template_id);
                    console.log( $scope.printTemplateOptions[$scope.template_id]);
                    let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                    url += `&template_id=${$scope.template_id}`;

                    if ($('#extend').is(':checked')) {
                        url += '&extend=1';
                    }

                    if ($('#print_specifications').is(':checked')) {
                        url += '&print_specifications=1';
                    }

                    if ($scope.print_landscape) {
                        url += '&print_type=landscape';
                    }

                    if ($scope.print_group) {
                        url += '&print_group=1';
                    }

                    if ($scope.print_short) {
                        url += '&print_short=1';
                    }
                    window.open(url, '_blank').focus();
                }
            }
            $(document).on('click', '.print-project-quotation', function (event) {
                event.preventDefault();
                $scope.quotationId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })


        })

        .controller('footer_sale', function ($scope, $http  ) {
            $scope.form = new ProjectQuotation(@json($data), {mode: 'show'});

            $scope.delete = function() {
                swal({
                    title: "Xác nhận!",
                    text: "Bạn chắc chắn muốn thực hiện hành động này?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true
                }, function(isConfirm) {
                    if (isConfirm) {
                        sendRequest({
                            type: 'GET',
                            url: "{!! route('ProjectQuotation.deleteAjax', ['id' => $object->id]) !!}",
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.href = "{{ route('ProjectQuotation.index', ['type' => 'template']) }}";
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                }
                            }
                        }, $scope);
                    }
                })
            }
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
