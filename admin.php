  <?php

  require_once './config/dpconnect.php';
  $con = data();
  $stmt = $con->prepare("SELECT * FROM category");
  $stmt->execute();
  $categories = $stmt->fetchAll(PDO::FETCH_OBJ);

  ?>


  <!DOCTYPE html>
  <html lang="en">

  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="shortcut icon" href="images/favicon.png" type="image/png">
    <title>Admin Dashboard | Feane</title>
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
    <link href="css/font-awesome.min.css" rel="stylesheet" />
    <link href="css/admin.css" rel="stylesheet" />
  </head>

  <body>
    <aside class="admin_sidebar" id="adminSidebar">
      <a class="admin_brand" href="index.html" aria-label="Feane home">
        <span>F</span>
        <strong>Feane</strong>
      </a>

      <nav class="admin_nav" aria-label="Admin navigation">
        <button class="admin_nav_item active" type="button" data-section="dashboard">
          <i class="fa fa-th-large"></i><span>Dashboard</span>
        </button>
        <button class="admin_nav_item" type="button" data-section="orders">
          <i class="fa fa-shopping-bag"></i><span>Orders</span>
          <b>8</b>
        </button>
        <button class="admin_nav_item" type="button" data-section="reservations">
          <i class="fa fa-calendar-check-o"></i><span>Reservations</span>
        </button>
        <button class="admin_nav_item" type="button" data-section="menu">
          <i class="fa fa-cutlery"></i><span>Menu</span>
        </button>
        <button class="admin_nav_item" type="button" data-section="customers">
          <i class="fa fa-users"></i><span>Customers</span>
        </button>
      </nav>

      <a class="admin_logout" href="logout.php">
        <i class="fa fa-sign-out"></i><span>Log out</span>
      </a>
    </aside>

    <main class="admin_main">
      <header class="admin_topbar">
        <button class="admin_menu_toggle" id="adminMenuToggle" type="button" aria-label="Toggle menu">
          <i class="fa fa-bars"></i>
        </button>
        <div class="admin_search">
          <i class="fa fa-search"></i>
          <input id="adminSearch" type="search" placeholder="Search orders, reservations or customers" aria-label="Search" />
        </div>
        <div class="admin_notification_wrap">
          <button class="admin_notification" id="notificationButton" type="button" aria-label="Notifications" aria-expanded="false" aria-controls="notificationMenu">
            <i class="fa fa-bell"></i>
            <span id="notificationBadge"></span>
          </button>
          <div class="admin_notification_menu" id="notificationMenu" aria-hidden="true">
            <div class="notification_heading">
              <strong>Notifications</strong>
              <button type="button" id="markNotificationsRead">Mark all read</button>
            </div>
            <button class="notification_item" type="button" data-go="orders">
              <span class="notification_icon yellow"><i class="fa fa-shopping-bag"></i></span>
              <span><strong>New order received</strong><small>Order #1048 is awaiting preparation</small><em>5 min ago</em></span>
            </button>
            <button class="notification_item" type="button" data-go="customers">
              <span class="notification_icon blue"><i class="fa fa-user-plus"></i></span>
              <span><strong>New customer registered</strong><small>Sara Hassan joined Feane</small><em>22 min ago</em></span>
            </button>
            <button class="notification_item" type="button" data-go="menu">
              <span class="notification_icon green"><i class="fa fa-cutlery"></i></span>
              <span><strong>Menu stock updated</strong><small>The menu items are ready</small><em>1 hour ago</em></span>
            </button>
          </div>
        </div>
        <div class="admin_profile">
          <div class="admin_avatar">A</div>
          <div>
            <strong>Admin</strong>
            <small>Manager</small>
          </div>
        </div>
      </header>

      <div class="admin_content">
        <section class="admin_section active" id="dashboardSection">
          <div class="admin_heading">
            <div>
              <p>Admin Dashboard</p>
              <h1>Good morning, Admin!</h1>
            </div>
            <button class="admin_primary_button" type="button" id="addMenuButton">
              <i class="fa fa-plus"></i> Add new item
            </button>
          </div>

          <div class="admin_stats">
            <article class="admin_stat_card">
              <div class="admin_stat_icon yellow"><i class="fa fa-usd"></i></div>
              <div>
                <p>Total Revenue</p>
                <h2>$12,450</h2><small class="up"><i class="fa fa-arrow-up"></i> 8.4%</small>
              </div>
            </article>
            <article class="admin_stat_card">
              <div class="admin_stat_icon green"><i class="fa fa-shopping-bag"></i></div>
              <div>
                <p>Total Orders</p>
                <h2>320</h2><small class="up"><i class="fa fa-arrow-up"></i> 5.2%</small>
              </div>
            </article>
            <article class="admin_stat_card">
              <div class="admin_stat_icon blue"><i class="fa fa-users"></i></div>
              <div>
                <p>Customers</p>
                <h2>1,250</h2><small class="up"><i class="fa fa-arrow-up"></i> 3.1%</small>
              </div>
            </article>
            <article class="admin_stat_card">
              <div class="admin_stat_icon red"><i class="fa fa-cutlery"></i></div>
              <div>
                <p>Menu Items</p>
                <h2>48</h2><small>Active dishes</small>
              </div>
            </article>
          </div>

          <div class="admin_grid">
            <article class="admin_panel admin_orders_panel">
              <div class="admin_panel_heading">
                <h2>Recent Orders</h2>
                <button type="button" data-go="orders">View all</button>
              </div>
              <div class="admin_table_wrap">
                <table class="admin_table">
                  <thead>
                    <tr>
                      <th>Order</th>
                      <th>Customer</th>
                      <th>Item</th>
                      <th>Total</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody id="ordersTable">
                    <tr>
                      <td>#1048</td>
                      <td><strong>Omar Ali</strong><small>omar@example.com</small></td>
                      <td>2 items</td>
                      <td>$32.00</td>
                      <td><span class="status preparing">Preparing</span></td>
                    </tr>
                    <tr>
                      <td>#1047</td>
                      <td><strong>Sara Hassan</strong><small>sara@example.com</small></td>
                      <td>3 items</td>
                      <td>$46.50</td>
                      <td><span class="status delivered">Delivered</span></td>
                    </tr>
                    <tr>
                      <td>#1046</td>
                      <td><strong>Ahmed Samir</strong><small>ahmed@example.com</small></td>
                      <td>1 item</td>
                      <td>$15.00</td>
                      <td><span class="status pending">Pending</span></td>
                    </tr>
                    <tr>
                      <td>#1045</td>
                      <td><strong>Nour Adel</strong><small>nour@example.com</small></td>
                      <td>4 items</td>
                      <td>$58.00</td>
                      <td><span class="status delivered">Delivered</span></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </article>
          </div>
        </section>

        <section class="admin_section" id="ordersSection">
          <div class="admin_heading">
            <div>
              <p>Order Management</p>
              <h1>All Orders</h1>
            </div>
          </div>
          <article class="admin_panel">
            <div class="admin_table_wrap">
              <table class="admin_table">
                <thead>
                  <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Item</th>
                    <th>Total</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>#1048</td>
                    <td><strong>Omar Ali</strong></td>
                    <td>2 items</td>
                    <td>$32.00</td>
                    <td><span class="status preparing">Preparing</span></td>
                  </tr>
                  <tr>
                    <td>#1047</td>
                    <td><strong>Sara Hassan</strong></td>
                    <td>3 items</td>
                    <td>$46.50</td>
                    <td><span class="status delivered">Delivered</span></td>
                  </tr>
                  <tr>
                    <td>#1046</td>
                    <td><strong>Ahmed Samir</strong></td>
                    <td>1 item</td>
                    <td>$15.00</td>
                    <td><span class="status pending">Pending</span></td>
                  </tr>
                  <tr>
                    <td>#1045</td>
                    <td><strong>Nour Adel</strong></td>
                    <td>4 items</td>
                    <td>$58.00</td>
                    <td><span class="status delivered">Delivered</span></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </article>
        </section>

        <section class="admin_section" id="reservationsSection">
          <div class="admin_heading">
            <div>
              <p>Table Booking Management</p>
              <h1>Reservations</h1>
            </div>
          </div>
          <article class="admin_panel">
            <div class="admin_panel_heading">
              <h2>All Reservations</h2>
            </div>
            <div class="admin_table_wrap">
              <table class="admin_table">
                <thead>
                  <tr>
                    <th>Reservation</th>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Persons</th>
                    <th>Date</th>
                    <th>Status</th>
                  </tr>
                </thead>
                <tbody id="reservationsTable">
                </tbody>
              </table>
            </div>
          </article>
        </section>

        <section class="admin_section" id="menuSection">
          <div class="admin_heading">
            <div>
              <p>Menu Management</p>
              <h1>Menu Items</h1>
            </div>
          </div>
          <div class="admin_menu_grid">
            <article class="admin_menu_card" data-menu-item-id="1">
              <img src="images/f1.png" alt="Delicious Pizza">
              <div>
                <h3>Delicious Pizza</h3>
                <p>Pizza</p><strong>$15.00</strong>
              </div>
              <button class="admin_menu_delete" type="button" aria-label="Delete Delicious Pizza">
                <i class="fa fa-trash"></i> Delete
              </button>
            </article>
            <article class="admin_menu_card" data-menu-item-id="2">
              <img src="images/f3.png" alt="Classic Burger">
              <div>
                <h3>Classic Burger</h3>
                <p>Burger</p><strong>$12.00</strong>
              </div>
              <button class="admin_menu_delete" type="button" aria-label="Delete Classic Burger">
                <i class="fa fa-trash"></i> Delete
              </button>
            </article>
            <article class="admin_menu_card" data-menu-item-id="3">
              <img src="images/f5.png" alt="Creamy Pasta">
              <div>
                <h3>Creamy Pasta</h3>
                <p>Pasta</p><strong>$14.00</strong>
              </div>
              <button class="admin_menu_delete" type="button" aria-label="Delete Creamy Pasta">
                <i class="fa fa-trash"></i> Delete
              </button>
            </article>
          </div>
        </section>

        <section class="admin_section" id="customersSection">
          <div class="admin_heading">
            <div>
              <p>Customer Directory</p>
              <h1>Customers</h1>
            </div>
          </div>
          <article class="admin_panel">
            <div class="admin_table_wrap">
              <table class="admin_table">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Orders</th>
                    <th>Spent</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td><strong>Omar Ali</strong></td>
                    <td>omar@example.com</td>
                    <td>12</td>
                    <td>$320.00</td>
                  </tr>
                  <tr>
                    <td><strong>Sara Hassan</strong></td>
                    <td>sara@example.com</td>
                    <td>8</td>
                    <td>$246.50</td>
                  </tr>
                  <tr>
                    <td><strong>Ahmed Samir</strong></td>
                    <td>ahmed@example.com</td>
                    <td>5</td>
                    <td>$135.00</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </article>
        </section>
      </div>
    </main>

    <div class="admin_modal" id="adminModal" aria-hidden="true">
      <div class="admin_modal_card" role="dialog" aria-modal="true">

        <button class="admin_modal_close" type="button">
          <i class="fa fa-times"></i>
        </button>

        <h2>Add Menu Item</h2>

        <form id="menuItemForm"
          action="backendAddItem.php"
          method="POST"
          enctype="multipart/form-data">

          <label>Item name</label>
          <input type="text" name="product_name" required>

          <label>Category</label>
          <select name="category_id" required>
            <option value="">Select Category</option>

            <?php foreach ($categories as $category){ ?>
              <option value="<?= $category->category_id ?>">
                <?= htmlspecialchars($category->category_name) ?>
              </option>
            <?php } ?>

          </select>

          <label>Description</label>
          <textarea name="description" required></textarea>

          <label>Price</label>
          <input type="number" name="price"
            min="0.01" step="0.001" required>

          <label>Product Image</label>
          <input type="file" name="img"
            accept="image/png,image/jpeg,image/webp"
            required>

          <button class="admin_primary_button"
            type="submit"
            name="add_item">
            Add Item
          </button>

        </form>
      </div>
    </div>

    <div class="admin_modal" id="deleteMenuModal" aria-hidden="true">
      <div class="admin_modal_card delete_modal_card" role="dialog" aria-modal="true" aria-labelledby="deleteMenuTitle">
        <div class="delete_modal_icon"><i class="fa fa-trash"></i></div>
        <h2 id="deleteMenuTitle">Delete Menu Item</h2>
        <p>Are you sure you want to delete <strong id="deleteMenuItemName"></strong>?</p>
        <div class="delete_modal_actions">
          <button class="delete_modal_cancel" type="button" id="cancelMenuDelete">Cancel</button>
          <button class="delete_modal_confirm" type="button" id="confirmMenuDelete">
            <i class="fa fa-trash"></i> Delete
          </button>
        </div>
      </div>
    </div>

    <script src="js/myadmin.js"></script>
  </body>

  </html>