@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection
@section('title')
    Yêu cầu làm dịch vụ - {{ $data['code'] }}
@endsection

@section('content')
    <div ng-controller="Sale">

        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex">
                        <h4>Thông tin chung</h4>
                        <div class="ml-auto">
                            <% form.employee_create.info.fullname %> - <% form.created_time %>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Hợp đồng/đơn hàng</label>
                                    <div class="p-2">
                                        <span ng-bind-html="trustAsHtml(form.contractable.link)"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ghi chú</label>
                                    <textarea type="text" class="form-control ng-pristine ng-valid ng-touched" ng-model="form.note" disabled></textarea>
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
                                    <li class="nav-item active"  ng-if="form.items.length">
                                        <a class="nav-link" data-toggle="tab" href="#goi_dich_vu" role="tab" aria-expanded="false">Gói dịch vụ</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#dich_vu_sua_chua" role="tab" aria-expanded="true">
                                            Dịch vụ đi kèm
                                        </a>
                                    </li>
                                </ul>
                                <div class="tab-content tab-custom">
                                    <!-- Gói dịch vụ -->
                                    <div class="tab-pane p-0 active" id="goi_dich_vu" aria-expanded="false" ng-if="form.items.length">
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
                                                        <th class="text-center v-align-middle">Ghi chú</th>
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
                                                        <td class="text-right "><% (item.price - item.value_discount) | number %></td>
                                                        <td class="text-right "><% ((item.price - item.value_discount) * item.qty) | number %></td>
                                                        <td class="text-center "><% item.note ? item.note : '____' %></td>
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
                                                    </tr>
                                                    <tr class="text-bold" ng-if="form.vat_percent">
                                                        <td colspan="5"class="text-right">VAT(<% form.vat_percent | my_number %>%)</td>
                                                        <td></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_price_vat | number %></td>
                                                    </tr>
                                                    <tr class="text-bold">
                                                        <td colspan="5"class="text-right">Tổng thành tiền</td>
                                                        <td></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_price_after_vat | number %></td>
                                                    </tr>
                                                    <tr class="text-bold">
                                                        <td colspan="5"class="text-right">Tổng giảm giá</td>
                                                        <td></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"></td>
                                                        <td class="text-right"><% form.total_discount | number %></td>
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
                                    <div class="tab-pane p-0" id="dich_vu_sua_chua" aria-expanded="true" ng-class="{'active': !form.items.length}">
                                        <table class="table table-bordered no-more-tables table-head-border">
                                            <thead>
                                            <tr>
                                                <th>STT</th>
                                                <th>Dịch vụ đi kèm</th>
                                                <th>Giá niêm yết</th>
                                                <th>Doanh số vượt trội</th>
                                                <th>Giá bán</th>
                                                <th>Giảm giá</th>
                                                <th>Giá trên hợp đồng</th>
                                                <th>Ghi chú</th>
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
                                                <td class="text-right"><% cost._value_before_vat | number %></td>
                                                <td class="text-center "><% cost.note ? cost.note : '____' %></td>

                                            </tr>
                                            </tbody>
                                            <tfoot ng-if="form.revenue_costs.length">
                                            <tr class="text-bold">
                                                <td colspan="3" class="text-right">Tổng</td>
                                                <td class="text-right"><% form.total_revenue_cost_discount | number %></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right"><% form.total_revenue_cost_price | number %></td>
                                            </tr>
                                            <tr class="text-bold" ng-if="form.vat_percent">
                                                <td colspan="3"class="text-right">VAT(<% form.vat_percent | my_number %>%)</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right"><% form.total_revenue_cost_price_vat | number %></td>
                                            </tr>
                                            <tr class="text-bold">
                                                <td colspan="3"class="text-right">Tổng thành tiền</td>
                                                <td></td>
                                                <td></td>
                                                <td></td>
                                                <td class="text-right"><% form.total_revenue_cost_price_after_vat | number %></td>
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
                    @if(isset($data) && \Auth::user()->can('Duyệt yêu cầu làm dịch vụ') && $data['status'] == 2)
                        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
                            <i class="fa fa-times"></i> Không duyệt
                        </a>

                        <button type="button" class="btn btn-success btn-cons" ng-click="approve(4)">
                            <i class="fa fa-check"></i> Duyệt
                        </button>
                    @endif
                    @if(isset($data) && $data['status'] == 4 && \Auth::user()->hasAnyPermission(['Xem yêu cầu làm dịch vụ', 'Hoàn thành yêu cầu làm dịch vụ']))
                       @if($object->canRequestAccounting())
                        <a class="btn btn-success btn-cons" href="{{ route('serviceAccountingRequest.create', ['service_export_request' => $object->id]) }}" >
                            <i class="fa fa-check"></i> Yêu cầu hạch toán
                        </a>
                        @endif
                        <a href="#denyRequest" data-toggle="modal" class="btn btn-danger btn-cons">
                            <i class="fa fa-times"></i> Không duyệt
                        </a>
                    @endif
                    <a href="{{ route('serviceExportRequest.index') }}" class="btn btn-danger btn-cons btn-prev">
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
    @include('partials.classes.sale.ServiceExportRequestItem')
    @include('partials.classes.sale.ServiceExportRequestCost')
    @include('partials.classes.sale.ServiceExportRequest')
    <script>
        app.controller('Sale', function ($scope, $http, $sce, $rootScope) {
            $scope.loading = {};
            $scope.form = new ServiceExportRequest(@json($data), {mode: 'show'});

            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }

            $scope.approve = function (status) {
                $scope.loading.submit = true;
                let data = {
                    comment: $scope.form.comment,
                    status
                }
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: "{{ route('serviceExportRequest.approve', $data['id']) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('serviceExportRequest.index') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }
        });
    </script>
@endsection
