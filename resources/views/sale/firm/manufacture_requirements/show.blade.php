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

        .mb-12 {
            margin-bottom: 5.5rem !important;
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
    CHI TIẾT YÊU CẦU SẢN XUẤT: {{ $data['code'] }}
@endsection
@section('content')
    <div ng-controller="ContractShow">
        @include('sale.firm.manufacture_requirements.form_show')
        @include('sale.firm.manufacture_requirements.modal_order')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('sale.firm.manufacture_requirements.partials.ZTDesignRequirement')
    @include('sale.firm.manufacture_requirements.partials.ZTManufactureRequirement')
    <script>
        app.controller('ContractShow', function ($scope, $http, $sce, $rootScope) {
            $scope.price_types = price_types;
            $scope.design = new ZTDesignRequirement(@json($design), {mode: 'show', scope: $scope});
            $scope.form = new ZTManufactureRequirement(@json($data), {mode: 'create', scope: $scope});
            $scope.form.isShow = true;
            $scope.medicalHistorys =@json($medicalHistory);
            $scope.archListI =@json($archListI);
            $scope.archListII =@json($archListII);
            $scope.roars =@json($roar);
            $scope.codeColors = @json(\App\Model\Product\CodeColor::getForSelect());
            let code = $scope.form.customer.code;
            let fullname = $scope.form.customer.fullname;
            var isMouseDown = false,
                isHighlighted;
            $scope.selectedIds = [];
            let supplier_id = $scope.form.supplier_id;
            $('.select2-supplier-all').empty();
            // Thêm option mới với giá trị tương ứng và sử dụng ng-value
            var option = $(`<option ng-value="${supplier_id}" selected="selected">${code} - ${fullname}</option>`);
            setTimeout(() => {
                $('.select2-supplier-all').html(option);
            });
            $scope.$applyAsync();
            @include('sale.firm.manufacture_requirements.formJs')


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

            $scope.approve = function(status) {
                $scope.loading.submit = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('zt.manufactureRequirement.complete', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        approved_comment: $scope.form.approved_comment
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('zt.manufactureRequirement.index') }}";
                        } else {
                            toastr.warning(response.message);
                            $scope.errors = response.errors;
                            $scope.loading.submit = false;

                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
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
