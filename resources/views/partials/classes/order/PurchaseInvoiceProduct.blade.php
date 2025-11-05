@include('partials.classes.order.PurchaseInvoiceProductDelivery')
<script>
    class PurchaseInvoiceProduct {
        constructor(product, parent) {
        	this.no_set = ['contract_qty'];
            this.parent = parent;
            if (product) {
                for (let key in product) {
                    if (!this.no_set.includes(key)) this[key] = product[key];
                }
            }
            this.recommend_prices = [];
        }



        addDelivery = () => {
            let flowCustomers = [];
            this.deliveries.forEach(function (delivery) {
                delivery.customers.forEach(function (customer) {
                    console.log(customer);
                    let key = '';
                    if (customer.type != 2) {
                        key = customer.order_request2_id+'-'+customer.customer_id;
                    } else if (customer.type == 2 && customer.order_request2_id) {
                        key = 'order_stock';
                    } else {
                        key = 'po_stock';
                    }


                    if (flowCustomers[key]) {
                        flowCustomers[key].qty_arrived += customer.qty;
                    } else {
                        flowCustomers[key] = {
                            qty_arrived : customer.qty,
                            customer: customer
                        }
                    }
                })
            });
            let customers = [];
            Object.keys(flowCustomers).forEach(function (index) {
                let item = flowCustomers[index];
                let qty_missing = item.customer.order_qty - item.qty_arrived;
                if (qty_missing > 0) {
                    customers.push({
                        ...item.customer, qty: qty_missing
                    })
                }
            });
            if (customers.length > 0) {
                this.deliveries.push(new PurchaseInvoiceProductDelivery({customers: customers}, this))
            } else {
                toastr.warning('Không thể tạo thêm lần giao hàng cho sản phẩm này');
            }
        }

        removeDelivery = (index) => {
            this.deliveries.splice(index, 1);
        }

        autoFillGuarantee = (productIndex) => {
            let self = this;
            if (productIndex == 0) {
                self.parent.products.forEach(function (product) {
                    product.guarantee = self.guarantee;
                })
            }
        }

        get rowspan() {
            return (this.deliveries.length + 1) + this.deliveries.reduce((acc, cur) => {
                return acc + (cur.customers.length);
            }, 0);
        }

        set deliveries(value) {
            this._deliveries = (value || []).map(val => new PurchaseInvoiceProductDelivery(val, this));
        }

        get deliveries() {
            return this._deliveries || [];
        }

        get amount_after_discount () {
            return this.deliveries.reduce((acc, cur) => {
                return acc + (cur.amount_after_discount || 0);
            }, 0);
        }

        get contract_qty () {
            return this.deliveries.reduce((acc, cur) => {
                return acc + (cur.contract_qty || 0)
            }, 0);
        }


        get submit_data() {
            return {
                order_summary_product2_id: this.order_summary_product2_id,
                product_id: this.product_id,
                product_name: this.product_name,
                product_code: this.product_code,
                model_id: this.model_id,
                model_name: this.model_name,
                all_barcodes: this.all_barcodes,
                unit_id: this.unit_id,
                unit_name: this.unit_name,
                guarantee: this.guarantee,
                deliveries: this.deliveries.map(val => val.submit_data)
            }
        }

		get guarantee() {
            return this._guarantee;
        }

        set guarantee(value) {
            value = Number(value);
            if (value < 0) value = 0
            this._guarantee = value;
        }
    }
</script>
