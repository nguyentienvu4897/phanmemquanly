@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
    Tạo kết chuyển chi phí phải trả
@endsection

@section('content')
    <div ng-controller="closing">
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
    @include('partials.classes.accounting.ClosingEntry')
    <script>
        app.controller('closing', function($scope) {
            $scope.loading = {};
            $scope.form = new ClosingEntry({}, { mode: 'create', scope: $scope});
            let company_id = {{ $company_id }}

            $scope.arrayInclude = arrayInclude;
            @include('accounting.closing_entries.formJs')
                @if (auth()->user()->can('Xem kết chuyển chi phí phải trả theo công ty'))
                    $scope.departments = ($scope.departments || []).filter(d => d.company_id == company_id);
                @endif
                $scope.submit = function() {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                data = jsonToFormData(data);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('closing_entries.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    processData: false,
                    contentType: false,
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('closing_entries.index') }}";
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

        })
    </script>
@endsection
