$scope.addContact = function() {
    if (!$scope.customer.contacts) $scope.customer.contacts = [];
    $scope.customer.contacts.push({phones: [""]});
};

$scope.removeContact = function(index) {
    $scope.customer.contacts.splice(index, 1);
};

$scope.addPhone = function(contact) {
    if (!contact.phones) contact.phones = [];
    contact.phones.push("");
};

$scope.removePhone = function(contact, index) {
    contact.phones.splice(index, 1);
};

$scope.addDeputy = function() {
    if (!$scope.customer.deputies) $scope.customer.deputies = [];
    $scope.customer.deputies.push({
        name: "",
        role: ""
    });
}

$scope.addCustomerAccount = function() {
    if (!$scope.customer.customer_accounts) $scope.customer.customer_accounts = [];
    $scope.customer.customer_accounts.push({
        account_number: "",
        account_name: "",
        bank_name: "",
        bank_id: "",
        bank_province_id: "",
        bank_branch: "",
        bank_branch_id: ""
    });
}

$scope.addContactCustomerAccount = function(contact) {
    if (!contact.customer_contact_accounts) contact.customer_contact_accounts = [];
    contact.customer_contact_accounts.push({
        account_number: "",
        account_name: "",
        bank_name: "",
        bank_id: "",
        bank_province_id: "",
        bank_branch: "",
        bank_branch_id: ""
    });
}

$scope.removeDeputy = function(index) {
    $scope.customer.deputies.splice(index, 1);
}

$scope.removeCustomerAccount = function(index) {
    $scope.customer.customer_accounts.splice(index, 1);
}

$scope.removeContactCustomerAccount = function(index, accountIndex) {
    $scope.customer.contacts[index].customer_contact_accounts.splice(accountIndex, 1);
}

$(document).on('change', ".date-model", function() {
    if (this.dataset.model) {
        var path = this.dataset.model.split(".");
        if (path.length > 1) {
            var object = $scope;
            for (var i = 0; i < path.length - 1; i++) {
                object = object[path[i]];
            }
            object[path.pop()] = this.value ? moment(this.value, "DD/MM/YYYY").format("YYYY-MM-DD") : null;
        } else {
            $scope[this.dataset.model] = this.value ? moment(this.value, "DD/MM/YYYY").format("YYYY-MM-DD") : null;
        }
    }
})

$scope.parents = @json(\App\Model\Sale\Customer::getParent());

$scope.getTaxCode = function(customer) {
    if (customer.customer_type != 2 || !customer.parent_id || !$scope.parents) return '';
    return ($scope.parents.find(val => val.id == customer.parent_id) || {}).tax_code;
}

$scope.banks = @json(\App\Model\Accounting\Bank::get_for_select());
$scope.bank_branches = @json(\App\Model\Accounting\BankBranch::get_for_select());
$scope.getBankBranches = function(account) {
    account.bank_name = $scope.banks.find(val => val.id == account.bank_id).name;
    if (account.bank_branch_id) {
        account.bank_branch = $scope.bank_branches.find(val => val.id == account.bank_branch_id).name;
    }
    if (!account.bank_id || !account.bank_province_id) return [];
    account.bank_branches = $scope.bank_branches.filter(val => val.bank_id == account.bank_id && val.province_id == account.bank_province_id);
}


