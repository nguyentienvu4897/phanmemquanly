import './bootstrap';
import 'angular';

var app = angular.module('TanPhat', [],
    ['$httpProvider', function ($httpProvider) {
    }]);
    app.controller('PurchaseOrderCreate', ['$scope', '$http', function ($scope, $http) {
        $scope.test = "hehe";
    }]);
