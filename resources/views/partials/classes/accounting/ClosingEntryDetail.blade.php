<script>
    class ClosingEntryDetail extends BaseChildClass {
        before() {}

        after(form) {}

        calculateDebtMoney()
        {
            let self = this;
            let status = false;
            this.parent.details.forEach(val => {
                if (self.work_id == val.work_id && val != self) {
                    status = true;
                }
            })
            if (status) {
                toastr.warning('Vụ việc đã được chọn!');
                return false;
            }

            let year = this.parent.year;
            let to_date = this.parent.to_date;
            let work_id = this.work_id;
            let department_id = this.parent.department_id;
            let has_invoice = this.parent.has_invoice;
            sendRequest({
                type: 'GET',
                url: `/admin/accounting/closing_entries/getSumMoneyByAccount`,
                data: {
                    year, to_date, work_id, department_id, has_invoice
                },
                success: function(response) {
                    if (response.success) {
                        self.debt_money = response.data;
                        toastr.success('Thêm thành công');
                    }
                }
            }, self.parent.scope);
        }



        get submit_data() {
            return {
                work_id: this.work_id,
                debt_money: this.debt_money,
            }
        }

    }
</script>
