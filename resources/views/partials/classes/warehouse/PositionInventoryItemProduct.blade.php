<script>
    class PositionInventoryItemProduct {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
            if ((this.parent.parent.mode == 'create' || this.parent.parent.mode == 'edit') && this.parent.parent.is_filtered) {
                this.groupCompany();
            }
        }

        groupCompany = () => {
            let companies = [];
            this.details.forEach (function (detail) {
                let exist = companies.find(com => com.company_id == detail.company_id);
                if (exist) {
                    exist.details.push(detail);
                    exist.qty += Number(detail.qty);
                } else {
                    companies.push({
                        company_id: detail.company_id,
                        company_code: detail.company.code,
                        qty: Number(detail.qty),
                        details: [detail]
                    })
                }
            })
            this.companies = companies;
        }

        set companies(value) {
            this._companies = (value || []).map(val => new PositionInventoryItemProductCompany(val, this));
        }

        get companies () {
            return this._companies || [];
        }

        get unit_base () {
            return this.product.units.find(val => val.is_base == 1);
        }

        get rowspan() {
            return (this.companies.length + 1) + this.companies.reduce((acc, cur) => {
                return acc + cur.rowspan
            }, 0);
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                qty: this.qty,
                companies: this.companies.map(val => val.submit_data)
            }
        }
    }
</script>
