<script>
    class WrAccountingServiceRequest extends BaseClass {
        before (form) {
            this.no_set = ['total_service', 'total_cost'];
            this.services = [];
        }

        after (form) {
            if (this.mode == 'create') {
                this.calculateCosts();
            }
        }

        cost_name (cost_id) {
            const COST_NAMES = {
                1: "Chi phí đi lại (phương tiện đi lại + ăn uống, ...)",
                2: "Chi phí lưu trú",
                3: "Chi phí làm thêm ngoài giờ, ngày nghỉ, lễ",
                4: "Chi phí khác",
                5: "Chi phí vận chuyển"
            }
            return COST_NAMES[cost_id];
        }

        calculateCosts () {
            let self = this;
            let costs = [];
            this.costs.forEach(cost => {
                cost.cost_name = self.cost_name(cost.cost_id),
                cost.price = cost.repair_price,
                cost.price_extra = cost.repair_price_extra,
                cost.price_after_extra = Number(cost.repair_price) + Number(cost.repair_price_extra),
                cost.discount_value = cost.discount_value_repair,
                cost.price_after_discount = Number(cost.repair_price) + Number(cost.repair_price_extra) - Number(cost.discount_value_repair)
            })
        }

        get delivery_costs () {
            return this.costs.filter(val => val.cost_id == 5 );
        }

        get other_costs () {
            return this.costs.filter(val => val.cost_id != 5);
        }

        get total_cost () {
            let price_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0);
            let price_extra_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_extra || 0);
            }, 0);
            let price_after_extra_deli= this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_extra || 0);
            }, 0);
            let discount_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.discount_value || 0);
            }, 0);
            let price_after_discount_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_discount || 0);
            }, 0);
            let vat_cost_deli = price_after_extra_deli * this.vat_percent / 100;

            let price_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0);
            let price_extra_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_extra || 0);
            }, 0);
            let price_after_extra_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_extra || 0);
            }, 0);
            let discount_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.discount_value || 0);
            }, 0);
            let price_after_discount_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_discount || 0);
            }, 0);
            let vat_cost_other = price_after_extra_other * this.vat_percent / 100;
            return {
                delivery_cost: {
                    price: price_deli,
                    price_extra: price_extra_deli,
                    price_after_extra: price_after_extra_deli,
                    discount: discount_deli,
                    price_after_discount: price_after_discount_deli,
                    vat_cost: vat_cost_deli,
                    price_after_vat: price_after_extra_deli + vat_cost_deli
                },
                other_cost: {
                    price: price_other,
                    price_extra: price_extra_other,
                    price_after_extra: price_after_extra_other,
                    discount: discount_other,
                    price_after_discount: price_after_discount_other,
                    vat_cost: vat_cost_other,
                    price_after_vat: price_after_extra_other + vat_cost_other
                }
            }
        }

        get submit_data () {
            return {
                wr_service_contract_id: this.wr_service_contract_id,
                wr_service_contract_code: this.wr_service_contract_code,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                services: this.services,
                costs: this.costs,
                total_service: this.total_service,
                total_cost: this.total_cost,
                comment: this.comment
            }
        }
    }
</script>
