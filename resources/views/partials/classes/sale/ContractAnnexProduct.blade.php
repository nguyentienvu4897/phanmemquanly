<script>
    class ContractAnnexProduct extends BaseChildClass {

        before(form) {
            this.no_set = [];

        }

        after(form) {
            if (!this.qty) {
                this.qty = 1;
            }
        }

        get contract_product() {
            if (!this.parent.contract || !this.parent.contract.final_products) return null;
            return this.parent.contract.final_products.find(val => val.product_id == this.product_id);
        }

        get unit_name() {
			if (this.mode == 'show') return this._unit_name;
            return this.contract_product ? this.contract_product.unit_name : '';
        }

		set unit_name(value) {
            this._unit_name = value;
        }

		get contract_qty() {
			if (this.mode == 'show') return this._contract_qty;
            return this.contract_product ? this.contract_product.quantity : '';
        }

		set contract_qty(value) {
            this._contract_qty = Number(value);
        }

        get qty() {
            return this._qty;
        }

        set qty(value) {
            this._qty = Number(value);
            if (this._qty > (this.contract_qty || 0)) this._qty = (this.contract_qty || 0);
        }

		get price() {
			if (this.mode == 'show') return this._price;
            return this.contract_product ? Math.round(+this.contract_product.price + +this.contract_product.extra_cost / +this.contract_product.root_quantity) : '';
        }

        set price(value) {
            this._price = Number(value);
        }

        get total_decrease() {
            if (this.mode == 'show') return this._total_decrease;
            return this.qty * this.price;
        }

        set total_decrease(value) {
            this._total_decrease = Number(value);
        }

        get submit_data() {
            return {
				contract_product_id: (this.contract_product || {}).id,
				qty: this.qty,
				note: this.note
            }
        }
    }
</script>
