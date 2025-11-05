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
    Lịch sử cập nhật
@endsection

@section('content')

<div class="row" ng-controller="History" ng-cloak>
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
                                                    <p ng-if="isHtml(row.column_name)" ng-bind-html="trustAsHtml(row.old_value)"></p>
                                                    <p ng-if="isNormal(row.column_name)"><% row.old_value %></p>
                                                </td>
												<td>
                                                    <p ng-if="isHtml(row.column_name)" ng-bind-html="trustAsHtml(row.new_value)"></p>
                                                    <p ng-if="isNormal(row.column_name)"><% row.new_value %></p>
                                                </td>
											</tr>
										</tbody>
									</table>
									<div class="button-tool pb-2 text-right">
										<!-- <a href="#" class="btn btn-info">
                                            <i class="fa fa-history"></i> Xem phiên bản
                                        </a> -->
									</div>
								</div>
								<span class="cd-date"><% item.time | toDate | date: 'H:mm:s dd/MM/yyyy' %></span>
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
    app.controller('History', function ($scope, $timeout, $sce) {
        $scope.object = @json($object);
        $scope.versions = @json($versions);

        $scope.getNameColumn = {
            job_type_id: "Kiểu công việc",
			sp1: "Công SP 1",
			sp2: "Công SP 2+"
        }

        $scope.isHtml = function(key) {
            return [].includes(key);
        }

        $scope.isSpecial = function(key) {
            return [].includes(key);
        }

        $scope.isNormal = function(key) {
            return !$scope.isHtml(key) && !$scope.isSpecial(key);
        }

        $scope.trustAsHtml = function(html) {
            return $sce.trustAsHtml(html);
        };

		$scope.versions.forEach(version => {
			if (version.histories) {
				version.histories.forEach(val => {
					if ($scope.isSpecial(val.column_name)) {
						val.old_value = JSON.parse(val.old_value);
						val.new_value = JSON.parse(val.new_value);
					}
				})
			}
		})
    });
</script>
@endsection
