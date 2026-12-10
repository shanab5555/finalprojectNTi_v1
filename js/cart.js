(function () {
  "use strict";

  var cartKey = "feaneCart";
  var products = {
    1: { name: "Delicious Pizza", price: 20, image: "images/f1.png" },
    2: { name: "Delicious Burger", price: 15, image: "images/f2.png" },
    3: { name: "Delicious Pizza", price: 17, image: "images/f3.png" },
    4: { name: "Delicious Pasta", price: 18, image: "images/f4.png" },
    5: { name: "French Fries", price: 10, image: "images/f5.png" },
    6: { name: "Delicious Pizza", price: 15, image: "images/f6.png" },
    7: { name: "Tasty Burger", price: 12, image: "images/f7.png" },
    8: { name: "Tasty Burger", price: 14, image: "images/f8.png" },
    9: { name: "Delicious Pasta", price: 10, image: "images/f9.png" }
  };

  function readCart() {
    var saved = localStorage.getItem(cartKey);
    if (!saved) {
      return {};
    }

    var parsed = JSON.parse(saved);
    var cart = {};
    Object.keys(parsed).forEach(function (productId) {
      var quantity = Number(parsed[productId]);
      if (products[productId] && Number.isInteger(quantity) && quantity > 0) {
        cart[productId] = Math.min(99, quantity);
      }
    });
    return cart;
  }

  function getItemCount(cart) {
    return Object.keys(cart).reduce(function (count, productId) {
      return count + cart[productId];
    }, 0);
  }

  function saveCart(cart) {
    localStorage.setItem(cartKey, JSON.stringify(cart));
    window.dispatchEvent(new CustomEvent("feane:cart-updated", {
      detail: { count: getItemCount(cart) }
    }));
  }

  function createElement(tag, className, text) {
    var element = document.createElement(tag);
    if (className) {
      element.className = className;
    }
    if (text !== undefined) {
      element.textContent = text;
    }
    return element;
  }

  function renderCart() {
    var container = document.getElementById("cartItems");
    if (!container) {
      return;
    }

    var cart = readCart();
    var itemCount = getItemCount(cart);
    var subtotal = Object.keys(cart).reduce(function (sum, productId) {
      return sum + products[productId].price * cart[productId];
    }, 0);
    var delivery = subtotal > 0 && subtotal < 30 ? 3 : 0;

    document.getElementById("cartItemCount").textContent =
      itemCount + (itemCount === 1 ? " item" : " items");
    document.getElementById("cartSubtotal").textContent = "$" + subtotal.toFixed(2);
    document.getElementById("cartDelivery").textContent = delivery ? "$" + delivery.toFixed(2) : "Free";
    document.getElementById("cartTotal").textContent = "$" + (subtotal + delivery).toFixed(2);
    document.getElementById("checkoutButton").disabled = itemCount === 0;
    container.replaceChildren();

    if (itemCount === 0) {
      var empty = createElement("div", "cart_empty");
      empty.appendChild(createElement("i", "fa fa-shopping-cart"));
      empty.appendChild(createElement("h2", "", "Your cart is empty"));
      empty.appendChild(createElement("p", "", "Add something delicious from our menu."));
      var continueLink = createElement("a", "login_submit checkout_link", "Continue Shopping");
      continueLink.href = "menu.html";
      empty.appendChild(continueLink);
      container.appendChild(empty);
      return;
    }

    Object.keys(cart).forEach(function (productId) {
      var product = products[productId];
      var quantity = cart[productId];
      var item = createElement("div", "cart_item");
      var image = createElement("img");
      image.src = product.image;
      image.alt = product.name;
      item.appendChild(image);

      var info = createElement("div", "cart_item_info");
      info.appendChild(createElement("h3", "", product.name));
      info.appendChild(createElement("strong", "", "$" + product.price.toFixed(2)));
      info.appendChild(createElement("small", "", "Subtotal: $" + (product.price * quantity).toFixed(2)));
      item.appendChild(info);

      var controls = createElement("div", "cart_quantity");
      controls.appendChild(createActionButton("-", "decrease", productId, "Decrease quantity"));
      controls.appendChild(createElement("span", "", String(quantity)));
      controls.appendChild(createActionButton("+", "increase", productId, "Increase quantity"));
      item.appendChild(controls);
      item.appendChild(createActionButton("×", "remove", productId, "Remove " + product.name, "cart_remove"));
      container.appendChild(item);
    });
  }

  function createActionButton(label, action, productId, ariaLabel, className) {
    var button = createElement("button", className || "", label);
    button.type = "button";
    button.dataset.cartAction = action;
    button.dataset.productId = productId;
    button.setAttribute("aria-label", ariaLabel);
    return button;
  }

  document.querySelectorAll("[data-product-id]").forEach(function (button) {
    button.addEventListener("click", function (event) {
      event.preventDefault();
      var productId = button.dataset.productId;
      if (!products[productId]) {
        return;
      }

      var cart = readCart();
      cart[productId] = Math.min(99, (cart[productId] || 0) + 1);
      saveCart(cart);
    });
  });

  var cartItems = document.getElementById("cartItems");
  if (cartItems) {
    cartItems.addEventListener("click", function (event) {
      var button = event.target.closest("[data-cart-action]");
      if (!button) {
        return;
      }

      var productId = button.dataset.productId;
      var cart = readCart();
      if (!products[productId] || !cart[productId]) {
        return;
      }

      if (button.dataset.cartAction === "increase") {
        cart[productId] = Math.min(99, cart[productId] + 1);
      } else if (button.dataset.cartAction === "decrease") {
        cart[productId] -= 1;
        if (cart[productId] <= 0) {
          delete cart[productId];
        }
      } else if (button.dataset.cartAction === "remove") {
        delete cart[productId];
      }

      saveCart(cart);
      renderCart();
    });
  }

  window.addEventListener("feane:cart-updated", renderCart);
  window.addEventListener("storage", function (event) {
    if (event.key === cartKey) {
      renderCart();
    }
  });

  renderCart();
})();
