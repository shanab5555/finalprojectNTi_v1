
(function () {
  "use strict";

  var sidebar = document.getElementById("adminSidebar");
  var menuToggle = document.getElementById("adminMenuToggle");
  var navItems = document.querySelectorAll(".admin_nav_item");

  var sections = {
    dashboard: document.getElementById("dashboardSection"),
    orders: document.getElementById("ordersSection"),
    reservations: document.getElementById("reservationsSection"),
    menu: document.getElementById("menuSection"),
    customers: document.getElementById("customersSection")
  };

  function showSection(name) {
    navItems.forEach(function (item) {
      item.classList.toggle("active", item.dataset.section === name);
    });

    Object.keys(sections).forEach(function (key) {
      if (sections[key]) {
        sections[key].classList.toggle("active", key === name);
      }
    });

    if (sidebar) {
      sidebar.classList.remove("open");
    }
  }

  navItems.forEach(function (item) {
    item.addEventListener("click", function () {
      showSection(item.dataset.section);
    });
  });

  document.querySelectorAll("[data-go]").forEach(function (button) {
    button.addEventListener("click", function () {
      showSection(button.dataset.go);
    });
  });

  if (menuToggle && sidebar) {
    menuToggle.addEventListener("click", function () {
      sidebar.classList.toggle("open");
    });
  }

  // Add product modal
  var modal = document.getElementById("adminModal");
  var addMenuButton = document.getElementById("addMenuButton");

  if (modal && addMenuButton) {
    var closeModal = modal.querySelector(".admin_modal_close");

    function setModal(open) {
      modal.classList.toggle("open", open);
      modal.setAttribute("aria-hidden", open ? "false" : "true");
    }

    addMenuButton.addEventListener("click", function () {
      setModal(true);
    });

    if (closeModal) {
      closeModal.addEventListener("click", function () {
        setModal(false);
      });
    }

    modal.addEventListener("click", function (event) {
      if (event.target === modal) {
        setModal(false);
      }
    });

    // لا نستخدم preventDefault هنا.
    // الفورم يرسل البيانات مباشرة إلى backendAddItem.php.
  }

  // Delete modal
  var deleteMenuModal = document.getElementById("deleteMenuModal");
  var deleteMenuItemName = document.getElementById("deleteMenuItemName");
  var cancelMenuDelete = document.getElementById("cancelMenuDelete");
  var confirmMenuDelete = document.getElementById("confirmMenuDelete");
  var pendingMenuCard = null;

  function setDeleteMenuModal(open) {
    if (deleteMenuModal) {
      deleteMenuModal.classList.toggle("open", open);
      deleteMenuModal.setAttribute("aria-hidden", open ? "false" : "true");
    }
  }

  document.querySelectorAll(".admin_menu_delete").forEach(function (button) {
    button.addEventListener("click", function () {
      pendingMenuCard = button.closest(".admin_menu_card");

      if (pendingMenuCard && deleteMenuItemName) {
        deleteMenuItemName.textContent =
          pendingMenuCard.querySelector("h3").textContent;

        setDeleteMenuModal(true);
      }
    });
  });

  if (cancelMenuDelete) {
    cancelMenuDelete.addEventListener("click", function () {
      pendingMenuCard = null;
      setDeleteMenuModal(false);
    });
  }

  if (confirmMenuDelete) {
    confirmMenuDelete.addEventListener("click", function () {
      if (pendingMenuCard) {
        pendingMenuCard.remove();
      }

      pendingMenuCard = null;
      setDeleteMenuModal(false);
    });
  }

  if (deleteMenuModal) {
    deleteMenuModal.addEventListener("click", function (event) {
      if (event.target === deleteMenuModal) {
        pendingMenuCard = null;
        setDeleteMenuModal(false);
      }
    });
  }

  // Search
  var search = document.getElementById("adminSearch");

  if (search) {
    search.addEventListener("input", function () {
      var query = search.value.trim().toLowerCase();

      document.querySelectorAll(".admin_table tbody tr").forEach(function (row) {
        row.style.display = row.textContent.toLowerCase().includes(query)
          ? ""
          : "none";
      });
    });
  }

  // Notifications
  var notificationButton = document.getElementById("notificationButton");
  var notificationMenu = document.getElementById("notificationMenu");
  var notificationBadge = document.getElementById("notificationBadge");
  var markNotificationsRead = document.getElementById("markNotificationsRead");

  function setNotificationsOpen(open) {
    if (!notificationMenu || !notificationButton) return;

    notificationMenu.classList.toggle("open", open);
    notificationMenu.setAttribute("aria-hidden", open ? "false" : "true");
    notificationButton.setAttribute("aria-expanded", open ? "true" : "false");
  }

  if (notificationButton && notificationMenu) {
    notificationButton.addEventListener("click", function (event) {
      event.stopPropagation();

      setNotificationsOpen(
        !notificationMenu.classList.contains("open")
      );
    });

    notificationMenu.querySelectorAll(".notification_item").forEach(function (item) {
      item.addEventListener("click", function () {
        showSection(item.dataset.go);

        if (notificationBadge) {
          notificationBadge.classList.add("hidden");
        }

        setNotificationsOpen(false);
      });
    });
  }

  if (markNotificationsRead) {
    markNotificationsRead.addEventListener("click", function (event) {
      event.stopPropagation();

      if (notificationBadge) {
        notificationBadge.classList.add("hidden");
      }
    });
  }

  document.addEventListener("click", function () {
    setNotificationsOpen(false);
  });

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      setNotificationsOpen(false);
      pendingMenuCard = null;
      setDeleteMenuModal(false);

      if (modal) {
        modal.classList.remove("open");
        modal.setAttribute("aria-hidden", "true");
      }
    }
  });
})();
