@include('partials.classes.sale.SupplierPickUpAddress')
<script>
    class Supplier {
        constructor(supplier) {
			this.no_set = ['code', 'gara_name', 'customer_groups'];
            if (supplier) {
                for (let key in supplier) {
                    this[key] = supplier[key];
                }
                this.mobile = supplier.mobile;
                if (supplier.type == 1) this.phones = supplier.mobile.split(',').map(val => val.trim());
                if (this.pick_up_addresses.length == 0) {
                    this.pick_up_addresses.push(new SupplierPickUpAddress({}, this));
                    console.log(this.pick_up_addresses);
                }

            }
        }

        setDataFromCustomer(customer) {
            this.type = customer.customer_type;
            this.groups = customer.customer_groups.map(group => group.id);
            this.mobile = customer.mobile;
            if (customer.customer_type == 1) this.phones = customer.mobile.split(',').map(val => val.trim());
            for (let key in customer) {
                this[key] = customer[key];
            }
        }

        get type() {
            return this._type;
        }

        set type(value) {
            this.mobile = '';
            this.phones = [''];
            this._type = value;
        }

        get supplier_banks() {
            return this._supplier_banks;
        }

        set supplier_banks(value) {
            value = value || [];
            this.main_banks = value.filter(val => !!Number(val.is_main));
            this.middle_banks = value.filter(val => !Number(val.is_main));
        }

        set pick_up_addresses(value) {
            this._pick_up_addresses = (value || []).map(val => new SupplierPickUpAddress(val, this));
        }

        get pick_up_addresses() {
            return this._pick_up_addresses || [];
        }

        addPickUpAddress() {
            this._pick_up_addresses.push({});
        }

        removePickUpAddress(index) {
            this._pick_up_addresses.splice(index,  1);
        }

        get is_customer() {
            return this._is_customer;
        }

        set is_customer(value) {
            this._is_customer = !!value;
        }

        get submit_data() {
            return {
                ...this,
                type: this.type,
                is_customer: this._is_customer,
                pick_up_addresses: this.pick_up_addresses.map(val => new SupplierPickUpAddress(val, this))
            };
        }

        addPhone() {
            this.phones.push('');
        }

        removePhone(index) {
            this.phones.splice(index, 1);
        }

        addContact() {
            if (!this.contacts) this.contacts = [];
            this.contacts.push({phones: [""]});
        };

        removeContact(index) {
            this.contacts.splice(index, 1);
        };

        addMainBank() {
            if (!this.main_banks) this.main_banks = [];
            this.main_banks.push({});
        }

        removeMainBank(index) {
            this.main_banks.splice(index, 1);
        }

        addMiddleBank() {
            if (!this.middle_banks) this.middle_banks = [];
            this.middle_banks.push({});
        }

        removeMiddleBank(index) {
            this.middle_banks.splice(index, 1);
        }

        addDeputy() {
            if (!this.deputies) this.deputies = [];
            this.deputies.push({
                name: "",
                role: ""
            });
        }

        removeDeputy(index) {
            this.deputies.splice(index, 1);
        }

        hasGroup(group) {
            return this.groups && this.groups.find(val => val == group);
        }

        get rowSpanPickUpAddress() {
            return this.pick_up_addresses.length + 1;
        }
    }
</script>
