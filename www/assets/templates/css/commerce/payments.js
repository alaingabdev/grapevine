window.CommercePayments = (function() {
    var paymentForm = false,
        submitHandlers = {};

    var api = {
        getForm: function() {
            if (paymentForm) {
                return paymentForm;
            }
            paymentForm = document.getElementById('c-choose-payment-form');
            return paymentForm;
        },

        getChosenMethodID: function() {
            var radios = this.getForm().querySelectorAll('input[name=choose_payment_method]');
            var method = false;
            for (var i = 0; i< radios.length; i++) {
                if (radios[i].checked) {
                    method = radios[i].value;
                }
            }
            return method;
        },

        loadAsynchronously: function(file, callback) {
            var d = document,
                o = d.createElement('script'),
                s = d.getElementsByTagName('script')[0];
            o.src = file;
            if (callback) {
                o.addEventListener('load', function (e) {
                    callback(null, e);
                });
            }
            s.parentNode.insertBefore(o, s);
        },

        onReady: function(callback) {
            if (document.readyState != 'loading') {
                callback();
            }
            else if (document.addEventListener) {
                document.addEventListener('DOMContentLoaded', callback);
            }
            else {
                document.attachEvent('onreadystatechange', function() {
                    if (document.readyState != 'loading') {
                        callback();
                    }
                });
            }
        },

        onSubmit: function(id, callback) {
            submitHandlers[Number(id)] = callback;
        },

        addEventListener: function (el, eventName, handler) {
            if (el.addEventListener) {
                el.addEventListener(eventName, handler);
            }
            else {
                el.attachEvent('on' + eventName, function(){
                    handler.call(el);
                });
            }
        }
    };

    /**
     * Make the onSubmit handler work
     */
    api.onReady(function () {
        var form = api.getForm();
        if (form) {
            api.addEventListener(form, 'submit', function (e) {
                var selected = Number(api.getChosenMethodID());
                if (submitHandlers.hasOwnProperty(selected)) {
                    return submitHandlers[selected](e, form);
                }
            });
        }
    });

    return api;
})();
