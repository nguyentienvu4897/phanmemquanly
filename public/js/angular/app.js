var brandCallback;
var manufactureCallback;
var originCallback;
var app = angular.module('App', ['ui.sortable', 'dndLists', 'ngTagsInput'], function($interpolateProvider) {
    $interpolateProvider.startSymbol('<%');
    $interpolateProvider.endSymbol('%>');
});
app.run(function($rootScope, $sce) {
    $rootScope.arrayInclude = arrayInclude;
	$rootScope.trustAsHtml = function(html) {
		return $sce.trustAsHtml(html);
	}
});
