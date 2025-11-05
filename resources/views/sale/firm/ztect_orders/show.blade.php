@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }
    </style>
    <style>
        .quotation-area {
            border: 1px dashed green!important;
            border-radius: 4px;
        }
        .quotation-item {
            background-color: #2ecc71!important;
            color: white;
            border-radius: 4px;
        }
        .nav-quotation.nav-tabs .nav-link.active {
            background: #fff;
            color: #007bff;
        }

        .border-bottom {
            border-bottom: 1px solid black !important;
        }

        .zt-border-bottom {
            border-bottom: 2px dashed black !important;
        }

        .zt-border-right {
            border-right: 2px solid black !important;
        }

        .border-left {
            border-left: 1px solid black !important;
        }

        .no-border {
            border: none;
        }

        table#informationOrder td
        {
            border: none;
        }

        .border-checkbox-section .border-checkbox-group-primary .border-checkbox-label1:before {
            border: 2px solid #1abc9c;
        }

        .border-checkbox-section .border-checkbox-group .border-checkbox-label1:before {
            content: "";
            display: block;
            border: 2px solid #1abc9c;
            width: 20px;
            height: 20px;
            position: absolute;
            bottom: -150px;
            left: 50%;
        }

        .border-checkbox-section .border-checkbox-group .border-checkbox-label1 {
            position: relative;
            display: inline-block;
            cursor: pointer;
            height: 20px;
            line-height: 20px;
            padding-left: 30px;
            margin-right: 15px;
        }

        .border-checkbox-section .border-checkbox-group-primary .border-checkbox:checked+.border-checkbox-label1:after {
            border-color: #1abc9c;
        }

        .border-checkbox-section .border-checkbox-group .border-checkbox:checked+.border-checkbox-label1:after {
            -webkit-animation: check linear .5s;
            animation: check linear .5s;
            opacity: 1;
            border-color: #1abc9c;
        }

        .border-checkbox-section .border-checkbox-group .border-checkbox-label1:after {
            content: "";
            display: block;
            width: 5px;
            height: 11px;
            opacity: .9;
            border-right: 2px solid #fff;
            border-top: 2px solid #fff;
            position: absolute;
            left: 52%;
            bottom: -152px;
            -webkit-transform: scaleX(-1) rotate(135deg);
            transform: scaleX(-1) rotate(135deg);
            -webkit-transform-origin: left top;
            transform-origin: left top;
        }

        table#informationOrder td.highlighted {
            background-color:#999;
        }

        .font-weight-bold1 {
            font-weight: bold;
            border: 2px solid red; /* Viền màu đỏ với độ dày 2px */
            border-radius: 50%; /* Bo tròn viền */
            padding: 2px; /* Khoảng cách giữa nội dung và viền */
            display: inline-block; /* Đảm bảo thẻ span xử lý được padding và border */
        }

    </style>
@endsection
@section('title')
    Chi tiết đơn hàng nguyên tắc: {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="ContractShow">
        @include('sale.firm.ztect_orders.form')
        @include('sale.firm.ztect_orders.modal_order')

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
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('sale.firm.ztect_orders.partials.ZTPrincipleOrder')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.price_types = price_types;
            $scope.form = new ZTPrincipleOrder(@json($data), {mode: 'show', scope: $scope});
            $scope.form.parent_contract = @json($parent_contract);
            $scope.form.isShow = true;
            $scope.form.export_cols = [{id: $scope.form.id, code: 'Hợp đồng'}, ...($scope.form.addition_annexes || [])];
            $scope.form.log_approves = @json($data['log_approves']);
            $scope.archListI =@json($archListI);
            $scope.archListII =@json($archListII);
            $scope.roars =@json($roar);
            $scope.codeColors = @json(\App\Model\Product\CodeColor::getForSelect());
            $scope.medicalHistorys =@json($medicalHistory);
            var isMouseDown = false,
                isHighlighted;
            $scope.selectedIds = @json($selectedIds);
            $scope.getExportSummary = function() {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('zt.firmContract.getExportSummary', $data['id']) }}",
                    success: function(response) {
                        if (response.success) {
                            $scope.form.calculateExportSummary(response.data);
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                }, $scope);
            }
            $scope.getExportSummary();
            @include('sale.firm.ztect_orders.formJs')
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
            $scope.contractId = null;
            $(document).on('click', '.print-project-quotation', function (event) {
                event.preventDefault();
                $scope.contractId = $(this).data('id');
                $scope.$applyAsync();
                $('#selectTemplatePrint').modal('show')
            })

            $scope.handleMouseDown = function(id) {
                isMouseDown = true;
                isHighlighted = $scope.selectedIds.indexOf(id) === -1;
                $scope.toggleSelection(id);
            };

            $scope.handleMouseOver = function(id) {
                if (isMouseDown) {
                    $scope.toggleSelection(id);
                }
            };

            $scope.handleMouseUp = function() {
                isMouseDown = false;
                console.log($scope.selectedIds); // Kiểm tra mảng các ID đã chọn
            };

            $scope.toggleSelection = function(id) {
                var index = $scope.selectedIds.indexOf(id);
                if (isHighlighted && index === -1) {
                    $scope.selectedIds.push(id);
                } else if (!isHighlighted && index !== -1) {
                    $scope.selectedIds.splice(index, 1);
                }
            };

            $scope.handlePrint = function () {
                if ($scope.template_id) {
                    let o = $scope.printOptions.find(e => e.id == $scope.template_id)
                    let url = o.url.replace('contractId', $scope.contractId);
                    window.open(url, '_blank').focus();
                }
            }
            $scope.isSelected = function(id) {
                return $scope.selectedIds.indexOf(id) !== -1;
            };

            $scope.clearInput = function(data) {
                data.product_id = '';
                data.jaw = null;
            }
            $scope.cancelApprove = function () {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn thực hiện thao tác này?`,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: false,
                    // showLoaderOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                }, function(isConfirm) {
                    if (isConfirm === false) return false;
                    $.ajax({
                        type: 'POST',
                        url: "{{ route('firmContract.cancelApprove', $data['id']) }}",
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                window.location.reload();
                            } else {
                                $scope.errors = response.errors;
                                toastr.warning(response.message);
                            }
                        },
                        error: function(err) {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function() {
                            $scope.loading = false;
                            $scope.$applyAsync();
                        }
                    });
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
