@include('partials.classes.sale.firm.contract.FirmSupportAccountingDepartment')
<script>
    class FirmSupportAccounting extends BaseClass {
        before() {
            this.decimal = ['discount_tndn_percent'];
            this.contract_execution_costs = [
                'delivery_cost', 'loading_cost', 'install_cost', 'transfer_cost',
                'money_transfer_cost', 'stock_interest_cost', 'receiving_guests', 'other_cost'
            ];
            this.number = ['market_cost_extra', 'redundancy_cost', ...this.contract_execution_costs];
            this.currentInputType = '';
            this.no_set = [
                'total_contract_execution_costs', 'employee_commission'
            ];
            this.products_under_net_price = []
            this.isBigBoss = @json(\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban Giám đốc'));
            this.company = @json(auth()->user()->info->company);

        }

        after() {
            this.errors = {}
            this.source_of_capitals = @json(\App\Model\Accounting\SourceCapital::getForSelect());


            let max_percent = Number(this.company.revenue_calculates_productivity_bonus || 0);

            if (isUndefined(this._bonus_contract_before_vat)) {

                const percent = this.cost_for_calculate / (  Number(this.price.product)  + Number(this.price.repair_service) ) * 100;
                let a = Number(this.extra.total) - Number(this.extra.delivery_cost) + Number(this.total_market_costs);
                if (percent > max_percent && a != 0) {
                    this._bonus_contract_before_vat = max_percent * (Number(this.price.product)  + Number(this.price.repair_service)) / 100;
                } else {
                    this._bonus_contract_before_vat = this.cost_for_calculate;
                }

            }
        }

        // check nếu số Thưởng thực hiện hợp đồng trước thuế > giá công bố -> cảnh báo
        // Tiền thưởng thực hiện hợp đồng vượt quy chế, bạn có đồng ý duyệt không?
        checkBonusContractApprove() {
            if (this._bonus_contract_before_vat > (this.company.revenue_calculates_productivity_bonus * (Number(this.price.product) + Number(this.price.repair_service)) / 100)) {
                return true;
            }
            return false;
        }

        get isDisabled() {
            return this.scope.isPreview || this.type != 4;
        }

        setInputType(type) {
            this.currentInputType = type;
        }

        get department_main() {
            return this._department_main;
        }

        set department_main(value) {
            this._department_main = new FirmSupportAccountingDepartment(value, this);
        }

        get departments_support() {
            return this._costs || [];
        }

        set departments_support(value) {
            this._costs = (value || []).map(val => new FirmSupportAccountingDepartment(val, this));
        }

        onChangeCommissionSalePercent() {
            const commission_sale_percent = (100 - (this.department_main.commission_sale_percent || 0)) / (this.departments_support.length)
            this.departments_support.forEach(d => d.commission_sale_percent = commission_sale_percent)
        }

        onChangeMonthPercent(value) {
            this.departments_support.forEach(d => d.month_percent = value)
        }

        onChangeAfterCommissionPercent(value) {
            this.departments_support.forEach(d => d.after_commission_percent = value)
        }

        /**
         * = Doanh số vượt trội  - Doanh số vượt trội phần vận chuyển + Thưởng NVKD + Còn lại sau đàm phán theo ĐM
         */
        get cost_for_calculate() {
            if (this.discount_rate_before_vat >= 0)
                return Number(this.extra.total) - Number(this.extra.delivery_cost) + Number(this.total_market_costs) + Number(this.discount_rate_before_vat);
            return Number(this.extra.total) - Number(this.extra.delivery_cost) + Number(this.total_market_costs);
        }

        /**
         * Thưởng thực hiện hợp đồng trước thuế
         */
        get bonus_contract_before_vat() {

            return this._bonus_contract_before_vat ? this._bonus_contract_before_vat.toLocaleString('en') : 0;
        }

        set bonus_contract_before_vat(value) {

            value = value ? parseNumberString(value) : 0;
            let condition_value = Number(this.extra.total || 0) - Number(this.extra.delivery_cost || 0) + Number(this.total_market_costs || 0);

            if(this.discount_rate_before_vat > 0) {
                condition_value += Number(this.discount_rate_before_vat || 0);
            }

            if(value > condition_value) value = condition_value;

            this._bonus_contract_before_vat = value ? parseNumberString(value) : 0;
        }

        get tndn_vat() {
            return (this._discount_tndn_percent || 0) * this._bonus_contract_before_vat / 100;
        }

        get bonus_contract() {
            return this._bonus_contract_before_vat;
        }

        /**
         * Chi phí phát sinh thực hiện hợp đồng (Ngoài định mức) (= 4 - 4.4 + 12 + 13 - 14.1)
         * = Doanh số vượt trội  - Doanh số vượt trội phần vận chuyển + Thưởng NVKD + Còn lại sau đàm phán theo ĐM - Thưởng thực hiện hợp đồng trước thuế
         */
        get additional_cost_contract() {
            return this.cost_for_calculate - this._bonus_contract_before_vat
        }

        /**
         * % Chi phí dự phòng
         */
        get redundancy_cost_percent() {
            return ((this._redundancy_cost || 0) / (Number(this.before_vat.product) + Number(this.before_vat.repair_service)) * 100);
        }

        /**
         * Tổng hợp đồng thu về
         - Nếu 13 <= 0: thì 18 = (7.1 + 7.2 + 7.3) - 4 - 12 - 16
         - Nếu 13 > 0: Thì 18  =(7.1 + 7.2 + 7.3) - 14 - 15 - 16
         */
        get total_contract_received() {
            const value = Number(this.before_vat.product) + Number(this.before_vat.repair_service)
                + Number(this.before_vat.other_cost) - (this._redundancy_cost || 0);
            if (this.discount_rate_before_vat <= 0) {
                return value - Number(this.extra.total) - Number(this.total_market_costs);
            } else {
                return value - this.bonus_contract - this.additional_cost_contract;
            }
        }

        /**
         * Doanh số tính hoa hồng được hưởng
         -
         - Doanh số tiêu chuẩn
         - = Doanh số tiêu chuẩn hàng hóa + dịch vụ đính kèm + 16 + 13 (Nếu 13 < 0 lấy 13 )
         */
        get commission_sale() {
            if (this.created_at <= '2023-07-01') {
                const value = this.net_price.product + this.net_price.repair_service;
                const redundancy_cost = this._redundancy_cost || 0;
                if (this.discount_rate_before_vat >= 0 && this.discount_rate_before_vat >= redundancy_cost) {
                    return value;
                } else {
                    return value + this.discount_rate_before_vat - redundancy_cost
                }
            }
            return (this.base_commission_sale || 0) - (this._redundancy_cost || 0) + (this.discount_rate_before_vat < 0 ? this.discount_rate_before_vat : 0);
        }

        /**
         * Chi phí thực hiện HD: chi phí hoa hồng nhân viên = Thưởng năng suất phòng thực hiện + Thưởng năng suất phòng tham gia
         * @returns {*}
         */
        get employee_commission() {
            return this.department_main.commission_get + this.departments_support.reduce((acc, cur) => {
                return acc + (cur.commission_get || 0);
            }, 0);
        }

        /**
         *
         * @returns {number}
         */
        get total_contract_execution_costs() {
            let total = this.employee_commission;
            this.contract_execution_costs.forEach(key => {
                total += parseNumberString(this[key]);
            })
            return total;
        }

        /**
         * Lợi nhuận gộp XĐKQKD
         * = Giá trị hợp đồng trước thuế (hàng hoá + dịch vụ sửa chữa + chi phí khác)
         * - Hạch toán giá thành
         * - Thưởng thực hiện hợp đồng trước thuế
         * - Chi phí công tác
         * - Chi phí dự phòng
         * @returns {*}
         */
        get gross_profit() {
            return Number(this.before_vat.product) + Number(this.before_vat.repair_service) + Number(this.before_vat.other_cost)
                - this.cost_price - this.total_contract_execution_costs - this._bonus_contract_before_vat - this.additional_cost_contract - (this._redundancy_cost || 0);
        }

        // Thuế TNCN tạm tính dự kiến
        get contract_tndn() {
            return Math.round(this.gross_profit * this.tndn_percent_config / 100);
        }

        // Lãi sau thuế XĐKQKD
        get gross_profit_final() {
            return Math.round(this.gross_profit - this.contract_tndn);
        }

        // Hiệu quả thực hiện hợp đồng
        get effective_performance_of_contract() {
            return this.gross_profit_final / this.net_price.total * 100;
        }

        checkHasRegulation(data) {
            if (!data.department_main.regulation.id || data.departments_support.find(d => !d.regulation.id)) {
                toastr.warning('Không tìm được quy chế phù hợp, vui lòng kiểm tra lại cài đặt quy chế phòng ban, bộ phận.');
                return false;
            }
            return true
        }

        isInvalidData(data, isBigBoss, allowEmpty = false) {
            if (data.approver_id || data.status) {
                if (!this.checkHasRegulation(data)) {
                    return true;
                }
                this.errors = data.department_main.errors;
                if (this.errors.totalDiff100) {
                    toastr.warning('Tổng % phân chia tỷ lệ Thưởng thực hiện hợp đồng phải là 100%.');
                    return true;
                } else if (this.errors.totalMonthIs100) {
                    toastr.warning('Tổng % phân chia tỷ lệ Thưởng năng suất phải là 100%.');
                    return true;
                } else if (!isBigBoss && !data.approver_id && this.errors.keyChanged) {
                    toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn');
                    return true;
                }
            }
            return false;
        }

        get submit_data() {
            return {
                source_of_capital: this.source_of_capital,
                discount_tndn_percent: this._discount_tndn_percent || 0,
                redundancy_cost: this._redundancy_cost || 0,
                bonus_contract_before_vat: this._bonus_contract_before_vat || 0,
                department_main: this.department_main.submit_data,
                departments_support: this.departments_support.map(val => val.submit_data),
                total_contract_execution_costs: this.total_contract_execution_costs,
                over_date: this.over_date,
                contract_execution_costs: {
                    employee_commission: this.employee_commission,
                    delivery_cost: this._delivery_cost || 0,
                    loading_cost: this._loading_cost || 0,
                    install_cost: this._install_cost || 0,
                    transfer_cost: this._transfer_cost || 0,
                    money_transfer_cost: this._money_transfer_cost || 0,
                    stock_interest_cost: this._stock_interest_cost || 0,
                    receiving_guests: this._receiving_guests || 0,
                    other_cost: this._other_cost || 0
                }
            }
        }
    }
</script>
