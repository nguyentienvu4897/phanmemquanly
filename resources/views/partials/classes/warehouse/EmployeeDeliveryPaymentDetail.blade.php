<script>
    class EmployeeDeliveryPaymentDetail {
        constructor(object, parent) {
        	this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.need_payment = object.need_payment != null ? !!object.need_payment : true;
            this.approved = object.approved != null ? !!object.approved : true;
        }

        get activity() {
            return this.warehouse_export || this.warehouse_import;
        }

        get trip_details() {
            return this._trip_details || [];
        }

        set trip_details(value) {
            this._trip_details = (value || []).map(val => new EmployeeDeliveryPaymentDetailTrip(val, this));
        }

        get rowspan() {
            return this.trip_details.length + 1;
        }

        get payer_employee_amount() {
            return this.trip_details.reduce((acc, cur) => {
                return acc + Number(cur.payer_employee_amount);
            }, 0)
        }

        get payer_company_amount() {
            return this.trip_details.reduce((acc, cur) => {
                return acc + Number(cur.payer_company_amount);
            }, 0)
        }

        get approved_payer_employee_amount() {
            return this.trip_details.reduce((acc, cur) => {
                return acc + cur._approved_payer_employee_amount;
            }, 0)
        }

        get approved_payer_company_amount() {
            return this.trip_details.reduce((acc, cur) => {
                return acc + cur._approved_payer_company_amount;
            }, 0)
        }

        get submit_data() {
            return {
                warehouse_export_id: this.warehouse_export_id,
                warehouse_import_id: this.warehouse_import_id,
                need_payment: this.need_payment,
            }
        }

        get approve_data() {
            return {
                id: this.id,
                warehouse_export_id: this.warehouse_export_id,
                warehouse_import_id: this.warehouse_import_id,
                approved: this.approved,
                trip_details: this.trip_details.map(val => val.approve_data)
            }
        }
    }
</script>
