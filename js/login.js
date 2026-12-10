(function () {
  "use strict";

  var form = document.getElementById("loginForm");
  if (!form) {
    return;
  }

  var passwordInput = document.getElementById("password");
  var togglePassword = document.getElementById("togglePassword");
  var message = document.getElementById("loginMessage");

  togglePassword.addEventListener("click", function () {
    var showing = passwordInput.type === "text";
    passwordInput.type = showing ? "password" : "text";
    this.setAttribute("aria-label", showing ? "Show password" : "Hide password");
    this.querySelector("i").className = showing ? "fa fa-eye" : "fa fa-eye-slash";
  });

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    if (!form.checkValidity()) {
      form.reportValidity();
      return;
    }
    message.textContent = "Signed in successfully";
    message.className = "login_message success";
  });
})();
