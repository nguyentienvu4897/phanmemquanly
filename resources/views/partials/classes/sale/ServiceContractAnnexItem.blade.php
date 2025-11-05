<script>
    class ServiceContractAnnexItem extends BaseChildClass {

        before(form) {
            this.no_set = [];
        }

        after(form) {
            if (!this.qty) {
                this.qty = 1;
            }
        }

        get contract_item() {
            if (!this.parent.contract || !this.parent.contract.items) return null;
            return this.parent.contract.items.find(val => val.service_id == this.service_id);
        }

		get contract_qty() {
			if (this.mode == 'show') return this._contract_qty;
            return this.contract_item ? this.contract_item.qty : '';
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
            return this.contract_item ? (this.contract_item.price - this.contract_item.value_discount) : 0;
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
				service_contract_item_id: (this.contract_item || {}).id,
				qty: this.qty,
				note: this.note
            }
        }
    }
</script>
