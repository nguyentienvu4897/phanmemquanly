<script>
    class BorrowExtendRequest {
        constructor(form, mode = 'edit') {
			this.set_on_parent = ['products', 'return_date'];
			this.no_set = ['new_return_date'];
			this.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelect());
            this.transition_type = '';
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this._new_return_date = form.new_return_date;
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get product_export_request() {
            return this._product_export_request;
        }

        set product_export_request(value) {
            this._product_export_request = value || {};
            this.set_on_parent.forEach((key) => {
                if (value[key]) this[key] = value[key];
            })
        }

        get new_return_date() {
            if (!this._new_return_date) return '';
            return moment(this._new_return_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set new_return_date(value) {
            if (!value) return this._new_return_date = null;
            this._new_return_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                product_export_request_id: this.product_export_request_id,
                new_return_date: this._new_return_date,
                note: this.note,
            }
        }

        get sum_borrowed() {
            return this.product_export_request.products.reduce((acc, cur) => {
                return acc + cur.base_exported_qty / cur.unit_coefficient;
            }, 0)
        }

        get sum_returned() {
            return this.product_export_request.products.reduce((acc, cur) => {
                return acc + cur.borrow_returned_qty / cur.unit_coefficient;
            }, 0)
        }
    }
</script>
