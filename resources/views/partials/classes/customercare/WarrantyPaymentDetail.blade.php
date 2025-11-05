<script>
    class WarrantyPaymentDetail extends BaseChildClass {

        before(form) {
            
        }

        after(form) {
            if (this.mode == 'create') {
              if (!this.account_dept) {
                if (this.is_vat) {
                    this.account_dept = 25;
                } else {
                    this.account_dept = 220;
                }
              }
              this.payment_money = form.payment_money_request
            }
        }

        get account_name () {
            let indexObj = ACCOUNTS.findIndex(val => val.id == this.account_dept);
            if (indexObj != -1) {
                return ACCOUNTS[indexObj].account_name;
            }
            return null;
        }

        get cost_debt_id () {
          return this._cost_debt_id;
        }

        set cost_debt_id (value) {
          this._cost_debt_id = value;
        }

        get work_id () {
          return this._work_id;
        }

        set work_id (value) {
          this._work_id = value;
        }

        set payment_money_request(value) {
            this._payment_money_request = value ? parseNumberString(value) : 0;
            this._payment_money_request_exchange = this._payment_money_request * this.parent._exchange_rate;
        }

        get payment_money_request() {
            return this._payment_money_request ? roundNumber(this._payment_money_request).toLocaleString('en') : 0;
        }

        set payment_money(value) {
            this._payment_money = value ? parseNumberString(value) : 0;
        }

        get payment_money() {
            return this._payment_money ? roundNumber(this._payment_money).toLocaleString('en') : 0;
        }

        set payment_money_request_exchange(value) {
            this._payment_money_request_exchange = value ? parseNumberString(value) : 0;
        }

        get payment_money_request_exchange() {
            return this._payment_money_request_exchange ? roundNumber(this._payment_money_request_exchange).toLocaleString('en') : 0;
        }

        set payment_money_approve (value) {
            this._payment_money_approve = value ? parseNumberString(value) : 0;
            if (this._payment_money_approve > this._payment_money_request) {
                this._payment_money_approve = this._payment_money_request;
            }
            this._payment_money_approve_exchange = this._payment_money_approve * this.parent._exchange_rate;
        }

        get payment_money_approve() {
            return this._payment_money_approve ? roundNumber(this._payment_money_approve).toLocaleString('en') : 0;
        }

        set payment_money_approve_exchange (value) {
            this._payment_money_approve_exchange = value ? parseNumberString(value) : 0;
        }

        get payment_money_approve_exchange() {
            this._payment_money_approve_exchange = this._payment_money_approve * this.parent._exchange_rate;
            return this._payment_money_approve_exchange ? roundNumber(this._payment_money_approve_exchange).toLocaleString('en') : 0;
        }

        get submit_data() {
            return {
              costtable_id: this.costtable_id,
              costtable_type: this.costtable_type,
              customer_code: this.customer_code,
              customer_id: this.customer_id,
              customer_name: this.customer_name,
              description: this.description,
              note: this.note,
              warranty_report_code: this.warranty_report_code,
              account_dept: this.account_dept,
              cost_debt_id: this.cost_debt_id,
              work_id: this.work_id,
              payment_money_request: this._payment_money_request,
              payment_money: this._payment_money,
              payment_money_request_exchange: this._payment_money_request_exchange,
              payment_money_approve: this._payment_money_approve,
              payment_money_approve_exchange: this._payment_money_approve_exchange,
            }
        }
    }
</script>
