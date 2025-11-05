@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
Lập phụ lục giảm hợp đồng dịch vụ SC - BH
@endsection

@section('content')
<div ng-controller="WarrantyRepairInformationRequest">
    @include('customercare.warranty_repair_contract_annexs.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>

@include('customercare.warranty_repair_contract_annexs.partials.WRInformationAnnex')
<script>
app.controller('WarrantyRepairInformationRequest', function($scope, $http, $location, $sce) {
    $scope.data_loading = {};
    $scope.loading = false;
    $scope.show = false;
    $scope.reception = false;
    $scope.form = new WRInformationAnnex({}, {scope: $scope, mode: 'create'});
    $scope.departments = @json(\App\Model\Common\Department::getForSelect(true));


    @include('customercare.warranty_repair_contract_annexs.formJS')

    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('wr_service_contract_id')) {
        $scope.form.wr_service_contract_id = urlParams.get('wr_service_contract_id');
    }

    getParentInfo();

    function getParentInfo() {
        if ($scope.form.wr_service_contract_id) {
            sendRequest({
                type: 'GET',
                url: "/admin/customer-care/warranty_repair_contracts/" + $scope.form.wr_service_contract_id + "/getForAnnex",
                success: function(response) {
                    if (response.success) {
                        for (let key in response.data.total) {
                            if (response.data.total.hasOwnProperty(key)) {
                                response.data.total[key] = Math.round(response.data.total[key]);
                            }
                        }

                        for (let key in response.data.repair_maintain.maintain) {
                            if (response.data.repair_maintain.maintain.hasOwnProperty(key)) {
                                let targetObject = response.data.repair_maintain.maintain[key];
                                if (targetObject) {
                                    for (let subKey in targetObject) {
                                        if (targetObject.hasOwnProperty(subKey)) {
                                            targetObject[subKey] = Math.round(targetObject[subKey]);
                                        }
                                    }
                                }
                            }
                        }
                        response.data.repair_maintain.maintain.amount_after_discount = Math.round(response.data.repair_maintain.maintain.amount_after_discount);
                        response.data.repair_maintain.maintain.amount_after_extra = Math.round(response.data.repair_maintain.maintain.amount_after_extra);
                        response.data.repair_maintain.maintain.discount = Math.round(response.data.repair_maintain.maintain.discount);
                        response.data.repair_maintain.maintain.amount = Math.round(response.data.repair_maintain.maintain.amount);

                        for (let key in response.data.repair_maintain.repair) {
                            if (response.data.repair_maintain.repair.hasOwnProperty(key)) {
                                let targetObject = response.data.repair_maintain.repair[key];
                                if (targetObject) {
                                    for (let subKey in targetObject) {
                                        if (targetObject.hasOwnProperty(subKey)) {
                                            targetObject[subKey] = Math.round(targetObject[subKey]);
                                        }
                                    }
                                }
                            }
                        }
                        response.data.repair_maintain.repair.amount_after_discount = Math.round(response.data.repair_maintain.repair.amount_after_discount);
                        response.data.repair_maintain.repair.amount_after_extra = Math.round(response.data.repair_maintain.repair.amount_after_extra);
                        response.data.repair_maintain.repair.discount = Math.round(response.data.repair_maintain.repair.discount);
                        response.data.repair_maintain.repair.amount = Math.round(response.data.repair_maintain.repair.amount);
                        response.data.repair_maintain.repair.sale_discount = Math.round(response.data.repair_maintain.repair.sale_discount);

                        for (let key in response.data.repair_maintain.total) {
                            if (response.data.repair_maintain.total.hasOwnProperty(key)) {
                                response.data.repair_maintain.total[key] = Math.round(response.data.repair_maintain.total[key]);
                            }
                        }

                        for (let key in response.data.repair_maintain.delivery_cost) {
                            if (response.data.repair_maintain.delivery_cost.hasOwnProperty(key)) {
                                response.data.repair_maintain.delivery_cost[key] = Math.round(response.data.repair_maintain.delivery_cost[key]);
                            }
                        }

                        for (let key in response.data.repair_maintain.other_cost) {
                            if (response.data.repair_maintain.other_cost.hasOwnProperty(key)) {
                                response.data.repair_maintain.other_cost[key] = Math.round(response.data.repair_maintain.other_cost[key]);
                            }
                        }

                        $scope.form = new WRInformationAnnex(response.data, {scope: $scope, mode: 'create'});
                        $scope.form.wr_service_contract = response.data;
                        console.log($scope.form.wr_service_contract);
                        $scope.form.code =  $scope.form.code + '-PLG';
                        $scope.form.customer_type_name = supplier_types.find(val => val.id == $scope.form.customer_type).name;
                        triggerSelect2();
                    }
                }
            }, $scope);
        }
    }

    $scope.submitData = function (status) {
        let data = $scope.form.submit_data;
        data.status = status;
        data = jsonToFormData(data);
        $scope.loading = true;
        if ($scope.form.total.after_vat > 0) {
            const url = "{{ route('WarrantyRepairContractAnnex.store') }}";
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
                        window.location.href = "{{ route('WarrantyRepairContractAnnex.index') }}?type=all";
                        toastr.success('Tạo hợp đồng thành công!');
                    } else {
                        $scope.errors = response.errors;
                        $scope.hasErr = true;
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
        } else {
            toastr.warning('Không có hạng mục nào được giảm. Cần kiểm tra lại!');
            $scope.loading = false;
        }
    }
})
</script>
@endsection
