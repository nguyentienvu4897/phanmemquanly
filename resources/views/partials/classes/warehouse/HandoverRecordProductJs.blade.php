<script>
    class HandoverRecordProduct {

        constructor(product, parent) {
			this.no_set = ['avatar', 'full_avatar'];
            this.parent = parent;
            this.fancy_id = randomString();
            if (product) {
                this.calculated_promo = product.calculated_promo;
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this._avatar = product.avatar;
                this._full_avatar = product.full_avatar;
                this.quantity = product.qty || 1;
                this.gallery = product.product_galleries;
                this.sale_percent = product.sale_percent;
                this.selected = true;
            }
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get quantity() {
            return this._quantity || 0;
        }

        set quantity(value) {
            this._quantity = parseNumberString(value);
        }

        isSameWith(product) {
            return this.product_id === product.product_id && this.product_id != null && this.price === product.price && this.unit_id === product.unit_id;
        }

        isConflictWith(product) {
            return this.product_id === product.product_id && this.product_id != null && (this.price !== product.price || this.unit_id !== product.unit_id);
        }

        get submit_data() {
            return {
                avatar: this._avatar,
                brand_id: this.brand_id,
                brand_name: this.brand_name,
                code: this.code,
                model_id: this.model_id,
                model_name: this.model_name,
                product_id: this.product_id,
                product_name: this.product_name,
                quantity: this.quantity,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                selected: this.selected
            }
        }
    }
</script>
