<script>
    class BaseChildClass {
        constructor(form, parent = null) {
			this.no_set = [];
			this.parent = parent;
            this.before(form);

			initGetSet(this);

            if (form) {
				for (let key in form) {
					if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
            this.after(form);
        }

		get scope() {
            return this.parent.scope;
        }

		get mode() {
			return this.parent.mode;
		}

        before(form) {

        }

        after(form) {

        }

        get mode() {
            return this.parent.mode;
        }
    }
</script>
