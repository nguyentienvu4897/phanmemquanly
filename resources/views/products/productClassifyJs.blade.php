$scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
$scope.chapters = @json(\App\Model\Product\Chapter::getForSelect());
$scope.job_groups = @json(\App\Model\Product\JobGroup::getForSelect());
$scope.clusters = @json(\App\Model\Product\JobCluster::getForSelect());
$scope.barcodes = @json(\App\Model\Product\Barcode::getForSelect());

$scope.availableChapter = function(obj) {
    if (!obj.scope_id) return [];
    return $scope.chapters.filter(val => val.scope_id == obj.scope_id);
}

$scope.changeScope = function(obj) {
    obj.chapter_id = '';
    obj.job_group_id = '';
    obj.job_cluster_id = '';
    obj.group_id = '';
    $scope.$applyAsync();
}

$scope.availableJobGroup = function(obj) {
    if (!obj.scope_id || !obj.chapter_id) return [];
    return $scope.job_groups.filter(val => val.chapter_id == obj.chapter_id);
}

$scope.changeChapter = function(obj) {
    obj.job_group_id = '';
    obj.job_cluster_id = '';
    obj.group_id = '';
    $scope.$applyAsync();
}

$scope.availableJobCluster = function(obj) {
    if (!obj.scope_id || !obj.chapter_id || !obj.job_group_id) return [];
    return $scope.clusters.filter(val => val.group_id == obj.job_group_id);
}

$scope.changeJobGroup = function(obj) {
    obj.job_cluster_id = '';
    obj.group_id = '';
    $scope.$applyAsync();
}

$scope.changeJobCluster = function(obj) {
    obj.group_id = '';
    $scope.$applyAsync();
}

$scope.availableBarcode = function(obj) {
    if (!obj.manufacture_id) return [];
    return $scope.barcodes.filter(val => val.manufacture_id == obj.manufacture_id);
}

$scope.changeManufacture = function(obj) {
    $scope.product.barcode_id = '';
    obj.barcodes = [];
    $scope.$applyAsync();
}
