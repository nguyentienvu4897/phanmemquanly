<script>
    class Norm {
        constructor(form, parent) {
			this.no_set = [];
            this.parent = parent;
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get submit_data() {
            return {
                product_id: this.parent.id,
                job_type_id: this.job_type_id,
                sp1: this._sp1,
                sp2: this._sp2
            }
        }

        get sp1() {
            return this._sp1;
        }

        set sp1(value) {
            this._sp1 = Number(value);
        }

        get sp2() {
            return this._sp2;
        }

        set sp2(value) {
            this._sp2 = Number(value);
        }

        get index() {
            for (let i = 0; i < this.parent.norms.length; i++) {
                if (this.parent.norms[i] == this) return i;
            }
            return null;
        }

        get types() {
            let used = this.parent.norms.reduce((acc, cur) => {
                if (cur != this) acc.push(cur.job_type_id);
                return acc;
            }, []);
            return this.parent.job_types.filter(val => !arrayInclude(used, val.id));
        }
    }
</script>
