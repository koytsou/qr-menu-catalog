<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];
$error = "";

// Επεξεργασία φόρμας
if (isset($_POST['submit'])) {
    $name_gr        = $_POST['name_gr'];
    $name_en        = $_POST['name_en'];
    $description_gr = $_POST['description_gr'];
    $description_en = $_POST['description_en'];
    $price          = $_POST['price'];
    $winelist_id    = $_POST['winelist_id'];

    $sql_update = "
        UPDATE wines
        SET name_gr=?, name_en=?, description_gr=?, description_en=?, price=?, winelist_id=?
        WHERE id=?
    ";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssssdii", $name_gr, $name_en, $description_gr, $description_en, $price, $winelist_id, $id);

    if ($stmt->execute()) {
        header("Location: admin.php?success=wine_updated");
        exit;
    } else {
        $error = "Σφάλμα: " . $stmt->error;
    }
    $stmt->close();
}

// Ανάκτηση προϊόντος
$sql_item = "SELECT * FROM wines WHERE id = ?";
$stmt_item = $conn->prepare($sql_item);
$stmt_item->bind_param("i", $id);
$stmt_item->execute();
$item = $stmt_item->get_result()->fetch_assoc();

// Κατηγορίες κρασιών
$sql_cats = "SELECT * FROM winelist ORDER BY category_gr ASC";
$result_cats = $conn->query($sql_cats);
?>
<!DOCTYPE html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Επεξεργασία Κρασιού</title>
<style>
/* ίδιο CSS με edit_item.php */
:root { --accent:#0a3d62; --card:#fff; }
body{margin:0;font-family:Georgia,serif;background:url('Images/background3.jpg') no-repeat center center fixed;background-size:cover;color:#222;}
.overlay{background:rgba(255,255,255,0.60);min-height:100vh;padding:28px;display:flex;justify-content:center;align-items:center;}
.form-container{background:var(--card);padding:30px;border-radius:12px;box-shadow:0 8px 30px rgba(2,6,23,0.08);width:100%;max-width:500px;}
h2{text-align:center;font-family:'Playfair Display',serif;color:var(--accent);margin-top:0;}
.form-group{margin-bottom:15px;}
label{display:block;margin-bottom:5px;font-weight:700;}
input,select,textarea{width:100%;padding:10px;border-radius:8px;border:1px solid #ccc;}
textarea{resize:vertical;}
.button-group{display:flex;justify-content:space-between;gap:10px;margin-top:20px;}
.btn{flex:1;background:var(--accent);color:#fff;border:0;padding:12px;border-radius:8px;cursor:pointer;text-align:center;font-size:16px;text-decoration:none;}
.btn.cancel{background:transparent;color:var(--accent);border:1px solid var(--accent);}
.message.error{color:red;text-align:center;}
</style>
</head>
<body>
<div class="overlay">
<div class="form-container">
<h2>Επεξεργασία Κρασιού</h2>
<?php if ($error): ?><p class="message error"><?= $error ?></p><?php endif; ?>
<form action="edit_wine.php?id=<?= $id ?>" method="post">
  <div class="form-group">
    <label for="name_gr">Όνομα (Ελληνικά)</label>
    <input type="text" id="name_gr" name="name_gr" value="<?= htmlspecialchars($item['name_gr']) ?>" required>
  </div>
  <div class="form-group">
    <label for="description_gr">Περιγραφή (Ελληνικά)</label>
    <textarea id="description_gr" name="description_gr"><?= htmlspecialchars($item['description_gr']) ?></textarea>
  </div>
  <div class="form-group">
    <label for="name_en">Όνομα (Αγγλικά)</label>
    <input type="text" id="name_en" name="name_en" value="<?= htmlspecialchars($item['name_en']) ?>" required>
  </div>
  <div class="form-group">
    <label for="description_en">Περιγραφή (Αγγλικά)</label>
    <textarea id="description_en" name="description_en"><?= htmlspecialchars($item['description_en']) ?></textarea>
  </div>
  <div class="form-group">
    <label for="price">Τιμή (€)</label>
    <input type="number" step="0.01" id="price" name="price" value="<?= htmlspecialchars($item['price']) ?>" required>
  </div>
  <div class="form-group">
    <label for="category">Κατηγορία Κρασιού</label>
    <select id="category" name="winelist_id" required>
      <?php while ($cat = $result_cats->fetch_assoc()): ?>
        <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $item['winelist_id']) ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat['category_gr']) ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="button-group">
    <button type="submit" name="submit" class="btn">Αποθήκευση Αλλαγών</button>
    <a href="admin.php" class="btn cancel">Ακύρωση</a>
  </div>
</form>
</div>
</div>
</body>
</html>
