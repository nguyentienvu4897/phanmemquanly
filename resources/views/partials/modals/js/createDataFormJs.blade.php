app.factory('Data', function ($rootScope) {
    let data = {
        product: '',
        device_error: ''
    };

    return {
        getProduct: function () {
            return data.product;
        },
        setProduct: function (product) {
            data.product = product;
            $rootScope.$broadcast('getData');
        },

        getDeviceError: function () {
            return data.device_error;
        },
        setDeviceError: function (device_error) {
            data.device_error = device_error;
        },
        

    }
});
