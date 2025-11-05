<script>
    class RuleContractProduct {
        constructor(product) {
        	this.no_set = ['avatar', 'full_avatar', 'total_amount', 'amount_after_sale'];
            this.quantity = 1;
            this.fancy_id = randomString();
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
                this._avatar = product.avatar;
                this._full_avatar = product.full_avatar;
                this.quantity = product.quantity || 1;
                this.gallery = product.product_galleries;
                this.sale_percent = product.sale_percent;
                this.adjusted_price = this.adjusted_price || this.price;
            }
        }

        get avatar() {
            return this._avatar || '/images/noimage.png';
        }

        get full_avatar() {
            return this._full_avatar || '/images/noimage.png';
        }

        get price() {
            return this._price || 0;
        }

        set price(value) {
            this._price = Number(value);
        }

        get adjusted_price() {
            return this._adjusted_price ? this._adjusted_price.toLocaleString('en') : '';
        }
        set adjusted_price(value) {
            this._adjusted_price = parseNumberString(value);
        }

        get adjust_value() {
            return (this._adjusted_price || 0) - this.price;
        }

        get sum_adjusted() {
            return ((this._adjusted_price || 0) - this.price) * (this._quantity || 0);
        }

        get quantity() {
            return this._quantity ? this._quantity.toLocaleString('en') : '';
        }
        set quantity(value) {
            this._quantity = parseNumberString(value);
        }

        get quotation_total_amount() {
            return this.price * (this._quantity || 0);
        }

        get total_amount() {
            return this._adjusted_price * (this._quantity || 0);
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

        get submit_data() {
            return {
                avatar: this._avatar,
                product_id: this.product_id,
                product_name: this.product_name,
                quantity: this._quantity,
                price: this.price,
                adjusted_price: this._adjusted_price,
                total_amount: this.total_amount,
                extra_cost: this._extra_cost,
                note: this.note,
                model_name: this.model_name,
                model_id: this.model_id,
                product_attributes: this.product_attributes,
                product_videos: this.product_videos,
                product_galleries: this.product_galleries,
                product_categories: this.product_categories,
                extend_attributes: this.extend_attributes,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                product_type: this.product_type,
                serial_number: this.serial_number,
                code: this.code,
                brand_id: this.brand_id,
                manufacture_id: this.manufacture_id,
                origin_id: this.origin_id,
                brand_name: this.brand_name,
                manufacture_name: this.manufacture_name,
                origin_name: this.origin_name,
                group_id: this.group_id,
                norm: this.norm,
                guarantee: this.guarantee,
                guarantee_type: this.guarantee_type
            }
        }

        get fancy_gallery() {
            let result = '';
            result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${this.full_avatar}">
                                <img src="${this.avatar}" class="fancybox" style="width: 50px"/>
                                </a>`;
            this.gallery.forEach((img) => {
                result = result + `<a class="fancybox" data-fancybox="${this.fancy_id}" href="${img.url}"></a>`;
            })
            return result;
        }

        getAttribute() {
            let result = `
            <div><b>Thương hiệu:</b> ${this.brand_name}</div>
            <div><b>Xuất xứ:</b> ${this.origin_name}</div>
            `;
            if (!this.attribute_products || !this.attribute_products.length) return result + (this.extend_attributes || '');
            result = result + parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
            return result;
        }

        get attributes() {
            if (!this.attribute_products || !this.attribute_products.length) return this.extend_attributes;
            return parseJson(this.attribute_products).map(function(val) {
                return "- " + val.attribute_name + ": " + val.value + " " + val.unittech_name;
            }).join("<br>");
        }
    }
</script>
