<script>
    class ContractAdditionAnnexProduct extends BaseChildClass {

        before(form) {
            this.no_set = ['total_amount', 'amount_after_extra', 'unit_coefficient'];
            this.qty = 1;
        }

        after(form) {
			if (!this.unit_id && this.units && this.units.length) this.unit_id = this.units[0].unit_id;
        }

		get quantity() {
            return this._quantity || 0;
        }

        set quantity(value) {
            this._quantity = parseNumberString(value);
        }

		get unit_id() {
            return this._unit_id;
        }

        set unit_id(value) {
            this._unit_id = value;
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get unit_name() {
            return this.unit ? this.unit.name : this._unit_name;
        }

        set unit_name(value) {
            this._unit_name = value;
        }

        get unit_coefficient() {
            return this.unit ? Number(this.unit.unit_coefficient) : 1;
        }

		get price() {
            if (this.mode === 'show') return this._price;
            else {
                let parent_contract_type = parseInt(this.parent.parent_contract.type);
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.parent.price_type) || {};
                let price = (price_type.price || 0);
                if((parent_contract_type === 4 || parent_contract_type === 5) && this.rate_liquidation) {
                    return (price * (100 - this.rate_liquidation)) / 100;
                } else {
                    return price;
                }
            }
        }

		set price(value) {
			this._price = Number(value);
		}

        get total_amount() {
            return (this.price || 0) * (this._quantity || 0);
        }

        get extra_cost() {
            return this._extra_cost ? this._extra_cost.toLocaleString('en') : 0;
        }
        set extra_cost(value) {
            value = parseNumberString(value);
            this._extra_cost = roundNumber(parseNumberString(value), 2);
        }

        get amount_after_extra() {
            return this.total_amount + (this._extra_cost || 0);
        }

		getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.brand_name || this.brand.name}</div>
            <div><b>Xuất xứ:</b> ${this.origin_name || this.origin.name}</div>
            `;
            if (!this.attribute_products || !this.attribute_products.length) return result + (this.extend_attributes || '');
            result = result + parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
            return result;
        }

        get submit_data() {
            return {
                product_attributes: this.attribute_products,
                note: this.note,
                product_id: this.product_id,
				unit_id: this.unit_id,
                quantity: this.quantity,
                price: this.price,
                total_amount: this.total_amount,
                extra_cost: this._extra_cost || 0,
            }
        }
    }
</script>
