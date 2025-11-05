@include('partials.classes.delivery_international_general.DeliveryInternationalGeneralContNationTab')
@include('partials.classes.delivery_international_general.DeliveryInternationalGeneralContTab')
@include('partials.classes.delivery_international_general.DeliveryInternationalGeneralSeparateTab')
@include('partials.classes.delivery_international_general.DeliveryInternationalGeneralSeparatePortTab')
<script>
    class DeliveryInternationalGeneralTab extends BaseChildClass {

        before(form) {
            this.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
        }

        after(form) {
            let id = generateId;
            if (!this.name) {
                this.name = `Nhà cung cấp ${this.parent.tabs.length + 1}`;
            }
            this.input_id = 'tab-name-' + id;
        }


        get cont_nation() {
            return this._cont_nation || [];
        }

        set cont_nation(value) {
            this._cont_nation = (value || []).map(val => new  DeliveryInternationalGeneralContNationTab(val, this));
        }

        get cont() {
            return this._cont || [];
        }

        set cont(value) {
            this._cont = (value || []).map(val => new  DeliveryInternationalGeneralContTab(val, this));
        }

        get separate() {
            return this._separate || [];
        }

        set separate(value) {
            this._separate = (value || []).map(val => new  DeliveryInternationalGeneralSeparateTab(val, this));
        }

        get separate_port() {
            return this._separate_port || [];
        }

        set separate_port(value) {
            this._separate_port = (value || []).map(val => new  DeliveryInternationalGeneralSeparatePortTab(val, this));
        }

        get supplier_id() {
            return this._supplier_id;
        }

        set supplier_id(value) {
            let self = this;
            let exist = this.parent.tabs.find(val=>val.supplier_id == value);
            if (!exist) {
                this._supplier_id = value;
                // Find supliers
                let s = this.suppliers.find(val=>val.id == value);
                this.name = s.fullname;
                //this.parent.supliers.push({'name': s.fullname, 'id': s.id});
            } else {
                this._supplier_id = '';
            }
            if (this.parent.tabs.length) {
                this.parent.supliers = [];
            }

            this.parent.tabs.forEach(function (c, index) {
                if (c._supplier_id) {
                    let sp = self.suppliers.find(val=>val.id == c._supplier_id);
                    self.parent.supliers.push({'name': sp.fullname, 'id': sp.id});
                }
            });
        }

        get sum_cont_nation() {
            return this.cont_nation.reduce((acc, cur) => {
                return acc + (cur.sum_total_fee || 0);
            }, 0);
        }

        get sum_cont() {
            return this.cont.reduce((acc, cur) => {
                return acc + (cur.sum_total_fee || 0);
            }, 0);
        }

        get sum_separate() {
            return this.separate.reduce((acc, cur) => {
                return acc + (cur.sum_total_fee || 0);
            }, 0);
        }

        get sum_separate_port() {
            return this.separate_port.reduce((acc, cur) => {
                return acc + (cur.sum_total_fee || 0);
            }, 0);
        }

        get sum_in_cont() {
            return this.sum_cont_nation + this.sum_cont;
        }

        get sum_in_separate() {
            return this.sum_separate + this.sum_separate_port;
        }

        get total_sum_fee() {
            return Number(this.sum_in_cont) || 0 + Number(this.sum_in_separate) || 0;
        }

        get submit_data() {
            return {
                name: this.name,
                supplier_id: this.supplier_id,
                sum_cont_nation: this.sum_cont_nation || 0,
                sum_cont: this.sum_cont || 0,
                sum_separate: this.sum_separate || 0,
                sum_separate_port: this.sum_separate_port || 0,
                sum_in_cont: this.sum_in_cont || 0,
                sum_in_separate: this.sum_in_separate || 0,
                total_sum_fee: this.total_sum_fee || 0,
				cont_nation: this.cont_nation.map(val => val.submit_data),
                cont: this.cont.map(val => val.submit_data),
                separate: this.separate.map(val => val.submit_data),
                separate_port: this.separate_port.map(val => val.submit_data)
            }
        }
    }
</script>
