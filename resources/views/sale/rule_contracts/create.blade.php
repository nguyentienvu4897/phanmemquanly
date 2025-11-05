@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/print-preview.css') }}">

@endsection
@section('title')
    Lập hợp đồng nguyên tắc hàng hóa - vật tư - thiết bị
@endsection

@section('breadcrumb')
    {{-- <div class="form-wizard-steps">
        <ul class="wizard-steps">
            <li class="wizard-steps-item" data-target="#step1">
                <a href="#tab1" data-toggle="tab"> <span class="step">1</span> <span class="title">Tạo báo
                                giá</span> </a>
            </li>
            <li data-target="#step2" class="wizard-steps-item">
                <a href="#tab2" data-toggle="tab"> <span class="step">2</span> <span class="title">Duyệt báo
                                giá</span> </a>
            </li>
            <li data-target="#step3" class="wizard-steps-item">
                <a href="#tab3" data-toggle="tab"> <span class="step">3</span> <span class="title">Gửi khách
                                hàng</span>
                </a>
            </li>
            <li data-target="#step4" class="wizard-steps-item active">
                <a href="#tab4" data-toggle="tab"> <span class="step">4</span> <span class="title">Tạo hợp đồng
                                <br></span></a>
            </li>
            <li data-target="#step5" class="wizard-steps-item">
                <a href="#tab5" data-toggle="tab"> <span class="step">5</span> <span
                        class="title">Duyệt hợp đồng <br></span></a>
            </li>
        </ul>
    </div> --}}
@endsection

@section('content')
    <div ng-controller="Sale">
        @include('sale.rule_contracts.form')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.sale.RuleContract')
    <script>
        var role_by_company_current = true;
        app.controller('Sale', function ($scope, $http, $sce, $rootScope) {

            $scope.form = new RuleContract({}, 'edit', $scope);
            let payment_method_terms =  @json(\App\Model\Common\PaymentMethodTerm::getForSelect());
            $scope.submitData = function (status = '2') {
                if ($scope.loading.submited) return;
                let url = "{{ route('ruleContract.store') }}";
                $scope.submitDataToServer(status, url);
            }

            $scope.change = function (payment_id) {
                $scope.form.payment_method_terms = payment_method_terms.filter(element => element.payment_method_id == payment_id);
            };

            @include('sale.rule_contracts.formJs')
            @include('partials.modals.js.searchEmployeeJs')

            const urlParams = new URLSearchParams(window.location.search);

            if (urlParams.get('quotation')) {
                let quotation = {
                    id: urlParams.get('quotation')
                }
                $scope.addQuotationParent(quotation);
            }

            // xem trước mẫu in
            $scope.previewData = {};

            $scope.preview = function () {
                if(! $scope.form.submit_data.quotation_id) {
                    toastr.warning('Chưa chọn báo giá !');
                    return;
                }

                $('#previewPrint').modal('show');
                $scope.loadingPreview = true;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('ruleContract.previewForCreate') }}",
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data : {
                        'data' : $scope.form.submit_data,
                        'template' : $scope.form.template,
                    },
                    success: function (response) {
                        if (response.success) {
                            $scope.previewData = response.data;
                        }
                    },
                    error: function (err) {
                        toastr.error('Đã có lỗi xảy ra!');
                    },
                    complete: function () {
                        $scope.loadingPreview = false;
                        $scope.$applyAsync();
                    }
                });
            };

        });
    </script>
@endsection
