<script>
    class ProductTransfer extends BaseClass {
        before (form) {

        }

        after (form) {

        }



        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new ProductTransferDetail(val, this));
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new ProductTransferDetail(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        checkProductExist(product) {
            return this.products.find(val => val.product_id == product.id);
        }

        get invalid () {
            if (!this.warehouse_id || !this.acc_warehouse_import_id || !this.acc_warehouse_export_id) return true;
            let invalid_products = this.products.filter(val => val.qty > val.in_stock);
            if (invalid_products.length > 0) return true;
            return false;
        }



        updateInStock(products) {
            if(this.products) {
                this.products.forEach(val => {
                    let product = products.find(e => e && e.product_id && e.product_id == val.product_id && e.unit_id == val.unit_id);
                    if (product) {
                        val.in_stock = product.in_stock;
                    } else {
                        val.in_stock = 0;
                    }
                })
            }
        }

        get submit_data() {
            return {
                note: this.note,
                acc_warehouse_export_id: this.acc_warehouse_export_id,
                acc_warehouse_import_id: this.acc_warehouse_import_id,
                warehouse_id: this.warehouse_id,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
