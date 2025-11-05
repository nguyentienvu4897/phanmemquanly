<script>
    class ProductImportRequestDetail {
        constructor(object, parent) {
			this.no_set = [
                'environment_tax', 'inland_cost', 'total_inland_cost', 'amount_price_buy', 'amount_price_buy_approve',
                'vat_cost'
            ];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if (this.is_settlement && !this._price_buy) {
                this._price_buy = this.price_after_extra;
            }

            if (this.is_settlement && (this.parent.status == 10 || this.parent.status == 11) && !this._price_buy_approve) {
                this._price_buy_approve = this._price_buy;
            }
        }

        get qty() {
            if (this.parent.tab_products.length > 0 && this.parent.mode !== 'show') {
                const products = this.parent.tab_products.filter(p => this.product_id == p.product_id && this.unit_id == p.unit_id && p.need_export)
                return products.reduce((accumulator, value) => {
                    return accumulator + value._qty || 0;
                }, 0);
            } else {
                return this._qty || 0;
            }
        }

        set qty(value) {
            value = Number(value);
            if (value < 0) value = 0;
            if (this.parent.type == 15) {
                if (value > this.arrived_qty) value = this.arrived_qty;
            }
            this._qty = value;
            this.parent.calculateProducts();
        }

        get buy_contract2_id() {
            return this.order_detail ? this.order_detail.buy_contract2_id : null;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_coefficient() {
            if (this.parent.mode == 'show') return this._unit_coefficient;
            if (!this.unit) return 1;
            return Number(this.unit.unit_coefficient);
        }

        set unit_coefficient(value) {
            this._unit_coefficient = Number(value);
            this.parent.calculateProducts();
        }

        get display_exported_qty() {
            return roundNumber(this.base_exported_qty / this.unit_coefficient, 2);
        }

        get display_returned_qty() {
            return roundNumber(this.borrow_returned_qty / this.unit_coefficient, 2);
        }

        get borrow_invalid() {
            return this.display_exported_qty - this.display_returned_qty < this.qty;
        }

        get exported_qty() {
            if (this.parent.tab_products?.length) {
                let tab_products = this.parent.tab_products || []
                let products = tab_products.filter(p => p.product_id == this.product_id && p.unit_id == this.unit_id)
                return products.reduce((accumulator, value) => {
                    return accumulator + Number(value.exported_qty || 0);
                }, 0);
            }
            return this._exported_qty;
        }

        set exported_qty(value) {
            value = Number(value);
            this._exported_qty = value;
        }

        get borrow_sell_invalid() {
            return this.exported_qty - this.returned_qty < this.qty;
        }

        get import_tax_percent() {
            if (this.parent.mode == 'show') return Number(this._import_tax_percent || 0);
            return Number((this.product || {}).import_tax || 0);
        }

        set import_tax_percent(value) {
            this._import_tax_percent = Number(value);
            this.parent.calculateProducts();
        }

        get exchanged_price() {
            let price = this.supplier_price;
            if (!this.parent.is_foreign_currency) return roundNumber(Number(price || 0), 2);
            return roundNumber(Number(price || 0) * (this.parent._exchange_rate || 0), 2);
        }

        get total_price() {
            let price = this.supplier_price;
            return roundNumber(this.qty * Number(price || 0), 2);
        }

        get total_exchanged_price() {
            return roundNumber((this._qty || 0) * this.exchanged_price, 2);
        }

        get total_exchanged_price_with_supplier() {
            return this.total_exchanged_price + this.supplier_allocation;
        }

        get foreign_allocation() {
            return roundNumber(this.parent.each_foreign_allocation * this.total_exchanged_price, 2);
        }

        get foreign_allocation_with_tax() {
            return roundNumber(this.parent.each_foreign_allocation_with_tax * this.total_exchanged_price_with_supplier, 2);
        }

        get foreign_allocation_without_tax() {
            return roundNumber(this.parent.each_foreign_allocation_without_tax * this.total_exchanged_price_with_supplier, 2);
        }

        get contract_cost() {
            return this.parent.contract_costs.find(val => val.buy_contract2_id == this.order_detail.buy_contract2_id);
        }

        get supplier_allocation() {
            // if (this.parent.type == 11) return roundNumber(this.contract_cost.each_supplier_allocation * this.total_exchanged_price, 2);
            return roundNumber(this.parent.each_supplier_allocation * this.total_exchanged_price, 2);
        }

        get total_price_for_tax() {
            if (this.parent.type == 11) return roundNumber(this.total_exchanged_price + this.foreign_allocation_with_tax + this.supplier_allocation, 2);
            return roundNumber(this.total_exchanged_price + this.foreign_allocation + this.supplier_allocation, 2);
        }

        get import_tax() {
            if (this.parent.mode == 'show') return this._import_tax;
            return roundNumber(this.total_price_for_tax * this.import_tax_percent / 100, 2);
        }

        set import_tax(value) {
            this._import_tax = value;
            this.parent.calculateProducts();
        }

        get recipe_import_tax() {
            return roundNumber(this.total_price_for_tax * this.import_tax_percent / 100, 2);
        }

        get environment_tax_coefficient() {
            return this._environment_tax_coefficient;
        }

        set environment_tax_coefficient(value) {
            this._environment_tax_coefficient = Number(value);
            this.parent.calculateProducts();
        }

        get need_environment_tax() {
            return this._need_environment_tax;
        }

        set need_environment_tax(value) {
            this._need_environment_tax = !!Number(value);
            this.parent.calculateProducts();
        }

        get environment_tax() {
            return this.need_environment_tax ? this.qty * this.unit_coefficient * this.environment_tax_coefficient * this.parent.environment_tax : 0;
        }

        get total_amount_allocated() {
            return this.qty * (this.allocated_price || 0)
        }

        get total_inland_cost () {
            return this.total_exchanged_price / this.parent.sum_amount * this.parent.sum_inland_cost_before_vat;
        }

        get inland_cost () {
            return this.total_inland_cost / this.qty;
        }

        get is_settlement () {
            return this.parent?.product_export_request?.settlement || this.parent?.borrow_sell_request?.settlement;
        }

        get discount_price() {
            if (this.parent.product_export_request?.contract?.type == 3 || this.parent?.contract?.type == 3 || this.is_settlement && this.parent?.contract ) {
                return Number(this.price) - Number(this.allocated_price);
            } else {
                return this.price_after_extra - Number(this.allocated_price) - Number(this.rebate_price || 0);
            }
        }

        get price_after_extra() {
            if (this.parent?.product_export_request?.contract?.type == 3 || this.parent?.contract?.type == 3 || this.is_settlement && this.parent?.contract) {
                return Number(this.allocated_price)
            } else {
                return Number(this.price) + Number(this.extra_price);
            }
        }

        get total_amount_after_extra () {
            return this.price_after_extra * this.qty;
        }

        set price_buy (value){
            this._price_buy = value ? parseNumberString(value) : 0;
            if (this._price_buy > this.price_after_extra) {
                this._price_buy = this.price_after_extra;
            }
        }

        get price_buy () {
            return this._price_buy ? roundNumber(this._price_buy).toLocaleString('en') : 0;
        }

        get amount_price_buy () {
            return this._price_buy * this.qty;
        }

        set price_buy_approve (value) {
            this._price_buy_approve = value ? parseNumberString(value) : 0;
            if (this._price_buy_approve > this.price_after_extra) {
                this._price_buy_approve = this.price_after_extra;
            }
        }

        get price_buy_approve () {
            return this._price_buy_approve ? roundNumber(this._price_buy_approve).toLocaleString('en') : 0;
        }

        get amount_price_buy_approve () {
            return this._price_buy_approve * this.qty;
        }

        set vat_cost (value) {
            this._vat_cost = value;
        }

        get vat_cost () {
            if (this.parent.type == 15 || this.parent.type == 2 || this.parent.type == 16) {
                return this.total_exchanged_price * (this.vat_percent || 0) / 100;
            }

            return this._vat_cost;
        }

        get submit_data() {
            return {
                product_export_request_detail_id: this.product_export_request_detail_id,
                borrow_sell_request_product_id: this.borrow_sell_request_product_id,
                detail_type: this.detail_type || 1,
                product_id: this.product_id,
                unit_id: this.unit_id,
                qty: this.qty,
                arrived_qty: this.arrived_qty || 0,
                supplier_allocation: this.supplier_allocation,
                foreign_allocation: this.foreign_allocation,
                import_tax: this.import_tax,
                import_tax_percent: this.import_tax_percent,
                inland_notify_detail_id: this.inland_notify_detail_id,
                rule_inland_notify_detail_id: this.rule_inland_notify_detail_id,
                ztec_manufacture_requirement_product_id: this.ztec_manufacture_requirement_product_id,
                allocated_price: this.allocated_price,
                rebate_price: this.rebate_price,
                price: this.price,
                extra_price: this.extra_price,
                supplier_price: this.supplier_price,
                inland_cost: this.inland_cost || null,
                total_inland_cost: this.total_inland_cost || null,
                price_buy: this._price_buy || null,
                amount_price_buy: this.amount_price_buy || null,
                price_buy_approve: this._price_buy_approve || null,
                amount_price_buy_approve: this.amount_price_buy_approve | null,
                vat_percent: this.vat_percent,
                details: this.details || []
            }
        }
    }
</script>
