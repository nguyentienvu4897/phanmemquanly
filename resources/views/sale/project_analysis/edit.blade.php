@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
@endsection

@section('title')
    Chỉnh sửa phân tích giá {{$object->code}}
@endsection

@section('content')
    <div ng-controller="Sale">
        @include('sale.project_analysis.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.ProjectAnalysis')
    <script>
        app.controller('Sale', function ($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new ProjectAnalysis(@json($object));
            let data = @json($data);
            $scope.form.project_quotation = @json($project_quotation);
            $scope.form.accounting = @json($support_accounting);
            $scope.form.tabs = data.tabs;
            $scope.form.costs = data.costs;
            $scope.form.revenue_costs = data.revenue_costs;
            console.log(data.delivery_cost)
            $scope.form.delivery_cost = data.delivery_cost;
            $scope.isBigBoss = @if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc')) true @else false @endif;

            $scope.trustAsHtml = function(html) {
                return $sce.trustAsHtml(html);
            }

            $scope.validApprover = null;
            $scope.addition_attachments = []
            $scope.selectValidApprover = function (employee) {
                swal({
                    title: "Xác nhận!",
                    text: `Bạn chắc chắn muốn chuyển phân tích giá dự án này cho ${employee.name} duyệt? `,
                    html: true,
                    type: "warning",
                    showCancelButton: true,
                    closeOnConfirm: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    showLoaderOnConfirm: true,
                }, function(isConfirm) {
                    if (isConfirm === false) return false;
                    $scope.searchEmployee.close();
                    $scope.validApprover = employee.id;
                    $scope.submitData(null, true);
                })
            }

            $scope.submitData = function (status) {
                $scope.loading.submit = true;
                $scope.errors = {};
                let quotationSubmit = $scope.form.submit_data;
                quotationSubmit.status = status;
                let data = jsonToFormData(quotationSubmit);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });

                var url = "{{ route('ProjectAnalysis.update', $object->id) }}";
                $.ajax({
                    url: url,
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function (response) {
                        if (response.success) {
                            window.location.href = "{{ route('ProjectAnalysis.index') }}";
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function () {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function () {
                        $scope.$apply();
                    }
                });
            };

            @include('sale.project_analysis.formJs')
        })
    </script>
@endsection
