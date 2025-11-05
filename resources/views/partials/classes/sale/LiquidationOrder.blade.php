@include('partials.classes.sale.SaleOrder')
@include('partials.classes.sale.LiquidationContractProduct')
<script>
    class LiquidationOrder extends SaleOrder {
        warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany([\App\Model\Warehouse\Warehouse::THANH_LY]));

        updateInStock(products) {
            this.products.forEach(val => {
                let product = products.find(e => e && e.product_id == val.product_id && e.unit_id == val.unit_id);
                if (product) {
                    val.in_stock = product.in_stock;
                } else {
                    val.in_stock = 0;
                }
            })
        }

		get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new LiquidationContractProduct(val, this));
        }

        get delivery_cost_after_discount() {
            return this.delivery_cost - (this.delivery_cost_discount || 0);
        }

        get submit_data() {
            return {
                code_input: this.code_input,
                approver_id: this.approver.id,
                customer_id: this.customer_id,
                bank_name: this.bank_name,
                bank_province_id: this.bank_province_id,
                bank_branch: this.bank_branch,
                account_number: this.account_number,
                account_name: this.account_name,
                customer_name: this.customer_name,
                customer_type: this.customer_type,
                customer_address: this.customer_address,
                customer_contact_name: this.customer_contact_name,
                customer_contact_phone: this.customer_contact_phone,
                invoice_export_address: this.invoice_export_address,
                contact_address: this.contact_address,
                customer_deputy_id : this.customer_deputy_id,
                identity_card_number: this.identity_card_number,
                identity_card_date: this._identity_card_date,
                identity_card_place: this.identity_card_place,
                deputy_name: this.deputy_name,
                deputy_role: this.deputy_role,
                sale_invoice: this.sale_invoice || 0,
                sale_invoice_percent: this.sale_invoice_percent || 0,
                discount: this.discount,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this._vat_extra_cost_percent,
                vat_extra_cost: this.vat_extra_cost,
                commission_cost_percent: this.commission_cost_percent,
                commission_cost: this.commission_cost,
				total_cost_before_liquidation: this.total_cost_before_liquidation,
				total_liquidation_sale: this.total_liquidation_sale,
                total_cost: this.total_cost,
                cost_after_sale: this.cost_after_sale,
                cost_after_commission: this.cost_after_commission,
                cost_before_vat: this.cost_before_vat,
                vat_percent: this.vat_percent || 0,
                vat_cost: this.vat_cost,
                payed_cost: this.payed_cost,
                quotation_id: this.quotation ? this.quotation.id : null,
                products: this.products.map(product => product.submit_data),
                approver_role_id: this.approver_role_id,
                company_account_id: this.company_account_id,
                note: this.note,
                warehouse_liquidation_id: this.warehouse_liquidation_id,
				costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
				sum_cost: this.sum_cost,
                template: this.template,
                sum_cost_after_discount: this.sum_cost_after_discount,
                sum_cost_before_discount: this.sum_cost_before_discount,
                delivery_cost: this.delivery_cost,
                delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
                delivery_cost_discount: this.delivery_cost_discount || 0,
                guarantee: this.guarantee,
            }
        }
    }
</script>
