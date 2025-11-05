<script>
    class InsurancePrincipleContract {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = [];
            this.no_clear = [
                'no_set', 'no_clear', 'scope', 'mode'
            ];
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            this.contacts = [];
            this.deputies = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get note() {
            return this._note;
        }

        set note(value) {
            this._note = value;
        }
        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get customer() {
            return this._customer || [];
        }

        set customer(value) {
            this._customer = value;
        }

        get supplier_id() {
            return this._supplier_id;
        }

        set supplier_id(value) {
            if (value) {
                let supplier = this.customer.find(i => i.id === parseInt(value));
                if (supplier) {
                    this.customer_mobile = supplier.mobile;
                    this.tax_code = supplier.tax_code;
                    this.bank_province_id = supplier.bank_province_id;
                    this.bank_branch = supplier.bank_branch;
                    this.account_number = supplier.account_number;
                    this.account_name = supplier.account_name;
                    this.contacts = supplier.contacts;
                    if (supplier.contacts.length  == 1) {
                        this.customer_contact_id = supplier.contacts.length  > 0 ? supplier.contacts[0].id : '';
                        this.customer_contact_name = supplier.contacts.length  > 0 ? supplier.contacts[0].fullname : '';
                        this.customer_contact_phone = supplier.contacts.length  > 0 ? supplier.contacts[0].phones : '';
                        this.customer_contact_email = supplier.contacts.length  > 0 ? supplier.contacts[0].email : '';
                    } else {
                        this.customer_contact_id = '';
                        this.customer_contact_name = '';
                        this.customer_contact_phone = '';
                        this.customer_contact_email = '';
                    }
                    this.bank_name = supplier.bank_name;
                    this.business_address = supplier.address;
                    this.deputies = supplier.deputies;
                    if (supplier.deputies.length  == 1) {
                        this.customer_agent_name = supplier.deputies.length  > 0 ? supplier.deputies[0].name : '';
                        this.customer_agent_id = supplier.deputies.length  > 0 ? supplier.deputies[0].id : '';
                        this.customer_agent_position = supplier.deputies.length  > 0 ? supplier.deputies[0].role : '';
                    } else {
                        this.customer_agent_name = '';
                        this.customer_agent_id = '';
                        this.customer_agent_position = '';
                    }
                    setTimeout(() => {
                        $('.select2').trigger('change');
                    });
                }
            }
            this._supplier_id = value;
        }

        get customer_contact_id() {
            return this._customer_contact_id;
        }

        set customer_contact_id(value) {
            this._customer_contact_id = value;
        }

        get customer_agent_id() {
            return this._customer_agent_id;
        }

        set customer_agent_id(value) {
            this._customer_agent_id = value;
        }

        changeCustomerAgent = () => {
            let self = this;
            let deputies = this.deputies.find(i => i.id === parseInt(self.customer_agent_id));
            if (deputies) {
                this.customer_agent_name = deputies.name;
                this.customer_agent_position = deputies.role;
            } else {
                this.customer_agent_name = '';
                this.customer_agent_position = '';
            }
        }

        changeCustomerContact = () => {
            let self = this;
            let contacts = this.contacts.find(i => i.id === parseInt(self.customer_contact_id));
            if (contacts) {
                this.customer_contact_name = contacts.fullname;
                this.customer_contact_phone = contacts.phones;
                this.customer_contact_email = contacts.email;
            } else {
                this.customer_contact_name = '';
                this.customer_contact_phone = '';
                this.customer_contact_email = '';
            }
        }

        get submit_data() {
            return {
                code_input: this.code_input,
                premium_rate: this.premium_rate,
                contract_signing_date: this.contract_signing_date,
                note: this.note,
                supplier_id: this.supplier_id,
                account_number: this.account_number,
                tax_code: this.tax_code,
                account_name: this.account_name,
                business_address: this.business_address,
                bank_name: this.bank_name,
                customer_mobile: this.customer_mobile,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                customer_contact_id: this.customer_contact_id,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phone: this.customer_contact_phone,
                customer_contact_email: this.customer_contact_email,
                customer_agent_id: this.customer_agent_id,
                customer_agent_name: this.customer_agent_name,
                customer_agent_position: this.customer_agent_position
            }
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').val('').trigger('change');
        }
    }
</script>
