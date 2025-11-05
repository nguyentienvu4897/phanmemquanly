@extends('layouts.app')

@section('css')
@endsection

@section('title')
    Lập hợp đồng vận chuyển
@endsection

@section('content')
    <div ng-controller="Common">
        @include('common.delivery_contracts.form')
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    @include('partials.classes.common.DeliveryContract')
    <script>
        app.controller('Common', function($scope) {
            $scope.form = {};
            $scope.loading = {};
            $scope.arrayInclude = arrayInclude;
            @include('common.delivery_contracts.formJs')

                $scope.getSupplier = function() {
                $scope.form.supplier = {};
                if (!$scope.form.supplier_id) return;
                sendRequest({
                    type: 'GET',
                    url: "/admin/suppliers/" + $scope.form.supplier_id + "/getData",
                    success: function(response) {
                        if (response.success) {
                            $scope.form.useSupplier(response.data);
                            $scope.form.setTemplate();
                        }
                    },
                }, $scope);
            }

            $scope.submit = function(status) {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data_with_out_road;
                data.status = status;
                data = jsonToFormData(data);
                $scope.addition_attachments.forEach((val, index) => {
                    data.append('attachments[]', $('#document' + index).get(0).files[0]);
                });
                $.ajax({
                    type: 'POST',
                    url: "{{ route('deliveryContract.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('deliveryContract.all') }}";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            }

            $scope.changePriceListValid = function (id) {
                if (id) {
                    let url = '{{ route('price-list-valid-delivery.getData', ['id' => 'pId']) }}';
                    url = url.replace('pId', id);

                    $.ajax({
                        type: 'GET',
                        url: url,
                        headers: {
                            'X-CSRF-TOKEN': CSRF_TOKEN
                        },
                        success: function (response) {
                            $scope.form = new DeliveryContract(response.data);
                            $scope.form.price_list_valid_id = id;
                            console.log( $scope.form);
                        },
                        error: function (e) {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function () {
                            $scope.$applyAsync();
                        }
                    });
                }
            }

        })
    </script>
@endsection
