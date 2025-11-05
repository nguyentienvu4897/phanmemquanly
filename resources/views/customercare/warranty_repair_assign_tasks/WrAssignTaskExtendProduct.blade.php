@include('customercare.warranty_repair_assign_tasks.WrAssignTaskExtendProductService')
<script>
    class WrAssignTaskExtendProduct extends BaseChildClass {
        before(form) {

        }

        after(form) {}

        set services(value) {
            this._services = (value || []).map(val => new WrAssignTaskExtendProductService(val, this));
        }

        get services() {
            return this._services;
        }

        set model_name (value) {
            this._model_name = value;
        }

        get model_name () {
            return this._model_name || this.product.model.name;
        }

        set product_code (value) {
            this._product_code = value;
        }

        get product_code () {
            return this._product_code || this.product?.code;
        }


        get submit_data() {
            return {
                product_name: this.product_name,
                product_id: this.product_id,
                product_code: this.product_code,
                model_id: this.model_id,
                model_name: this.model_name,
                type: this.type,
                serial_id: this.serial_id,
                serial: this.serial,
                serial_old: this.serial_old,
                services: this.services.map(val => val.submit_data)
            }
        }
    }
</script>
