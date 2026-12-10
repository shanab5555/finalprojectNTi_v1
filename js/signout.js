(function () {
  "use strict";

  var button = document.getElementById("signOutButton");
  if (!button) {
    return;
  }

  button.addEventListener("click", function () {
    localStorage.removeItem("feaneRememberedUser");
    sessionStorage.removeItem("feaneUser");

    var message = document.getElementById("signoutMessage");
    message.textContent = "You have been signed out.";
    message.className = "login_message success";

    window.setTimeout(function () {
      window.location.href = "login.html";
    }, 900);
  });
})();
