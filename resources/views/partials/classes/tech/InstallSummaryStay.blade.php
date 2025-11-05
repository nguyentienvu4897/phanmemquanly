<script>
    class InstallSummaryStay extends BaseChildClassWithFile {

        before(form) {
			this.all_employees = EMPLOYEES;
            this.no_set = ['total_price', 'qty', 'total_living_price'];
			this.number = ['night_qty'];
			this.boolean = ['has_ticket'];
        }

        after(form) {
            if (form.has_ticket != null) this.has_ticket = !!Number(form.has_ticket);
        }

		get qty() {
			if (!this.from_date || !this.to_date || this.from_date > this.to_date) return 0;
			return Math.floor((new Date(this.to_date) - new Date(this.from_date)) / (1000 * 60 * 60 * 24));
		}

		get hotel_support_field() {
			let pre = "hotel_support_ticket";
			let post = "1";
			if (!this.has_ticket) pre = "hotel_support_no_ticket";
			if (this.parent.stay_employee_qty > 1) post = "2";
			return `${pre}_${post}`;
		}

		get price() {
			if (this.mode == 'show') return this._price;
			if (!this.parent.moving_norm) return 0;
			return Number(this.parent.moving_norm[this.hotel_support_field]) || 0;
		}

		set price(value) {
			this._price = Number(value);
		}

		get total_price() {
			return this.price * this.qty;
		}

		get living_price() {
			if (this.mode == 'show') return this._living_price;
			if (!this.parent.moving_norm) return 0;
			return Number(this.parent.moving_norm.move_support) || 0;
		}

		set living_price(value) {
			this._living_price = Number(value);
		}

		get total_living_price() {
			return this.living_price * this.qty;
		}

        get submit_data() {
            return {
				id: this.id,
				employee_id: this.employee_id,
				from_date: this.from_date,
				to_date: this.to_date,
				qty: this.qty,
				price: this.price,
				total_price: this.total_price,
				living_price: this.living_price,
				total_living_price: this.total_living_price,
				night_qty: this._night_qty,
                has_ticket: this.has_ticket,
				delete_attachments: this.delete_attachments,
				attachments: (this.addition_attachments || []).map(val => val.submit_data)
            }
        }
    }
</script>
