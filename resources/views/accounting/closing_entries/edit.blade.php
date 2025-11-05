@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Kết chuyển chi phí phải trả
@endsection

@section('content')
    <div ng-controller="closingEntry">
        @include('accounting.closing_entries.form')
        <hr>
        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
                <i ng-if="!loading.submit" class="fa fa-save"></i>
                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                Lưu và duyệt
            </button>
            <a href="{{ route('closing_entries.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>

    @include('partials.classes.sale.DeliveryPlace')
    @include('partials.classes.sale.Customer')
    @include('partials.classes.accounting.ClosingEntry')

    <script>
        app.controller('openingContracts', function($scope) {
            $scope.loading = {};

            $scope.form = new ClosingEntry(@json($object), { mode: 'edit', scope: $scope});

            $scope.arrayInclude = arrayInclude;
            @include('accounting.closing_entries.formJs')

                $scope.submit = function() {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                console.log(data);
                $.ajax({
                    type: 'PUT',
                    url: "{{ route('openingContracts.update', $object->id) }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('openingContracts.index') }}";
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
                        $scope.$applyAsync();
                    }
                });
            }

            @include('partials.modals.js.DeliveryPlace')
            @include('partials.modals.js.searchCustomerJs')
        })
    </script>
@endsection
