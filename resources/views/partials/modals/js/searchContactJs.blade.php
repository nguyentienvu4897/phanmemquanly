$scope.searchContact = {
    phone: ""
};

$scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());

$scope.submitSearchContact = function () {
    $scope.loadingContact = true;
    $.ajax({
        type: 'GET',
        url: "{{ route('customerSearchContact') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.searchContact,
        success: function(response) {
            if(response.success) {
                $scope.contacts = response.data;
                $scope.contactToAdd = {
                    phones: ['']
                };
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $('#contact-form').collapse('hide');
            $scope.loadingContact = false;
            $scope.$applyAsync();
        }
    });
};

$scope.addCustomerContact = function(customer_id, quotation) {
    current_quotation = quotation;
    $scope.searchContact = {
        phone: "",
        customer_id: customer_id
    };
    $scope.contactToAdd = {
        phones: ['']
    };
    $scope.submitSearchContact();
    $("#searchContact").modal('show');
}

$scope.chooseContact = function(contact) {
    if (contact.registers && contact.registers.length && !$scope.ignoreCustomerRegister) {
        toastr.warning('Đã có người đăng ký');
        return;
    }
    current_quotation.contact = jsonCopy(contact);
    current_quotation.customer_contract = contact.fullname;
    current_quotation.customer_contact = contact.fullname;
{{--    $scope.setContact(jsonCopy(contact));--}}
    $scope.form.customer_contact_name = contact.fullname;
    $scope.form.customer_contact_phones = contact.phones;
    $scope.$applyAsync();

    $("#searchContact").modal('hide');
}

$scope.showContactForm = function(customer_id) {
    $('#contact-form').collapse('toggle');
    $scope.contactToAdd = {
        customer_id: customer_id,
        phones: ['']
    };
}

$scope.addPhone = function(contact) {
    if (!contact.phones) contact.phones = [];
    contact.phones.push("");
};

$scope.removePhone = function(contact, index) {
    contact.phones.splice(index, 1);
};

$scope.submitContact = function() {
    $scope.loadingSubmitContact = true;
    $.ajax({
        type: 'POST',
        url: "{{ route('customerAddContact') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: $scope.contactToAdd,
        success: function(response) {
            if(response.success) {
                $scope.chooseContact(response.data);
                toastr.success(response.message);
                $scope.contact_errors = null;
            } else {
                $scope.contact_errors = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingSubmitContact = false;
            $scope.$applyAsync();
        }
    });
}

$scope.edit_contact_errors = {};
$scope.loadingEditContact = {};

$scope.editContact = function(contact) {
    let index = contact.id;
    contact.copy = clone(contact);
    contact.copy.phones = contact.copy.phones.split(", ");
    $("#edit-contact" + index).collapse('toggle');
}

$scope.submitEditContact = function(contact) {
    $scope.loadingEditContact[contact.id] = true;
    $.ajax({
        type: 'PUT',
        url: "{{ route('customerUpdateContact') }}",
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        data: contact,
        success: function(response) {
            if (response.success) {
                let index = $scope.contacts.findIndex(el => el.id == response.data.id);
                $scope.contacts[index] = response.data;
                $("#edit-contact" + response.data.id).collapse('hide');
                $scope.edit_contact_errors[contact.id] = null;
                toastr.success(response.message);
            } else {
                $scope.edit_contact_errors[contact.id] = response.errors;
                toastr.warning(response.message);
            }
        },
        error: function(err) {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $scope.loadingEditContact[contact.id] = false;
            $scope.$applyAsync();
        }
    });
}

$(document).on('show.bs.collapse', '.edit-contact', function () {
    $("#edit-contact-row" + $(this).data('index')).removeClass('d-none');
})

$(document).on('hidden.bs.collapse', '.edit-contact', function () {
    $("#edit-contact-row" + $(this).data('index')).addClass('d-none');
})

$(document).on('focus', 'select.select2-modal-search-contact', function() {
    $(this).select2({
        dropdownParent: $('#searchContact .modal-content')
    }).select2('open');
})
