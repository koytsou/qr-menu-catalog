<?php
session_start();
include 'db.php';

// Έλεγχος αν ο χρήστης είναι συνδεδεμένος
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Έλεγχος αν υπάρχει το ID του προϊόντος στο URL
if (!isset($_GET['id'])) {
    header("Location: admin.php");
    exit;
}

$id = $_GET['id'];

// Επεξεργασία της φόρμας όταν υποβληθεί
if (isset($_POST['submit'])) {
    $name_gr        = $_POST['name_gr'];
    $name_en        = $_POST['name_en'];
    $description_gr = $_POST['description_gr'];
    $description_en = $_POST['description_en'];
    $price          = $_POST['price'];
    $category_id    = $_POST['category_id'];
    // ΝΕΑ ΛΟΓΙΚΗ: τιμή checkbox (1 αν τσεκαριστεί, 0 αν όχι)
    $is_vegetarian  = isset($_POST['is_vegetarian']) ? 1 : 0;

    // Ενημέρωση προϊόντος (προσθήκη is_vegetarian)
    $sql_update = "
        UPDATE menu_items
        SET name_gr=?, name_en=?, description_gr=?, description_en=?, price=?, category_id=?, is_vegetarian=?
        WHERE id=?
    ";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param(
        "ssssdiii",
        $name_gr,
        $name_en,
        $description_gr,
        $description_en,
        $price,
        $category_id,
        $is_vegetarian,
        $id
    );

    if ($stmt_update->execute()) {
        header("Location: admin.php?success=1");
        exit;
    } else {
        $error = "Σφάλμα: " . $stmt_update->error;
    }
    $stmt_update->close();
}

// Ανάκτηση προϊόντος
$sql_item = "SELECT * FROM menu_items WHERE id = ?";
$stmt_item = $conn->prepare($sql_item);
$stmt_item->bind_param("i", $id);
$stmt_item->execute();
$result_item = $stmt_item->get_result();

if ($result_item->num_rows === 0) {
    echo "Δεν βρέθηκε προϊόν με αυτό το ID.";
    exit;
}

$item = $result_item->fetch_assoc();

// Ανάκτηση κατηγοριών
$sql_cats   = "SELECT * FROM categories ORDER BY name_gr ASC";
$result_cats = $conn->query($sql_cats);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Επεξεργασία Προϊόντος</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Cormorant+Garamond:wght@400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #0a3d62;
            --card:   #fff;
        }
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Georgia, serif;
            background: url('Images/background3.jpg') no-repeat center center fixed;
            background-size: cover;
            color: #222;
        }

        .overlay {
            background: rgba(255,255,255,0.60);
            min-height: 100vh;
            padding: 28px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-container {
            background: var(--card);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(2,6,23,0.08);
            width: 100%;
            max-width: 500px;
        }

        h2 {
            text-align: center;
            font-family: 'Playfair Display', serif;
            color: var(--accent);
            margin-top: 0;
        }

        .form-group { margin-bottom: 15px; }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 700;
        }

        input:not([type="checkbox"]),
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        textarea { resize: vertical; }

        .checkbox-group {
            display: flex;
            align-items: center;
            margin: 20px 0;
        }

        .checkbox-group input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: var(--accent);
        }

        .checkbox-group label {
            display: inline;
            margin-left: 10px;
            margin-bottom: 0;
            font-weight: 400;
        }

        .button-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 20px;
        }

        .btn {
            flex: 1;
            background: var(--accent);
            color: #fff;
            border: 0;
            padding: 12px;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            font-size: 16px;
            text-decoration: none;
        }

        .btn.cancel {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
        }
    </style>
</head>
<body>
    <div class="overlay">
        <div class="form-container">
            <h2>Επεξεργασία Προϊόντος</h2>

            <form action="edit_item.php?id=<?= $id ?>" method="post">

                <div class="form-group">
                    <label for="name_gr">Όνομα (Ελληνικά)</label>
                    <input type="text" id="name_gr" name="name_gr"
                           value="<?= htmlspecialchars($item['name_gr']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="description_gr">Περιγραφή (Ελληνικά)</label>
                    <textarea id="description_gr" name="description_gr"><?= htmlspecialchars($item['description_gr']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="name_en">Όνομα (Αγγλικά)</label>
                    <input type="text" id="name_en" name="name_en"
                           value="<?= htmlspecialchars($item['name_en']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="description_en">Περιγραφή (Αγγλικά)</label>
                    <textarea id="description_en" name="description_en"><?= htmlspecialchars($item['description_en']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="price">Τιμή (€)</label>
                    <input type="number" step="0.01" id="price" name="price"
                           value="<?= htmlspecialchars($item['price']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="category">Κατηγορία</label>
                    <select id="category" name="category_id" required>
                        <?php while ($cat = $result_cats->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>"
                                <?= ($cat['id'] == $item['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name_gr']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="checkbox-group">
                    <input type="checkbox" id="is_vegetarian" name="is_vegetarian" value="1"
                        <?= ($item['is_vegetarian'] == 1) ? 'checked' : '' ?>>
                    <label for="is_vegetarian">Το προϊόν είναι χορτοφαγικό (Vegetarian)</label>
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
