$scope.unittechs = @json(\App\Model\ProductInfo\PIUnittech::select(['id', 'name'])->get());
