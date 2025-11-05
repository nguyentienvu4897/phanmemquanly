@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
@endsection

@section('title')
{{-- Chỉnh sửa báo giá{{ $type !== 'template' ? ' ' : ' mẫu ' }}dự án - {{$object->code}} --}}
Chỉnh sửa báo giá mẫu tổng hợp
@endsection
@section('breadcrumb')
    @if($type !== 'template')
    {{-- <div class="form-wizard-steps">
        <ul class="wizard-steps">
            <li class="wizard-steps-item active" data-target="#step1">
                <a href="#tab1" data-toggle="tab">
                    <span class="step">1</span> <span class="title">Tạo báo giá</span>
                </a>
            </li>
            <li data-target="#step2" class="wizard-steps-item">
                <a href="#tab2" data-toggle="tab">
                    <span class="step">2</span> <span class="title">Duyệt báo giá</span>
                </a>
            </li>
            <li data-target="#step3" class="wizard-steps-item">
                <a href="#tab3" data-toggle="tab">
                    <span class="step">3</span> <span class="title">Phân tích giá</span>
                </a>
            </li>
            <li data-target="#step4" class="wizard-steps-item">
                <a href="#tab4" data-toggle="tab">
                    <span class="step">4</span> <span class="title">Duyệt hiệu lực<br></span>
                </a>
            </li>
            <li data-target="#step5" class="wizard-steps-item">
                <a href="#tab4" data-toggle="tab">
                    <span class="step">5</span> <span class="title">Tạo hợp đồng <br></span>
                </a>
            </li>
        </ul>
        <div class="clearfix"></div>
    </div> --}}
    @endif
@endsection
@section('content')
<div ng-controller="Sale">
    @if($type === 'template')
        @include('sale.project_quotations.form_template')
    @else
        @include('sale.project_quotations.form')
    @endif
</div>
@endsection

@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.sale.Product')
@include('partials.classes.sale.TmpProduct')
@include('partials.classes.sale.DeliveryPlace')
@include('partials.classes.sale.Customer')
@include('partials.classes.sale.ProjectQuotation')
<script>
    app.controller('Sale', function($scope, $http, $sce) {
        $scope.loading = {};
        $scope.form = new ProjectQuotation(@json($data), {mode: 'edit', scope: $scope});
        $scope.form.has_invoice = !!$scope.form.has_invoice;
        $scope.form.is_template = {{ $type === 'template' ? 1 : 0  }};

        $scope.submitData = function (status = 3, tmp = false) {
            $scope.loading.submit = true;
            $scope.errors = {};
            let quotationSubmit = $scope.form.submit_data;
            quotationSubmit.append('status', status);


            // let data = {};
            // for (let [key, prop] of quotationSubmit) {
            //     data[key] = prop;
            // }
            //
            // data = JSON.stringify(data, null, 2);
            //
            // console.log(data);



            quotationSubmit.append('is_template', $scope.form.is_template);

            let url = "{{ route('ProjectQuotation.update', $object->id) }}";
            $.ajax({
                url: url,
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                // data: data,
                // contentType: "application/json; charset=utf-8",
                // dataType: "json",

                processData: false,
                contentType: false,
                data: quotationSubmit,
                success: function(response) {
                    if (response.success) {
                        if (status != 3 || !tmp) window.location.href = "{{ route('ProjectQuotation.index', ['type' => $type]) }}";
                        toastr.success(response.message);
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
                    $scope.$apply();
                }
            });
        };

        @include('sale.project_quotations.formJs')

        $scope.updateStock($scope.form);

        // in, sao chép, xóa trong màn xem - sửa (đối với báo giá mẫu)
        $scope.templateOptions = @json($merchandiseTemplates);
        $scope.printTemplateOptions = {
            '197': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 1]) }}',
            '198': '{{ route('ProjectQuotation.printSynthe', ['id' => 'quotationId', 'template_type' => 2]) }}',
        }
        $scope.quotationId = null;
        $scope.isTemplate = null;
        $scope.handlePrint = function () {
            if ($scope.template_id) {
                let url = $scope.printTemplateOptions[$scope.template_id].replace('quotationId', $scope.quotationId);
                url += `&template_id=${$scope.template_id}`;

                if ($('#extend').is(':checked')) {
                    url += '&extend=1';
                }

                if ($('#print_specifications').is(':checked')) {
                    url += '&print_specifications=1';
                }

                if ($scope.print_landscape) {
                    url += '&print_type=landscape';
                }

                if ($scope.print_group) {
                    url += '&print_group=1';
                }

                if ($scope.print_short) {
                    url += '&print_short=1';
                }
                window.open(url, '_blank').focus();
            }
        }
        $(document).on('click', '.print-project-quotation', function (event) {
            event.preventDefault();
            $scope.quotationId = $(this).data('id');
            $scope.$applyAsync();
            $('#selectTemplatePrint').modal('show')
        })

        $scope.delete = function() {
            swal({
                title: "Xác nhận!",
                text: "Bạn chắc chắn muốn thực hiện hành động này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: true
            }, function(isConfirm) {
                if (isConfirm) {
                    sendRequest({
                        type: 'GET',
                        url: "{!! route('ProjectQuotation.deleteAjax', ['id' => $object->id]) !!}",
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                window.location.href = "{{ route('ProjectQuotation.index', ['type' => $type]) }}";
                            } else {
                                $scope.errors = response.errors;
                                toastr.warning(response.message);
                            }
                        }
                    }, $scope);
                }
            })
        }

    })
</script>
@endsection
