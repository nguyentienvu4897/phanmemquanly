@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Phiếu hạch toán dịch vụ - {{ $data['code'] }}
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
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                                    <li class="nav-item active" >
                                        <a class="nav-link" data-toggle="tab" href="#thong_tin" role="tab" aria-expanded="false">Thông tin</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#hach_toan" role="tab" aria-expanded="false">
                                            Hạch toán
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <!-- Gói dịch vụ -->
                                    <div class="tab-pane p-0 active" id="thong_tin" aria-expanded="false">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Hợp đồng/đơn hàng</label>
                                                    <div class="p-2">
                                                        <span ng-bind-html="trustAsHtml(form.contractable.link)"></span>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="form-label">Phiếu yêu cầu hạch toán</label>
                                                    <div class="p-2">
                                                        <a target="_blank" href="{{ route('serviceAccountingRequest.show', $data['service_accounting_request']['id']) }}">{{ $data['service_accounting_request']['code'] }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Ghi chú</label>
                                                    <textarea type="text" class="form-control ng-pristine ng-valid ng-touched" ng-model="form.note"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="row" ng-if="form.contractable">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <b>Mã khách hàng: </b><% form.contractable.customer.code || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <b>Khách hàng: </b><% form.customer_name || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <b>Tên viết tắt: </b><% form.customer_unit || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <b>CMT/MST: </b><% form.identity_card_number || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <b>Số điện thoại: </b><% form.customer_mobile || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <b>Địa chỉ: </b><% form.customer_address || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" ng-if="form.customer_type == 2">
                                                        <div class="form-group">
                                                            <b>Người liên hệ: </b><% form.customer_contact_name || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6" ng-if="form.customer_type == 2">
                                                        <div class="form-group">
                                                            <b>Điện thoại liên hệ: </b><% form.customer_contact_phone || '_____' %>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label>File đính kèm: </label>
                                                            @include('partials.upload_files.v2.show', ['object_name' => 'form', 'field_name' => 'attachments'])
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <b>Tài khoản nợ: </b>1311
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <b>Tài khoản doanh thu: </b>5113
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <b>Tài khoản giá vốn: </b>632
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <b>Tài khoản chiết khấu: </b>5211
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <b>Tài khoản thuế: </b>33311
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane p-0" id="hach_toan">
                                        @include('partials.components.accounting-info')
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chi tiết</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-12 p-b-15">
                                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                                    <li class="nav-item active" ng-if="form.type == 1 && form.items.length">
                                        <a class="nav-link" data-toggle="tab" href="#goi_dich_vu" role="tab" aria-expanded="false">Gói dịch vụ</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                                            <% form.type == 1 && form.revenue_costs[0].revenue_calculation ? 'Dịch vụ đi kèm' : 'Chi phí' %>
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <!-- Gói dịch vụ -->
                                    <div class="tab-pane p-0 active" id="goi_dich_vu" aria-expanded="false" ng-if="form.type == 1 && form.items.length">
                                        <div class="row">
                                            <div class="col-md-12 p-b-15">
                                                <table class="table table-bordered no-more-tables table-head-border">
                                                    <thead>
                                                    <tr>
                                                        <th class="text-center v-align-middle" style="width: 60px">STT</th>
                                                        <th class="text-center v-align-middle" style="width: 350px; max-width: 350px">Tên dịch vụ</th>
                                                        <th class="text-center v-align-middle">Mã dịch vụ</th>
                                                        <th class="text-center v-align-middle">Cấp dịch vụ</th>
                                                        <th class="text-center v-align-middle">ĐVT</th>
                                                        <th class="text-center v-align-middle">Số lượng</th>
                                                        <th class="text-center v-align-middle">Giá niêm yết</th>
                                                        <th class="text-center v-align-middle">Giảm giá</th>
                                                        <th class="text-center v-align-middle">Giá trên hợp đồng</th>
                                                        <th class="text-center v-align-middle">Thành tiền</th>
                                                        <th class="text-center v-align-middle">Giá vốn</th>
                                                        <th class="text-center v-align-middle">Tiền vốn</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr ng-repeat="item in form.items">
                                                        <td class="text-center"><b class=""><% $index + 1 %></b></td>
                                                        <td>
                                                            <b class=""><% item.service_name %></b>
                                                        </td>
                                                        <td class=""><% item.service_code %></td>
                                                        <td class=""><% item.service_level.level.name %></td>
                                                        <td>Gói</td>
                                                        <td class="text-center"><% item.qty %></td>
                                                        <td class="text-right "><% item.price | number %></td>
                                                        <td class="text-right "><% item.value_discount | number %></td>
                                                        <td class="text-right "><% ((item.price - item.value_discount)) | number %></td>
                                                        <td class="text-right "><% ((item.price - item.value_discount) * item.qty) | number %></td>
                                                        <td class="text-right "><% item.cost_price | number %></td>
                                                        <td class="text-right "><% (item.cost_price * item.qty) | number %></td>
                                                    </tr>
                                                    </tbody>
                                                    <tfoot ng-if="form.items.length">
                                                    <tr class="text-bold">
                                                        <td colspan="5" class="text-right">Tổng</td>
                                                        <td class="text-center"><% form.total_qty | number %></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_price | number %></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_cost_price | number %></td>
                                                    </tr>
                                                    <tr class="text-bold" ng-if="form.vat_percent">
                                                        <td colspan="5"class="text-right">VAT(<% form.vat_percent | my_number %>%)</td>
                                                        <td></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_price_vat | number %></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                    <tr class="text-bold">
                                                        <td colspan="5"class="text-right">Tổng thành tiền</td>
                                                        <td></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_price_after_vat | number %></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                    <tr class="text-bold">
                                                        <td colspan="5"class="text-right">Tổng giảm giá</td>
                                                        <td></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_discount | number %></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                    </tr>
                                                    </tfoot>
                                                </table>
                                                <span class="invalid-feedback d-block" role="alert">
                                            <strong class=""></strong>
                                        </span>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Dịch vụ sửa chữa -->
                                    <div class="tab-pane p-0" id="dich_vu_sua_chua" aria-expanded="true" ng-class="{'active': form.type == 2 || !form.items.length}">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th><% form.revenue_costs[0].revenue_calculation ? 'Dịch vụ đi kèm' : 'Chi phí' %></th>
                                                <th>Giá niêm yết</th>
                                                <th>Doanh số vượt trội</th>
                                                <th>Giá bán</th>
                                                <th>Giảm giá</th>
                                                <th>Giá trên hợp đồng</th>
                                                <th>Giá vốn</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr ng-repeat="cost in form.revenue_costs">
                                                <td class="text-center"><% $index + 1 %></td>
                                                <td class=""><% cost.name %></td>
                                                <td class="text-right"><% (cost._price) | number %></td>
                                                <td class="text-right"><% cost.value_extra %></td>
                                                <td class="text-right"><% (cost._price + cost._value_extra) | number %></td>
                                                <td class="text-right"><% cost.value_discount %></td>
                                                <td class="text-right"><% cost.total_price  %></td>
                                                <td class="text-right"><% cost.cost_price  | number  %></td>
                                            </tr>
                                            </tbody>
                                            <tfoot ng-if="form.revenue_costs.length">
                                            <tr class="text-bold">
                                                <td colspan="3" class="text-right">Tổng</td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right"><% form.total_revenue_cost_discount | number %></td>
                                                <td class="text-right"><% form.total_revenue_cost_price | number %></td>
                                                <td class="text-right"><% form.total_revenue_cost_cost_price | number %></td>
                                            </tr>
                                            <tr class="text-bold" ng-if="form.vat_percent">
                                                <td colspan="3"class="text-right">VAT(<% form.vat_percent | my_number %>%)</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right"><% form.total_revenue_cost_price_vat | number %></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            <tr class="text-bold">
                                                <td colspan="3"class="text-right">Tổng thành tiền</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right"><% form.total_revenue_cost_price_after_vat | number %></td>
                                                <td class="text-right"></td>
                                            </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card" ng-if="form.comment">
                        <div class="card-header">
                            <h4>Ghi chú duyệt</h4>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <textarea class="form-control" rows="3" ng-model="form.comment" disabled></textarea>
                            </div>
                        </div>
                    </div>

                    @if(isset($data) && isset($data['valid_approve_documents']) && count($data['valid_approve_documents']))
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>File đính kèm: </label>
                                <div class="d-flex">
                                    @foreach($data['valid_approve_documents'] as $attachment)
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
                <div class="text-right">
                    @if(isset($data) && \Auth::user()->can('Duyệt yêu cầu làm dịch vụ') && $data['status'] == 1)
                        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
                            <i class="fa fa-times"></i> Không duyệt
                        </a>

                        <button type="button" class="btn btn-success btn-cons" ng-click="approve(2)">
                            <i class="fa fa-check"></i> Duyệt
                        </button>
                    @endif
                    <a href="{{ route('serviceAccounting.index') }}?type=all" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Quay lại
                    </a>
                </div>
            </div>
        </div>

        <div class="modal fade" id="denyRequest" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Ghi chú duyệt</h4>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <textarea rows="3" class="form-control" ng-model="form.comment"></textarea>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.comment">
                            <strong><% errors.comment[0] %></strong>
                        </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-click="approve(3)" ng-disabled="loading.deny">
                            <i ng-if="!loading.deny" class="fa fa-save"></i>
                            <i ng-if="loading.deny" class="fa fa-spinner fa-spin"></i>
                            Xác nhận
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>   Hủy</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.ServiceAccountingItem')
    @include('partials.classes.sale.ServiceAccountingCost')
    @include('partials.classes.sale.ServiceAccounting')
    <script>
        app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
            $scope.loading = {};
            $scope.form = new ServiceAccounting(@json($data), {mode: 'show'});

            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }

            $scope.approve = function (status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data.append(`status`, status);
                data.append(`comment`, $scope.form.comment);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('serviceAccounting.update', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('serviceAccounting.index') }}?type=all";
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
        });
    </script>
@endsection
