@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách  {{ \App\Model\Sale\Firm\Contract\FirmContract::TITLE[$contract_type] }}
@endsection

@section('content')
    <div class="row" ng-controller="FirmContract">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">
                    </table>
                </div>
            </div>
        </div>
        <div class="modal fade" id="selectVatPercentModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold"></h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <h4>Chọn theo nhóm VAT</h4>
                        <div class="vat-list">
                            <a href="#" class="btn btn-primary">5%</a>
                            <a href="#" class="btn btn-primary">10%</a>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger btn-cons" data-dismiss="modal">
                            <i class="fa fa-remove"></i> Đóng
                        </button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In hợp đồng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Mẫu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="template_id">
                                <option value="">Chọn mẫu in</option>
                                <option ng-value="t.id" ng-repeat="t in printOptions"><% t.title %></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN TỔNG HỢP
                            </button>

                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrintDetail()">
                                <i class="fa fa-print"></i> IN CHI TIÊT
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="extendContract" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Gia hạn hợp đồng
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Hiệu lực đến ngày</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control date" ng-model="current_contract.until_date">
                            <span class="invalid-feedback d-block">
                                <strong>
                                    <% errors.until_date[0] %>
                                </strong>
                            </span>
                        </div>
                        <hr>
                        <div class="form-group">
                            <label>File đính kèm: <span class="text-danger">(*)</span></label>
                            <div class="d-flex">
                                <div class="document-item" ng-repeat="d in current_contract.documents">
                                    <a href="<% d %>" target="_blank" class="fa fa-file-pdf-o fa-3x"></a>
                                    <a href="<% d %>" target="_blank" class="mt-1 text-ellipsis" title="<% getFileName(d) %>"><% getFileName(d) %></a>
                                </div>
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
                                        accept=".pdf,.xlsx,.xls,.jpeg,.png" id="document<% $index %>" name="attachments[]">
                                </div>
                                <div class="document-item">
                                    <a href="javascript:void(0)" class="fa fa-plus fa-2x text-secondary"
                                        ng-click="addFile()"></a>
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['attachments']">
                                <strong><% errors['attachments'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-disabled="loading.extend" ng-click="extend()">
                            <i class="fa fa-save" ng-if="!loading.extend"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.extend"></i>
                            Gia hạn
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.modals.selectEmployeeForPrintAcceptanceReport')
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        const urlPrint = '{{ route('firmContract.printAcceptanceDeliveryReport', 'objectId') }}';
        let contract_type = '{{ $contract_type }}';
        let datatableColumns = [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'total_after_vat', title: "Tổng thanh toán"},
            {data: 'created_by', title: "Người lập"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'approver', title: "Người duyệt"},
            {data: 'approved_time', title: "Ngày duyệt"},
            {data: 'status', title: "Trạng thái"},
            {data: 'action', orderable: false, title: "Hành động"}
        ];
        if (contract_type == 7) {
            datatableColumns.splice(4, 0, {data: 'until_date', title: "Hiệu lực đến ngày"}); // Thêm cột "Hiệu lực đến ngày" vào vị trí thứ 5
            datatableColumns.splice(5, 0, {data: 'price_type', title: "Bảng giá", orderable: false}); // Thêm cột "Hiệu lực đến ngày" vào vị trí thứ 6
        }
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('firmContract.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                    d.type = "{{ $type }}";
                    d.contract_type = '{{ $contract_type }}';
                }
            },
            columns: datatableColumns,
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
                {data: 'customer_phone', search_type: "text", placeholder: "Số điện thoại"},
                {data: 'productName', search_type: "text", placeholder: "Tên hàng"},
                {data: 'productCode', search_type: "text", placeholder: "Mã hàng"},
                {data: 'customer_id', search_type: "select-ajax", placeholder: "Khách hàng", url: '{{ route("customers.searchCustomerByKeywords") }}'},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\Firm\Contract\FirmContract::STATUSES)
                },
                {
                    data: 'price_type', search_type: "select", placeholder: "Bảng giá",
                    column_data: @json(\App\Model\Product\PriceType::getAll())
                },
                {data: 'approver_id', search_type: "select-ajax", placeholder: "Người duyệt", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_info: "{{ $type }}" === 'all',
            is_big_boss: @json(Auth::user()->can('Xem tất cả hợp đồng')),
            is_boss: @json(Auth::user()->can('Xem hợp đồng công ty')),
            is_manager: @json(Auth::user()->can('Xem hợp đồng phòng')),
            search_by_time: true,
            create_link: "{{ $create_link }}",
            export_link: "{{ route('firmContract.exportList') }}"
        }).datatable;

        $(document).on('click', '.export-button', function(event) {
            event.preventDefault();
            let data = {};
            data.type = '{{ $type }}';
            data.contract_type = '{{ $contract_type }}';
            mergeSearchV2(data);
            // window.location.href = $(this).attr('href') + "?" + $.param(data);
            window.open($(this).attr('href') + "?" + $.param(data), '_blank').focus();
        })

        app.controller('FirmContract', function ($scope) {
            $scope.printOptions = [
                {
                    id: 1,
                    title: 'In hợp đồng',
                    url: '{{ route('firmContract.print', ['id' => 'contractId']) }}'
                },
                {
                    id: 2,
                    title: 'In phụ lục hàng hóa - mẫu 1',
                    url: '{{ route('firmContract.printExtraProduct', ['id' => 'contractId']) }}?template_type=1'
                },
                {
                    id: 3,
                    title: 'In phụ lục hàng hóa - mẫu 2',
                    url: '{{ route('firmContract.printExtraProduct', ['id' => 'contractId']) }}?template_type=1'
                }
            ];
            $scope.getFileName = getFileName;
            $scope.loading = {};
            $scope.contractId = null;
            $(document).on('click', '.print-contract', function (event) {
                event.preventDefault();
                $scope.contractId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId);
                    window.open(url, '_blank').focus();
                }
            }

            $scope.handlePrintDetail = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId)+'?print_group=1';
                    window.open(url, '_blank').focus();
                }
            }

            $('#table-list').on('click', '.extend', function () {
                $scope.current_contract = [];
                let data = datatable.row($(this).parents('tr')).data();
                $scope.current_contract = data;
                let attachments_file = $scope.current_contract.attachments;
                attachments_file = (attachments_file || '').split(', ').map(val => val.trim()).filter(val => !!val);
                $scope.current_contract.documents = attachments_file;
                $scope.addition_attachments = [];

                $scope.errors = null;
                $scope.$apply();
                $('#extendContract').modal('show');
            });

            $scope.addFile = function() {
                if (!$scope.addition_attachments) $scope.addition_attachments = [];
                $scope.addition_attachments.push({});
            }

            $scope.removeFile = function(index) {
                $scope.addition_attachments.splice(index, 1);
            }

            $(document).on('change', '.attachments', function (e) {
                let index = $(this).data('index');
                let filename = e.target.files[0].name;
                $scope.addition_attachments[index].name = filename;
                $scope.$apply();
            })

            $scope.extend = function() {
                var url = "/admin/sale/firm-contracts/" + $scope.current_contract.id + "/extend";
                $scope.loading.extend = true;
                let data = {
                    until_date: $scope.current_contract.until_date ? moment($scope.current_contract.until_date, 'DD/MM/YYYY').format('YYYY-MM-DD') : null
                }
                data = jsonToFormData(data);
                console.log($scope.addition_attachments);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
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
                            $('#extendContract').modal('hide');
                            toastr.success(response.message);
                            datatable.ajax.reload();
                            $scope.errors = null;
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.extend = false;
                        $scope.$applyAsync();
                    }
                });
            }

            $(document).on('hidden.bs.modal', "#extendContract", function() {
                $scope.current_contract = null;
                $scope.$applyAsync();
            })

        });

        $(document).ready(function () {
            $(document).on('click', '.print-extra-product', function (event) {
                event.preventDefault();
                const with_price = $(this).data('with-price');
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                const title = with_price ? 'In phụ lục thông số kỹ thuật có giá' : 'In phụ lục hàng hóa';
                genModalContentAndOpen(url, title, vat_percents, with_price);
            })

            $(document).on('click', '.print-extra-other', function (event) {
                event.preventDefault();
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                if (vat_percents[0]) {
                    genModalContentAndOpen(url, 'In phụ lục chi phí', vat_percents);
                } else {
                    location.href = url;
                }
            })

            $(document).on('click', '.export-extra-product', function (event) {
                event.preventDefault();
                const with_price = $(this).data('with-price');
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                const title = with_price ? 'Xuất excel phụ lục thông số kỹ thuật có giá' : 'Xuất excel phụ lục hàng hóa';
                genModalContentAndOpen(url, title, vat_percents, with_price);
            })

            $(document).on('click', '.export-extra-other', function (event) {
                event.preventDefault();
                const vat_percents = $(this).data('vat-percents').split(',');
                const url = $(this).attr('href');
                if (vat_percents[0]) {
                    genModalContentAndOpen(url, 'Xuất excel phụ lục chi phí', vat_percents);
                } else {
                    location.href = url;
                }
            })

            function genModalContentAndOpen(url, title, vat_percents, with_price)
            {
                const buttons = vat_percents.map(vat_percent => `<a href="${url}?vat_percent=${vat_percent}&with_price=${with_price || ''}" class="btn btn-primary mr-2"> ${vat_percent}% </a>`)
                $('#selectVatPercentModal h4.semi-bold').text(title);
                $('#selectVatPercentModal .vat-list').html(buttons);
                $('#selectVatPercentModal').modal('show');
            }
        })
    </script>
    @include('partials.confirm')
@endsection
