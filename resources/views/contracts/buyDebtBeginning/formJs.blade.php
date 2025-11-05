$scope.errors = {};
$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$(document).on('click', '.add-delivery-place', function() {
$scope.createDeliveryPlaceModal($scope.form.customer, $scope.form);
})

$(document).on('click', '.choose-place', function() {
    let index = $(this).data('index');
    $scope.form.chooseDeliveryPlace($scope.form.customer.delivery_places[index]);
    $scope.$applyAsync();
})

$(document).on('click', '.edit-place', function() {
    let index = $(this).data('index');
    $scope.editDeliveryPlaceModal($scope.form.customer, $scope.form.customer.delivery_places[index], $scope.form);
    $scope.$applyAsync();
})

$scope.setCustomer = function(customer) {
    console.log(customer);
    $scope.form.customer = customer;
}


$('.select2-supplier-all').select2({
    placeholder: "Chọn nhà cung cấp",
    allowClear: true,
    ajax: {
        delay: 350,
        url: '{{ route('searchSupplier') }}',
        data: function (params) {
            return {
                keywords: params.term
            };
        },
        dataType: 'json',
        processResults: function (data) {
            let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
            $scope.form.customer = data.data;
            return {
                results: customers
            };
        }
    }
});



