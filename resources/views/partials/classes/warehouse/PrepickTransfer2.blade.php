@include('partials.classes.warehouse.PrepickTransfer2Detail')
<script>
    class PrepickTransfer2 extends BaseClass {

		before(form) {
			this.no_set = ['expire_date'];
			this.employees = @json(\App\Employee::getEmployeeActive()).filter(val => val.company_id == DEFAULT_USER.company_id);
			this.customers = @json(App\Model\Sale\Customer::getForSelect());
			this._expire_date = form.expire_date;
		}

        get expire_date() {
            return dateGetter(this._expire_date);
        }

        set expire_date(value) {
            this._expire_date = dateSetter(value);
        }

		get check_all() {
            return this.products.every(val => val.approve);
        }

        set check_all(value) {
            this.products.forEach(val => val.approve = !!value);
        }

        get products() {
            return this._products || [];
        }

        set products(value) {
            this._products = (value || []).map(val => new PrepickTransfer2Detail(val, this));
        }

		addProduct(product) {
            console.log(product);
			if (!this._products) this._products = [];
			this._products.push(new PrepickTransfer2Detail({product}, this));
		}

		removeProduct(index) {
			this._products.splice(index, 1);
		}

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get submit_data() {
            return {
                to_employee_id: this.to_employee_id,
                to_customer_id: this.to_customer_id,
                expire_date: this._expire_date,
				products: this.products.map(val => val.submit_data),
                note: this.note
            }
        }

		get approve_submit_data() {
            return {
				products: this.products.map(val => val.approve_submit_data),
                approver_comment: this.approver_comment,
                expire_date: this._expire_date
            }
        }

    }
</script>
