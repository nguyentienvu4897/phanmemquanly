@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách phiếu chờ giao việc
@endsection

@section('content')
<div ng-controller="WarrantyRepairRequest">
    <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#hop_dong" role="tab" aria-expanded="false">
                Hợp đồng
                {{-- <span class="badge badge-warning" ng-if="count_warranty_repair_contract > 0"><% count_warranty_repair_contract | number %></span> --}}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#phu_luc" role="tab" aria-expanded="false" ng-click="getListPhuLuc()">
                PL bổ sung
                {{-- <span class="badge badge-warning" ng-if="count_warranty_repair_contract_addition_annex > 0"><% count_warranty_repair_contract_addition_annex | number %></span> --}}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#phieu_bao_hanh" role="tab" aria-expanded="false" ng-click="getListPhieuBaoHanh()">
                Phiếu bảo hành
                {{-- <span class="badge badge-warning" ng-if="count_wr_warranty > 0"><% count_wr_warranty | number %></span> --}}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#lap_dat_ban_giao" role="tab" aria-expanded="false" ng-click="getListLapDatBanGiao()">
                Lắp đặt bàn giao
                {{-- <span class="badge badge-warning" ng-if="count_assembly_request > 0"><% count_assembly_request | number %></span> --}}
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#giao_viec_khac" role="tab" aria-expanded="false" ng-click="getListGiaoViecKhac()">
                Giao việc khác
                {{-- <span class="badge badge-warning" ng-if="count_assign_other_request > 0"><% count_assign_other_request | number %></span> --}}
            </a>
        </li>
        {{-- <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#phieu_xu_ly" role="tab" aria-expanded="false">
                Phiếu xử lý
            </a>
        </li> --}}
    </ul>
    <div class="tab-content tab-custom">
        <div class="tab-pane p-0 active" id="hop_dong">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-block">
                            <table id="list_hop_dong">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane p-0" id="phu_luc">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-block">
                            <table id="list_phu_luc">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane p-0" id="phieu_bao_hanh">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-block">
                            <table id="list_phieu_bao_hanh">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane p-0" id="lap_dat_ban_giao">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-block">
                            <table id="list_lap_dat_ban_giao">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane p-0" id="giao_viec_khac">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-block">
                            <table id="list_giao_viec_khac">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane p-0" id="phieu_xu_ly">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-block">
                            <table id="list_phieu_xu_ly">
                                <p>Đang phát triển ...</p>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@section('script')
