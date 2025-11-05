

$scope.setCustomer = function(customer) {
$scope.form.customer = customer;
$scope.form.customer_id = customer.id;
$scope.form.customer_name = customer.fullname
$scope.form.customer_mobile = customer.mobile;
$scope.form.customer_address = customer.address;

}

@include('partials.modals.js.locationJs')
@include('partials.modals.js.searchCustomerJs')



const url = "{{ route('searchContract2') }}";

$scope.getSubmitData = function (status) {
return {
customer_id: $scope.form.customer_id,
customer_name: $scope.form.customer_name,
customer_mobile: $scope.form.customer_mobile,
customer_address: $scope.form.customer_address,
description: $scope.form.description,
note: $scope.form.note,
status,
products: $scope.form.products.map(p => {
return {
product_id: p.id,
product_name: p.name,
product_code: p.code,
model_name: p.model_name,
serial_number: p.serial_number,
contract_code: p.contract_code,
product_export_code: p.pe_code,
product_export_date: p.pe_created_at
}
})
}
}
