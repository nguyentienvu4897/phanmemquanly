<script>
    class WarehouseImportArrangeDelivery extends BaseChildClass {
        before(form) {
			this.no_set = ['total_money'];
        }

        after(form) {
        }

        set arrange_type(value) {
            this._arrange_type = value;
        }

        get arrange_type() {
            return this._arrange_type;
        }

        set rent_type(value) {
            this._rent_type = value;
        }

        get rent_type() {
            return this._rent_type;
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get supplier_id() {
            return this._supplier_id;
        }

        set price(value) {
            this._price = value ?? 0;
        }

        get price() {
            return this._price ? this._price.toLocaleString('en') : 0;
        }

        set weight(value) {
            this._weight = value ?? 0;
        }

        get weight() {
            return this._weight ?? 0;
        }

        set vat(value) {
            this._vat = value ?? 0;
        }

        get vat() {
            return this._vat ?? 0;
        }

        get vat_price() {
            if (this._vat && this.total_money)
            {
                return (parseNumberString(this.total_money) * this._vat / 100).toLocaleString('en');
            }
            else
            {
                return 0;
            }
        }

        get after_total_money() {
            if (this._vat && this.total_money)
            {
                return (parseNumberString(this.total_money) + parseNumberString(this.total_money) * this._vat / 100).toLocaleString('en');
            }
            else if (this.total_money)
            {
                return this.total_money;
            }
            else
            {
                return 0;
            }
        }

        get total_money() {
            return this._weight ? (parseNumberString(this.price) * this._weight).toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
                id: this.id,
                rent_type: this.rent_type || null,
                arrange_type: this.arrange_type || null,
                supplier_id: this.supplier_id || null,
                account: this.account || null,
                cost_debt: this.cost_debt || null,
                work: this.work || null,
                weight: this._weight || 0,
                price: parseNumberString(this.price),
                total_money: parseNumberString(this.total_money),
                vat: this._vat || 0,
            }
        }
    }
</script>
