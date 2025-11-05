<div class="modal fade" id="choose-extra" ng-controller="ContractExtra">
	<div class="modal-dialog">
		<div class="modal-content">
			<form id="import-excel-form">
				<div class="modal-header">
					<h4 class="modal-title">Chọn báo giá</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div ng-if="loading">
						<i class="fa fa-spinner fa-spin"></i> Đang tải dữ liệu
					</div>
					<div ng-if="!loading">
						<div class="p-2 border-bottom extra-item d-flex align-items-center" ng-repeat="content in contents">
							Phụ lục cho báo giá <% $index + 1 %>:
							<a href="/admin/quotations/<% content.id %>/showData" target="_blank"
								ng-click="$event.stopPropagation()" class="ml-1">
								<% content.code %>
							</a>
							<button ng-click="chooseContent($index)" class="btn btn-info btn-sm ml-auto">
								<i class="fa fa-print"></i>
							</button>
						</div>
					</div>
				</div>

				<div class="modal-footer">
					<a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
						<i class="fa fa-remove"></i> Hủy
					</a>
				</div>
			</form>
		</div>
	</div>
</div>
<script>
	app.controller('ContractExtra', function ($scope) {

		$scope.chooseContent = function(index) {
			let url = $scope.type == 'excel' ? `/admin/contracts/${$scope.contract_id}/exportExtraContentExcel` : `/admin/contracts/${$scope.contract_id}/printExtraContent`;
			window.location = url + '?index=' + index + "&price=" + $scope.price
		}

		$(document).on('click', '.contract-extra-contents', function() {
			$scope.contract_id = $(this).data('id');
			$scope.type = $(this).data('type');
			$scope.price = $(this).data('price') || 0;
			$scope.loading = true;
			$scope.contents = [];
			$('#choose-extra').modal('show');
			$scope.$applyAsync();
			$.ajax({
				type: 'GET',
				url: `/admin/contracts/${$scope.contract_id}/quotations`,
				headers: {
					'X-CSRF-TOKEN': CSRF_TOKEN
				},
				success: function(response) {
					if (response.success) {
						$scope.contents = response.data;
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
		})
    });
</script>
