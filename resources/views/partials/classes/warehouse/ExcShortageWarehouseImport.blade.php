<script>
    class ExcShortageWarehouseImport {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = [];
            this.no_clear = [
                'no_set', 'no_clear', 'scope', 'mode'
            ];
            // this.step = step;
            this.mode = options.mode;
            this.scope = options.scope;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get note() {
            if (this._note == null && this.warehouse_import_request) return this.warehouse_import_request.note;
            return this._note;
        }

        set note(value) {
            this._note = value;
        }

        get product_import_request() {
            return this._product_import_request;
        }

        set product_import_request(value) {
            this._product_import_request = value;
            if (value.transition_type) this.transition_type = value.transition_type;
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
            this._products = value ? value.map(val => new ExcShortageWarehouseImportLot(val, this)) : null;
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        set supplier_id(value) {
            this._supplier_id = value;
        }

        get supplier_id() {
            return this._supplier_id || '';
        }

        get submit_data() {
            return {
                warehouse_import_id: this.warehouse_import_id,
                supplier_id: this.supplier_id,
                warehouse_import_code: this.warehouse_import_code,
                warehouse_import_request_id: this.warehouse_import_request_id,
                product_import_request_id: this.product_import_request_id,
                product_import_request_code: this.product_import_request_code,
                inland_buy_contract_new_id: this.inland_buy_contract_new_id ? this.inland_buy_contract_new_id : this.inland_buy_contract_new_id1,
                inland_buy_contract_new_code: this.inland_buy_contract_new_code ? this.inland_buy_contract_new_code : (this.inland_buy_contract_new_code1 || null),
                invoice2_id: this.invoice2_id,
                invoice2_code: this.invoice2_code,
                step: this.inland_buy_contract_new_id1 ? 1 : 0,
                note: this.note,
                products: this.products.map(val => val.submit_data),
            }
        }

        removeQuotation() {
            let self = this;
            swal({
                title: "Nếu bạn hủy phiếu nhập kho này, các thông tin đã nhập sẽ bị hủy!",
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
                    self.reset();
                }
            })
        }

        reset() {
            for (let key in this) {
                if (!this.no_clear.includes(key)) delete this[key];
            }
            this.triggerChange();
        }

        triggerChange() {
            if (this.scope) this.scope.$applyAsync();
            $('.select2').val('').trigger('change');
        }
    }
</script>
