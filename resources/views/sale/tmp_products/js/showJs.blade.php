<script>
    app.controller('TmpProductShow', function ($scope, $http) {
        $scope.product = @json($product);
        $scope.product.product_prices = [
            [],
            [],
            [],
            []
        ];
        $scope.product.galleries = @json($productGalleries) || [];
        $scope.product.videos = @json($productVideos) || [];
        $scope.product.cost_price = Number($scope.product.cost_price);
        $scope.product.giavon = $scope.product.cost_price;
        if ($scope.product.norm) $scope.product.norm = Number($scope.product.norm);
        $scope.product.guarantee = Number($scope.product.guarantee);
        $scope.attributes = [];
        $scope.unittechs = [];

        $scope.tmp = <?php echo json_encode($productPrice); ?>;
        $scope.productAttribute = <?php echo json_encode($productAttribute); ?>;

        for(var i = 0; i < $scope.product.product_prices.length; i ++) {
            var type = i + 1;
            var tmp = [];
            for(let j = 0; j < $scope.tmp.length; j ++) {
                if ($scope.tmp[j].price_type == type) {
                    var price = $scope.tmp[j];
                    var val = {};
                    val.id = price.id;
                    val.coefficient = Number(price.coefficient);
                    val.recipe_price = Number(price.recipe_price);
                    val.price_type = $scope.tmp[j].price_type;
                    val.price = Number(price.price);
                    val.launch_date = price.launch_date;
                    val.sale_max_percent = Number(price.sale_max_percent);
                    val.gia = val.price;
                    val.created_by = price.created_by;
                    tmp.push(val);
                }
            }

            if(tmp.length > 0) {
                $scope.product.product_prices[i] = tmp;
            } else {
                $scope.product.product_prices[i] = [{price_type: type, id: null, created_by: null}]
            }

        }

        $scope.getNamePrice = getNamePrice;

        $scope.changeGroup = function(init = false) {
            if($scope.product.group_id != "") {
                $http({
                    method: 'GET',
                    datatype:"json",
                    header: {
                        "contentType": 'application/json'
                    },
                    url: `/admin/attributes/byGroup/${$scope.product.group_id}`,
                }).success(function(data) {
                    let tmps = data.attributes;
                    $scope.unittechs = data.unittechs;
                    $scope.product.attribute = tmps;

                    if (init) {
                        for(let i = 0; i < $scope.product.attribute.length; i ++) {
                            for(let j = 0; j < $scope.productAttribute.length; j ++) {
                                if($scope.product.attribute[i].id == $scope.productAttribute[j].attribute_id) {
                                    $scope.product.attribute[i]['value'] = $scope.productAttribute[j].value;
                                    $scope.product.attribute[i]['unittech_id'] = $scope.productAttribute[j].unittech_id;
                                    $scope.product.attribute[i].require = true;
                                }
                            }
                        }
                    } else {
                        $scope.product.attribute.forEach(function(attr) {attr.require = true});
                    }
                }).error(function(data, status, headers, config) {
                    alert( "failure");
                });
            }
        };
        $scope.changeGroup(true);

        // lấy giá trị attribute
        $scope.parseNumber = function(input) {
            if (!input) return 0;
            input = input.toString();
            return parseFloat(input.replace(/[\D\s\._\-]+/g, ""));
        };

        $scope.parseNumberString = parseNumberString;

        var product_galleries = @json($product->product_galleries) || [];

        $scope.product.galleries = product_galleries.map(function (val) {
            return val.url
        });

        $scope.getUnittech = function(id) {
            if (!id) return '';
            var unittech = $scope.unittechs.find(function(val) {return val.id == id});
            if (unittech) return unittech.name;
            return '';
        }
    })
</script>
