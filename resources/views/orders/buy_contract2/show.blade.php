@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<style>
    .quotation-area {
        border: 1px dashed grey!important;
        border-radius: 4px;
    }
    .quotation-item {
        background-color: grey!important;
        color: white;
        border-radius: 4px;
    }
</style>
@endsection

@section('title')
@if ($object->type == 1)
Hợp đồng mua hàng {{ $object->code }}
@else
Phụ lục hợp đồng mua hàng {{ $object->code }}
@endif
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
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label">
                                    <span ng-if="form.type == 1">Số hợp đồng</span>
                                    <span ng-if="form.type == 2">Số phụ lục</span>
                                </label>
                                <input class="form-control" ng-model="form.code" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label  ">Ngày HĐ</label>
                                <input class="form-control date" ng-model="form.date" type="text" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label  ">Nhà cung cấp</label>
                                {{-- <select class="form-control select2" ng-model="form.supplier_id" disabled>
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in form.suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                        <% s.fullname %>
                                    </option>
                                </select> --}}
                                <input type="text" class="form-control" value="<% form.supplier.code || form.supplier_code %> - <% form.supplier_name %>" disabled>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Điện thoại</label>
                                <input class="form-control" ng-model="form.supplier_phone"  disabled/>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label  ">Người đại diện</label>
                                <select class="form-control select2" ng-model="form.deputy_id" disabled>
                                    <option value="">Chọn người đại diện</option>
                                    <option ng-repeat="s in form.supplier.deputies" value="<% s.id %>" ng-selected="s.id == form.deputy_id">
                                        <% s.name %>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label>Chức vụ</label>
                                <input class="form-control" ng-model="form.deputy_role" disabled/>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group custom-group">
                                <label class="form-label">Ghi chú</label>
                                <input class="form-control" ng-model="form.note" disabled />
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group">
                                <label class="form-label required-label">Ký duyệt</label>
                                <div class="input-group mb-0">
                                    <input type="text" class="form-control" disabled
                                           placeholder="Người ký hợp đồng..."
                                           value="<% form.signer.name || form.signer.fullname || form.signer.info.fullname %>" disabled>
                                    <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchEmployee.open()" disabled>
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                                </div>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['signer_id']">
                                <strong><% errors['signer_id'][0] %></strong>
                            </span>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group custom-group" ng-if="form.signer && form.signer.id">
                                <label class="form-label required-label">Chức vụ</label>
                                <select class="form-control select2-dynamic" ng-model="form.signer_role_id" disabled>
                                    <option value="">Chọn chức vụ</option>
                                    <option ng-repeat="role in form.signer.roles" ng-value="role.id" ng-selected="form.signer_role_id == role.id">
                                        <% role.display_name %>
                                    </option>
                                </select>
                                <span class="invalid-feedback d-block" role="alert"
                                      ng-if="errors && errors['signer_role_id']">
                                <strong><% errors['signer_role_id'][0] %></strong>
                            </span>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <hr>
                            <div class="form-group custom-group">
                                <label class=" ">File đính kèm: </label>
                                <div class="d-flex flex-wrap">
                                    <div class="document-item" ng-repeat="d in form.documents track by $index">
                                        <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                        <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                    </div>
                                    @if (isset($object) && $object->type == 1 && ($object->status == 2 || $object->status == 1))
                                        <div class="document-item" ng-repeat="d in addition_attachments"
                                        title="<% d.name ? d.name : 'Chọn file' %>"
                                        ng-class="{'error': errors && errors['attachments.' + $index]}">
                                            <a href="javascript:void(0)" class="remove" ng-click="removeFile($index)"><i
                                                    class="fa fa-times"></i></a>
                                            <label class="fa fa-file-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="document<% $index %>" ng-if="!d.name"></label>
                                            <label class="fa fa-file-pdf-o fa-3x mb-0 text-secondary cursor-pointer"
                                                for="document<% $index %>" ng-if="d.name"></label>
                                            <label class="mt-1 mb-0 text-secondary file-name cursor-pointer"
                                                for="document<% $index %>"><% d.name ? d.name : 'Chọn file' %></label>
                                            <input class="d-none attachments" data-index="<% $index %>" type="file"
                                                accept=".pdf,.png,.jpg,.docx,.doc,.xls,.xlsx,.jpeg" id="document<% $index %>" name="attachments[]">
                                        </div>
                                        <div class="document-item">
                                            <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                                ng-click="addFile()"></a>
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h4>Chi tiết</h4>
                    <div class="border-checkbox-section my-auto mr-3 " title="Xem chi tiết">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="expand" ng-model="form.expand">
                            <label class="border-checkbox-label m-0" for="expand">Chi tiết</label>
                        </div>
                    </div>
                </div>
                <div class="card-block">
                    <ul class="nav nav-tabs tabs nav-quotation tab-sticky" role="tablist">
                        <li class="nav-item" ng-if="!form.only_promotion">
                            <a class="nav-link active" data-toggle="tab" href="#hang_hoa" role="tab" aria-expanded="true" ng-class="{'text-danger': tabHasError('hang_hoa')}">
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('hang_hoa')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa theo hợp đồng
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#chi_phi"
                                role="tab" aria-expanded="false" ng-class="{'active': form.only_promotion, 'text-danger': tabHasError('chi_phi')}" >
                                <i class="fa fa-exclamation-circle" ng-if="tabHasError('chi_phi')" title="Vui lòng kiểm tra lại mục này"></i> Hàng hóa - Chi phí
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#giao_hang" role="tab" aria-expanded="false">
                                Giao hàng - Thanh toán
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#giao_hang_nhanh" role="tab" aria-expanded="false">
                                Phân bố chi phí vận chuyển nhanh
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#template"
                                role="tab" aria-expanded="false">
                                 Mẫu in
                            </a>
                        </li>
                    </ul>
                    <div class="tab-content tab-custom">
                        <div class="tab-pane p-0 active" id="hang_hoa" ng-if="!form.only_promotion">
                            <div class="table-responsive basic-table">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">PI</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                            <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                            <th rowspan="2">ĐVT</th>


                                            @if($object->canShowAction())
                                            <th colspan="7">Chi tiết</th>
                                            @else
                                            <th colspan="6">Chi tiết</th>
                                            @endif
                                            <th rowspan="2" class="space-normal">SL HĐ</th>
                                            <th rowspan="2" class="space-normal">Đơn giá PI (<% form.currency %>)</th>
                                            <th rowspan="2" class="space-normal">Đơn giá HĐ (<% form.currency %>)</th>
                                            <th rowspan="2" class="space-normal">Thành tiền (<% form.currency %>)</th>
                                            <th rowspan="2" class="space-normal">Dự kiến về cảng</th>
                                            <th rowspan="2" class="space-normal">Dự kiến về kho</th>
                                            <th rowspan="2" class="space-normal">Bảo hành</th>
                                        </tr>
                                        <tr>
                                            <th rowspan="2" class="space-normal">DK giao hàng PI</th>
                                            <th rowspan="2" class="space-normal">DK giao hàng HĐ</th>
                                            <th class="td-width-150" rowspan="2">Phương thức giao</th>
                                            <th class="td-width-150" rowspan="2">Nhóm cảng đến</th>
                                            <th class="td-width-300" rowspan="2">Khách hàng</th>
                                            <th rowspan="2">SL</th>
                                            @if($object->canShowAction())
                                            <th class="space-normal" rowspan="2">Thao tác / Trạng thái</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat-start="product in form.products track by $index">
                                            <td rowspan="<% product.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle">
                                                <div ng-if="product.pi_number"><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show" target="_blank"><% product.pi_number %></a> </div>
                                                <div ng-if="product.pi_date"><b>Ngày PI:</b> <% product.pi_date %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.model_name %></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.all_barcodes %></td>
                                            <td rowspan="<% product.rowspan %>" class="td-width-300 v-align-middle">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.unit_name %></td>
                                            @if($object->canShowAction())
                                            <td colspan="7" class="p-0 border-none"></td>
                                            @else
                                            <td colspan="6" class="p-0 border-none"></td>
                                            @endif
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.qty %></td>
                                            <td colspan="5" class="p-0 border-none"></td>
                                            <td rowspan="<% product.rowspan %>" class="v-align-middle"><% product.guarantee %></td>
                                        </tr>
                                        <tr ng-repeat="c in product.details">
                                            <td class="v-align-middle"><% c.delivery_expected_time_pi %></td>
                                            <td class="v-align-middle">
                                                <% c.delivery_expected_time %>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.method" disabled>
                                                    <option value="">Chọn phương thức giao</option>
                                                    <option ng-repeat="m in c.shipping_methods" ng-value="m.id" ng-selected="c.method == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-150">
                                                <select class="form-control" ng-model="c.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="m in c.group_end_ports" ng-value="m.id" ng-selected="c.group_end_port_id == m.id">
                                                        <% m.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle td-width-300">
                                                <div ng-if="c.type == 1">
                                                    <% c.customer.code %>
                                                    <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                        - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                    </div>

                                                    <div ng-if="form.expand">
                                                        <div><b>Tên khách:</b> <% c.customer_name %></div>
                                                        <div><b>Ngày cần:</b> <% c.date_needed %></div>
                                                        <div ng-if="c.request_note"><b>Ghi chú:</b> <% c.request_note %></div>
                                                    </div>
                                                </div>

                                                <div ng-if="c.type == 2">
                                                    <div ng-if="c.order_request">
                                                        <div> <a target="_blank" href="/admin/orders/order_request2/<% c.order_request.id %>/show"> <% c.order_request.code %> </a>
                                                            - <% c.order_request.employee_create.info.fullname %> - <% c.order_request.employee_create.info.department.code %>
                                                        </div>
                                                        <b>Tồn kho</b>
                                                    </div>
                                                    <div ng-if="!c.order_request"><b>Tồn kho bổ sung</b></div>
                                                </div>
                                            </td>
                                            <td class="v-align-middle text-center">
                                                <% c.qty %>
                                            </td>
                                            @if($object->canShowAction())
                                            <td class="v-align-middle text-center">
                                                @if ($object->canReOrder())
                                                <div class="btn-group btn-action" ng-if="c.canReOrder">
                                                    <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class = "fa fa-cog"></i>
                                                    </button>
                                                    <div class="dropdown-menu">
                                                        <a ng-if="c.canReOrder" ng-click="c.reOrder(1)" href="#" class="dropdown-item" title="Hủy không đặt"><i class="fa fa-angle-right"></i> Hủy không đặt</a>
                                                        <a ng-if="c.canReOrder" ng-click="c.reOrder(2)" href="#" class="dropdown-item" title="Hủy đặt lại"><i class="fa fa-angle-right"></i> Hủy đặt lại</a>
                                                    </div>
                                                </div>
                                                <span ng-if="c.status == 0" class="badge badge-danger">
                                                    Đã hủy
                                                </span>
                                                @else
                                                <span ng-if="c.status == 0" class="badge badge-danger">
                                                    Đã hủy
                                                </span>
                                                @endif
                                            </td>
                                            @endif
                                            <td class="v-align-middle text-right">
                                                <% c.price_pi | numberDecimal4 %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.price %>
                                            </td>
                                            <td class="v-align-middle text-right">
                                                <% c.amount | number %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% c.expected_port %>
                                            </td>
                                            <td class="v-align-middle">
                                                <% c.expected_time %>
                                            </td>
                                        </tr>
                                        <tr ng-repeat-end></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane p-0" id="chi_phi" ng-class="{'active': form.only_promotion}">
                            <div class="card-header d-flex">
                                <h4>1. Hàng hóa</h4>
                            </div>
                            <div class="mb-5 basic-table" style="max-height: 700px; overflow: scroll;">
                                <table class="table table-hover table-condensed table-bordered table-head-border">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">STT</th>
                                            <th rowspan="2">PI</th>
                                            <th rowspan="2">Model</th>
                                            <th rowspan="2" class="space-normal">Code đặt hàng</th>
                                            <th class="td-width-300" rowspan="2">Hàng hóa</th>
                                            <th rowspan="2">ĐVT</th>
                                            <th rowspan="2" class="space-normal">SL</th>
                                            <th rowspan="2" class="space-normal">Đơn giá (<% form.currency %>)</th>
                                            <th rowspan="2" class="space-normal">Thành tiền (<% form.currency %>)</th>
                                            <th rowspan="2" class="space-normal">Bảo hành</th>
                                            <th rowspan="2" class="space-normal">Dự kiến giao hàng</th>
                                            <th rowspan="2" class="space-normal">Dự kiến về cảng</th>
                                            <th rowspan="2" class="space-normal">Dự kiến về kho</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.summary_products track by $index">
                                            <td class="v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle">
                                                <div><b>Số PI:</b> <a href="/admin/orders/purchase_invoice/<% product.pi_id %>/show" target="_blank"><% product.pi_number %></a></div>
                                                <div><b>Ngày PI:</b> <% product.pi_date %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.model_name %></td>
                                            <td class="v-align-middle"><% product.all_barcodes %></td>
                                            <td class="td-width-300 v-align-middle">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="v-align-middle"><% product.qty %></td>
                                            <td class="v-align-middle"><% product.price | numberDecimal4 %></td>
                                            <td class="v-align-middle"><% product.amount | number %></td>
                                            <td class="v-align-middle"><% product.guarantee %></td>
                                            <td class="v-align-middle"><% product.delivery_expected_time %></td>
                                            <td class="v-align-middle"><% product.expected_port %></td>
                                            <td class="v-align-middle"><% product.expected_time %></td>
                                        </tr>
                                        <tr ng-if="form.summary_products.length == 0">
                                            <td colspan="13">
                                                Không có dữ liệu
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Khuyến mại</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th>Phương thức giao</th>
                                            <th>Nhóm cảng đến</th>
                                            <th>Ngày DK giao</th>
                                            <th>SL</th>
                                            <th>Đơn giá (<% form.currency %>)</th>
                                            <th>Thành tiền (<% form.currency %>)</th>
                                            <th>Đơn giá sau giảm giá (<% form.currency %>)</th>
                                            <th>Thành tiền sau giảm giá (<% form.currency %>)</th>
                                            <th>Bảo hành</th>
                                            <th>Dự kiến về cảng</th>
                                            <th>Dự kiến về kho</th>
                                            <th>
                                                <p class="mb-1"> Khai hải quan </p>
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration" ng-model="form.check_all_customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.promotions">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Model:</b> <% product.model_name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td  class="v-align-middle"><% product.unit_name %></td>
                                            <td class="td-width-150 v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="product.method" ng-change="form.syncShippings();" ng-disabled="show">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="td-width-150 v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="form.syncShippings();" ng-disabled="show">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="td-width-150 v-align-middle"><% product.delivery_expected_time %></td>
                                            <td class="v-align-middle"> <% product.qty %> </td>
                                            <td class="v-align-middle text-right"><% product.price %></td>
                                            <td class="v-align-middle text-right"><% product.amount %></td>
                                            <td class="v-align-middle text-right"><% product.price_after_discount %> </td>
                                            <td class="v-align-middle text-right"><% product.amount_after_discount %></td>
                                            <td class="v-align-middle text-right"><% product.guarantee %></td>
                                            <td class="v-align-middle text-right"><% product.expected_port %></td>
                                            <td class="v-align-middle text-right"><% product.expected_time %></td>
                                            <td class="v-align-middle text-center">
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration<% $index %>" ng-model="product.customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.promotions.length">
                                            <td colspan="15">Không có hàng khuyến mại</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>3. Hàng bảo hành</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th>Phương thức giao</th>
                                            <th>Nhóm cảng đến</th>
                                            <th>Ngày DK giao</th>
                                            <th>SL</th>
                                            <th>Đơn giá (<% form.currency %>)</th>
                                            <th>Thành tiền (<% form.currency %>)</th>
                                            <th>Đơn giá sau giảm giá (<% form.currency %>)</th>
                                            <th>Thành tiền sau giảm giá (<% form.currency %>)</th>
                                            <th>Bảo hành</th>
                                            <th>Dự kiến về cảng</th>
                                            <th>Dự kiến về kho</th>
                                            <th>
                                                <p class="mb-1">Khai hải quan</p>
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration" ng-model="form.check_all_customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.product_guarantees">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Model:</b> <% product.model_name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="td-width-150 v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="product.method" ng-change="form.syncShippings();" ng-disabled="show">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="td-width-150 v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="form.syncShippings();" ng-disabled="show">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="td-width-150 v-align-middle"><% product.delivery_expected_time %></td>
                                            <td class="v-align-middle"><% product.qty %> </td>
                                            <td class="v-align-middle"> <% product.price %> </td>
                                            <td class="v-align-middle text-right"><% product.amount %></td>
                                            <td class="v-align-middle text-right"> <% product.price_after_discount %></td>
                                            <td class="v-align-middle text-right"><% product.amount_after_discount %></td>
                                            <td class="v-align-middle text-right"><% product.guarantee %></td>
                                            <td class="v-align-middle text-right"><% product.expected_port %></td>
                                            <td class="v-align-middle text-right"><% product.expected_time %></td>
                                            <td class="v-align-middle text-center">
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration<% $index %>" ng-model="product.customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.promotions.length">
                                            <td colspan="9">Không có hàng bảo hành</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>4. Hàng thừa thiếu</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-300">Hàng hóa</th>
                                            <th>ĐVT</th>
                                            <th>Phương thức giao</th>
                                            <th>Nhóm cảng đến</th>
                                            <th>Ngày DK giao</th>
                                            <th>SL</th>
                                            <th>Đơn giá (<% form.currency %>)</th>
                                            <th>Thành tiền (<% form.currency %>)</th>
                                            <th>Đơn giá sau giảm giá (<% form.currency %>)</th>
                                            <th>Thành tiền sau giảm giá (<% form.currency %>)</th>
                                            <th>Bảo hành</th>
                                            <th>Dự kiến về cảng</th>
                                            <th>Dự kiến về kho</th>
                                            <th>
                                                <p class="mb-1">Khai hải quan</p>
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration" ng-model="form.check_all_customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration"></label>
                                                    </div>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="product in form.product_discrepancies">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle td-width-300">
                                                <div><b><% product.product_name %></b></div>
                                                <div><b>Tên TV:</b> <% product.product.name %></div>
                                                <div><b>Model:</b> <% product.model_name %></div>
                                                <div><b>Mã hàng:</b> <% product.product.code %></div>
                                            </td>
                                            <td class="v-align-middle"><% product.unit_name %></td>
                                            <td class="td-width-150 v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="product.method" ng-change="form.syncShippings();" ng-disabled="show">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="product.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="td-width-150 v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="product.group_end_port_id" ng-change="form.syncShippings();" ng-disabled="show">
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in group_end_ports" value="<% t.id %>" ng-selected="product.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="td-width-150 v-align-middle"><% product.delivery_expected_time %></td>
                                            <td class="v-align-middle"><% product.qty %> </td>
                                            <td class="v-align-middle"> <% product.price %> </td>
                                            <td class="v-align-middle text-right"><% product.amount %></td>
                                            <td class="v-align-middle text-right"> <% product.price_after_discount %></td>
                                            <td class="v-align-middle text-right"><% product.amount_after_discount %></td>
                                            <td class="v-align-middle text-right"><% product.guarantee %></td>
                                            <td class="v-align-middle text-right"><% product.expected_port %></td>
                                            <td class="v-align-middle text-right"><% product.expected_time %></td>
                                            <td class="v-align-middle text-center">
                                                <div class="border-checkbox-section" title="Khai hải quan">
                                                    <div class="border-checkbox-group border-checkbox-group-primary">
                                                        <input class="border-checkbox" type="checkbox" id="customs_declaration<% $index %>" ng-model="product.customs_declaration" disabled>
                                                        <label class="border-checkbox-label m-0" for="customs_declaration<% $index %>"></label>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.product_discrepancies.length">
                                            <td colspan="9">Không có hàng thừa thiếu</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>5. Chi phí</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th class="td-width-400">Tên chi phí   </th>
                                            <th>Giá trị (<% form.currency %>)   </th>
                                            <th>Giảm giá (<% form.currency %>)</th>
                                            <th>Giá trị sau giảm giá (<% form.currency %>)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="cost in form.costs">
                                            <td class="v-align-middle"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% cost.name %></td>
                                            <td class="v-align-middle text-right"><% cost.value %></td>
                                            <td class="v-align-middle text-right"><% cost.discount_value %></td>
                                            <td class="v-align-middle text-right">
                                                <% cost.value_after_discount | number %>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.costs.length">
                                            <td colspan="5">Không có chi phí</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="card-header">
                                <h4>5. Thông tin thanh toán</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng tiền hàng</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.total_product_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right ">
                                        <b>Tổng chi phí</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.sum_cost | number %>" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng giảm giá</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" ng-model="form.sale_invoice" type="text" disabled />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="offset-md-6 col-md-3 text-right">
                                        <b>Tổng giá trị hợp đồng</b> <% form.currency ? '(' + form.currency + ')' : '' %>
                                    </div>
                                    <div class="col-md-3 p-b-10">
                                        <input class="form-control text-right disable-color" value="<% form.payed_cost | number %>" type="text" disabled />

                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="tab-pane p-0" id="giao_hang">
                            <div class="card-header d-flex">
                                <h4>1. Giao hàng</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                        <tr>
                                            <th>STT</th>
                                            <th>Thời gian giao</th>
                                            <th>Điều kiện giao hàng </th>
                                            <th>Địa chỉ lấy hàng </th>
                                            <th>Cảng đi </th>
                                            <th>Phương thức giao hàng</th>
                                            <th>Nhóm cảng đến</th>
                                            <th>List hàng</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="e in form.shippings">
                                            <td class="text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle"><% e.time %></td>
                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="e.condition_id" disabled>
                                                    <option value="">Chọn điều kiện</option>
                                                    <option ng-repeat="t in e.conditions" value="<% t.id %>" ng-selected="e.condition_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>

                                            <td class="v-align-middle"><% e.address %></td>
                                            <td class="v-align-middle">
                                                <select class="form-control select2-dynamic" ng-model="e.start_port_id" disabled>
                                                    <option value="">Chọn cảng</option>
                                                    <option ng-repeat="t in e.ports" value="<% t.id %>" ng-selected="e.start_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>

                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="e.method" disabled>
                                                    <option value="">Chọn phương thức</option>
                                                    <option ng-repeat="t in e.shipping_methods" value="<% t.id %>" ng-selected="e.method == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-control select2-dynamic" ng-model="e.group_end_port_id" disabled>
                                                    <option value="">Chọn</option>
                                                    <option ng-repeat="t in e.group_end_ports" value="<% t.id %>" ng-selected="e.group_end_port_id == t.id">
                                                        <% t.name %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle">
                                                <a href="#" ng-click="showListProducts(e)">Xem list hàng</a>
                                            </td>
                                        </tr>
                                        <tr ng-if="!form.shippings.length">
                                            <td colspan="8">Không có lần giao hàng</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-header d-flex">
                                <h4>2. Thanh toán</h4>
                            </div>
                            <div class="mb-5">
                                <table class="table table-bordered no-more-tables table-head-border">
                                    <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>% thanh toán </th>
                                        <th>Số tiền thanh toán</th>
                                        <th>Hình thức thanh toán </th>
                                        <th>Thời điểm thanh toán </th>
                                        <th>Ghi chú</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                        <tr ng-repeat="item in form.payments">
                                            <td class="v-align-middle text-center"><% $index + 1 %></td>
                                            <td class="v-align-middle"> <% item.percent %> </td>
                                            <td class="v-align-middle"> <% item.amount %> </td>
                                            <td class="v-align-middle">
                                                <select class="form-control" ng-model="item.payment_method" disabled>
                                                    <option value="">Chọn hình thức</option>
                                                    <option ng-repeat="m in form.payment_methods" ng-value="m" ng-selected="m == item.payment_method">
                                                        <% m %>
                                                    </option>
                                                </select>
                                            </td>
                                            <td class="v-align-middle"><% item.payment_time %></td>
                                            <td class="v-align-middle"><% item.note %> </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="tab-pane p-0" id="giao_hang_nhanh">
                            <table class="table table-bordered no-more-tables table-head-border">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th class="td-width-150">Người chịu phí </th>
                                        <th class="td-width-350">Khách hàng </th>
                                        <th class="td-width-100">Chi phí theo khách hàng </th>
                                        <th>File đính kèm </th>
                                        <th class="td-width-350">Hàng hóa </th>
                                        <th class="td-width-200">Phương thức giao hàng </th>
                                        <th>Tổng chi phí (<% form.currency %>)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr ng-repeat-start="f in form.fast_deliveries">
                                        <td rowspan="<% f.rowspan %>" class="text-center v-align-middle"><% $index + 1 %></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle td-width-200">
                                            <% f.employee_code %> - <% f.employee_name %>
                                        </td>
                                        <td colspan="5" class="p-0"></td>
                                        <td rowspan="<% f.rowspan %>" class="v-align-middle text-right">
                                            <% f.amount | number:0 %>
                                        </td>
                                    </tr>
                                    <tr ng-repeat-start="c in f.customers">
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle td-width-300">
                                            <% c.customer_code %> - <% c.customer_name %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle text-right" >
                                            <% c.amount %>
                                        </td>
                                        <td rowspan="<% c.rowspan %>" class="v-align-middle" >
                                            <div class="d-flex flex-column align-items-center">
                                                <div class="d-flex flex-column align-items-center" ng-if="c.attachment">
                                                    <div class="document-item">
                                                        <a href="<% c.attachment %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                                        <a href="<% c.attachment %>" target="_blank" class="mt-1">File</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td colspan="2" class="p-0"></td>
                                    </tr>
                                    <tr ng-repeat="p in c.products">
                                        <td class="v-align-middle td-width-300">
                                            <% p.product_code %> - <% p.product_name %>
                                        </td>
                                        <td class="v-align-middle">
                                            <select class="form-control" ng-model="p.method" disabled>
                                                <option value="">Chọn phương thức</option>
                                                <option ng-repeat="t in shipping_methods" value="<% t.id %>" ng-selected="p.method == t.id">
                                                    <% t.name %>
                                                </option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr ng-repeat-end></tr>
                                    <tr ng-repeat-end></tr>

                                    <tr ng-if="!form.fast_deliveries.length">
                                        <td colspan="9">Không có chi phí</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="tab-pane p-0" id="template">
                            <div class="form-group">
                                <label class="form-label">Mẫu in</label>
                                <select class="form-control select2" ng-model="form.lang" disabled>
                                    <option value="">Chọn mẫu in</option>
                                    <option ng-repeat="lang in form.buy_templates2" ng-value="lang.code" ng-selected="form.lang == lang.code">
                                        <% lang.name %>
                                    </option>
                                </select>
                            </div>
                            <div class="form-group" ng-if="form.lang">
                                <label class="form-label">Mẫu in </label>
                                <textarea rows="3" ng-model="form.template" ck-editor-print disabled></textarea>
                            </div>
                        </div>
                    </div>
                    @if ($object->canApprove())
                    <div class="card">
                        <div class="card-header">
                            <h4>Ghi chú duyệt</h4>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <textarea class="text-editor form-control" rows="3" ng-model="form.comment">
                                </textarea>
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong><% errors['comment'][0] %></strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    @else
                    <div class="card" ng-if="form.comment">
                        <div class="card-header">
                            <h4>Ghi chú duyệt</h4>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <textarea class="text-editor form-control" rows="3" ng-model="form.comment" disabled>
                                </textarea>
                            </div>
                        </div>
                    </div>
                    @endIf
                </div>
            </div>

        </div>
    </div>
    {{-- @include('orders.buy_contract2.form') --}}
    <hr>
    <div class="text-right">
        <a href="{{ route('buyContract2.print', $object->id) }}" target="_blank" class="btn btn-info btn-cons">
            <i class="fa fa-print"></i> Xem mẫu in
        </a>
        @if ($object->canApprove())
        <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="approve(1)">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Duyệt
        </button>
        <button class="btn btn-danger btn-cons" ng-disabled="loading.submit" ng-click="approve(3)">
            <i ng-if="!loading.submit" class="fa fa-times"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Không duyệt
        </button>
        @endif
        @if ($object->canEdit())
        <a href="{{ route('buyContract2.edit', $object->id) }}" class="btn btn-info btn-cons">
            <i class="fa fa-pencil"></i> Sửa
        </a>
        @endIf
        @if (isset($object) && $object->type == 1 && $object->status == 1)
            <button class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit(1)">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Cập nhật File
            </button>
        @endif
        <a href="{{ route('buyContract2.index') }}?type=all" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Quay lại
        </a>
    </div>


    <div class="modal fade" id="delivery_list_products" tabindex="-1" role="dialog" aria-labelledby="listProductLable" aria-hidden="true">
        <div class="modal-dialog modal-dialog-large">
            <div class="modal-content modal-content-large">
                <div class="modal-header">
                    <h4 id="listProductLable" class="semi-bold">Danh sách hàng hóa</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body modal-body-large">
                    <table class="table table-bordered no-more-tables table-head-border" id="search-product-table">
                        <thead>
                            <tr>
                                <th class="text-center v-align-middle">STT</th>
                                <th class="text-center v-align-middle td-width-300">Tên hàng hóa</th>
                                <th class="text-center v-align-middle">Mã</th>
                                <th class="text-center v-align-middle">Model</th>
                                <th class="text-center v-align-middle">Code đặt hàng</th>
                                <th class="text-center v-align-middle">Xuất xứ</th>
                                <th class="text-center v-align-middle">Đơn vị</th>

                            </tr>
                        </thead>
                        <tbody>
                            <tr ng-repeat="product in delivery_list_products">
                                <td class="text-center"><% $index + 1 %></td>
                                <td class="td-width-300">
                                    <span><% product.english_name %></span>
                                    <div><b>Tên TV: </b><span class="text-danger"><% product.product_name %></span></div>
                                </td>
                                <td><% product.product_code %></td>
                                <td><% product.model_name %></td>
                                <td><% product.all_barcodes %></td>
                                <td><% product.origin_name %></td>
                                <td><% product.unit_name %></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                        Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
{{-- @include('partials.classes.order.BuyContractOrderSummaryProductCustomerDetail2')
@include('partials.classes.order.BuyContractOrderSummaryProductDetail2')
@include('partials.classes.order.BuyContractOrderSummaryProduct2')
@include('partials.classes.order.BuyContractOrderSummary2') --}}
@include('partials.classes.order.BuyContract2')
<script>
    angular.module("App").requires.push('ui.bootstrap');
