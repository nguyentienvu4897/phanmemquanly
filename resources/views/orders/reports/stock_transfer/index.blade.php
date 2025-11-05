@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .basic-table {
            max-height: calc(100vh - 50px);
            min-height: 400px;
            width: 100%;
            overflow: scroll;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }

        .clear-input {
            position: absolute;
            top: 50%;
            right: 65px;
            z-index: 9999;
            transform: translateY(-50%);
            cursor: pointer;
            color: black;
            font-weight: bold;
        }
    </style>
@endsection

@section('title')
    BÁO CÁO LUÂN CHUYỂN HÀNG HÓA
@endsection

@section('content')
    <div ng-controller="Contract">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            @if ($permissions['is_all_company'])
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label class="required-label">Công ty</label>
                                        <select class="form-control select2" ng-model="form.company_id">
                                            <option value="">Chọn công ty</option>
                                            <option ng-repeat="b in companies" ng-value="b.id" ng-selected="b.id == form.company_id">
                                                <% b.name %>
                                            </option>
                                        </select>
                                        <span class="text-danger">
                                            <% errors.company_id %>
                                        </span>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Từ ngày</label>
                                    <input class="form-control date" ng-model="form.from_date">
                                    <span class="text-danger">
                                        <% errors.from_date %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Đến ngày</label>
                                    <input class="form-control date" ng-model="form.to_date">
                                    <span class="text-danger">
                                        <% errors.to_date %>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhóm hàng hoá</label>
                                    <select class="form-control select2" ng-model="form.group_ids" multiple>
                                        <option ng-repeat="b in groups" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Tính chất hàng hóa:</label>
                                    <select class="form-control select2" ng-model="form.product_types" multiple>
                                        <option ng-repeat="e in product_types" ng-value="e.value"><% e.name %></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Loại hàng hóa:</label>
                                    <select class="form-control select2" ng-model="form.product_cates" multiple>
                                        <option ng-repeat="cate in cates" ng-value="cate.id"><% cate.name %></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_ids" multiple>
                                        <option ng-repeat="b in brands" ng-value="b.id"><% b.name %></option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_ids" multiple>
                                        <option ng-repeat="b in manufactures" ng-value="b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hàng hóa</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Hàng hóa..."
                                            value="<% form.product.name %>" disabled>
                                        <span ng-if="form.product.name" class="clear-input">x</span>
                                        <span class="input-group-btn">
                                            <button class="btn btn-default" type="button" ng-click="searchProduct({type: 'include_deleted', price_type: 1})">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Năm tính nhập xuất tồn</label>
                                    <select class="form-control select2" ng-model="form.year_stock" multiple>
                                        <option ng-repeat="y in year_stocks" ng-value="y">
                                            <% y %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Cảnh báo đặt tồn kho</label>
                                    <select class="select2 form-control" ng-model="form.check_in_stock">
                                        <option value=""></option>
                                        <option value="1">Phải đặt tồn kho</option>
                                        <option value="2">Chưa phải đặt tồn kho</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Người phụ trách PTKD</label>
                                    <select class="form-control select2" ng-model="form.brand_employee_id">
                                        <option value="">Chọn nhân viên</option>
                                        <option ng-repeat="e in employees" value="<% e.id %>"><% e.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Người phụ trách XNK</label>
                                        <select class="form-control select2" ng-model="form.buy_employee_id">
                                            <option value="">Chọn nhân viên</option>
                                            <option ng-repeat="e in employees" value="<% e.id %>"><% e.name %></option>
                                        </select>
                                    </div>
                            </div>
                        </div>
                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter(1, true)" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="clear()" ng-disabled="loading.search"><i class="fa fa-refresh"></i></button>
                            <button class="btn btn-primary print-button" data-href="{{route('stock_transfer_report.printList')}}" ng-disabled="loading.search">
                                <i class ="fa fa-print" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                In
                            </button>
                            <button class="btn btn-primary export-button mr-1"
                                    data-href="{{route('stock_transfer_report.exportList')}}" ng-disabled="loading.search">
                                <i class="fa fa-file-excel-o" ng-if="!loading.search"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Xuất excel
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div ng-if="loading.search">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!(!loading.search && datas && datas.length)">
                            Chưa có dữ liệu
                        </div>
                        <div class="basic-table" ng-if="!loading.search && datas && datas.length">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal" rowspan="3">STT</th>
                                    <th class="space-normal v-align-middle td-width-300" rowspan="3">Tên hàng hoá</th>
                                    <th class="space-normal" rowspan="3">Thương hiệu</th>
                                    <th class="space-normal v-align-middle td-width-200" rowspan="3">Hãng sản xuất</th>
                                    <th class="space-normal" rowspan="3">Model hàng hoá</th>
                                    <th class="space-normal" rowspan="3">Mã hàng hoá</th>
                                    <th class="space-normal" rowspan="3">Đơn vị tính</th>
                                    <th class="space-normal td-width-200"  rowspan="3">Loại hàng hoá</th>
                                    <th ng-if="columns && columns.length" ng-repeat="column in columns" class="space-normal" rowspan="3">T/N/X/T năm <% column %></th>
                                    <th colspan="13">Chi tiết năm {{ date('Y') }}</th>
                                </tr>
                                <tr>
                                    <th class="v-align-middle td-width-100" rowspan="2">SL xuất giữ</th>
                                    <th class="v-align-middle td-width-100" rowspan="2">SL tồn kho bán được</th>
                                    <th class="v-align-middle td-width-100" rowspan="2">Cảnh báo đặt tồn kho</th>
                                    <th class="v-align-middle td-width-200" colspan="3">Đã đặt</th>
                                    <th class="v-align-middle td-width-200" colspan="3">Hàng đang về</th>
                                    <th class="v-align-middle td-width-100" rowspan="2">Tổng tồn kho đặt và đang về</th>
                                    <th class="v-align-middle td-width-150" rowspan="2">Thời gian hàng về kho</th>
                                    <th class="v-align-middle td-width-150" rowspan="2">Người phụ trách PTKD</th>
                                    <th class="v-align-middle td-width-150" rowspan="2">Người phụ trách XNK</th>
                                </tr>
                                <tr>
                                    <th>KD</th>
                                    <th>Tồn kho</th>
                                    <th>Tổng</th>
                                    <th>KD</th>
                                    <th>Tồn kho</th>
                                    <th>Tổng</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && datas && datas.length" class="text-bold" ng-repeat-start="(i, data) in datas track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + i + 1 %></td>
                                    <td class="v-align-middle" colspan="<% column_count + 20 %>"><% data.name %></td>
                                </tr>
                                <tr ng-repeat="(pIndex, pro) in data.products track by $index">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + i + 1 %>.<% pIndex + 1 %></td>
                                    <td class="space-normal td-width-300"><% pro.product_name %></td>
                                    <td class="v-align-middle"><% pro.brand %></td>
                                    <td class="v-align-middle v-align-middle td-width-200"><% pro.manufacture %></td>
                                    <td class="v-align-middle"><% pro.model %></td>
                                    <td class="v-align-middle"><% pro.product_code %></td>
                                    <td class="v-align-middle"><% pro.unit_name %></td>
                                    <td class="v-align-middle space-normal"><% pro.display_product_cate  %></td>
                                    <td  ng-if="columns && columns.length" ng-repeat="column in columns" class="text-right v-align-middle">
                                        <% pro['qty_before_' + column] | number:0 %>  /  <% pro['import_' + column] | number:0 %>  /  <% pro['export_' + column] | number:0 %>   /  <% pro['qty_after_' + column] | number:0 %>
                                    </td>
                                    <td class="v-align-middle text-right td-width-100"><% pro.total_prepick | numberOrHyphen %></td>
                                    <td class="v-align-middle text-right td-width-100"><% pro.stock_can_sale | numberOrHyphen %></td>
                                    <td class="v-align-middle text-right td-width-100"><% pro.stock_setting_stock | numberOrHyphen  %></td>
                                    <td class="v-align-middle text-right">
                                        <span class="text-info cursor-pointer" ng-click="openEmpTotalStock(pro.id, pro.mn_emp_ior_id_ary, pro.emp_ror_id_ary)"><b><% pro.emp_total_stock_qty | numberOrHyphen %></b></span>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <span class="text-info cursor-pointer" ng-click="openTotalStock(pro.id, pro.inland_summary2_id_ary, pro.summary2_id_ary, pro.ror_id_ary)"><b><% pro.total_stock_qty | numberOrHyphen %></b></span>
                                    </td>
                                    <td class="v-align-middle text-right"><% pro.sum_emp_total_stock_qty | numberOrHyphen %></td>

                                    <td class="v-align-middle text-right">
                                        <span class="text-info cursor-pointer" ng-click="openEmpWarningWarehouse(pro.id, pro.emp_order_request2_ary, pro.emp_inland_order_request_news_ary, pro.emp_product_import_request_ary)"><b><% pro.display_employee_order | numberOrHyphen %></b></span>
                                    </td>
                                    <td class="v-align-middle text-right">
                                        <span class="text-info cursor-pointer" ng-click="openWarningWarehouse(pro.id, pro.order_request2_ary, pro.inland_order_request_new_ary, pro.product_import_request_ary, pro.warehouse_import_request_ary, pro.warehouse_import_ary, pro.order_summary2_ary, pro.inland_order_summary_new_ary)"><b><% pro.display_stock_order | numberOrHyphen %></b></span>
                                    </td>
                                    <td class="v-align-middle text-right"><% pro.sum_display_stock_qty | numberOrHyphen %></td>
                                    <td class="v-align-middle text-right"><% pro.sum_total_stock_qty | numberOrHyphen %></td>
                                    <td class="v-align-middle text-right"><% pro.expected_time %></td>
                                    <td class="v-align-middle text-right"><% pro.brand_fullname %></td>
                                    <td class="v-align-middle text-right"><% pro.buy_fullname %></td>
                                </tr>
                                <tr ng-repeat-end></tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('partials.modals.searchProductQuotation')

        <div class="modal fade" id="modal-warning-warehouse" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            Chi tiết
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Số phiếu</label>
                                        <input class="form-control" ng-model="warning.code">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group custom-group">
                                        <label>Số hợp đồng</label>
                                        <input class="form-control" ng-model="warning.contract_code">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group custom-group">
                                        <button class="btn btn-info" ng-click="filterWarningWarehouse(1, true)" ng-disabled="loading.detail">
                                            <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                            <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                            Lọc
                                        </button>
                                        <a href="{{route('stock_transfer_report.print')}}" data-type="customer" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                            <i ng-if="!loading.detail" class="fa fa-print"></i>
                                            <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                            In
                                        </a>
                                        <a href="{{route('stock_transfer_report.export')}}" data-type="customer" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                            <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                            <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                            Xuất excel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-block">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số phiếu</th>
                                        <th>Số hợp đồng</th>
                                        <th>SL</th>
                                        <th>Ngày dự kiến về kho</th>
                                        <th>Người lập</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link_contract)"></span>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.qty | numberOrHyphenNotCommas %></td>
                                        <td class="text-center v-align-middle"><% detail.warehouse_date %></td>
                                        <td class="text-center v-align-middle"><% detail.name %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeWarningWarehouse()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="modal-emp-warning-warehouse" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            Chi tiết
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group custom-group">
                                            <label>Số phiếu</label>
                                            <input class="form-control" ng-model="warning.code">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group custom-group">
                                            <label>Số hợp đồng</label>
                                            <input class="form-control" ng-model="warning.contract_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group custom-group">
                                            <button class="btn btn-info" ng-click="filterEmpWarningWarehouse(1, true)" ng-disabled="loading.detail">
                                                <i ng-if="!loading.detail" class="fa fa-filter"></i>
                                                <i class="fa fa-spinner fa-spin" ng-if="loading.detail"></i>
                                                Lọc
                                            </button>
                                            <a href="{{route('stock_transfer_report.printEmp')}}" data-type="customer" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                                <i ng-if="!loading.detail" class="fa fa-print"></i>
                                                <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                                In
                                            </a>
                                            <a href="{{route('stock_transfer_report.exportEmp')}}" data-type="customer" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                                <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                                <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                                Xuất excel
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="card-block">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số phiếu</th>
                                        <th>Số hợp đồng</th>
                                        <th>SL</th>
                                        <th>Ngày dự kiến về kho</th>
                                        <th>Người lập</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link_contract)"></span>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.qty | numberOrHyphenNotCommas %></td>
                                        <td class="text-center v-align-middle"><% detail.warehouse_date %></td>
                                        <td class="text-center v-align-middle"><% detail.name %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeWarningWarehouse()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="modal-emp-total-stock" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            Chi tiết
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="text-right">
                                <a href="{{route('stock_transfer_report.printEmpTotalStock')}}" data-type="customer" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-print"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    In
                                </a>
                                <a href="{{route('stock_transfer_report.exportEmpTotalStock')}}" data-type="customer" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    Xuất excel
                                </a>
                            </div>
                        </div>
                        <div class="card-block">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số phiếu</th>
                                        <th>SL</th>
                                        <th>Người lập</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.qty | numberOrHyphenNotCommas %></td>
                                        <td class="text-center v-align-middle"><% detail.name %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeWarningWarehouse()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="modal-total-stock" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" style="min-width: 80%; min-height: 400px;">
                <div class="modal-content">
                    <div class="modal-header d-flex">
                        <h4 class="semi-bold">
                            Chi tiết
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="card-block">
                            <div class="text-right">
                                <a href="{{route('stock_transfer_report.printTotalStock')}}" data-type="customer" class="btn btn-primary text-light print-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-print"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    In
                                </a>
                                <a href="{{route('stock_transfer_report.exportTotalStock')}}" data-type="customer" class="btn btn-primary text-light export-button-detail" ng-disabled="loading.detail || !(details && details.length)">
                                    <i ng-if="!loading.detail" class="fa fa-file-excel-o"></i>
                                    <i ng-if="loading.detail" class="fa fa-spinner fa-spin"></i>
                                    Xuất excel
                                </a>
                            </div>
                        </div>
                        <div class="card-block">
                            <table class="table table-condensed table-bordered table-head-border table-hover">
                                <thead>
                                    <tr>
                                        <th>STT</th>
                                        <th>Số phiếu</th>
                                        <th>SL</th>
                                        <th>Người lập</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <tr ng-if="!loading.detail && details && details.length"
                                        ng-repeat-start="detail in details track by $index">
                                        <td class="text-left v-align-middle">
                                            <% (current.detail.page - 1) * 20 + $index + 1 %></td>
                                        <td>
                                            <span ng-bind-html="trustAsHtml(detail.link)"></span>
                                        </td>
                                        <td class="text-right v-align-middle"><% detail.qty | numberOrHyphenNotCommas %></td>
                                        <td class="text-center v-align-middle"><% detail.name %></td>
                                    </tr>
                                    <tr ng-repeat-end></tr>
                                    <tr ng-if="loading.detail">
                                        <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                    </tr>
                                    <tr ng-if="!loading.detail && (!details || !details.length)">
                                        <td colspan="6">Chưa có dữ liệu</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="text-right">
                                <ul uib-pagination ng-change="pageChangeWarningWarehouse()" total-items="total_items_detail"
                                    ng-model="current.detail.page" max-size="10" class="pagination-sm"
                                    boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›"
                                    first-text="«" last-text="»">
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!-- /.modal-content -->
                </div>
            </div>
            <!-- /.modal-dialog -->
        </div>

    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.warehouse.StockTransferReport')
    @include('partials.classes.warehouse.StockTransferGroupReport')
    @include('partials.classes.warehouse.StockTransferGroupProductReport')
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Contract', function($scope) {
            $scope.form = new StockTransferReport({check_in_stock: ''});
            $scope.brands = @json(App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(App\Model\Product\Manufacture::getForSelect());
            $scope.companies = @json(App\Model\Common\Company::getForSelect());
            $scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            $scope.groups = @json(App\Model\Product\Group::getForSelect());
            $scope.shipping_methods = SHIPPING_METHODS;
            $scope.group_end_ports = @json(App\Model\Order\Port::GROUP_END_PORTS);
            $scope.product_types = PRODUCT_TYPES.filter(type => @json(\App\Product::getProductTypes()).includes(type.value));
            $scope.employees = @json($employees);
            $scope.year_stocks = @json($year_stocks);
            $scope.cates = cates;
            $scope.loading = {};
            $scope.current = {page: 1,  detail: {page: 1}};
            $scope.total_items = 0;
            $scope.per_page = 30;
            $scope.datas = [];
            $scope.errors = {};
            $scope.form.company_id = '{{ $company_id }}';
            $scope.column_count = 1;

            $scope.checkConditionSearch = () => {
                $scope.errors = {};
                let status = true;
                let search_requires = ['from_date', 'to_date', 'company_id'];
                search_requires.forEach(function (item) {
                    if (!$scope.form[item]) {
                        $scope.errors[item] = 'Bắt buộc chọn';
                        status = false;
                    }
                })
                if ($scope.form.to_date) {
                    let toDate = new Date($scope.form._to_date);
                    let currentYear = new Date().getFullYear();
                    
                    if (toDate.getFullYear() !== currentYear) {
                        $scope.errors.to_date = 'Chỉ được chọn năm hiện tại';
                        status = false;
                    }
                }
                return status;
            }

            $scope.clear = function () {
                $scope.form.group_ids = null;
                $scope.form.product_cates = null;
                $scope.form.product_types = null;
                $scope.form.brand_ids = null;
                $scope.form.manufacture_ids = null;
                $scope.form.product = null;
                $scope.form.to_date = null;
                $scope.form.from_date = null;
                $scope.company_id = '{{ $company_id }}';
                $scope.form.check_in_stock = '';
                $scope.form.year_stock  = null;
                $scope.form.brand_employee_id = null;
                $scope.form.buy_employee_id = null;
                $scope.form.model = null;
                $scope.form.brand_ids = null;
                $scope.form.group_ids = null;
                $scope.form.manufacture_ids = null;
                $scope.form.product_types = null;
                $scope.form.product_cates = null;
                $scope.form.year_stock = null;
                $scope.form.check_in_stock = '';
                $scope.form.brand_employee_id = null;
                $scope.form.buy_employee_id = null;
                setTimeout(function() {
                    $('.select2').trigger('change');
                }, 0);
            }

            $scope.filter = function(page = 1, reload = false) {
                let status = $scope.checkConditionSearch();
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('stock_transfer_report.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form.submit_data,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        reload: reload,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.datas = response.data.datas.map(val => new StockTransferGroupReport(val));
                            $scope.total_items = response.data.paginate.total;
                            $scope.total = response.data.paginate.total;
                            $scope.current.page = response.data.paginate.current_page;
                            $scope.column_count = response.data.count_year_stocks;
                            $scope.columns = response.data.year_stocks;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            // $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.changeForm = function () {
                $scope.data = [];
                $scope.summary = {};
                $scope.form.brand_id = '';
                $scope.form.manufacture_id = '';
                $scope.form.group_id = '';
            }

            $scope.getContractLink = function (contract) {
                if (contract.type_import == 2) {
                    return `<a target="_blank" href="/admin/orders/inland_buy_contracts/${contract.contract_id}/show">${contract.contract_code}</a>`;
                } else if (contract.type_import == 15) {
                    return `<a target="_blank" href="/admin/orders/inland_buy_contract_new/${contract.contract_id}/show">${contract.contract_code}</a>`;
                } else {
                    return `<a target="_blank" href="/admin/orders/buy_contract2/${contract.contract_id}/show">${contract.contract_code}</a>`;
                }
                return '';
            }

            $scope.addProduct = function(product) {
                $scope.form.product = product;
                $('#searchProduct').modal('hide');
            }

            $(document).on('click', '.clear-input', function (event) {
                event.preventDefault();
                $scope.$apply();
                $scope.form.product = null;
                $scope.$applyAsync();
            });

            $scope.getIndex = function(index) {
                return ($scope.current.page - 1) * $scope.per_page + index + 1;
            }

            $scope.openWarningWarehouse = function(id,  order_request2, inland_order_request_new, product_import_request, warehouse_import_request, warehouse_import, order_summary2, inland_order_summary_new) {
                $('#modal-warning-warehouse').modal('show');
                $scope.warning = {};
                $scope.details = [];
                $scope.warning.product_id = id;
                $scope.warning.order_request2 = order_request2;
                $scope.warning.inland_order_request_new = inland_order_request_new;
                $scope.warning.product_import_request = product_import_request;
                $scope.warning.warehouse_import_request = warehouse_import_request;
                $scope.warning.warehouse_import = warehouse_import;
                $scope.warning.order_summary2 = order_summary2;
                $scope.warning.inland_order_summary_new = inland_order_summary_new;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterWarningWarehouse(1, true);
            }


            $scope.openEmpWarningWarehouse = function(id,  order_request2, inland_order_request_new, product_import_request) {
                $('#modal-emp-warning-warehouse').modal('show');
                $scope.warning = {};
                $scope.details = [];
                $scope.warning.product_id = id;
                $scope.warning.order_request2 = order_request2;
                $scope.warning.inland_order_request_new = inland_order_request_new;
                $scope.warning.product_import_request = product_import_request;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterEmpWarningWarehouse(1, true);
            }


            $scope.openEmpTotalStock = function(id,  mn_emp_ior_id_ary, emp_ror_id_ary) {
                $('#modal-emp-total-stock').modal('show');
                $scope.warning = {};
                $scope.details = [];
                $scope.warning.product_id = id;
                $scope.warning.mn_emp_ior_id_ary = mn_emp_ior_id_ary;
                $scope.warning.emp_ror_id_ary = emp_ror_id_ary;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterEmpTotalStock(1, true);
            }

            $scope.openTotalStock = function(id,  inland_summary2_id_ary, summary2_id_ary, ror_id_ary) {
                $('#modal-total-stock').modal('show');
                $scope.warning = {};
                $scope.details = [];
                $scope.warning.product_id = id;
                $scope.warning.inland_summary2_id_ary = inland_summary2_id_ary;
                $scope.warning.summary2_id_ary = summary2_id_ary;
                $scope.warning.ror_id_ary = ror_id_ary;
                $scope.warning.from_date = $scope.form._from_date;
                $scope.warning.to_date = $scope.form._to_date;
                $scope.filterTotalStock(1, true);
            }


            $scope.filterWarningWarehouse = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('stock_transfer_report.getStockTranfer') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        code: $scope.warning.code || '',
                        contract_code: $scope.warning.contract_code || '',
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.filterEmpWarningWarehouse = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('stock_transfer_report.getEmpStockTranfer') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        code: $scope.warning.code || '',
                        contract_code: $scope.warning.contract_code || '',
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.filterEmpTotalStock = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('stock_transfer_report.getEmpTotalStock') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.filterTotalStock = function (page = 1) {
                $scope.loading.detail = true;
                $.ajax({
                    type: 'POST',
                    dataType: 'json',
                    contentType: 'application/json',
                    url: "{{ route('stock_transfer_report.getTotalStock') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: JSON.stringify({
                        ... $scope.warning,
                        per_page: $scope.per_page,
                        current_page: page,
                    }),
                    success: function(response) {
                        if (response.success) {
                            $scope.details = response.data.data;
                            $scope.total_items_detail = response.data.total;
                            $scope.current.detail.page = response.data.current_page;
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.detail = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.pageChangeWarningWarehouse = function() {
                $scope.filterWarningWarehouse($scope.current.detail.page);
            };

            $(document).on('click', '.print-button', function(event) {
                event.preventDefault();
                let params = $scope.form.submit_data;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                event.preventDefault();
                let params = $scope.form.submit_data;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })

            $(document).on('click', '.print-button-detail', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" + $.param($scope.warning), '_blank');
            })

            $(document).on('click', '.export-button-detail', function(event) {
                event.preventDefault();
                window.open($(this).attr('href') + "?" + $.param($scope.warning), '_blank');
            })

            @include('partials.modals.js.searchProductQuotationJs')
        })
    </script>
@endsection
