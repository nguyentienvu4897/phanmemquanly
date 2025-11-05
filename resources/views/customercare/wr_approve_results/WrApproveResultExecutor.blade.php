<script>
    class WrApproveResultExecutor extends WrAssignTaskExecutor {
        before(form) {
            this.no_set = ['real_work_exchange', 'rate_benefit', 'real_work_income', 'work_money_p3']
        }
        // công thực tế quy đổi
        get real_work_exchange () {
            return this.rate_effort * this.real_work;
        }

        // tỉ lệ hưởng
        get rate_benefit () {
            return this.real_work_exchange / this.parent.total_real_work_exchange * 100;
        }

        // sô công thực nhận
        get real_work_income () {
            return this.real_work_exchange * this.parent.performent_work / 100;
        }

        // tiền công P3
        get work_money_p3 () {
            return this.real_work_income * this.parent.work_price;
        }

        get submit_data () {
            return {
                ...super.submit_data,
                real_work: this.real_work,
                real_work_exchange: this.real_work_exchange,
                rate_benefit: this.rate_benefit,
                real_work_income: this.real_work_income,
                work_money_p3: this.work_money_p3
            }
        }

    }
</script>
