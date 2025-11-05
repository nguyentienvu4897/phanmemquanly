<script>
    class PaymentProfileJobRequest extends BaseChildClass {
        before(form) {
            this.no_set = [];
        }

        after(form) {
        }

        set details(value) {
            this._details = (value || []).map(val => new PaymentProfileJobRequestDetail(val, this));
        }

        get details() {
            return this._details;
        }


        get submit_data() {
            return {
                job_request_id: this.job_request_id,
                places: this.places,
                work_address: this.work_address,
                details: this.details.map(val => val.submit_data),
            }
        }

    }
</script>
