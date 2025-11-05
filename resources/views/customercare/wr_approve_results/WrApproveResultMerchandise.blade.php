<script>
    class WrApproveResultMerchandise extends WrAssignTaskMerchandise {

        before(form) {
            this.no_set = ['department_reimport_qty'];
        }

        set export_warehouse_qty(value) {
            this._export_warehouse_qty = Number(value);
        }

        get export_warehouse_qty() {
            return this._export_warehouse_qty || 0;
        }

        get department_reimport_qty () {
            return (this.export_warehouse_qty || 0) - (this.delivery_staff_qty || 0)
        }

        get submit_data () {
            return {
                ...super.submit_data,
                export_warehouse_qty: this.export_warehouse_qty,
                delivery_staff_qty: this.delivery_staff_qty,
                delivery_customer_qty: this.delivery_customer_qty,
                staff_reimport_qty: this.staff_reimport_qty,
                department_reimport_qty: this.department_reimport_qty
            }
        }

    }
</script>
