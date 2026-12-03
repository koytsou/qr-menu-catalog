<?php
session_start();
include 'db.php';

// Έλεγχος αν είναι admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$lang = isset($_GET['lang']) && $_GET['lang']=='en' ? 'en' : 'gr';
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

/* ======================
   ΦΑΓΗΤΟ
   ====================== */
$sql = "SELECT mi.id, mi.price, mi.name_gr, mi.name_en, mi.description_gr, mi.description_en,
               c.id AS cat_id, c.name_gr AS cat_gr, c.name_en AS cat_en
        FROM menu_items mi
        LEFT JOIN categories c ON mi.category_id = c.id";

if ($search !== '') {
    $sql .= " WHERE mi.name_gr LIKE ? OR mi.name_en LIKE ? OR c.name_gr LIKE ? OR c.name_en LIKE ?";
    $stmt = $conn->prepare($sql);
    $like = "%$search%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

/* ======================
   ΚΡΑΣΙΑ
   ====================== */
$sql_wines = "SELECT w.id, w.price, w.name_gr, w.name_en, w.description_gr, w.description_en,
                     wl.id AS cat_id, wl.category_gr AS cat_gr, wl.category_en AS cat_en
              FROM wines w
              LEFT JOIN winelist wl ON w.winelist_id = wl.id";

if ($search !== '') {
    $sql_wines .= " WHERE w.name_gr LIKE ? OR w.name_en LIKE ? OR wl.category_gr LIKE ? OR wl.category_en LIKE ?";
    $stmt_w = $conn->prepare($sql_wines);
    $like = "%$search%";
    $stmt_w->bind_param("ssss", $like, $like, $like, $like);
    $stmt_w->execute();
    $res_w = $stmt_w->get_result();
} else {
    $res_w = $conn->query($sql_wines);
}
?>
<!DOCTYPE html>
<html lang="el">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin — Διαχείριση Μενού</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Cormorant+Garamond:wght@400;700&display=swap" rel="stylesheet">
  <style>
    :root{--accent:#0a3d62;--muted:#666;--card:#fff}
    *{box-sizing:border-box}
    body {margin: 0;font-family: Georgia, serif;color: #333;}
    .bg {position: fixed;top: 0;left: 0;right: 0;bottom: 0;
      background: url('Images/background3.jpg') no-repeat center center;
      background-size: cover;z-index: -1;}
    .overlay {background: rgba(255,255,255,0.60);position: fixed;
      top: 0;left: 0;width: 100%;height: 100%;overflow-y: auto;
      padding: 20px;box-sizing: border-box;}

    .alert.success {
      max-width: 1200px;
      margin: 0 auto 20px;
      background: rgba(40,167,69,0.1);
      color: #155724;
      border: 1px solid rgba(40,167,69,0.3);
      padding: 12px 18px;
      border-radius: 8px;
      font-size: 15px;
      font-weight: 600;
      text-align: center;
    }

    .topbar{display:flex;justify-content:space-between;align-items:center;gap:12px;max-width:1200px;margin:0 auto 18px}
    .brand{display:flex;align-items:center;gap:12px}
    .brand img{height:84px}
    .brand h2{margin:0;font-family:'Playfair Display',serif;color:var(--accent)}
    .controls{display:flex;gap:8px;align-items:center}
    .btn{background:var(--accent);color:#fff;border:0;padding:8px 12px;border-radius:8px;cursor:pointer;text-decoration:none;font-size:14px}
    .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(10,61,98,0.12)}

    /* Logout σαν Delete */
    .btn.logout {
        background: #ffefef;
        color: #b00020;
        border: 1px solid rgba(176,0,32,0.3);
    }
    .btn.logout:hover {
        background: #b00020;
        color: #fff;
    }

    .search {display:flex;gap:8px;align-items:center}
    .search input[type="search"]{padding:8px 10px;border-radius:8px;border:1px solid #e6e6e9}

    .card{background:rgba(255,255,255,0.8);border-radius:12px;padding:18px;box-shadow:0 8px 30px rgba(2,6,23,0.08);max-width:1200px;margin:0 auto 20px}
    table {width:100%;border-collapse:collapse;font-size:14px}
    th,td{padding:10px 8px;text-align:left;border-bottom:1px solid #eef0f2;vertical-align:middle}
    th{color:var(--muted);font-weight:600}
    td .small{color:#666;font-size:13px}

    .actions {display: flex;justify-content: center;align-items: center;gap: 8px;}
    .button-group {display: flex;gap: 8px;}
    .action-icon {width: 18px;height: 18px;vertical-align: middle;}
    .actions a {text-decoration: none;padding: 8px 10px;border-radius: 6px;border: 1px solid rgba(10,61,98,0.08);white-space: nowrap;}
    .actions a.edit{background:#fff;border:1px solid rgba(10,61,98,0.12)}
    .actions a.delete{background:#ffefef;border:1px solid rgba(176,0,32,0.12)}
    .category-badge{display:inline-block;padding:6px 10px;background:rgba(10,61,98,0.06);color:var(--accent);border-radius:20px;font-size:13px}
    .logout{margin-left:6px}

    .mobile-actions {display: none;}
    .controls .add-new, .controls .logout {display: inline-block;}

    .mobile-list {
        display: none;
        flex-direction: column;
        gap: 16px;
        background: rgba(255,255,255,0.8);
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 4px 15px rgba(2,6,23,0.05);
        margin-bottom: 25px;
    }
    .mobile-list h3 {
        font-size: 18px;
        font-weight: 700;
        color: #0a3d62;
        border-bottom: 2px solid #0a3d62;
        padding-bottom: 6px;
        margin-bottom: 12px;
    }
    .mobile-item {background: var(--card);border-radius: 12px;padding: 16px;box-shadow: 0 4px 15px rgba(2,6,23,0.05);}
    .mobile-item-header {display: flex;justify-content: space-between;align-items: center;margin-bottom: 8px;}
    .mobile-item-title {font-weight: 700;font-size: 16px;}
    .mobile-item-price {font-weight: 700;color: var(--accent);}
    .mobile-item-meta {display: flex;flex-direction: column;gap: 4px;color: var(--muted);font-size: 13px;margin-bottom: 8px;}

    @media (max-width: 900px) {
      .topbar {flex-direction: column;align-items: flex-start;gap: 16px;}
      .controls {flex-direction: column;align-items: flex-start;width: 100%;gap: 12px;}
      .search {flex-direction: column;width: 100%;gap: 8px;}
      .search form {flex-direction: column;width: 100%;gap: 8px;}
      .search input[type="search"] {width: 100%;}
      .actions {flex-wrap: wrap;gap: 6px;}
      th,td{font-size:13px}
      .controls .add-new, .controls .logout {display: none;}
      .card {display: none;}
      .mobile-list {display: flex;}

      .mobile-actions {
          display: flex;
          flex-direction: column;
          gap: 12px;
          width: 100%;
          margin-bottom: 20px;
      }
      .mobile-actions .btn {
          width: 100%;
          text-align: center;
      }
    }
  </style>
</head>
<body>
  <div class="bg"></div>
  <div class="overlay">

    <!-- Alerts -->
    <?php if (isset($_GET['success'])): ?>
      <div class="alert success">
        <?php
          switch ($_GET['success']) {
            case '1': echo ($lang=='en') ? "✅ Food updated successfully!" : "✅ Το φαγητό ενημερώθηκε με επιτυχία!"; break;
            case '2': echo ($lang=='en') ? "✅ Food added successfully!" : "✅ Το φαγητό προστέθηκε με επιτυχία!"; break;
            case '3': echo ($lang=='en') ? "🗑️ Food deleted successfully!" : "🗑️ Το φαγητό διαγράφηκε με επιτυχία!"; break;

            case 'wine_added': echo ($lang=='en') ? "🍷 Wine added successfully!" : "🍷 Το κρασί προστέθηκε με επιτυχία!"; break;
            case 'wine_updated': echo ($lang=='en') ? "🍷 Wine updated successfully!" : "🍷 Το κρασί ενημερώθηκε με επιτυχία!"; break;
            case 'wine_deleted': echo ($lang=='en') ? "🍷 Wine deleted successfully!" : "🍷 Το κρασί διαγράφηκε με επιτυχία!"; break;
          }
        ?>
      </div>
    <?php endif; ?>
    <div class="topbar">
      <div class="brand">
        <img src="Images/logo.png" alt="Φάρος Logo">
        <div>
          <h2>Φάρος — Admin</h2>
          <div class="small"><?php echo ($lang=='en') ? 'Menu Management' : 'Διαχείριση Μενού'; ?></div>
        </div>
      </div>

      <div class="controls">
        <div class="search">
          <form method="get" style="display:flex;gap:8px;align-items:center">
            <input type="hidden" name="lang" value="<?php echo htmlspecialchars($lang); ?>">
            <input type="search" name="q" placeholder="<?php echo ($lang=='en') ? 'Search...' : 'Αναζήτηση...'; ?>" value="<?php echo htmlspecialchars($search); ?>">
            <button class="btn ghost" type="submit"><?php echo ($lang=='en') ? 'Search' : 'Αναζήτηση'; ?></button>
            <?php if ($search !== ''): ?>
              <a href="?lang=<?php echo htmlspecialchars($lang); ?>" class="btn ghost"><?php echo ($lang=='en') ? 'Reset' : 'Επαναφορά'; ?></a>
            <?php endif; ?>
          </form>
        </div>
        <a class="btn add-new" href="add_item.php"><?php echo ($lang=='en') ? 'Add New Food' : 'Προσθήκη Νέου Φαγητού'; ?></a>
        <a class="btn add-new" href="add_wine.php"><?php echo ($lang=='en') ? 'Add New Wine' : 'Προσθήκη Νέου Κρασιού'; ?></a>
        <a class="btn logout" href="logout.php"><?php echo ($lang=='en') ? 'Logout' : 'Αποσύνδεση'; ?></a>
      </div>
    </div>
    
    <div class="mobile-actions">
        <a class="btn" href="add_item.php"><?php echo ($lang=='en') ? 'Add Food' : 'Νέο Φαγητό'; ?></a>
        <a class="btn" href="add_wine.php"><?php echo ($lang=='en') ? 'Add Wine' : 'Νέο Κρασί'; ?></a>
        <a class="btn logout" href="logout.php"><?php echo ($lang=='en') ? 'Logout' : 'Αποσύνδεση'; ?></a>
    </div>
    
    <!-- Φαγητά (Desktop) -->
    <div class="card" role="region" aria-label="Food list">
      <h3 style="margin-bottom:15px;color:#0a3d62"><?php echo ($lang=='en') ? 'Food Menu' : 'Μενού Φαγητού'; ?></h3>
      <table>
        <thead>
          <tr>
            <th><?php echo ($lang=='en') ? 'Name (GR / EN)' : 'Όνομα (GR / EN)'; ?></th>
            <th><?php echo ($lang=='en') ? 'Category' : 'Κατηγορία'; ?></th>
            <th style="width:110px"><?php echo ($lang=='en') ? 'Price' : 'Τιμή'; ?></th>
            <th style="width:220px"><?php echo ($lang=='en') ? 'Actions' : 'Ενέργειες'; ?></th>
          </tr>
        </thead>
        <tbody>
        <?php if ($res && $res->num_rows>0): while ($row = $res->fetch_assoc()): ?>
          <tr>
            <td>
              <div style="font-weight:700"><?php echo htmlspecialchars($row['name_gr']); ?></div>
              <div class="small"><?php echo htmlspecialchars($row['name_en']); ?></div>
              <?php if (!empty($row['description_gr']) || !empty($row['description_en'])): ?>
                <div class="small" style="margin-top:6px;color:#666">
                  <?php echo htmlspecialchars($lang=='en' ? $row['description_en'] : $row['description_gr']); ?>
                </div>
              <?php endif;?>
            </td>
            <td><span class="category-badge"><?php echo htmlspecialchars($lang=='en' ? $row['cat_en'] : $row['cat_gr']); ?></span></td>
            <td style="text-align:right;font-weight:700"><?php echo number_format((float)$row['price'], 2); ?>€</td>
            <td class="actions">
              <div class="button-group">
                  <a class="edit" href="edit_item.php?id=<?php echo $row['id']; ?>"><img src="Images/edit.png" alt="Επεξεργασία" class="action-icon"></a>
                  <a class="delete" href="delete_item.php?id=<?php echo $row['id']; ?>" onclick="return confirm('<?php echo ($lang=='en') ? 'Delete this item?' : 'Διαγραφή φαγητού;'; ?>')"><img src="Images/delete.png" alt="Διαγραφή" class="action-icon"></a>
              </div>
            </td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="4" style="text-align:center;color:#666;padding:20px"><?php echo ($lang=='en') ? 'No food found.' : 'Δεν βρέθηκαν φαγητά.'; ?></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Κρασιά (Desktop) -->
    <div class="card" role="region" aria-label="Wine list">
      <h3 style="margin-bottom:15px;color:#0a3d62"><?php echo ($lang=='en') ? 'Wine List' : 'Λίστα Κρασιών'; ?></h3>
      <table>
        <thead>
          <tr>
            <th><?php echo ($lang=='en') ? 'Name (GR / EN)' : 'Όνομα (GR / EN)'; ?></th>
            <th><?php echo ($lang=='en') ? 'Category' : 'Κατηγορία'; ?></th>
            <th style="width:110px"><?php echo ($lang=='en') ? 'Price' : 'Τιμή'; ?></th>
            <th style="width:220px"><?php echo ($lang=='en') ? 'Actions' : 'Ενέργειες'; ?></th>
          </tr>
        </thead>
        <tbody>
        <?php if ($res_w && $res_w->num_rows>0): while ($row = $res_w->fetch_assoc()): ?>
          <tr>
            <td>
              <div style="font-weight:700"><?php echo htmlspecialchars($row['name_gr']); ?></div>
              <div class="small"><?php echo htmlspecialchars($row['name_en']); ?></div>
              <?php if (!empty($row['description_gr']) || !empty($row['description_en'])): ?>
                <div class="small" style="margin-top:6px;color:#666">
                  <?php echo htmlspecialchars($lang=='en' ? $row['description_en'] : $row['description_gr']); ?>
                </div>
              <?php endif;?>
            </td>
            <td><span class="category-badge"><?php echo htmlspecialchars($lang=='en' ? $row['cat_en'] : $row['cat_gr']); ?></span></td>
            <td style="text-align:right;font-weight:700"><?php echo number_format((float)$row['price'], 2); ?>€</td>
            <td class="actions">
              <div class="button-group">
                  <a class="edit" href="edit_wine.php?id=<?php echo $row['id']; ?>"><img src="Images/edit.png" alt="Επεξεργασία" class="action-icon"></a>
                  <a class="delete" href="delete_wine.php?id=<?php echo $row['id']; ?>" onclick="return confirm('<?php echo ($lang=='en') ? 'Delete this wine?' : 'Διαγραφή κρασιού;'; ?>')"><img src="Images/delete.png" alt="Διαγραφή" class="action-icon"></a>
              </div>
            </td>
          </tr>
        <?php endwhile; else: ?>
          <tr><td colspan="4" style="text-align:center;color:#666;padding:20px"><?php echo ($lang=='en') ? 'No wines found.' : 'Δεν βρέθηκαν κρασιά.'; ?></td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Mobile list για φαγητά -->
    <div class="mobile-list">
      <h3 style="margin:10px 0;color:#0a3d62"><?php echo ($lang=='en') ? 'Food Menu' : 'Μενού Φαγητού'; ?></h3>
      <?php 
      if ($res) { $res->data_seek(0); }
      if ($res && $res->num_rows > 0): while ($row = $res->fetch_assoc()): ?>
        <div class="mobile-item">
          <div class="mobile-item-header">
            <div class="mobile-item-title"><?php echo htmlspecialchars($lang == 'en' ? $row['name_en'] : $row['name_gr']); ?></div>
            <div class="mobile-item-price"><?php echo number_format((float)$row['price'], 2); ?>€</div>
          </div>
          <div class="mobile-item-meta">
            <span class="category-badge"><?php echo htmlspecialchars($lang=='en' ? $row['cat_en'] : $row['cat_gr']); ?></span>
            <?php if (!empty($row['description_gr']) || !empty($row['description_en'])): ?>
              <div class="mobile-item-description"><?php echo htmlspecialchars($lang == 'en' ? $row['description_en'] : $row['description_gr']); ?></div>
            <?php endif; ?>
          </div>
          <div class="actions" style="justify-content:flex-start">
            <a class="edit" href="edit_item.php?id=<?php echo $row['id']; ?>"><img src="Images/edit.png" alt="Επεξεργασία" class="action-icon"></a>
            <a class="delete" href="delete_item.php?id=<?php echo $row['id']; ?>" onclick="return confirm('<?php echo ($lang=='en') ? 'Delete this item?' : 'Διαγραφή φαγητού;'; ?>')"><img src="Images/delete.png" alt="Διαγραφή" class="action-icon"></a>
          </div>
        </div>
      <?php endwhile; else: ?>
        <div style="text-align:center;color:#666;padding:20px"><?php echo ($lang=='en') ? 'No food found.' : 'Δεν βρέθηκαν φαγητά.'; ?></div>
      <?php endif; ?>
    </div>

    <!-- Mobile list για κρασιά -->
    <div class="mobile-list">
      <h3 style="margin:10px 0;color:#0a3d62"><?php echo ($lang=='en') ? 'Wine List' : 'Λίστα Κρασιών'; ?></h3>
      <?php 
      if ($res_w) { $res_w->data_seek(0); }
      if ($res_w && $res_w->num_rows > 0): while ($row = $res_w->fetch_assoc()): ?>
        <div class="mobile-item">
          <div class="mobile-item-header">
            <div class="mobile-item-title"><?php echo htmlspecialchars($lang == 'en' ? $row['name_en'] : $row['name_gr']); ?></div>
            <div class="mobile-item-price"><?php echo number_format((float)$row['price'], 2); ?>€</div>
          </div>
          <div class="mobile-item-meta">
            <span class="category-badge"><?php echo htmlspecialchars($lang=='en' ? $row['cat_en'] : $row['cat_gr']); ?></span>
            <?php if (!empty($row['description_gr']) || !empty($row['description_en'])): ?>
              <div class="mobile-item-description"><?php echo htmlspecialchars($lang == 'en' ? $row['description_en'] : $row['description_gr']); ?></div>
            <?php endif; ?>
          </div>
          <div class="actions" style="justify-content:flex-start">
            <a class="edit" href="edit_wine.php?id=<?php echo $row['id']; ?>"><img src="Images/edit.png" alt="Επεξεργασία" class="action-icon"></a>
            <a class="delete" href="delete_wine.php?id=<?php echo $row['id']; ?>" onclick="return confirm('<?php echo ($lang=='en') ? 'Delete this wine?' : 'Διαγραφή κρασιού;'; ?>')"><img src="Images/delete.png" alt="Διαγραφή" class="action-icon"></a>
          </div>
        </div>
      <?php endwhile; else: ?>
        <div style="text-align:center;color:#666;padding:20px"><?php echo ($lang=='en') ? 'No wines found.' : 'Δεν βρέθηκαν κρασιά.'; ?></div>
      <?php endif; ?>
    </div>

  </div>
</body>
</html>
