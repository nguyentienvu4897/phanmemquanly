@include('partials.classes.sale.Contract')
@include('partials.classes.sale.LiquidationContractProduct')
<script>
    class LiquidationContract extends Contract {
        warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany([\App\Model\Warehouse\Warehouse::THANH_LY]));
        template_map = {
            1: 124,
            2: 125
        }

        getContractTypes() {
            this.contract_types = [
                {id: 1, name: (contract_templates.find(val => val.id == 124) || {}).name},
                {id: 2, name: (contract_templates.find(val => val.id == 125) || {}).name}
            ]
        }

        setTemplate() {
            if (!this.customer_type || !this.contract_type) this.template = '';
            else {
                let template_id = this.template_map[this.contract_type];
                let template = (contract_templates.find(val => val.id == template_id) || {}).template;
                this.template = template;
            }
            if (this.scope) this.scope.$applyAsync();
        }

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

        updateStock() {
            if (!this.products || !this.products.length) return;
            if (!this.warehouse_liquidation_id) {
                this.products.forEach(val => {
                    val.in_stock = 0;
                    val.prepick_qty = 0;
                })
            } else {
                let products = this.products.map(val => ({
                    product_id: val.product_id,
                    unit_id: val.unit_id,
                }))

                sendRequest({
                    type: 'POST',
                    url: "{{ route('warehouseInfo.stockOfProducts') }}",
                    data: {
                        warehouse_id: this.warehouse_liquidation_id,
                        products: products,
                        customer_id: this.quotations[0].customer_id
                    },
                    success: (response) => {
                        if (response.success) {
                            this.updateInStock(response.data);
                        } else {
                            toastr.warning(response.message);
                        }
                    }
                }, this.scope);
            }
        }

        addQuotation(quotation) {
            if (!this.quotations) this.quotations = [];
            let conflict = this.checkConflict(quotation);
            if (conflict.result) {
                swal({
                    title: "Không thể chọn báo giá này!",
                    text: "Nguyên nhân: " + conflict.reason,
                    type: "error",
                });
            } else {
                this.quotations = [...this.quotations, quotation];
                toastr.success('Thêm thành công');
                this.updateStock();

                if(this.quotations[0].vat_percent > 0) {
                    this._vat_extra_cost_percent = {{\App\Model\Common\Config::getConfig('vat_extra_cost') ?: 0}};
                }
            }
        }

        get vat_extra_cost_percent() {
            return this._vat_extra_cost_percent ? this._vat_extra_cost_percent.toLocaleString('en') : 0;
        }

        set vat_extra_cost_percent(value) {
            this._vat_extra_cost_percent = parseNumberString(value);
            if (this._vat_extra_cost_percent > 100) this._vat_extra_cost_percent = 100;
        }

        calculateExportSummary(data) {
            let products = [];
            data.forEach(p => {
                let exist = products.find(val => val.product_id == p.product_id && val.unit_id == p.unit_id);
                if (exist) {
                    exist[`col-${p.contract_id}`] = p.quantity;
                    exist[`col-export-${p.contract_id}`] = p.exported_qty;
                } else {
                    let new_product = p;
                    new_product[`col-${p.contract_id}`] = p.quantity;
                    new_product[`col-export-${p.contract_id}`] = p.exported_qty;
                    products.push(new_product);
                }
            })
            this.export_products = products;
        }

        getExportedQty(product, col) {
            return Number(product[`col-export-${col.id}`]) || '-';
        }

        getContractQty(product, col) {
            return Number(product[`col-${col.id}`]) || '-';
        }

		get products() {
            return this._products || [];
        }

        set products(value) {
            let old_products = this._products;
            value = (value || []).map(val => new LiquidationContractProduct(val, this));
            let products = this.groupProducts(value);
            products.forEach(p => {
                let exist = (old_products || []).find(val => val.product_id == p.product_id);
                if (exist) {
                    p.extra_cost = exist.extra_cost;
                    p.calculated_promo = exist.calculated_promo;
                    p.promo_campaign = exist.promo_campaign;
                    p.exported_qty = exist.exported_qty;
                    p.sale_max_percent = exist.liquidation_sale_max_percent;
                }
            });
            this._products = products;
        }

		get total_cost_before_liquidation() {
			return this.products.reduce((acc, cur) => {
				return acc + cur.total_amount_before_liquidation;
			}, 0)
		}

		get total_liquidation_sale() {
			return this.products.reduce((acc, cur) => {
				return acc + cur.total_liquidation_sale;
			}, 0)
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
                sale_invoice_percent: this.sale_invoice_percent,
                discount: this.discount,
                total_extra_cost: this.total_extra_cost,
                vat_extra_cost_percent: this._vat_extra_cost_percent || 0,
                vat_extra_cost: this.vat_extra_cost,
                commission_cost_percent: this.commission_cost_percent || 0,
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
                quotation_ids: this.quotations.map(val => val.id),
                products: this.products.map(product => product.submit_data),
				costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
				sum_cost_before_discount: this.sum_cost_before_discount,
				sum_cost_after_discount: this.sum_cost_after_discount,
				sum_cost: this.sum_cost,
                delivery_cost_before_discount: this.delivery_cost_before_discount,
                delivery_cost: this.delivery_cost,
				delivery_cost_discount_percent: this.delivery_cost_discount_percent || 0,
				delivery_cost_discount: this.delivery_cost_discount || 0,
				delivery_cost_extra: this._delivery_cost_extra || 0,
                contract_process_payments: this.payments.map(payment => payment.submit_data),
                approver_role_id: this.approver_role_id,
                company_account_id: this.company_account_id,
                contract_type: this.contract_type,
                template: this.template,
                note: this.note,
                warehouse_liquidation_id: this.warehouse_liquidation_id,
                guarantee: this.guarantee,
            }
        }
    }
</script>
