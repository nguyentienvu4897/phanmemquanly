@extends('layouts.app')

@section('title')
Quản lý phiếu đề nghị thanh toán
@endsection

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css"
    href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
<style>
    #payment-request-list_filter {
        display: none;
    }
</style>
@endsection

@section('content')
<div class="row" ng-controller="PaymentRequest">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-block">
                <table class="table table-hover table-condensed table-bordered table-head-border" id="payment-request-list">
                    <thead>
                        <tr>
                            <th class="text-center">STT</th>
                            <th class="text-center">Mã phiếu</th>
                            <th class="text-center">Khách hàng</th>
                            <th class="text-center">Hợp đồng</th>
                            <th class="text-center">Số tiền</th>
                            <th class="text-center">Người lập</th>
                            <th class="text-center">Ngày lập</th>
                        </tr>
                    </thead>
                    <thead class="search-column">
                        <tr id="search-header">
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="customer"></th>
                            <th></th>
                            <th></th>
                            <th class="select-search" data-column="created_by"></th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="show-payment-request">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="import-excel-form">
                    <div class="modal-header">
                        <h4 class="modal-title">Đề nghị thanh toán</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>

                    <div class="modal-body">
                        <div ng-if="loading.show">
                            <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                        </div>
                        <div ng-if="!loading.show">
                            @include('accounting.payment_requests.show')
                        </div>
                    </div>

                    <div class="modal-footer">
                        <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                            <i class="fa fa-remove"></i> Đóng
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
@include('partials.classes.accounting.PaymentRequest')
<script>
    column_data = {
        created_by: @json($created_by),
        customer: @json($customers)
    }
    $('#payment-request-list .search-column th').each(function () {
        if ($(this).hasClass("text-search"))
            $(this).html('<input class="form-control input-text-search" type="text" id="' + this.dataset.column + '"/>');
        else if ($(this).hasClass("select-search"))
            $(this).html('<select class="form-control select2-dynamic" data-column="' + this.dataset.column + '" id="' + this.dataset.column + '"></select>');
    });
    var tableElement = $('#payment-request-list');
    var datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        ajax: {
            url: '{!! route('paymentRequest.searchData') !!}',
            data: function (d) {
                d.created_by = $('#created_by').val();
                d.customer = $('#customer').val();
            }
        },
        language: i18nDataTable,
        columns: [
            { data: 'DT_RowIndex', orderable: false, className: 'text-center' },
            { data: 'code' },
            {
                data: 'customer',
                render: function(data) {
                    return data.fullname;
                }
            },
            {
                data: 'contract',
                render: function(data) {
                    return data.code;
                }
            },
            { data: 'amount' },
            { data: 'created_by', orderable: false },
            { data: 'created_at' }
        ],
        columnDefs: [{
            targets: [0],
            sortable: false,
            searchable: false
        }],
        initComplete: function () {
            this.api().columns().every(function () {
                var column = this;
                var select = $(`#payment-request-list .search-column th:eq(${this.index()}) select`);
                select.on('change', function () {
					datatable.draw();
				});
                if (select.length && select.data('column')) {
                    select.append('<option value="">Tất cả</option>');
                    column_data[select.data('column')].forEach(function (el) {
                        select.append('<option value="' + el.id + '">' + el.name + '</option>');
                    });
                }
            });
        }
    });

    app.controller('PaymentRequest', function($scope, $http, $location, $sce) {
        $scope.loading = {};

        $scope.showRequestDetails = function(req) {
            $('#show-payment-request').modal('show');
            $scope.loading.show = true;

            $.ajax({
                url: "/admin/accounting/payment_requests/" + req.id + '/show',
                type: 'GET',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                success: function(response) {
                    if (response.success) {
                        $scope.request = new PaymentRequest(response.data, 'show');
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function() {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.show = false;
                    $scope.$applyAsync();
                }
            });
        }

        $(document).on('click', '.payment-request', function () {
            let id = $(this).data('id');
            $scope.showRequestDetails({id: id});
            $scope.$apply();
        })
    })
</script>
@include('partials.confirm')
@endsection
