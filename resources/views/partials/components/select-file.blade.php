angular.module("App").directive("selectNgFile", function() {
    return {
        require: "ngModel",
        link: function postLink(scope,elem,attrs,ngModel) {
            elem.on("change", function(e) {
                const file = elem[0].files[0];
                ngModel.$setViewValue(file);
            })
        }
    }
});
