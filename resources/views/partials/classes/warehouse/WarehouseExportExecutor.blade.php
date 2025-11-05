<script>
    class WarehouseExportExecutor  extends BaseChildClass {
        before(form) {
        }

        after(form) {
        }

        set employee_price(value) {
            this._employee_price = value ? parseNumberString(value) : 0;
        }

        get employee_price() {
            return this._employee_price ? this._employee_price.toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                id : this.id || 0,
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                employee_price: this._employee_price
            }
        }
    }
</script>
