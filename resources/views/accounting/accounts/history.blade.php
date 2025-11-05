@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('pages/timeline/style.css') }}">
<style>
	.user-profile {
		padding: 0!important;
	}
	.user-profile img {
		border-radius: 100%;
	}
	.cd-container {
		max-width: unset!important;
	}
</style>
@endsection
@section('title')
    Lịch sử cập nhật tài khoản
@endsection

@section('content')

<div class="row" ng-controller="ProductHistory" ng-cloak>
	<div class="col-md-12">

		<div class="card">
			<div class="card-header">
				<h5>Lịch sử thay đổi</h5>
			</div>

			<div class="card-block">
                <div class="text-center">
                    <h4 ng-if="!versions || !versions.length">Chưa có dữ liệu</h4>
                </div>
				<div class="main-timeline" ng-if="versions && versions.length > 0">
					<div class="cd-timeline cd-container m-0 w-100">
						<div class="cd-timeline-block" ng-repeat="item in versions track by $index" ng-if="item.histories.length">
							<div class="cd-timeline-icon bg-primary">
								<div class="user-profile">
									<img ng-if="!item.user.info.image && !item.user.image" src="{{ asset('images/default-avatar.png') }}" width="45" height="45" alt="" title="<% item.user.fullname %>">
									<img ng-if="!item.user.image && item.user.info.image" src="<% item.user.info.image %>" width="45" height="45" alt="" title="<% item.user.info.fullname %>">
									<img ng-if="item.user.image" src="<% item.user.image %>" width="45" height="45" alt="" title="<% item.user.info.fullname %>">
								</div>
							</div>
							<!-- cd-timeline-img -->
							<div class="cd-timeline-content card_main">
								<div class="card-block">
									<table class="table table-bordered no-more-tables table-head-border" ng-if="item.histories.length > 0">
										<thead>
											<tr>
												<th class="text-center v-align-middle">STT</th>
												<th class="text-center v-align-middle">Tên trường sửa</th>
												<th class="text-center v-align-middle">Giá trị cũ</th>
												<th class="text-center v-align-middle">Giá trị mới</th>
											</tr>
										</thead>
										<tbody>
											<tr ng-repeat="row in item.histories">
												<td class="text-center"><% $index + 1 %></td>
												<td class="text-center"><% getNameColumn[row.column_name] || row.column_name %></td>
                                                <td>
                                                    <p><% row.old_value %> </p>
                                                </td>
												<td>
                                                    <p><% row.new_value %></p>
                                                </td>
											</tr>
										</tbody>
									</table>
								</div>
								<span class="cd-date"><% getDate(item.time) | date: 'H:mm:ss dd/MM/yyyy' %></span>
								<span class="cd-details"></span>
							</div>
							<!-- cd-timeline-content -->
						</div>
						<!-- cd-timeline-block -->
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection

@section('script')
<script>
    app.controller('ProductHistory', function ($scope, $timeout, $sce) {
        $scope.versions = @json($versions);

        $scope.getNameColumn = {
            identify_number: "Số tài khoản",
            name: "Tên tài khoản",
            identify_number_parent: "Số tài khoản mẹ",
            level: "Cấp",
            type: "Loại tài khoản",
			is_account_follow_dept: "Tài khoản theo dõi công nợ",
        }

        $scope.trustAsHtml = function(html) {
            return $sce.trustAsHtml(html);
        };

		$scope.getNamePrice = getNamePrice;

        $scope.getDate = function(time) {
            return new Date(time);
        };


    });
</script>
@endsection