<script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
<script>
    app.controller('WarrantyRepairRequest', function($scope, $http, $location, $sce) {
        $scope.count_warranty_repair_contract = 0;
        $scope.count_warranty_repair_contract_addition_annex = 0;
        $scope.count_wr_warranty = 0;
        $scope.count_assembly_request = 0;
        $scope.count_assign_other_request = 0;
        let isFirstLoad = true;
        let isFirstLoadPhuLuc = true;
        let isFirstLoadPhieuBaoHanh = true;
        let isFirstLoadLapDatBanGiao = true;
        let isFirstLoadGiaoViecKhac = true;

        let listHopDongTable;
        listHopDongTable = new DATATABLE('list_hop_dong', {
            ajax: {
                url: '{!! route('WarrantyRepairContracts.searchData') !!}',
                dataSrc: function (json) {
                    return json.data;
                },
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = 'assign-task';
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'link', title: 'Mã phiếu'},
                {data: 'total_after_vat', orderable: false, title: 'Tổng thanh toán'},
                {data: 'customer', orderable: false, title: 'Khách hàng'},
                {data: 'contact_user', orderable: false, title: 'Người liên hệ - SĐT'},
                {data: 'created_by', title: 'Người lập'},
                {data: 'created_at', title: 'Ngày lập'},
                {data: 'approver', title: 'Người duyệt'},
                {data: 'approved_time', title: 'Ngày duyệt'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                {
                    data: 'approver_id', search_type: "select", placeholder: "Người duyệt hợp đồng",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\WrServiceContract::STATUSES)
                },
                {
                    data: 'created_by', search_type: "select", placeholder: "Người lập",
                    column_data: EMPLOYEES
                },
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
            ],
            search_by_info: true,
            search_by_time: true,
        }).datatable;

        // Lấy tổng số bản ghi sau khi dữ liệu được tải về
        $('#list_hop_dong').on('xhr.dt', function (e, settings, json, xhr) {
            if (isFirstLoad && json && json.recordsTotal !== undefined) {
                $scope.count_warranty_repair_contract = json.recordsTotal;
                $scope.$apply();
                isFirstLoad = false;
            }
        });

        let listPhuLucTable;
        $scope.getListPhuLuc = function() {
            if (!listPhuLucTable) {
                listPhuLucTable = new DATATABLE('list_phu_luc', {
                    ajax: {
                        url: '{!! route('WarrantyRepairContractAdditionAnnex.searchData') !!}',
                        dataSrc: function (json) {
                            return json.data;
                        },
                        data: function (d, context) {
                            DATATABLE.mergeSearch(d, context);
                            d.type = 'assign-task';
                        }
                    },
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                        {data: 'link', title: 'Mã phiếu'},
                        {data: 'total_after_vat', orderable: false, title: 'Tổng thanh toán'},
                        {data: 'customer', orderable: false, title: 'Khách hàng'},
                        {data: 'contact_user', orderable: false, title: 'Người liên hệ - SĐT'},
                        {data: 'created_by', title: 'Người lập'},
                        {data: 'created_at', title: 'Ngày lập'},
                        {data: 'approver', title: 'Người duyệt'},
                        {data: 'approved_time', title: 'Ngày duyệt'},
                        {data: 'status', title: 'Trạng thái'},
                        {data: 'action', orderable: false, title: 'Hành động'},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                        {
                            data: 'approver_id', search_type: "select", placeholder: "Người duyệt hợp đồng",
                            column_data: EMPLOYEES
                        },
                        {
                            data: 'status', search_type: "select", placeholder: "Trạng thái",
                            column_data: @json(\App\Model\Customers\WrServiceContract::STATUSES)
                        },
                        {
                            data: 'created_by', search_type: "select", placeholder: "Người lập",
                            column_data: EMPLOYEES
                        },
                        {
                            data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                            url: '{{ route("customers.searchCustomerByKeywords") }}'
                        },
                    ],
                    search_by_info: true,
                    search_by_time: true,
                }).datatable;
            }
        }
        $('#list_phu_luc').on('xhr.dt', function (e, settings, json, xhr) {
            if (isFirstLoadPhuLuc && json && json.recordsTotal !== undefined) {
                $scope.count_warranty_repair_contract_addition_annex = json.recordsTotal;
                $scope.$apply();
                isFirstLoadPhuLuc = false;
            }
        });

        let listPhieuBaoHanhTable;
        $scope.getListPhieuBaoHanh = function() {
            if (!listPhieuBaoHanhTable) {
                listPhieuBaoHanhTable = new DATATABLE('list_phieu_bao_hanh', {
                    ajax: {
                        url: '{!! route('WrWarrantys.searchData') !!}',
                        dataSrc: function (json) {
                            return json.data;
                        },
                        data: function (d, context) {
                            DATATABLE.mergeSearch(d, context);
                            d.type = 'assign-task';
                        }
                    },
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                        {data: 'code', title: 'Mã phiếu'},
                        {data: 'customer', orderable: false, title: 'Khách hàng'},
                        {data: 'contact_user', orderable: false, title: 'Người liên hệ - SĐT'},
                        {data: 'created_by', title: 'Người lập'},
                        {data: 'created_at', title: 'Ngày lập'},
                        {data: 'status', title: 'Trạng thái'},

                        {data: 'action', orderable: false, title: 'Hành động'},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                        {
                            data: 'status', search_type: "select", placeholder: "Trạng thái",
                            column_data: @json(\App\Model\Customers\WrServiceContract::STATUSES_WARRANTY)
                        },
                        {
                            data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                            url: '{{ route("customers.searchCustomerByKeywords") }}'
                        },
                        {data: 'product_name', search_type: "text", placeholder: "Hàng hóa"},
                    ],
                    search_by_info: true,
                    search_by_time: true,
                }).datatable;
            }
        }
        $('#list_phieu_bao_hanh').on('xhr.dt', function (e, settings, json, xhr) {
            if (isFirstLoadPhieuBaoHanh && json && json.recordsTotal !== undefined) {
                $scope.count_wr_warranty = json.recordsTotal;
                $scope.$apply();
                isFirstLoadPhieuBaoHanh = false;
            }
        });

        let listLapDatBanGiaoTable;
        $scope.getListLapDatBanGiao = function() {
            if (!listLapDatBanGiaoTable) {
                listLapDatBanGiaoTable = new DATATABLE('list_lap_dat_ban_giao', {
                    ajax: {
                        url: '{!! route('assemblyRequest.searchData') !!}',
                        dataSrc: function (json) {
                            return json.data;
                        },
                        data: function (d, context) {
                            DATATABLE.mergeSearch(d, context);
                            d.type = 'assign-task';
                        }
                    },
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                        {data: 'code', title: 'Số phiếu'},
                        {data: 'contract_code', title: 'Số hợp đồng'},
                        {data: 'customer', orderable: false, title: 'Khách hàng'},
                        {data: 'created_by', orderable: false, title: 'Người lập'},
                        {data: 'created_at', orderable: false, title: 'Ngày lập'},
                        {data: 'status', title: 'Trạng thái'},
                        {data: 'action', orderable: false, title: 'Hành động'},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Số phiếu yêu cầu"},
                        {
                            data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                            url: '{{ route("customers.searchCustomerByKeywords") }}'
                        },
                        {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                        {
                            data: 'created_by', search_type: "select", placeholder: "Người lập",
                            column_data: EMPLOYEES
                        },
                    ],
                    search_by_info: true,
                    search_by_time: true,
                }).datatable;
            }
        }
        $('#list_lap_dat_ban_giao').on('xhr.dt', function (e, settings, json, xhr) {
            if (isFirstLoadLapDatBanGiao && json && json.recordsTotal !== undefined) {
                $scope.count_assembly_request = json.recordsTotal;
                $scope.$apply();
                isFirstLoadLapDatBanGiao = false;
            }
        });

        let listGiaoViecKhacTable;
        $scope.getListGiaoViecKhac = function() {
            if (!listGiaoViecKhacTable) {
                listGiaoViecKhacTable = new DATATABLE('list_giao_viec_khac', {
                    ajax: {
                        url: '{!! route('assignOtherRequest.searchData') !!}',
                        data: function (d, context) {
                            DATATABLE.mergeSearch(d, context);
                            d.type = 'assign-task';
                        }
                    },
                    columns: [
                        {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                        {data: 'code', title: 'Số phiếu'},
                        {data: 'contract_code', title: 'Số hợp đồng'},
                        {data: 'customer', orderable: false, title: 'Khách hàng'},
                        {data: 'created_by', orderable: false, title: 'Người lập'},
                        {data: 'created_at', orderable: false, title: 'Ngày lập'},
                        {data: 'status', title: 'Trạng thái'},
                        {data: 'action', orderable: false, title: 'Hành động'},
                    ],
                    search_columns: [
                        {data: 'code', search_type: "text", placeholder: "Số phiếu yêu cầu"},
                        {
                            data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                            url: '{{ route("customers.searchCustomerByKeywords") }}'
                        },
                        {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
                        {
                            data: 'created_by', search_type: "select", placeholder: "Người lập",
                            column_data: EMPLOYEES
                        },
                        {
                            data: 'status', search_type: "select", placeholder: "Trạng thái",
                            column_data: @json(\App\Model\Customers\AssignOtherRequest::STATUSES)
                        },
                    ],
                    search_by_info: true,
                    search_by_time: true,
                }).datatable;
            }
        }
        $('#list_giao_viec_khac').on('xhr.dt', function (e, settings, json, xhr) {
            if (isFirstLoadGiaoViecKhac && json && json.recordsTotal !== undefined) {
                $scope.count_assign_other_request = json.recordsTotal;
                $scope.$apply();
                isFirstLoadGiaoViecKhac = false;
            }
        });

        // new DATATABLE('list_phieu_xu_ly', {
                //         ajax: {
                //             url: '{!! route('warrantyRepairHandleRequest.searchData') !!}',
                //             data: function (d, context) {
                //                 DATATABLE.mergeSearch(d, context);
                //                 d.type = 'assign-task';
                //             }
                //         },
                //         columns: [
                //             {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                //             {data: 'code', title: 'Số phiếu xử lí'},
                //             {data: 'request_code', title: 'Số phiếu yêu cầu'},
                //             {data: 'customer_name', orderable: false, title: 'Khách hàng'},
                //             {data: 'products', orderable: false, title: 'Tên thiết bị liên quan'},
                //             {data: 'requester', orderable: false, title: 'Người yêu cầu'},
                //             {data: 'request_received_time', orderable: false, title: 'Ngày nhận yêu cầu'},
                //             {data: 'created_by', orderable: false, title: 'Người xử lý'},
                //             {data: 'approved_time', title: 'Ngày xử lý'},
                //             {data: 'status', title: 'Trạng thái'},
                //             {data: 'action', orderable: false, title: 'Hành động'},
                //         ],
                //         search_columns: [
                //             {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
                //             {data: 'request_code', search_type: "text", placeholder: "Phiếu yêu cầu"},
                //             {
                //                 data: 'status', search_type: "select", placeholder: "Trạng thái",
                //                 column_data: @json(\App\Model\Customers\WarrantyRepairHandleRequest::STATUSES)
                //             },
                //             {data: 'product_name', search_type: "text", placeholder: "Tên, mã hàng hóa"},
                //             {data: 'model_name', search_type: "text", placeholder: "Model"},
                //             {
                //                 data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                //                 url: '{{ route("customers.searchCustomerByKeywords") }}'
                //             },
                //         ],
                //         search_by_time: true,
                //         search_by_info: true,
                //     })

    })
    $(document).on('click', 'a.deny', function($event, confirm) {
        var self = this;
        $event.preventDefault();
        $('#required_note').val('');
        swal({
            title: "Xác nhận!",
            text: `Bạn chắc muốn từ chối tiếp nhận xử lý cho hợp đồng này <br>
        <div class="form-group text-left">
            <br />
            <label class="form-label">Lý do từ chối</label>
            <span class="text-danger">(*)</span>
            <textarea rows="3" class="form-control" id="text"></textarea>
            <span class="invalid-feedback d-none" role="alert" id="required_note">
                <strong>Bạn phải nhập lý do từ chối tiếp nhận xử lý</strong>
            </span>
        </div>`,
            html: true,
            type: "warning",
            showCancelButton: true,
            closeOnConfirm: false,
            // showLoaderOnConfirm: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
        }, function(isConfirm) {
            let val = document.getElementById('text').value;
            if (isConfirm === false) return false;
            if (val === "") {
                $('#required_note').removeClass('d-none').addClass('d-block')
                return false
            } else {
                $('#required_note').removeClass('d-block').addClass('d-none')
                let url = $(self).attr("href");
                let data = {
                    note: val,
                }
                data = jsonToFormData(data);
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        setTimeout(function() {
                            window.location.reload()
                        }, 1000);
                    }
                });
            }
        });
    })

    $(document).on('click', 'a.create-assign-task', function() {
        let url = $(this).data('href');
        let id = $(this).data('id');
        $.ajax({
            type: 'GET',
            url: '{{ route("WrAssignTasks.checkCreate") }}',
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {id: id},
            success: function(response) {
                if (response.success) {
                    window.location.href = url;
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function(response) {
                toastr.warning('Thao tác thất bại');
            },
            complete: function() {
            }
        });
    })

</script>
@include('partials.confirm')
@endsection
