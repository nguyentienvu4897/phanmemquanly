<script>
    class WrImportResultCost extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
            this.is_completed = !!this.is_completed;
        }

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

        get price() {
            if (this.price_dot) return !isUndefined(this._price) ? this._price.toLocaleString('en') + this.price_dot : 0;
            return !isUndefined(this._price) ? this._price.toLocaleString('en') : 0;
        }

        set price(value) {
            let match_dot = (value || '').toString().match(/\.0*$/);
            this.price_dot = match_dot ? match_dot[0] : null;
            this._price = roundNumber(parseNumberString(value), 2);
        }

        set rate_effort(value) {
            this._rate_effort = value;
        }

        get rate_effort() {
            if (!this.is_completed) return 0;
            return this._rate_effort;
        }

        get submit_data() {
            return {
                cost_id: this.cost_id,
                cost_name: this.cost_name,
                price: this._price || 0,
                note: this.note,
                rate_effort: this.rate_effort || 0,
                is_completed: this.is_completed ? 1 : 0
            }
        }
    }
</script>
