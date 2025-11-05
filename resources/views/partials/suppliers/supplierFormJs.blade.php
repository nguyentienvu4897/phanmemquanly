$scope.supplier_types = supplier_types;
$scope.employees = EMPLOYEES;

$scope.addPhone = function(contact) {
    if (!contact.phones) contact.phones = [];
    contact.phones.push("");
};

$scope.removePhone = function(contact, index) {
    contact.phones.splice(index, 1);
};

$(document).on('change', ".date-model", function() {
    if (this.dataset.model) {
        var path = this.dataset.model.split(".");
        if (path.length > 1) {
            var object = $scope.supplier;
            for (var i = 0; i < path.length - 1; i++) {
                object = object[path[i]];
            }
            object[path.pop()] = this.value ? moment(this.value, "DD/MM/YYYY").format("YYYY-MM-DD") : null;
        } else {
            $scope.supplier[this.dataset.model] = this.value ? moment(this.value, "DD/MM/YYYY").format("YYYY-MM-DD") : null;
        }
    }
})
