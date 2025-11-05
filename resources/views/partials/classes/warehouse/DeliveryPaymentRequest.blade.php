<script>
    class DeliveryPaymentRequest {
        constructor(form, mode = 'edit') {
			this.companies = @json(\App\Model\Common\Company::getAll());
			this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
			this.no_set = ['from_date', 'to_date'];
			this.drivers = @json(\App\Model\Common\Drive::getForSelect());
			this.company_drivers = @json(\App\Model\Common\EmployeeInfo::getForSelect());
			this.driver_types = DRIVER_TYPES;
            this.mode = mode;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
                this._from_date = form.from_date;
                this._to_date = form.to_date;
            }
        }

        get created_time() {
            if (!this.created_at) return moment().format('DD/MM/YYYY');
            return moment(this.created_at, 'YYYY-MM-DD').format('DD/MM/YYYY');
        }

        get creator() {
            return this.employee_create ? this.employee_create.info.fullname : DEFAULT_USER.fullname;
        }

        get to_date() {
            if (!this._to_date) return '';
            return moment(this._to_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set to_date(value) {
            if (!value) return this._to_date = null;
            this._to_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get from_date() {
            if (!this._from_date) return '';
            return moment(this._from_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set from_date(value) {
            if (!value) return this._from_date = null;
            this._from_date = moment(value, "DD/MM/YYYY").format("YYYY-MM-DD");
        }

        get details() {
            return this._details || [];
        }

        set details(value) {
            this._details = (value || []).map(val => new DeliveryPaymentRequestDetail(val, this));
        }

        get need_payment_details() {
            return this.details.filter(val => val.need_payment);
        }

        get approved_details() {
            return this.details.filter(val => val.approved);
        }

        get submit_data() {
            return {
                supplier_type: this.supplier_type,
                company_id: this.supplier_type == 1 ? this.company_id : '',
                supplier_id: this.supplier_type == 2 ? this.supplier_id : '',
                driver_type: this.supplier_type == 1 ? this.driver_type : '',
                driver_id: this.driver_type == 1 ? this.driver_id : '',
                company_driver_id: this.driver_type == 2 ? this.company_driver_id : '',
                from_date: this._from_date,
                to_date: this._to_date,
                note: this.note,
                details: this.details.map(val => val.submit_data)
            }
        }

        get filter_data() {
            return {
                supplier_type: this.supplier_type,
                company_id: this.supplier_type == 1 ? this.company_id : '',
                supplier_id: this.supplier_type == 2 ? this.supplier_id : '',
                driver_type: this.supplier_type == 1 ? this.driver_type : '',
                driver_id: this.driver_type == 1 ? this.driver_id : '',
                company_driver_id: this.driver_type == 2 ? this.company_driver_id : '',
                from_date: this._from_date,
                to_date: this._to_date,
                note: this.note,
            }
        }

        get approve_data() {
            return {
                details: this.details.map(val => val.approve_data)
            }
        }

        get check_all() {
            return this.need_payment_details.length == this.details.length;
        }

        set check_all(value) {
            this.details.forEach(val => {
                val.need_payment = !!value;
            });
        }

        get approve_all() {
            return this.approved_details.length == this.details.length;
        }

        set approve_all(value) {
            this.details.forEach(val => {
                val.approved = !!value;
            });
        }

        get can_submit() {
            return this.need_payment_details.length;
        }

        get total_km_actual() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.total_km_actual);
            }, 0)
        }

        get total_additional_km_actual() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                if(cur._delivery_trip) {
                    return acc + Number(cur.delivery_trip.km_additional);
                }
                return acc + Number(cur.km_additional);
            }, 0)
        }

        get total_delivery_recipe() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.delivery_recipe || 0);
            }, 0)
        }

        get total_price_additional() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                if(cur._delivery_trip) {
                    return acc + Number(cur.delivery_trip.price_additional);
                }
                return acc + Number(cur.price_additional);
            }, 0)
        }

        get total_cost_transition() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.total_cost_transition);
            }, 0)
        }

        get tax() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.tax);
            }, 0)
        }

        get cost_after_tax() {
            return this.total_cost_transition + this.tax;
        }

        get payer_employee_amount() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.payer_employee_amount);
            }, 0)
        }

        get payer_company_amount() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.payer_company_amount);
            }, 0)
        }

        get driver_cost() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.driver_cost);
            }, 0)
        }

        get depreciation() {
            let details = 'need_payment_details';
            if (this.mode == 'approve') details = 'approved_details';
            return this[details].reduce((acc, cur) => {
                return acc + Number(cur.depreciation);
            }, 0)
        }

        get documents() {
            return (this.attachments || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }
    }
</script>
