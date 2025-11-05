<script>

    class SupportAccounting extends BaseClass {
        before() {
            this.decimal = ['after_commission_percent_request', 'month_percent_request',
                'month_percent_approved', 'after_commission_percent_approved', 'department_main_commission_sale_percent_request',
                'pre_deposit_fund_before_export'
            ];
            this.contract_execution_costs = ['delivery_cost', 'loading_cost', 'install_cost', 'transfer_cost',
                'money_transfer_cost', 'stock_interest_cost', 'other_cost'
            ];
            this.number = [...this.contract_execution_costs];
            this.currentInputType = '';

            this.type2Operator = {
                1: '>',
                2: '>=',
                3: '',
                4: '<=',
                5: '<',
            }
        }

        after() {
            this.market_development_percent = this.market_development_percent || 0;
            if (this.status === 0) {
                this.department_request = {}
            } else {
                if (!this.department_request) {
                    this.department_request = {}
                }
                if (!this.department_approved) {
                    this.department_approved = Object.assign({}, this.department_request)
                }
            }
            if (!Number(this.vat_percent)) {
                this.tndn_tax = 0;
            }
        }

        setInputType(type) {
            this.currentInputType = type;
        }

        get valid_date() {
            if (!this._valid_date) return '';
            return moment(this._valid_date, "YYYY-MM-DD").format("DD/MM/YYYY");
        }

        set valid_date(value) {
            if (!value) return this._valid_date = null;
            this._valid_date = moment(value, "YYYY-MM-DD");
        }

        get documents() {
            return (this.valid_approve_document || '').split(', ').map(val => val.trim()).filter(val => !!val);
        }

        get market_development_percent() {
            return this._market_development_percent || 0;
        }

        set market_development_percent(value) {
            value = Number(value);
            if (value < 0) value = 0;
            this._market_development_percent = value;
        }

        get market_development_cost() {
            if (this.currentInputType === 'market_development_cost' || this.mode === 'show') {
                return (this._market_development_cost || 0).toLocaleString('en');
            } else {
                return Math.round((this._market_development_percent || 0) * this.cost_for_market_development / 100).toLocaleString('en');
            }
        }

        set market_development_cost(value) {
            let market_development_cost = parseNumberString(value);
            if (market_development_cost < 0) market_development_cost = 0;
            if (market_development_cost > this.cost_for_market_development) market_development_cost = this.cost_for_market_development;
            this._market_development_cost = market_development_cost;
            if (this.mode !== 'show') {
                if (this.cost_for_market_development) this._market_development_percent = market_development_cost / this.cost_for_market_development * 100;
            }
        }

        get market_development_tax() {
            if (this.mode === 'show') return this._market_development_tax;
            return Math.round(parseNumberString(this.market_development_cost) * this.cptt_tax / 100);
        }

        set market_development_tax(value) {
            this._market_development_tax = Number(value);
        }

        // Chi phí KD được hưởng
        get employee_get_before_tndn() {
            return this.employee_get_before_market_development - ((this._market_development_percent || 0) * this.cost_for_market_development / 100);
        }

        get tndn() {
            if (this.mode === 'show') return this._tndn;

            if (Number(this.vat_percent) && this.cost_for_tndn >= this.employee_get_before_tndn && this.cost_for_tndn > 0) {
                return Math.round(Number(this.cost_for_tndn) * this.tndn_tax / 100);
            } else
                return 0;
        }

        set tndn(value) {
            this._tndn = Number(value);
        }

        // Chênh lệch còn lại KD được hưởng
        get employee_get() {
            if (this.employee_get_before_tndn <= 0) return this.employee_get_before_tndn;
            return this.employee_get_before_tndn - this.tndn;
        }

        get gain_from_contract() {
            let value = this.before_vat.total - this.customer_cost - parseNumberString(this.market_development_cost);
            if (this.employee_get >= 0) {
                value -= this.employee_get;
            }
            return value;
        }

        // Doanh số tính thưởng năng suất
        get sale_commission() {
            let value = this.net_price.product + this.net_price.service_pack + this.net_price.repair_service;
            if (this.employee_get >= 0) {
                return value;
            } else {
                return value + this.employee_get;
            }
        }

        /**
         * Phòng thực hiện
         */
        // theo quy chế
        get department_main_regulation() {
            const regulation = this.get_department_regulation(this.department_main.regulations)
            if (regulation) {
                this.month_percent_regulation = regulation.month_percent
                this.after_commission_percent_regulation = regulation.after_commission_percent
                regulation.department_name = this.department_main.department_name
                regulation.employees = this.department_main.employees
                regulation.commission_sale_percent = this.department_main.commissions_percent
                return regulation;
            }
            return {}
        }

        // % và số tiền khi nhập đề xuất
        get department_main_value() {
            if (this.status !== 1) {
                const commission_sale_percent = this.department_request.commission_sale_percent || this.department_main.commissions_percent;
                const commission_sale = this.sale_commission * commission_sale_percent / 100;
                const project_department_percent = this.department_request.project_department_percent || this.department_main.project_department_percent;
                const project_department_commission = this.project_department_commission * project_department_percent / 100;
                const profit_after_regulation_percent = this.department_request.profit_after_regulation_percent || this.department_main.profit_after_regulation_percent;
                const profit_after_regulation_amount = this.profit_after_regulation_department_amount * profit_after_regulation_percent / 100;
                const month_percent = this.department_request.month_percent || this.department_main_regulation.month_percent;
                const after_commission_percent = this.department_request.after_commission_percent || this.department_main_regulation.after_commission_percent;
                const commission_get_percent = Number(month_percent) + Number(after_commission_percent);
                const commission_get = commission_sale * commission_get_percent / 100;
                const diff_employee_percent = this.department_request.diff_employee_percent || this.department_main_regulation.employee_percent;
                const diff_part_lead_percent = this.department_request.diff_part_lead_percent || this.department_main_regulation.part_percent;
                const diff_department_lead_percent = this.department_request.diff_department_lead_percent || this.department_main_regulation.department_percent;
                const pre_deposit_fund_before_export_percent = this._pre_deposit_fund_before_export || 0;
                const pre_deposit_fund_before_export_amount = commission_sale * pre_deposit_fund_before_export_percent / 100
                return {
                    commission_sale_percent,
                    commission_sale,
                    commission_get_percent,
                    commission_get,
                    month_percent,
                    month_amount: commission_sale * month_percent / 100 ,
                    after_commission_percent,
                    after_settlement_amount: commission_sale * after_commission_percent / 100,
                    diff_employee_percent,
                    diff_employee_amount: this.diff * diff_employee_percent / 100,
                    diff_part_lead_percent,
                    diff_part_amount: this.diff * diff_part_lead_percent / 100,
                    diff_department_lead_percent,
                    diff_department_amount: this.diff * diff_department_lead_percent / 100,
                    objectable_id: this.department_main.objectable_id,
                    objectable_type: this.department_main.objectable_type,
                    objectable_name: this.department_main.objectable_name,
                    department_id: this.department_main.department_id,
                    employee_percent: this.department_main_regulation.employee_percent,
                    part_percent: this.department_main_regulation.part_percent,
                    department_percent: this.department_main_regulation.department_percent,
                    employees: this.department_main_regulation.employees,
                    regulation_id: this.department_main_regulation.id,
                    month_type: this.department_main_regulation.month_type,
                    risk_fund_amount: this.risk_fund * commission_sale / 100,
                    risk_fund_percent: this.risk_fund,
                    project_department_percent,
                    project_department_commission,
                    profit_after_regulation_percent,
                    profit_after_regulation_amount,
                    pre_deposit_fund_before_export_percent,
                    pre_deposit_fund_before_export_amount
                }
            } else {
                const commission_sale_percent = this.department_approved.commission_sale_percent || this.department_request.commission_sale_percent || this.department_main.commissions_percent;
                const commission_sale = this.sale_commission * commission_sale_percent / 100;
                const project_department_percent = this.department_approved.project_department_percent || this.department_request.project_department_percent || this.department_main.project_department_percent;
                const project_department_commission = this.project_department_commission * project_department_percent / 100;
                const profit_after_regulation_percent = this.department_approved.profit_after_regulation_percent || this.department_request.profit_after_regulation_percent || this.department_main.profit_after_regulation_percent;
                const profit_after_regulation_amount = this.profit_after_regulation_department_amount * profit_after_regulation_percent / 100;
                const month_percent = this.department_approved.month_percent || this.department_request.month_percent || this.department_main_regulation.month_percent;
                const after_commission_percent = this.department_approved.after_commission_percent || this.department_main_regulation.after_commission_percent;
                const commission_get_percent = Number(month_percent) + Number(after_commission_percent);
                const commission_get = commission_sale * commission_get_percent / 100;
                const diff_employee_percent = this.department_approved.diff_employee_percent || this.department_request.diff_employee_percent || this.department_main_regulation.employee_percent;
                const diff_part_lead_percent = this.department_approved.diff_part_lead_percent || this.department_request.diff_part_lead_percent || this.department_main_regulation.part_percent;
                const diff_department_lead_percent = this.department_approved.diff_department_lead_percent ||  this.department_request.diff_department_lead_percent || this.department_main_regulation.department_percent;
                const diff_employee_amount = Math.round(this.diff * diff_employee_percent / 100);
                const diff_part_amount = Math.round(this.diff * diff_part_lead_percent / 100);
                const diff_department_amount = this.diff - diff_employee_amount - diff_part_amount;
                const pre_deposit_fund_before_export_percent = this.department_main.pre_deposit_fund_before_export_percent
                const pre_deposit_fund_before_export_amount = this.department_main.pre_deposit_fund_before_export_amount
                return {
                    commission_sale_percent,
                    commission_sale,
                    commission_get_percent,
                    commission_get,
                    month_percent,
                    month_amount: commission_sale * month_percent / 100,
                    after_commission_percent,
                    after_settlement_amount: commission_sale * after_commission_percent / 100,
                    diff_employee_percent,
                    diff_employee_amount,
                    diff_part_lead_percent,
                    diff_part_amount,
                    diff_department_lead_percent,
                    diff_department_amount,
                    objectable_id: this.department_main.objectable_id,
                    objectable_type: this.department_main.objectable_type,
                    objectable_name: this.department_main.objectable_name,
                    department_id: this.department_main.department_id,
                    employee_percent: this.department_main_regulation.employee_percent,
                    part_percent: this.department_main_regulation.part_percent,
                    department_percent: this.department_main_regulation.department_percent,
                    employees: this.department_main_regulation.employees,
                    regulation_id: this.department_main_regulation.id,
                    month_type: this.department_main_regulation.month_type,
                    risk_fund_amount: this.risk_fund * commission_sale / 100,
                    risk_fund_percent: this.risk_fund,
                    project_department_percent,
                    project_department_commission,
                    profit_after_regulation_percent,
                    profit_after_regulation_amount,
                    pre_deposit_fund_before_export_percent,
                    pre_deposit_fund_before_export_amount
                }
            }

        }

        get diff() {
            return Math.round(this.employee_get > 0 ? this.employee_get : 0);
        }

        get risk_fund_amount() {
            return Math.round(this.risk_fund * this.department_main_value.commission_sale / 100);
        }

        /**
         * Phòng hỗ trợ
         */
        set departments_support(value) {
            this._departments_support = value;
        }

        get departments_support() {
            let rows = [];
            let str_arr = ['19'];
            let index = 0;
            const commissions_percent = (100 - this.department_main_value.commission_sale_percent) / this._departments_support.length
            for (let ds of this._departments_support) {
                let regulation = this.get_department_regulation(ds.regulations)
                if (regulation) {
                    regulation.objectable_name = ds.department_name;
                    regulation.employees = ds.employees
                    regulation.commission_sale_percent = commissions_percent;
                    regulation.commission_sale = commissions_percent * this.sale_commission / 100;
                    regulation.month_amount = Number(regulation.month_percent) * regulation.commission_sale / 100
                    regulation.after_settlement_amount = Number(regulation.after_commission_percent || 0) * regulation.commission_sale / 100
                    regulation.commission_get_percent = Number(regulation.month_percent || 0) + Number(regulation.after_commission_percent);
                    regulation.commission_get = Number(regulation.month_amount) + Number(regulation.after_settlement_amount);
                    regulation.risk_fund_percent = ds.risk_fund
                    regulation.risk_fund_amount = ds.risk_fund * regulation.commission_sale / 100;
                    regulation.regulation_id = regulation.id
                    regulation.diff_employee_percent = regulation.employee_percent;
                    regulation.diff_part_lead_percent = regulation.part_percent;
                    regulation.diff_department_lead_percent = regulation.department_percent;
                    rows.push(regulation)
                } else {
                    ds.risk_fund_percent = ds.risk_fund;
                    ds.risk_fund_amount = null;
                    rows.push(ds)
                }

                str_arr.push(21 + (index + 1) * 4)
                index += 1;
            }
            this.stt = rows.length * 4;
            this.commission_str = str_arr.join(' - ')
            return rows
        }

        // function lấy về quy chế tương ứng theo giá bán với giá net
        get_department_regulation(regulations) {
            // nếu là hdnt và có sp bán dưới giá net thì sẽ lấy theo hàng hóa bán dưới giá net nhất
            let rate;
            if (this.is_rule_contract && this.product_minimum_under_net_price?.percent < 0) {
                rate = this.product_minimum_under_net_price.percent
            } else {
                rate = Number(this.net_price.total) ? Number(this.employee_get_before_tndn) / Number(this.net_price.total) * 100 : 0
            }
            rate = roundNumber(rate, 2);
            let regulations_match = [];
            for (const r of regulations) {
                const operator = this.type2Operator[r.condition_compare_operator];
                const operatorEnd = r.condition_compare_value_end_operator;
                const value_start = Number(r.condition_compare_value_start);
                const value_end = Number(r.condition_compare_value_end);
                let isOK = false;
                if (rate > 0) {
                    if (operator === '>' && rate > value_start) {
                        if (operatorEnd == 1 && rate <= value_end) {
                            isOK = true
                        } else if (operatorEnd == 2 && rate < value_end) {
                            isOK = true
                        }
                    } else if (operator === '>=' && rate >= value_start) {
                        if (operatorEnd == 1 && rate <= value_end) {
                            isOK = true
                        } else if (operatorEnd == 2 && rate < value_end) {
                            isOK = true
                        }
                    }

                } else if (rate < 0){
                    let rate_ = Math.abs(rate);
                    if (operator === '<' && rate_ > value_start) {
                        if (operatorEnd == 1 && rate_ <= value_end) {
                            isOK = true
                        } else if (operatorEnd == 2 && rate_ < value_end) {
                            isOK = true
                        }
                    } else if (operator === '<=' && rate_ >= value_start) {
                        if (operatorEnd == 1 && rate_ <= value_end) {
                            isOK = true
                        } else if (operatorEnd == 2 && rate_ < value_end) {
                            isOK = true
                        }
                    }
                } else {
                    if (operator === '>=' && rate === value_start) {
                        isOK = true
                    } else if (operator === '<=' && (rate === value_start || rate === value_end)) {
                        isOK = true
                    }
                }
                if (isOK) {
                    regulations_match.push(r)
                }
            }
            // lấy quy chế có tổng % theo tháng + sau quyết toán thấp nhất
            regulations_match = regulations_match.sort(function (a, b) {
                return (Number(a.month_percent) + Number(a.after_commission_percent)) - (Number(b.month_percent) + Number(b.after_commission_percent))
            })
            return regulations_match[0]
        }

        get total_commission_get() {
            return this.departments_support.reduce((acc, cur) => {
                return acc + cur.commission_get;
            }, 0) + (this.department_main_value.commission_get || 0)
        }

        get total_contract_execution_costs() {
            let total = 0;
            this.contract_execution_costs.forEach(key => {
                total += parseNumberString(this[key]);
            })
            return total;
        }

        // Lợi nhuận gộp XĐKQKD
        get gross_profit() {
            return this.gain_from_contract - this.capital_cost - this.total_contract_execution_costs - this.total_commission_get - Number(this.vat_extra_cost) - this.tndn;
        }

        // Lợi nhuận gộp tính thuế
        get gross_profit_tax() {
            return this.before_vat.total - this.capital_cost - this.total_contract_execution_costs - this.extra.total;
        }

        // Thuế TNCN tạm tính (hợp đồng)
        get contract_tndn() {
            return Math.round(this.gross_profit_tax * this.tndn_tax / 100 - this.vat_extra_cost);
        }

        // Lãi sau thuế XĐKQKD
        get interest_after_tax() {
            return this.gross_profit - this.contract_tndn - this.total_commission_get;
        }

        // Hiệu quả thực hiện hợp đồng
        get effective_performance_of_contract() {
            return this.interest_after_tax / this.net_price.total * 100;
        }

        get submit_data() {
            return {
                market_development_percent: this._market_development_percent || 0,
                market_development_cost: parseNumberString(this.market_development_cost),
                commission_get_percent: this.commission_get_percent || 0,
                commission_get: this.commission_get || 0,
                total_commission_get: this.total_commission_get || 0,
                tndn_tax: this.tndn_tax,
                cptt_tax: this.cptt_tax,
                total_contract_execution_costs: this.total_contract_execution_costs,
                contract_execution_costs: {
                    delivery_cost: this._delivery_cost,
                    loading_cost: this._loading_cost,
                    install_cost: this._install_cost,
                    transfer_cost: this._transfer_cost,
                    money_transfer_cost: this._money_transfer_cost,
                    stock_interest_cost: this.stock_interest_cost,
                    other_cost: this.other_cost
                },
                valid_comment: this.valid_comment,
                department_regulation: this.department_main_regulation,
                department_request: this.department_request,
                department_main: this.department_main_value,
                departments_support: this.departments_support
            }
        }

        checkHasRegulation(data) {
            if (!data.department_regulation || !data.department_regulation.objectable_id) {
                toastr.warning('Không tìm được quy chế phù hợp, vui lòng kiểm tra lại cài đặt quy chế phòng ban, bộ phận.');
                return false;
            }
            return true
        }

        checkCommissionPercent(data, errors) {
            let department_request = {}
            if (!Number(data.department_request.month_percent)) {
                department_request.month_percent = true
            }

            if (!Number(data.department_request.after_commission_percent)) {
                department_request.after_commission_percent = true
            }
            if (department_request.month_percent || department_request.after_commission_percent) {
                toastr.warning('Vui lòng nhập % hưởng hoa hồng theo tháng, theo quý.');
                errors.department_request = department_request;
            }
            return errors
        }

        isDiffValue(obj1, obj2, key) {
            return obj1[key] && Number(obj1[key]) !== Number(obj2[key]);
        }

        checkTotal100(data, errors) {
            if (data.department_request.diff_employee_percent ||data.department_request.diff_part_lead_percent || data.department_request.diff_department_lead_percent) {
                const total =  Number(data.department_request.diff_employee_percent || 0) +
                    Number(data.department_request.diff_part_lead_percent || 0) +
                    Number(data.department_request.diff_department_lead_percent || 0);
                if (total !== 100) {
                    if (!errors.department_request) {
                        errors.department_request = {}
                    }
                    errors.department_request = {
                        ...errors.department_request,
                        diff_employee_percent: true,
                        diff_part_lead_percent: true,
                        diff_department_lead_percent: true
                    }
                    toastr.warning('Tổng % phân chia tỷ lệ chưa đủ 100%.');
                }
            }
            return errors
        }

        validateBeforeSubmit(data, isBigBoss) {
            if (!this.checkHasRegulation(data)) {
                return false;
            }

            let errors = {};
            const request = data.department_request, regulation = data.department_regulation;
            if (this.status === 0) {
                if (!isBigBoss) {
                    let department_request = {}
                    if (this.isDiffValue(request, regulation, 'month_percent')) {
                        department_request.month_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'after_commission_percent')) {
                        department_request.after_commission_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'diff_employee_percent')) {
                        department_request.diff_employee_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'diff_part_lead_percent')) {
                        department_request.diff_part_lead_percent = true;
                    }

                    if (this.isDiffValue(request, regulation, 'diff_department_lead_percent')) {
                        department_request.diff_department_lead_percent = true;
                    }

                    if (Object.keys(department_request).length !== 0) {
                        errors.department_request = department_request;
                        toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất mới của bạn.');
                    }

                    if (parseFloat(this.tndn_tax) !== parseFloat(this.department_main.tndn_tax)) {
                        errors.tndn_tax = true;
                        toastr.warning('Vui lòng chuyển duyệt để được phê duyệt đề xuất Thuế TNCN tạm tính mới của bạn.');
                    }

                } else {
                    if (data.department_regulation.change_approver) {
                        errors = this.checkCommissionPercent(data, errors)
                    }
                }

                if (data.department_request.month_percent || data.department_request.after_commission_percent) {
                    errors = this.checkCommissionPercent(data, errors)
                }

                this.checkTotal100(data, errors);
            }

            return errors
        }
    }
</script>
