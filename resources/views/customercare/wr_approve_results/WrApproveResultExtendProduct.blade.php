<script>
    class WrApproveResultExtendProduct extends WrAssignTaskExtendProduct {
        set services(value) {
            this._services = (value || []).map(val => new WrApproveResultExtendProductService(val, this));
            this.add_serial = this.serial ? 0 : 1;
        }

        get services() {
            return this._services;
        }

        get submit_data () {
            return {
                ...super.submit_data,
                serial_old: this.serial_old
            }
        }
    }
</script>
