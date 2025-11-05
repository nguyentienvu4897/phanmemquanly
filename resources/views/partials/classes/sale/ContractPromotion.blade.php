<script>
    class ContractPromotion {
        constructor(product, contract) {
			this.no_set = ['avatar', 'full_avatar', 'price', 'sale_max_percent', 'warning_price_launch_date', 'total_amount', 'amount_after_sale', 'sale_amount', 'sale_percent'];
            this.quantity = 1;
            this.contract = contract;
            this.fancy_id = randomString();
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this._avatar = product.avatar;
                this._full_avatar = product.full_avatar;
                this.quantity = product.quantity || 1;
                this._price = product.price;
                this._sale_max_percent = product.sale_max_percent;
                this._warning_price_launch_date = product.warning_price_launch_date;
                this.gallery = product.product_galleries;
                this.image = product.image;
            }
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get quantity() {
            return this._quantity ? this._quantity.toLocaleString('en') : '';
        }
        set quantity(value) {
            this._quantity = parseNumberString(value);
        }

        get unit() {
            if (!this.unit_id || !this.units) return null;
            return this.units.find(val => val.unit_id == this.unit_id);
        }

        get price() {
            return 0;
            if (this.contract.mode == 'show') return this._price;
            else {
                if (!this.unit || !this.unit.prices) return 0;
                let price_type = this.unit.prices.find(val => val.price_type_id == this.contract.price_type) || {};
                return price_type.price || 0;
            }
        }

        get total_amount() {
            return (this.price || 0) * (this._quantity || 0);
        }

        get sale_percent() {
            return 100;
        }

        get sale_amount() {
            return this.total_amount;
        }

        get amount_after_sale() {
            return 0;
        }

        get submit_data() {
            return {
                product_id: this.product_id,
                quantity: this._quantity,
                price: this.price,
                total_amount: this.total_amount,
                unit_id: this.unit_id
            }
        }

        get fancy_gallery() {
            let result = '';
            result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${this.avatar}">
                                <img src="${this.avatar ?? '/images/noimage.png'}" class="fancybox" style="width: 50px"/>
                                </a>`;
            this.gallery.forEach((img) => {
                result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${img.url}"></a>`;
            })
            return result;
        }

        getAttribute() {
            if (!this.attribute_products || !this.attribute_products.length) return this.extend_attributes;
            var result = parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
            return result;
        }
    }
</script>
