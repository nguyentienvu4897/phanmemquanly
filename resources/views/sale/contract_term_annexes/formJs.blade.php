$scope.loading = {};
$scope.price_types = price_types;

$scope.tabs = {
    'template': getTemplateValidate,
}

function getTemplateValidate() {
    return ['template', 'template_id'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hợp đồng', 'callback' => '$scope.form.chooseApprover(obj);this.close();$scope.$applyAsync()']);
