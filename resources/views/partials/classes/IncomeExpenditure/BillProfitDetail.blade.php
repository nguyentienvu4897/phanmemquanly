<script>
    class BillProfitDetail extends BaseChildClass {

        before(form) {
        }

        after(form) {

        }

        set money_interest (value) {
            this._money_interest = value;
        }

        get money_interest () {
            return (this._money_interest === 0 || this._money_interest > 0) ? roundNumber(this._money_interest, 0).toLocaleString('en') : null;
        }

        get submit_data() {
            return {
                bill_profit_id: this.bill_profit_id,
                date: this.date,
                objectable_code: this.objectable_code,
                objectable_id: this.objectable_id,
                objectable_type: this.objectable_type,
                money_debt: this.money_debt,
                money_has: this.money_has,
                money_calculate_interest: this.money_calculate_interest,
                money_interest: this._money_interest,
                income_money_request_exchange: this._income_money_request_exchange,
            }
        }


    }
</script>
