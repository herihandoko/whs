/*=========================================================================================
    File Name: form-tooltip-valid.js
    Description: form tooltip validation etc..
    ----------------------------------------------------------------------------------------
    Item Name: Vuexy  - Vuejs, HTML & Laravel Admin Dashboard Template
    Author: Pixinvent
    Author URL: hhttp://www.themeforest.net/user/pixinvent
==========================================================================================*/
(function (window, document, $) {
  'use strict';

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  // Loop over them and prevent submission
  $('.needs-validation button[type="submit"]').click(function (e) {
    var form = $(this).closest('.needs-validation');
    if (form[0] && form[0].checkValidity() === false) {
      e.preventDefault();
      e.stopPropagation();
    }
    form.addClass('was-validated');
  });
})(window, document, jQuery);
