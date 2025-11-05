<script>
    class WrAssignTaskP12Work extends BaseChildClass {
        before(form) {
            this.no_set = [];
            this.roads = @json(\App\Model\Common\Road::getForSelect());
            this.types = @json(\App\Model\Common\TransportType::getForSelect());
            this.road_types = @json(\App\Model\Tech\MovingNormRoadType::getForAssignTask());
            this.rate_effort = 0;
        }

        after(form) {}

        onChange () {
            if (!this.road_id || !this.transport_type_id) return;
            let exist = this.road_types.find(val => val.road_id == this.road_id && val.transport_type_id == this.transport_type_id);
            if (exist) this.rate_effort = exist.rate_effort;
            else this.rate_effort = 0;

        }

        get submit_data() {
            return {
                employee_id: this.employee_id,
                employee_code: this.employee_code,
                employee_name: this.employee_name,
                road_id: this.road_id,
                transport_type_id: this.transport_type_id,
                rate_effort: this.rate_effort,
            }
        }
    }
</script>
