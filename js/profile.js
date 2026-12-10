
(function () {

  var editButton = document.getElementById("editProfileButton");
  var form = document.getElementById("profileForm");
  var details = document.getElementById("personalDetails");
  var avatarUpload = document.getElementById("avatarUpload");
  var profileMessage = document.getElementById("profileMessage");
  var avatar = document.getElementById("headerAvatar");

  var currentAvatar = avatar ? avatar.src : "";
  var avatarReadPending = false;

  function showMessage(element, message, isError) {
    if (!element) return;

    element.textContent = message;
    element.classList.toggle("error", Boolean(isError));
  }

  function setEditing(isEditing) {
    form.hidden = !isEditing;
    details.hidden = isEditing;
    editButton.hidden = isEditing;

    if (isEditing) {
      form.elements.firstName.value =
        document.getElementById("firstNameDisplay").textContent;

      form.elements.lastName.value =
        document.getElementById("lastNameDisplay").textContent;

      form.elements.email.value =
        document.getElementById("emailDisplay").textContent;

      form.elements.phone.value =
        document.getElementById("phoneDisplay").textContent;

      form.elements.address.value =
        document.getElementById("addressDisplay").textContent;

      currentAvatar = avatar.src;
      avatarUpload.value = "";

      form.elements.firstName.focus();
    }
  }

  // Edit Profile
  editButton.addEventListener("click", function () {
    setEditing(true);
  });

  // Cancel Editing
  document.getElementById("cancelEditButton").addEventListener("click", function () {
    setEditing(false);
    showMessage(profileMessage, "", false);
  });

  // Avatar Preview
  avatarUpload.addEventListener("change", function () {
    var file = avatarUpload.files && avatarUpload.files[0];

    if (!file) {
      avatarReadPending = false;
      avatar.src = currentAvatar;
      showMessage(profileMessage, "", false);
      return;
    }

    if (!/^image\//.test(file.type)) {
      avatarUpload.value = "";
      showMessage(profileMessage, "Choose a valid image file.", true);
      return;
    }

    if (file.size > 1024 * 1024) {
      avatarUpload.value = "";
      showMessage(profileMessage, "Choose an image smaller than 1 MB.", true);
      return;
    }

    var reader = new FileReader();

    avatarReadPending = true;

    reader.addEventListener("load", function () {
      avatarReadPending = false;

      if (typeof reader.result === "string") {
        avatar.src = reader.result;
        showMessage(profileMessage, "", false);
      }
    });

    reader.addEventListener("error", function () {
      avatarReadPending = false;
      avatarUpload.value = "";
      avatar.src = currentAvatar;

      showMessage(
        profileMessage,
        "The selected image could not be previewed. Please choose another file.",
        true
      );
    });

    reader.readAsDataURL(file);
  });

  // Submit Profile Form
  form.addEventListener("submit", function (event) {

    if (avatarReadPending) {
      event.preventDefault();

      showMessage(
        profileMessage,
        "Please wait for the profile picture preview to finish.",
        true
      );

      return;
    }

    if (!form.reportValidity()) {
      event.preventDefault();
      return;
    }

    var firstName = form.elements.firstName.value.trim();
    var lastName = form.elements.lastName.value.trim();
    var phone = form.elements.phone.value.trim();
    var address = form.elements.address.value.trim();

    if (!firstName || !lastName || !address) {
      event.preventDefault();

      showMessage(
        profileMessage,
        "Please complete all required fields.",
        true
      );

      return;
    }

    if (!/^[0-9+(). -]{7,30}$/.test(phone)) {
      event.preventDefault();

      showMessage(
        profileMessage,
        "Enter a valid phone number.",
        true
      );

      return;
    }

    // Allow normal form submission to PHP
  });

  // Order Details
  document.querySelectorAll(".order-details-button").forEach(function (button) {

    button.addEventListener("click", function () {

      var expanded = button.getAttribute("aria-expanded") === "true";

      var panel = document.getElementById(
        button.getAttribute("aria-controls")
      );

      if (!panel) return;

      button.setAttribute("aria-expanded", String(!expanded));

      button.textContent = expanded
        ? "View Details"
        : "Hide Details";

      panel.hidden = expanded;
    });

  });

  // Notification Preferences
  var preferencesKey = "feaneDemoPreferences";

  document.querySelectorAll(".preference-row input").forEach(function (input) {

    input.addEventListener("change", function () {

      var message = document.getElementById("preferencesMessage");

      try {

        var preferences = JSON.parse(
          localStorage.getItem(preferencesKey) || "{}"
        );

        preferences[input.id] = input.checked;

        localStorage.setItem(
          preferencesKey,
          JSON.stringify(preferences)
        );

        showMessage(
          message,
          "Notification preference saved in this browser.",
          false
        );

      } catch (error) {

        showMessage(
          message,
          "This preference could not be saved.",
          true
        );

      }

    });

  });

  // Load Notification Preferences
  try {

    var savedPreferences = JSON.parse(
      localStorage.getItem(preferencesKey) || "{}"
    );

    ["orderNotifications", "offerNotifications"].forEach(function (id) {

      var input = document.getElementById(id);

      if (input && typeof savedPreferences[id] === "boolean") {
        input.checked = savedPreferences[id];
      }

    });

  } catch (error) {

    showMessage(
      document.getElementById("preferencesMessage"),
      "Saved notification preferences could not be loaded.",
      true
    );

  }
// Password Form

  // Navbar
  var toggler = document.querySelector(".navbar-toggler");

  if (toggler) {

    toggler.addEventListener("click", function () {

      var menu = document.getElementById("navbarSupportedContent");

      var expanded = this.getAttribute("aria-expanded") === "true";

      this.setAttribute("aria-expanded", String(!expanded));

      menu.classList.toggle("show", !expanded);

    });

  }

  document.querySelectorAll("#navbarSupportedContent .nav-link").forEach(function (link) {

    link.addEventListener("click", function () {

      var toggler = document.querySelector(".navbar-toggler");
      var menu = document.getElementById("navbarSupportedContent");

      if (toggler) {
        toggler.setAttribute("aria-expanded", "false");
      }

      if (menu) {
        menu.classList.remove("show");
      }

    });

  });

})();
