@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh sách hợp đồng SC - BH
@endsection

@section('content')
    <div class="row" >
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

                    </table>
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
        new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('WarrantyRepairContracts.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = '{{ $type }}';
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
                    data: 'created_by', search_type: "select", placeholder: "Người lập hợp đồng",
                    column_data: EMPLOYEES
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Customers\WrServiceContract::STATUSES)
                },
                {
                    data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng",
                    url: '{{ route("customers.searchCustomerByKeywords") }}'
                },
                {
                    data: 'product_name', search_type: "text", placeholder: "Tên hoặc mã hàng hóa",
                },
                {
                    data: 'product_model', search_type: "select-ajax", placeholder: "Model hàng hóa",
                    url: '{{ route("model.search") }}'
                },
                {
                    data: 'product_serial', search_type: "text", placeholder: "Serial hàng hóa",
                },
                {
                    data: 'service_contract_cost', search_type: "text", placeholder: "Dịch vụ",
                },
            ],
            search_by_info: true,
            search_by_time: true,
            is_big_boss: @json(Auth::user()->can('Xem hợp đồng dịch vụ SC - BH theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem hợp đồng dịch vụ SC - BH theo công ty')),
            is_manager: @json(Auth::user()->can('Xem hợp đồng dịch vụ SC - BH theo phòng ban')),
            // create_link: '{{ route('warrantyRepairRequest.create') }}'
            export_link: '{{ route('WarrantyRepairContracts.exportList') }}'
        })

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{ $type }}';
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" + $.param(data), '_blank').focus();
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
        });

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

        $(document).on('click', 'a.create-contract-annex', function() {
            let url = $(this).data('href');
            let id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: '{{ route("WarrantyRepairContractAnnex.checkCreate") }}',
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

        $(document).on('click', 'a.finish-contract', function($event, confirm) {
            var self = this;
            let url = $(self).data('href');
            let text = 'Bạn chắc chắn muốn đóng hợp đồng này?';
            $event.preventDefault();
            swal({
                title: "Xác nhận đóng!",
                text: text,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    $.ajax({
                        type: 'GET',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        success: function(response) {
                            if (response.success) {
                                window.location.href = '{{ route("WarrantyRepairContracts.index") }}?type=all';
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
                }
            })
        })

        $(document).on('click', 'a.un-approve-contract', function($event, confirm) {
            var self = this;
            let url = $(self).data('href');
            let text = `Bạn chắc chắn muốn hủy duyệt hợp đồng này?<br>
            <div class="form-group text-left">
                <br />
                <label class="form-label">Lý do hủy duyệt</label>
                <span class="text-danger">(*)</span>
                <textarea rows="3" class="form-control" id="un-approve-note"></textarea>
                <span class="invalid-feedback d-none" role="alert" id="un-approve-note-error">
                    <strong>Bạn phải nhập lý do hủy duyệt</strong>
                </span>
            </div>`;
            $event.preventDefault();
            swal({
                title: "Xác nhận hủy duyệt!",
                text: text,
                html: true,
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    let val = document.getElementById('un-approve-note').value;
                    $.ajax({
                        type: 'GET',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        data: {
                            note: val,
                        },
                        success: function(response) {
                            if (response.success) {
                                window.location.href = '{{ route("WarrantyRepairContracts.index") }}?type=all';
                            } else {
                                toastr.warning(response.message);
                                $('#un-approve-note-error').removeClass('d-none').addClass('d-block');
                            }
                        },
                        error: function(response) {
                            toastr.warning('Thao tác thất bại');
                        },
                        complete: function() {
                        }
                    });
                }
            })
        })

    </script>
    @include('partials.confirm')
@endsection
