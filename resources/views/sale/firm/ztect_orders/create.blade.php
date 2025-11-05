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

        .clear-input {
            position: absolute;
            top: 8%;
            right: 39px;
            z-index: 9999;
            transform: translateY(-50%);
            cursor: pointer;
            color: black;
            font-weight: bold;
        }

    </style>
@endsection
@section('title')
    Lập đơn hàng nguyên tắc
@endsection

@section('content')
    <div ng-controller="ContractCreate">
        @include('sale.firm.ztect_orders.form')
        @include('sale.firm.ztect_orders.modal_order')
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
        let role_by_company_current = true;
        app.controller('ContractCreate', function ($scope, $http, $sce, $rootScope) {
            $scope.form = new ZTPrincipleOrder({'archListI' : @json($archListI), 'archListII' : @json($archListII)}, {mode: 'create', scope: $scope});
            $scope.form.parent_contract = {};
            $scope.form.department_main = @json($department_main);
            $scope.form.departments_support = @json($departments_support);
            $scope.form.type = @json($contract_type);
            $scope.medicalHistorys =@json($medicalHistory);
            $scope.archListI =@json($archListI);
            $scope.archListII =@json($archListII);
            $scope.roars =@json($roar);
            $scope.codeColors = @json(\App\Model\Product\CodeColor::getForSelect());
            var isMouseDown = false,
                isHighlighted;
            $scope.selectedIds = [];

            $scope.submitData = function (status = 2) {
                if ($scope.loading.submit) return;
                let url = "{{ route('zt.principleOrder.store') }}";
                $scope.submitDataToServer(status, url);
            }

            @include('sale.firm.ztect_orders.formJs')

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('firm_contract_id')) {
                let firmContract = {
                    id: urlParams.get('firm_contract_id')
                }
                $scope.addFirmContractParent(firmContract);
            }

            setTimeout(() => {
                $scope.form.tabs.forEach(function(tab) {
                    $scope.updateStock(tab);
                });
            }, 3000);

            $scope.toggleScope = function(e) {
                if (!$scope.form.medicals) $scope.form.medicals = [];
                if (e.target.checked) $scope.form.medicals.push(e.target.value);
                else $scope.form.medicals = $scope.form.medicals.filter(val => val != e.target.value);
            }

            $scope.toggleRoars = function(e) {
                if (!$scope.form.roars) $scope.form.roars = [];
                if (e.target.checked) {
                    $scope.form.roars = [e.target.value];  // Chỉ lưu giá trị của checkbox hiện tại
                } else {
                    $scope.form.roars = [];  // Nếu bỏ chọn, xóa toàn bộ giá trị
                }
            }

            $scope.checkConditionSearch = (data) => {
                $scope.error_modal = {};
                let status = true;
                let search_requires = ['product_id'];

                if (!data['product_id']) {
                        $scope.error_modal['product_id'] = 'Bắt buộc chọn sản phẩm';
                        status = false;
                }
                return status;
            }

            $scope.save = function(detail) {
                let status = $scope.checkConditionSearch(detail);
                if (!status) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }

                detail.data.jaw = detail.jaw;
                detail.data.product_id = detail.product_id;

                setTimeout(function() {
                    $("#modal-detail").modal('hide');
                    toastr.success("Lưu thông tin thành công");
                }, 1000);
            }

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

            $scope.isSelected = function(id) {
                return $scope.selectedIds.indexOf(id) !== -1;
            };

            $scope.clearInput = function(data) {
                data.product_id = '';
                data.jaw = null;
            }

        });
    </script>
@endsection
