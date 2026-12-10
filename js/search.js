(function () {
  "use strict";

  var form = document.getElementById("searchForm");
  var input = document.getElementById("searchInput");
  var container = document.getElementById("searchResults");
  if (!form || !input || !container) {
    return;
  }

  var menuItems = [
    { name: "Delicious Pizza", category: "Pizza", price: "$15.00", image: "images/f1.png", description: "Mozzarella, tomato sauce and fresh herbs" },
    { name: "Pepperoni Pizza", category: "Pizza", price: "$17.00", image: "images/f2.png", description: "Pepperoni, cheese and spicy tomato sauce" },
    { name: "Classic Burger", category: "Burger", price: "$12.00", image: "images/f3.png", description: "Beef patty, cheddar and pickles" },
    { name: "Double Burger", category: "Burger", price: "$16.00", image: "images/f4.png", description: "Two patties with our special sauce" },
    { name: "Creamy Pasta", category: "Pasta", price: "$14.00", image: "images/f5.png", description: "Fettuccine in garlic cream sauce" },
    { name: "Arrabbiata Pasta", category: "Pasta", price: "$13.00", image: "images/f6.png", description: "Penne with spicy tomato sauce" }
  ];

  function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, function (character) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[character];
    });
  }

  function searchMenu() {
    var query = input.value.trim().toLowerCase();
    if (!query) {
      container.innerHTML = '<div class="search_prompt"><i class="fa fa-cutlery"></i><p>Enter a dish name or category.</p></div>';
      return;
    }

    var matches = menuItems.filter(function (item) {
      return (item.name + " " + item.category + " " + item.description).toLowerCase().includes(query);
    });

    if (!matches.length) {
      container.innerHTML = '<div class="search_prompt"><i class="fa fa-search"></i><p>No dishes match "' +
        escapeHtml(query) + '". Try pizza or burger.</p></div>';
      return;
    }

    container.innerHTML = '<div class="search_grid">' + matches.map(function (item) {
      return '<article class="search_item"><img src="' + item.image + '" alt="' + item.name + '">' +
        '<div><span>' + item.category + '</span><h3>' + item.name + '</h3><p>' + item.description +
        '</p><div class="search_item_bottom"><strong>' + item.price +
        '</strong><a href="menu.html">View Menu</a></div></div></article>';
    }).join("") + "</div>";
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();
    searchMenu();
  });
  input.addEventListener("input", searchMenu);
})();