app.controller('Order', function($scope, $http, $location, $sce) {
    $scope.form = new BuyContract2(@json($data), {mode: 'show', scope: $scope});
    $scope.loading = {};
    $scope.show = true;
    $scope.getFileName = getFileName;

    @include('orders.buy_contract2.formJs')

    $scope.approve = function(status) {
        $scope.loading.submit = true;
        let data = {
            status: status,
            comment: $scope.form.comment
        };
        data = jsonToFormData(data);
        Object.keys($scope.addition_attachments).forEach((key) => {
            const file = $(`#document` + key).get(0).files[0];
            data.append(`attachments[]`, file);
        });
        $.ajax({
            type: 'POST',
            url: "{{ route('buyContract2.approve', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('buyContract2.index') }}?type=approve";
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

    $scope.getStatus = function (status) {
        if (status == 1) {
            return `<label class="badge badge-danger">Chưa duyệt</label>` ;
        } else if (status == 2) {
            return `<label class="badge badge-danger">Chờ tạo invoice</label>`;
        } else if (status == 3) {
            return `<label class="badge badge-danger">Chờ báo hàng về</label>`;
        } else if (status == 4) {
            return `<label class="badge badge-danger">Chờ tổng hợp chi phí</label>`;
        } else if (status == 5) {
            return `<label class="badge badge-danger">Chờ đề nghị nhập kho</label>`;
        } else if (status == 6) {
            return `<label class="badge badge-danger">Chờ nhập kho</label>`;
        } else if (status == 7) {
            return `<label class="badge badge-success">Chờ nhập hàng</label>`;
        } else {
            return `<label class="badge badge-success">Đã nhập hàng</label>`;
        }
    }

    $scope.submit = function(status) {
        $scope.loading.submit = true;
        let data = {status: status};
        data = jsonToFormData(data);
        Object.keys($scope.addition_attachments).forEach((key) => {
            const file = $(`#document` + key).get(0).files[0];
            data.append(`attachments[]`, file);
        });

        $.ajax({
            type: 'POST',
            url: "{{ route('buyContract2.updateFile', $object->id) }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            processData: false,
            contentType: false,
            data: data,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('buyContract2.index') }}?type=all";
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
