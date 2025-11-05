@include('partials.classes.sale.ServiceMaintainLevel');
<script>
    class ServiceMaintain extends BaseChildClass {

        before(form) {
            this.name = '';
            this.unit_id = '';
            this.quantity = '';
        }

        after(form) {
            this.levels = this.levels ? this.levels.map(val => new ServiceMaintainLevel(val, this)) : [];
        }

        addLevel() {
            this.levels.push(new ServiceMaintainLevel({}, this))
        }

        removeLevel(index) {
            this.levels.splice(index, 1);
        }

        updateLevelId(index, value) {
            this.levels[index].level_id = value;
        }


        get submit_data() {

            return {
                name: this.name,
                unit_id: this.unit_id,
                quantity: this.quantity,
				levels: this.levels.map(lv => lv.submit_data),
            }
        }
    }
</script>
