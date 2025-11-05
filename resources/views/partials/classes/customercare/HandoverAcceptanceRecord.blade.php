<script>
    class HandoverAcceptanceRecord extends BaseClassWithFile {
        before() {
            this.set_on_contract = [
                'contract_code',
                'customer_id', 'customer_name', 'customer_address',
                'customer_mobile', 'customer_contact_name', 'contact_address', 'note',
                'customer_contact_phone', 'customer_short_name', 'identity_card_number',
                'employee_name','employee_id', 'department_name', 'handover_name', 'handover_phone', 'guarantee'
            ];

        }

        get contractable() {
            return this._contractable;
        }

        set contractable(value) {
            this._contractable = value || {};
            this.set_on_contract.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new HandoverAcceptanceRecordProduct(val, this));
        }

        autoFillFollowHandoverDate() {
            this.products.forEach(product => {
                product.serials.forEach(serial => {
                    serial.handover_date = this.date;
                });
            });
        }

        get submit_data() {
            let data =  {
                contractable_id: this.contractable_id,
                contractable_type: this.contractable_type,
                contract_code: this.contractable?.code || this.contract_code,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                identity_card_number: this.identity_card_number,
                customer_address: this.customer_address,
                customer_mobile: this.customer_mobile,
                handover_name: this.handover_name,
                handover_phone: this.handover_phone,
                employee_name: this.employee_name,
                employee_id: this.employee_id,
                department_name: this.department_name,
                date: this.date,
                technical_staff_id: this.technical_staff_id,
                note: this.note,
                delete_attachments: this.delete_attachments,
                products: this.products.map(val => val.submit_data) || [],
                old_attachments: this.attachments
            }

            data = jsonToFormData(data);
            if (this.addition_attachments) {
                this.addition_attachments.forEach((a, ia) => {
                    if (a.submit_data) data.append(`attachments[${ia}]`, a.submit_data);
                })
            }
            return data;
        }
    }
</script>
