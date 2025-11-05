{{--<script>--}}
$scope.addConfig = function() {
    $scope.lists.push(new ConfigSettlementPeriod({}, $scope));
}

$scope.removeConfig = function (index) {
    $scope.lists.splice(index, 1);
}
