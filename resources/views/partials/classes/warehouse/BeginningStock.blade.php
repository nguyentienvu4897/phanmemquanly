<script>
    class BeginningStock {
        constructor(object, scope) {
			this.no_set = [];
            this.scope = scope;
            if (object) {
                for (let key in object) {
                    if (!this.no_set.includes(key)) this[key] = object[key];
                }
            }
        }


        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new BeginningStockProduct(val, this));
        }

        get sum_qty() {
            return this.products.reduce((acc, cur) => {
                return acc + cur.positions.reduce((acc1, cur1) => {
                    return acc1 + (cur1.qty || 0);
                }, 0);
            }, 0);
        }

        get sum_price() {
            return this.products.reduce((acc, cur) => {
                return acc + (cur._total_price || 0);
            }, 0)
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new BeginningStockProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            let tmp = this._warehouse_id;
            this._warehouse_id = value;
            let self = this;
            if (!tmp) {
                this.products = null;
            } else {
                swal({
                    title: "Nếu bạn thay đổi kho, danh sách hàng hóa sẽ được làm mới!",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        self.products = null;
                    } else {
                        self._warehouse_id = tmp;
                        $('.select2').trigger('change');
                    }
                    self.scope.$applyAsync();
                })
            }
        }

        changeCompany = () => {
            this.products = [];
        }

        get submit_data() {
            return {
                warehouse_id: this.warehouse_id,
                company_id: this.company_id,
                products: this.products.map(val => val.submit_data)
            }
        }
    }
</script>
