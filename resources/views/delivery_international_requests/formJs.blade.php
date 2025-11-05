{{--<script>--}}
$scope.loading = {};
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.currencies = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.nations = @json(\App\Model\Common\Nation::getForSelect());
$scope.ports = @json(\App\Model\Order\Port::getForSelect());
$scope.conditions = @json(\App\Model\Order\ShippingCondition::getForSelect());
$scope.delivery_specifications = @json(App\Model\Order\DeliverySpecification::getForSelect());
$scope.shipping_methods = SHIPPING_METHODS;