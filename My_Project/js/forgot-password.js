(function () {
  "use strict";

  var form = document.getElementById("forgotPasswordForm");
  if (!form) {
    return;
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    var message = document.getElementById("forgotPasswordMessage");
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    message.textContent = "Password reset is not available yet because email delivery is not configured.";
    message.className = "login_message";
  });
})();
