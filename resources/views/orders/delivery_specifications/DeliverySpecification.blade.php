<script>
    class DeliverySpecification extends BaseClass
    {
        before(form) {
            this.no_set = ['unit_name'];
            this.units = @json(\App\Model\Product\Unit::getForSelect());
        }

        after(form) {
        }

        get unit_name() {
            if (this.unit_id) {
                return this.units.find(val=> val.id == this.unit_id).name;
            }
        }

        get submit_data() {
            return {
                id: this.id,
                name: this.name,
                unit_name: this.unit_name,
                unit_id: this.unit_id,
            }
        }
    }
</script>
