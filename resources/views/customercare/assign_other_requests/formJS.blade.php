$scope.departments = @json(App\Model\Common\Department::getForSelect());
$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.ignoreCustomerRegister = true;
$scope.setContact = function (contact) {
    $scope.form.customer_contact_name = contact.fullname;
    $scope.form.customer_contact_phones = contact.phones;
}

$scope.setCustomer = function(customer) {
    $scope.form.customer = customer;
    if(customer.customer_type == 'Cá nhân') {
        $scope.form.customer.contact = {
            fullname: customer.fullname,
            phones: customer.mobile
        }
    } else {
        $scope.form.customer.contact = {};
    }
    $scope.form.customer_id = customer.id;
    $scope.form.customer_name = customer.fullname
    $scope.form.customer_type = customer.customer_type
    $scope.form.customer_mobile = customer.mobile;
    $scope.form.customer_address = customer.address;
    $scope.form.customer_code = customer.code;
    console.log( $scope.form.customer.delivery_places);
    $scope.$apply();
}



@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchContactJs')

