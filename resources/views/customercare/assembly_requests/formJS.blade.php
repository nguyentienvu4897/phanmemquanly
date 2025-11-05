$scope.departments = @json(App\Model\Common\Department::getForSelect());
$scope.nations = @json(App\Model\Common\Nation::getForSelect());

$scope.setContact = function (contact) {
    $scope.form.customer_contact_name = contact.fullname;
    $scope.form.customer_contact_phones = contact.phones;
}

$scope.setCustomer = function(customer) {
    if ($scope.form.customer.id != customer.id){
        $scope.form.firm_contract_id = '';
        $scope.form.firm_contract_code = '';
        $scope.form.exportable_id = '';
        $scope.form.exportable_type = '';
        $scope.form.exportable_code = '';
    }
    $scope.form.customer = customer;
    if(customer.customer_type == 'Cá nhân' || customer.customer_type == 1) {
        $scope.form.customer.contact = {
            fullname: customer.fullname,
            phones: customer.mobile
        }
        $scope.form.customer_type = 1;
    } else {
        $scope.form.customer.contact = {};
        $scope.form.customer_type = 2;
    }
    $scope.form.customer_id = customer.id;
    $scope.form.customer_name = customer.fullname
    $scope.form.customer_mobile = customer.mobile;
    $scope.form.customer_address = customer.address;
    $scope.form.customer_code = customer.code;
    $scope.$apply();
}

let popOverSettings = {
    placement: 'right',
    container: 'body',
    html: true,
    selector: '.product-name',
    trigger: 'hover',
    content: function() {
        return $(this).next('.product-attributes').html();
    }
}

$('body').popover(popOverSettings);


@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')
@include('partials.modals.js.DeliveryPlace')
@include('partials.modals.js.searchContactJs')

