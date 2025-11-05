<script>
    class DeliveryPaymentRequestDetailActivity {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        get activity() {
            return this.warehouse_export || this.warehouse_import;
        }

        get requester() {
            if (this.warehouse_export) {
                if (this.warehouse_export.warehouse_export_request && this.warehouse_export.warehouse_export_request.product_export_request) {
                    return this.warehouse_export.warehouse_export_request.product_export_request.employee_create.info.fullname;
                }
            } else {
                if (this.warehouse_import.warehouse_import_request && this.warehouse_import.warehouse_import_request.product_import_request) {
                    return this.warehouse_import.warehouse_import_request.product_import_request.employee_create.info.fullname;
                }
            }
            return '';
        }
    }
</script>
