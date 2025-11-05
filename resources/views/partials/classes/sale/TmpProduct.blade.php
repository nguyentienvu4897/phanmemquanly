<script>
    class TmpProduct extends Product {

		before(form) {
			this.all_units = @json(\App\Model\Product\Unit::select(['id', 'name', 'can_be_base'])->get());
			this.no_set = ['date_delete'];
			this.price_types = price_types;
			this.attachment_types = @json(\App\Model\Common\AttachmentType::getForSelect());
			this.decimal = ['weight', 'size'];
		}

		after(form) {
			this._date_delete = form.date_delete;
			if (!this.guarantee_type) this.guarantee_type = 'thang';
            if (!this.units || !this.units.length) {
                this.units = [{is_base: true}];
            }
            if(form.is_service_product) {
                this.units = [{
                    is_base: true,
                    unit_id: this.all_units[0] ? this.all_units[0].id : null,
                    cost_price: 1
                }]
            }
            this.unit = 0;
            this.syncPrices();
		}

        get date_delete() {
            if (!this._date_delete) return '';
            return moment(this._date_delete, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set date_delete(value) {
            if (!value) return this._date_delete = null;
            this._date_delete = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        set vat_percent (value) {
            if (value > 100) value = 100;
            this._vat_percent = value;
        }

        get vat_percent () {
            return this._vat_percent || 0;
        }

        get submit_data() {
            return {
                vat_percent: this._vat_percent || 0,
                product_type: this.product_type,
                promotion: this.promotion,
                need_environment_tax: this.need_environment_tax,
                environment_tax_coefficient: this._environment_tax_coefficient,
                model_id: this.model_id,
                code: this.code,
                product_cate: this.product_cate,
                name: this.name,
                english_name: this.english_name,
                barcode: this.barcode,
                note: this.note,
                guarantee: this._guarantee,
                guarantee_type: this.guarantee_type,
                norm: this._norm,
                group_id: this.group_id,
                attribute: (this.attributes || [])
                    .map(val => ({
                        attribute_id: val.id,
                        unittech_id: val.unittech_id,
                        value: val.value,
                        require: val.require,
                        need_print: val.need_print
                    })),
                product_attributes: this.product_attributes,
                brand_id: this.brand_id,
                origin_id: this.origin_id,
                manufacture_id: this.manufacture_id,
                // barcodes: this.barcodes,
                barcode_id: this.barcode_id,
                company_id: this.company_id,
                suppliers: this.suppliers,
                avatar: this.avatar,
                galleries: this.galleries,
                videos: this.videos,
                units: this.units.map(val => val.submit_data),
                customs_name: this.customs_name,
                hs_code: this.hs_code,
                import_tax: this._import_tax,
                min_buy_qty: this.min_buy_qty,
                min_stock_qty: this.min_stock_qty,
                standard_accessories: this.standard_accessories,
                recipe_products: this.recipe_products.map(val => val.submit_data),
                accessories: this.accessories.map(val => val.submit_data),
                date_delete: this._date_delete,
                comment: this.comment,
                rate_liquidation: this._rate_liquidation,
				weight: this._weight,
				size: this._size,
                tech_attachments: this.tech_attachments.map(val => val.submit_data)
            }
        }
    }
</script>
