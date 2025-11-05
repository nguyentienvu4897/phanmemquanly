
if (savedSetting) {
    $scope.displayColumns = JSON.parse(savedSetting);
} else {
    $scope.displayColumns = [...defaultColumns];
}

$scope.columnSetting = function () {
    $("#columnSetting").modal("show");
};

$scope.applyColumnSetting = function (key) {
    localStorage.setItem(key, JSON.stringify($scope.displayColumns));
}

$scope.resetDefault = function() {
    $scope.displayColumns = [...defaultColumns];
}

$scope.sortableOptions = {
    handle: '> .drag-handle',
};

$scope.getColumns = () => {
    return $scope.displayColumns.map(val => {
        delete val.bVisible
        delete val.mData
        delete val.sTitle
        delete val.visible
        return val;
    });
}