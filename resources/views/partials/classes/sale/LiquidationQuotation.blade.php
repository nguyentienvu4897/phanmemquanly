@include('partials.classes.sale.Quotation')
<script>
    quotation_terms = @json(\App\Model\Common\QuotationTerm::getForSelect(2));
    class LiquidationQuotation extends Quotation {
        warehouses = @json(\App\Model\Warehouse\Warehouse::getByGroup([\App\Model\Warehouse\Warehouse::THANH_LY]));

        get price_name() {
            return 'thanh lý';
        }

        get quotation_products() {
            return this._quotation_products || [];
        }

        set quotation_products(value) {
            this._quotation_products = (value || []).map(val => new LiquidationQuotationProduct(val, this));
        }

		get total_cost_before_liquidation() {
			return this.quotation_products.reduce((acc, cur) => {
				return acc + cur.total_amount_before_liquidation;
			}, 0)
		}

		get total_liquidation_sale() {
			return this.quotation_products.reduce((acc, cur) => {
				return acc + cur.total_liquidation_sale;
			}, 0)
		}

        addProduct(product, qty = 1) {
            let exist = false;
            for (let i = 0; i < this.quotation_products.length; i++) {
                if (this.quotation_products[i].product_id == product.id) {
                    this.quotation_products[i]._quantity += qty;
                    exist = true;
                    break;
                }
            }
            if (!exist) {
                product.unit_id = product.units[0].unit_id;
                product.qty = qty;
                let new_product = new LiquidationQuotationProduct(product, this);
                this.quotation_products.push(new_product);
            }
        }

        get submit_data() {
            return {
                type: this.type,
                price_type: this.price_type,
                code: this.code,
                date_of_entering: this.date_of_entering,
                approver_id: this.approver.id,
                customer_id: this.customer.id,
                customer_name: this.customer.fullname,
                customer_type: this.customer.customer_type,
                customer_mobile: this.customer.mobile,
                customer_address: this.customer.address,
                customer_email: this.customer.email,
                gara_name: this.customer.gara_name,
                customer_contact_id: this.contact ? this.contact.id : null,
                customer_contact_name: this.contact ? this.contact.fullname : null,
                customer_contact_phone: this.contact ? this.contact.phones : null,
                note: this.note,
				total_cost_before_liquidation: this.total_cost_before_liquidation,
				total_liquidation_sale: this.total_liquidation_sale,
                total_cost: this.total_cost,
                vat_percent: this._vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                footer: this.footer,
                parent_id: this.parent.id,
                delivery_place_id: this.delivery_place_id,
                delivery_place: this.delivery_place,
                delivery_ward: this.delivery_ward,
                delivery_cost: this._delivery_cost,
                quotation_products: this.quotation_products.map(product => product.submit_data),
				costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
            }
        }
    }
</script>
