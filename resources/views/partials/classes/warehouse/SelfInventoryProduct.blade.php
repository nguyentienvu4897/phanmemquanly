<script>
    class SelfInventoryProduct {
        constructor(object, parent) {
			this.no_set = ['positions'];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            this.positions = object.positions;
            if (this.parent.mode == 'create' && this.parent.mode == 'edit') {
                this.companyRentalQty();
            }
        }

        get positions() {
            return this._positions || [];
        }

        set positions(value) {
            this._positions = (value || []).map(val => new SelfInventoryProductPosition(val, this));
        }

        get rowspan() {
            return (this.positions.length + 1) + this.positions.reduce((acc, cur) => {
                return acc += cur.rowspan;
            }, 0);
        }

        companyRentalQty = () => {
            let results = [];
            this.positions.forEach (pos => {
                pos.details.forEach (detail => {
                    let exist = results.find(val => val.company_id == detail.company_id);
                    if (exist) {
                        exist.qty += detail.qty;
                    } else {
                        results.push({
                            company_id: detail.company_id,
                            company_code: detail.company.code,
                            qty: detail.qty
                        })
                    }
                })
            })
            this.company_rental_qtys = results;
        }

        get submit_data() {
            return {
                id: this.id,
                product_id: this.product_id,
                positions: this.positions.map(val => val.submit_data),
                company_rental_qtys: this.company_rental_qtys,
                qty: this.qty
            }
        }

        get data_to_get_stock() {
            return this.positions.reduce((acc, cur) => {
                return [...acc, ...cur.data_to_get_stock];
            }, [])
        }
    }
</script>
