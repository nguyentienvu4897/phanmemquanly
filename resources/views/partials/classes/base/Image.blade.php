<script>
    class Image extends BaseChildClass {
        constructor(form, parent) {
            super(form, parent);
			this.no_set = [];
        }

        before(form) {
            this.pre = randomString(20);
            this.id = '';
            this.path = "{{ asset('img/icons/image-icon.png') }}";
        }

        after(form) {
            let self = this;
            $(document).on('change', `#${this.element_id}`, function(e) {
                let fr = new FileReader();
                fr.readAsDataURL(this.files[0]);
                fr.onload = function(e) {
                    self.path = this.result;
                    if (self.parent.scope) self.parent.scope.$apply();
                };
            })
        }

        get element_id() {
            return this.pre + '-' + this.id;
        }

        get file() {
            if (!$(`#${this.element_id}`).get(0)) return null;
            return $(`#${this.element_id}`).get(0).files[0];
        }

        get submit_data() {
            return this.file;
        }
    }
</script>
