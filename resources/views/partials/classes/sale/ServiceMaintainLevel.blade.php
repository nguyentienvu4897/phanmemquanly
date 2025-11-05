<script>
    class ServiceMaintainLevel extends BaseChildClass {

        before(form) {
            this.no_set = ['quota_work'];
            this.note_maintenance_ids = []
            this.level_id = '';
            this.key_word = '';
        }

        after(form) {
            this.quota_work = form.quota_work
            this.const_benefit_coefficient = form.benefit_coefficient
            if (!form.prime_cost) {
                this.prime_cost = this.quota_work * this.parent.parent.company_work_price * this._benefit_coefficient;
            }
        }

        get quota_work() {
            return this._quota_work;
        }

        set quota_work(value) {
            this._quota_work = value
        }

        get benefit_coefficient() {
            return this._benefit_coefficient;
        }

        set benefit_coefficient(value) {
            this._benefit_coefficient = value
        }

        get level_name() {
            const level = this.scope.levelsMaintain.find(l => l.id == this.level_id)
            return level ? level.name : ''
        }

        get prime_cost() {
            let price = this.parent.parent.company_work_price * this._quota_work * this._benefit_coefficient;
            return price ? price.toLocaleString('en') : 0;
        }

        set prime_cost(value) {
            this._prime_cost = parseNumberString(value);
        }

        // giá công thức recipe_cost
        get recipe_cost() {
            let price = this._prime_cost * this.parent.parent.coefficient_cost_price_service;
            return price ? price.toLocaleString('en') : 0;
        }

        set recipe_cost(value) {
            this._recipe_cost = parseNumberString(value);
        }

        // giá bán cơ sở base_price
        get base_price() {
            return this._base_price ? this._base_price.toLocaleString('en') : 0;
        }

        set base_price(value) {
            this._base_price = parseNumberString(value);
        }

        changeQuotaWork(val) {
            this.prime_cost = val * this.parent.parent.company_work_price * this._benefit_coefficient;
            this.recipe_cost = this.base_price = this._prime_cost * this.parent.parent.coefficient_cost_price_service;
        }

        changeBenefitCoefficient(val) {
            this.prime_cost = val * this.parent.parent.company_work_price * this._quota_work;
            this.recipe_cost = this._prime_cost * this.parent.parent.coefficient_cost_price_service;
            if (Number(this.const_benefit_coefficient) != Number(val) || !this.base_price) {
                this.base_price = this.recipe_cost;
            }
        }

        get submit_data() {
            return {
                note_maintenance_ids: this.note_maintenance_ids,
                level_id: this.level_id,
                quota_work: this.quota_work,
                benefit_coefficient: this._benefit_coefficient,
                key_word: this.key_word,
                base_price: this._base_price
            }
        }
    }
</script>
