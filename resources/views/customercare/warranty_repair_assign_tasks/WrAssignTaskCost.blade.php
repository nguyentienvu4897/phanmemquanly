<script>
    class WrAssignTaskCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {}

        set cost_id(value) {
            this._cost_id = value;
        }

        get cost_id() {
            return this._cost_id;
        }

        set cost_name (value) {
            this._cost_name = value;
        }

        get cost_name() {
            if (this._cost_name) return this._cost_name;
            const COST_NAMES = {
                1: "Chi phí đi lại (phương tiện đi lại + ăn uống, ...)",
                2: "Chi phí lưu trú",
                3: "Chi phí làm thêm ngoài giờ, ngày nghỉ, lễ",
                4: "Chi phí khác",
                5: "Chi phí vận chuyển"
            }
            return COST_NAMES[this.cost_id];
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                total_price: this.total_price,
            }
        }
    }
</script>
