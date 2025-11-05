@extends('layouts.app')
@section('title')
    Chỉnh sửa nhóm hàng hóa
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editGroup') }}
@endsection
@section('content')
<div ng-controller="Group">
    @include('sale.product_infos.groups.form')
    <hr>
    <div class="text-right">
        <button type="submit" class="btn btn-success btn-cons" ng-disabled="loading.submit" ng-click="submit()">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spinner fa-spin"></i>
            Lưu
        </button>
        <a href="{{ route('pi-groups.groupIndex') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>
@endsection

@section('script')
@include('partials.classes.sale.ProductGroup')
<script>
    app.controller('Group', function ($scope) {
        $scope.loading = {};
        $scope.attributes = @json($attributes);
        $scope.group = new ProductGroup({
            ...@json($group),
            available_scopes: @json(\App\Model\Product\Scope::getForSelect()),
            available_chapters: @json(\App\Model\Product\Chapter::getForSelect()),
            available_groups: @json(\App\Model\Product\JobGroup::getForSelect()),
            available_clusters: @json(\App\Model\Product\JobCluster::getForSelect()),
        });

        let classify = @json($classify);
        $scope.group.scopes = [...new Set(classify.map(val => val.scope_id))];
        $scope.group.chapters = [...new Set(classify.map(val => val.chapter_id))];
        $scope.group.job_groups = [...new Set(classify.map(val => val.job_group_id))];
        $scope.group.job_clusters = [...new Set(classify.map(val => val.job_cluster_id))];

        $scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
        $scope.chapters = @json(\App\Model\Product\Chapter::getForSelect());
        $scope.job_groups = @json(\App\Model\Product\JobGroup::getForSelect());
        $scope.clusters = @json(\App\Model\Product\JobCluster::getForSelect());

        $scope.toggleScope = function(e) {
            if (!$scope.group.scopes) $scope.group.scopes = [];
            if (e.target.checked) $scope.group.scopes.push(e.target.value);
            else $scope.group.scopes = $scope.group.scopes.filter(val => val != e.target.value);
        }

        $scope.findScope = function(id) {
            return $scope.scopes.find(val => val.id == id) || {};
        }

        $scope.scopeChapters = function(scope) {
            return $scope.chapters.filter(val => val.scope_id == scope);
        }

        $scope.findChapter = function(id) {
            return $scope.chapters.find(val => val.id == id) || {};
        }

        $scope.toggleChapter = function(e) {
            if (!$scope.group.chapters) $scope.group.chapters = [];
            if (e.target.checked) $scope.group.chapters.push(e.target.value);
            else $scope.group.chapters = $scope.group.chapters.filter(val => val != e.target.value);
        }

        $scope.findGroup = function(id) {
            return $scope.job_groups.find(val => val.id == id) || {};
        }

        $scope.toggleGroup = function(e) {
            if (!$scope.group.job_groups) $scope.group.job_groups = [];
            if (e.target.checked) $scope.group.job_groups.push(e.target.value);
            else $scope.group.job_groups = $scope.group.job_groups.filter(val => val != e.target.value);
        }

        $scope.chapterGroups = function(chapter) {
            return $scope.job_groups.filter(val => val.chapter_id == chapter);
        }

        $scope.findCluster = function(id) {
            return $scope.job_clusters.find(val => val.id == id) || {};
        }

        $scope.toggleCluster = function(e) {
            if (!$scope.group.job_clusters) $scope.group.job_clusters = [];
            if (e.target.checked) $scope.group.job_clusters.push(e.target.value);
            else $scope.group.job_clusters = $scope.group.job_clusters.filter(val => val != e.target.value);
        }

        $scope.groupClusters = function(group) {
            return $scope.clusters.filter(val => val.group_id == group);
        }

        $scope.arrayInclude = arrayInclude;

        $scope.group.group_attributes = ($scope.group.group_attributes || []).map(val => val.id);

        $scope.submit = function() {
            $scope.loading.submit = true;
            $.ajax({
                type: 'PUT',
                url: "{{ route('pi-groups.groupUpdate', $group->id) }}",
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                data: $scope.group.submit_data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('pi-groups.groupIndex') }}";
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                        $scope.loading.submit = false;
                    }
                },
                error: function(error) {
                    toastr.error('Đã có lỗi xảy ra');
                    $scope.loading.submit = false;
                },
                complete: function() {
                    $scope.$applyAsync();
                }
            });
        }

        $scope.chapterError = function() {
            if (!$scope.errors) return false;
            let keys = Object.keys($scope.errors);
            for (let i = 0; i < keys.length; i++) {
                if (/chapter_id$/.test(keys[i])) return $scope.errors[keys[i]];
            }
        }

        $scope.checkAttribute = function(group, attribute) {
            return (group.group_attributes || []).find(val => val == attribute);
        }
    })
</script>
@endsection
