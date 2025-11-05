<script>
    class BusinessTargetDepartmentGroupDepartment {
        constructor(form, parent) {
			this.parent = parent;
            if (form) {
                for (let key in form) {
                    this[key] = form[key];
                }
            }
        }

        get corporate_product_customer_number() {
           return this.parent.calculartor(this.id, 'corporate_product_customer_number');
        }

        get corporate_product_quantity_value() {
            return this.parent.calculartor(this.id, 'corporate_product_quantity_value');
        }

        get corporate_service_customer_number() {
            return this.parent.calculartor(this.id, 'corporate_service_customer_number');
        }

        get corporate_service_quantity_value() {
            return this.parent.calculartor(this.id, 'corporate_service_quantity_value');
        }

        get external_product_customer_number() {
            return this.parent.calculartor(this.id, 'external_product_customer_number');
        }

        get external_product_quantity_value() {
            return this.parent.calculartor(this.id, 'external_product_quantity_value');
        }

        get external_service_customer_number() {
            return this.parent.calculartor(this.id, 'external_service_customer_number');
        }

        get external_service_quantity_value() {
            return this.parent.calculartor(this.id, 'external_service_quantity_value');
        }

        get total_product_customer_number() {
            let number = parseNumberString(this.corporate_product_customer_number) + parseNumberString(this.external_product_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get total_product_quantity_value() {
            let number = parseNumberString(this.corporate_product_quantity_value) + parseNumberString(this.external_product_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get total_service_customer_number() {
            let number = parseNumberString(this.corporate_service_customer_number) + parseNumberString(this.external_service_customer_number);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get total_service_quantity_value() {
            let number = parseNumberString(this.corporate_service_quantity_value) + parseNumberString(this.external_service_quantity_value);
            return number ? roundNumber(number).toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                customer_id: (this.changeInput == true) ? this.customer_fullname : this.customer_id,
                customer_name: this.customer_name || null,
                customer_code: this.customer_code || null,
                customer_fullname: this.customer_fullname || null,
                order_quantity: roundNumber(this.order_quantity) || '',
                order_quantity_value: roundNumber(this.order_quantity_value) || '',
                standard_sale: roundNumber(this.standard_sale) || '',
                service_quantity: roundNumber(this.service_quantity) || '',
                service_quantity_value: roundNumber(this.service_quantity_value) || '',
                service_standard_sale: roundNumber(this.service_standard_sale) || '',
                settlement_standard_value: roundNumber(this.settlement_standard_value) || '',
                type_code: this.type_code,
                customer_contact: this.customer_contact,
                change_input: this.changeInput || false
            }
        }
    }
</script>
