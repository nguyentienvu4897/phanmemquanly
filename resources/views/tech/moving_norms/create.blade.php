@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
@endsection
@section('title')
    Định mức công đi lại
@endsection

@section('content')
<div ng-controller="Tech">
	@include('tech.moving_norms.form')
</div>

@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
@include('partials.classes.tech.MovingNorm')
<script>
	app.controller('Tech', function ($scope) {
		$scope.form = new MovingNorm({});

		@include('tech.moving_norms.formJs')

		$scope.submit = function() {
			$scope.loading.submit = true;
			let url = "{{ route('MovingNorm.store') }}";
			$.ajax({
                type: 'POST',
                url: url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.form.submit_data,
                success: function(response) {
                    if (response.success) {
						toastr.success(response.message);
						window.location.href = "{{ route('MovingNorm.index') }}";
					} else {
						$scope.errors = response.errors;
						toastr.warning(response.message);
                        $scope.loading.submit = false;

                    }
				},
				error: function(err) {
					toastr.error('Đã có lỗi xảy ra');
				},
				complete: function() {
					$scope.$applyAsync();
				}
            });

		}
    });
</script>
@endsection
