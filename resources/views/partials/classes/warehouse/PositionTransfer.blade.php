<script>
    class PositionTransfer {
        constructor(form, scope) {
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelectByStocker());
			this.no_set = ['warehouse_id'];
            this.scope = scope;
            if (form) {
                this.warehouse_id = form.warehouse_id;
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get disabled_position () {
            return this.position_inventory_id || this.self_inventory_id;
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
            this._products = (value || []).map(val => new PositionTransferProduct(val, this));
        }

        get warehouse_id() {
            return this._warehouse_id;
        }

        set warehouse_id(value) {
            if (this._warehouse_id && this._warehouse_id != value) {
                let tmp = this._warehouse_id;
                this._warehouse_id = value;
                let self = this;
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
                        self.products = [];
                    } else {
                        self._warehouse_id = tmp;
                    }
                    if (self.scope) {
                        self.scope.$applyAsync();
                        $('.select2').trigger('change');
                    }
                })
            } else {
                this._warehouse_id = value;
            }
        }

        addProduct(product) {
            if (!this._products) this._products = [];
            this._products.push(new PositionTransferProduct(product, this));
        }

        removeProduct(index) {
            this._products.splice(index, 1);
        }

        get submit_data() {
            return {
                position_inventory_id: this.position_inventory_id,
                self_inventory_id: this.self_inventory_id,
                warehouse_id: this.warehouse_id,
                note: this.note,
                products: this.products.map(val => val.submit_data)
            }
        }

        get is_invalid() {
            return this.products.find(val => val.is_invalid);
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get data_to_get_stock() {
            let data = [];
            this.products.forEach(val => {
                if (val.unit_id && val.from_position && val.from_position.id && val.import_lot && val.import_lot.id) {
                    data.push({
                        unit_id: val.unit_id,
                        position_id: val.from_position.id,
                        import_lot_id: val.import_lot.id,
                    })
                }
            })
            return data;
        }

        updateInStock(details) {
            this.products.forEach(p => {
                let exist = details.find(val => p.from_position && val.position_id == p.from_position.id && p.import_lot && val.import_lot_id == p.import_lot.id);
                if (exist) p.import_lot.qty = exist.qty;
            })
        }
    }
</script>
