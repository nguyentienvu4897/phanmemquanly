<script>
    class ContractProductPromoGroupOption {
        constructor(object, parent) {
			this.no_set = [];
            this.parent = parent;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }

        getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.product.brand.name}</div>
            <div><b>Xuất xứ:</b> ${this.product.origin.name}</div>
            `;
            return result;
        }

        get need_export() {
            return this.promo_option_id == this.parent.selected_option;
        }

        get submit_data() {
            return {
                promo_option_id: this.promo_option_id,
                qty: this.qty
            }
        }
    }
</script>
