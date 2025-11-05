@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
@endsection

@section('title')
    Danh sách yêu cầu sản xuất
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

        <div class="modal fade" id="complete" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Hoàn thành thiết kế
                        </h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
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
                        <button type="button" class="btn btn-success" ng-disabled="loading.extend" ng-click="complete()">
                            <i class="fa fa-save" ng-if="!loading.extend"></i>
                            <i class="fa fa-spinner fa-spin" ng-if="loading.extend"></i>
                            Lưu
                        </button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                    </div>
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
    <script>
        let datatableColumns = [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số phiếu"},
            {data: 'zt_principle_order_id', orderable: false, title: "Đơn hàng"},
            {data: 'patient_name', orderable: false, title: "Tên bệnh nhân"},
            {data: 'clinic_name', orderable: false, title: "Tên phòng khám"},
            {data: 'created_at', title: "Ngày lập"},
            {data: 'created_by', title: "Người lập"},
            {data: 'status', title: "Trạng thái"},
            {data: 'action', orderable: false, title: "Hành động"}
        ];
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('zt.manufactureRequirement.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: datatableColumns,
            search_columns: [
                {data: 'clinic_name', search_type: "text", placeholder: "Phòng khám"},
                {data: 'patient_name', search_type: "text", placeholder: "Bệnh nhân"},
                {data: 'code', search_type: "text", placeholder: "Số phiếu"},
                {
                    data: 'customer', search_type: "select-ajax", placeholder: "Nhà cung cấp",
                    url: '{{ route("suppliers.searchSupplierByKeywords") }}'
                },
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: @json(\App\Model\Sale\Firm\Design\ManufactureRequirement::STATUSES)
                },
                {data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo", url: '{{ route("employee.searchEmployeeByKeyword") }}'},
            ],
            search_by_info: "all",
            is_big_boss: @json(Auth::user()->can('Xem phiếu yêu cầu thiết kế sản xuất theo tổng công ty')),
            is_boss: @json(Auth::user()->can('Xem phiếu yêu cầu thiết kế sản xuất theo công ty')),
            is_manager: @json(Auth::user()->can('Xem phiếu yêu cầu thiết kế sản xuất theo phòng ban')),
            search_by_time: true,
            create_link: "{{ auth()->user()->can('Tạo yêu cầu sản xuất') ? route('zt.manufactureRequirement.create') : false }}",
            print_link: "{{ route('zt.manufactureRequirement.printList') }}",
            export_link: "{{ route('zt.manufactureRequirement.exportList') }}"
        }).datatable;

        app.controller('FirmContract', function ($scope) {
            $scope.loading = {};
            $('#table-list').on('click', '.complete', function () {
                $scope.current_contract = [];
                let data = datatable.row($(this).parents('tr')).data();
                $scope.current_contract = data;
                let attachments_file = $scope.current_contract.attachments;
                attachments_file = (attachments_file || '').split(', ').map(val => val.trim()).filter(val => !!val);
                $scope.current_contract.documents = attachments_file;
                $scope.addition_attachments = [];

                $scope.errors = null;
                $scope.$apply();
                $('#complete').modal('show');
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

            $scope.complete = function() {
                var url = "/admin/sale/zt-design-requirements/" + $scope.current_contract.id + "/complete";
                $scope.loading.extend = true;
                let data = {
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
                            $('#complete').modal('hide');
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

            $(document).on('click', 'a.reject', function($event, confirm) {
                var self = this;
                let id = $(self).data('id');
                $event.preventDefault();
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn từ chối thiết kế? <br>
                <div class="form-group text-left">
                    <label class="form-label">Lý do từ chối</label>
                    <span class="text-danger">(*)</span>
                    <textarea rows="3" class="form-control" id="text"></textarea>
                    <span class="invalid-feedback d-none" role="alert" id="approved_comment">
                        <strong>Bạn phải nhập lý do từ chối</strong>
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
                        $('#approved_comment').removeClass('d-none').addClass('d-block')
                        return false
                    } else {
                        sendRequest({
                            type: 'POST',
                            url:  `/admin/sale/zt-design-requirements/${id}/reject`,
                            data: {
                                approved_comment: val
                            },
                            success: function(response) {
                                if (response.success) {
                                    toastr.success(response.message);
                                    window.location.href = "{{ route('zt.manufactureRequirement.index') }}";
                                } else {
                                    $scope.errors = response.errors;
                                    toastr.warning(response.message);
                                    $scope.loading = false;
                                }
                            },
                            error: function () {
                                $scope.loading = false;
                                toastr.error('Đã có lỗi xảy ra');
                            },
                        }, $scope)
                    }
                })
            })


        });
    </script>
    @include('partials.confirm')
@endsection
