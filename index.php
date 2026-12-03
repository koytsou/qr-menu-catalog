<?php
include 'db.php';

// Ενεργοποίηση εμφάνισης λαθών
error_reporting(E_ALL);
ini_set('display_errors', 1);

// --- Επιλογή Γλώσσας ---
$lang   = $_GET['lang'] ?? 'gr';
$is_en  = ($lang === 'en');

$name_field      = $is_en ? 'name_en'        : 'name_gr';
$desc_field      = $is_en ? 'description_en' : 'description_gr';
$cat_field_food  = $is_en ? 'name_en'        : 'name_gr';       // για categories
$cat_field_wine  = $is_en ? 'category_en'    : 'category_gr';   // για winelist

$header_title  = $is_en ? 'Welcome to Faros' : 'Καλώς ήρθατε στον Φάρο';
$header_slogan = $is_en ? 'Enjoy our menu…'  : 'Απολαύστε το μενού μας…';
$footer_slogan = $is_en ? '...on the wave'   : '...πάνω στο κύμα';
$lang_gr_text  = 'Ελληνικά';
$lang_en_text  = 'English';

/* ======================
   ΦΑΓΗΤΟ
   ====================== */
$sql = "
    SELECT 
        c.id   AS category_id,
        c.$cat_field_food AS category_name,
        m.$name_field AS item_name,
        m.$desc_field AS item_desc,
        m.price,
        m.is_vegetarian
    FROM categories c
    LEFT JOIN menu_items m ON m.category_id = c.id
    ORDER BY c.id, m.price DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();

$menu = [];
while ($row = $result->fetch_assoc()) {
    $cid   = $row['category_id'];
    $cname = $row['category_name'];

    if (!isset($menu[$cid])) {
        $menu[$cid] = [
            'name'  => $cname,
            'items' => []
        ];
    }

    if ($row['item_name'] !== null) {
        $menu[$cid]['items'][] = [
            'name'        => $row['item_name'],
            'description' => $row['item_desc'],
            'price'       => $row['price'],
            'is_veg'      => (bool)$row['is_vegetarian']
        ];
    }
}

/* ======================
   ΚΡΑΣΙΑ
   ====================== */
$sql_wines = "
    SELECT 
        wl.id   AS category_id,
        wl.$cat_field_wine AS category_name,
        w.$name_field AS item_name,
        w.$desc_field AS item_desc,
        w.price
    FROM winelist wl
    LEFT JOIN wines w ON w.winelist_id = wl.id
    ORDER BY wl.id, w.price DESC
";

$stmt_w = $conn->prepare($sql_wines);
$stmt_w->execute();
$result_w = $stmt_w->get_result();

$wine_menu = [];
while ($row = $result_w->fetch_assoc()) {
    $cid   = $row['category_id'];
    $cname = $row['category_name'];

    if (!isset($wine_menu[$cid])) {
        $wine_menu[$cid] = [
            'name'  => $cname,
            'items' => []
        ];
    }

    if ($row['item_name'] !== null) {
        $wine_menu[$cid]['items'][] = [
            'name'        => $row['item_name'],
            'description' => $row['item_desc'],
            'price'       => $row['price']
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $is_en ? "Menu - Faros" : "Μενού - Φάρος" ?></title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Cormorant+Garamond:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body { margin: 0; font-family: Georgia, serif; color: #333; }
        .bg {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: url('Images/background3.jpg') no-repeat center center;
            background-size: cover; z-index: -1;
        }
        .overlay {
            background: rgba(255,255,255,0.60);
            position: fixed; top: 0; left: 0;
            width: 100%; height: 100%; overflow-y: auto;
            padding: 20px; box-sizing: border-box;
            scroll-behavior: smooth;
        }
        header { text-align: center; padding: 40px 20px; }
        header h1 { color: #0a3d62; font-family: 'Playfair Display', serif; }
        header p { font-family: 'Cormorant Garamond', serif; font-size: 1.2em; }
        .lang-switch { text-align: right; margin: 10px 20px; }
        .lang-switch a {
            margin-left: 10px; padding: 5px 10px;
            border: 1px solid #0a3d62; border-radius: 5px;
            text-decoration: none; color: #0a3d62; background: #fff;
        }
        .lang-switch a:hover { background: #0a3d62; color: #fff; }
        .menu-category {
            background: #fff; border-radius: 12px;
            padding: 32px; margin: 20px auto; max-width: 800px;
            box-shadow: 0px 6px 26px rgba(0,60,150,0.25);
        }
        .menu-category h2 {
            color: #0a3d62; border-bottom: 2px solid #0a3d62;
            padding-bottom: 8px; font-family: 'Playfair Display', serif;
        }
        .menu-item { margin-bottom: 16px; }
        .menu-line { display: flex; justify-content: space-between; align-items: flex-start; }
        .item-name {
            display: flex; align-items: center;
            font-family: 'Playfair Display', serif;
            font-weight: 700; font-size: 1rem; color: #222;
            margin-right: 12px; gap: 4px;
        }
        .item-price { min-width: 70px; text-align: right; color: #222; font-weight: 600; }
        .menu-description {
            font-family: 'Cormorant Garamond', serif;
            font-size: 0.9rem; color: #555;
            margin-top: 4px; font-style: italic; line-height: 1.3;
            max-width: 65%;
        }
        .vege-symbol { width: 18px; height: 18px; flex-shrink: 0; }

        /* Accordion για όλα τα devices */
        .accordion { margin-top: 20px; }
        .accordion-item { border-bottom: 1px solid #ccc; }
        .accordion-title {
            cursor: pointer; padding: 12px 0;
            font-family: 'Playfair Display', serif;
            font-size: 1.1em; color: #0a3d62;
            display: flex; justify-content: space-between;
        }
        .accordion-title:after { content: "+"; font-weight: bold; }
        .accordion-title.active:after { content: "–"; }
        .accordion-content {
            max-height: 0; overflow: hidden; opacity: 0;
            transition: max-height 0.4s ease, opacity 0.4s ease, padding 0.3s ease;
            padding: 0;
        }
        .accordion-content.show {
            max-height: 2000px; opacity: 1; padding: 10px 0;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
        }
        footer img { height: 300px; }
        footer p {
            color: #0a3d62;
            font-style: italic;
            font-family: 'Cormorant Garamond', serif;
        }
    </style>
</head>
<body>
    <div class="bg"></div>
    <div class="overlay">

        <!-- Γλώσσα -->
        <div class="lang-switch">
            <a href="?lang=gr"><?= $lang_gr_text ?></a>
            <a href="?lang=en"><?= $lang_en_text ?></a>
        </div>

        <!-- Header -->
        <header>
            <h1><?= htmlspecialchars($header_title) ?></h1>
            <p><?= htmlspecialchars($header_slogan) ?></p>
        </header>

        <!-- Μενού Φαγητού -->
        <div class="menu-category">
            <h2><?= $is_en ? "Food Menu" : "Μενού Φαγητού" ?></h2>
            <div class="accordion">
                <?php foreach ($menu as $cid => $cat): ?>
                    <div class="accordion-item">
                        <div class="accordion-title"><?= htmlspecialchars($cat['name']) ?></div>
                        <div class="accordion-content">
                            <?php foreach ($cat['items'] as $item): ?>
                                <div class="menu-item">
                                    <div class="menu-line">
                                        <div class="item-name">
                                            <?= htmlspecialchars($item['name']) ?>
                                            <?php if ($item['is_veg']): ?>
                                                <img src="Images/VegeSymbol.jpg" alt="Vegetarian" class="vege-symbol">
                                            <?php endif; ?>
                                        </div>
                                        <div class="item-price"><?= number_format($item['price'], 2) ?>€</div>
                                    </div>
                                    <?php if (!empty($item['description'])): ?>
                                        <div class="menu-description"><?= htmlspecialchars($item['description']) ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Λίστα Κρασιών -->
        <div class="menu-category">
            <h2><?= $is_en ? "Wine List" : "Λίστα Κρασιών" ?></h2>
            <div class="accordion">
                <?php foreach ($wine_menu as $cid => $cat): ?>
                    <div class="accordion-item">
                        <div class="accordion-title"><?= htmlspecialchars($cat['name']) ?></div>
                        <div class="accordion-content">
                            <?php foreach ($cat['items'] as $item): ?>
                                <div class="menu-item">
                                    <div class="menu-line">
                                        <div class="item-name"><?= htmlspecialchars($item['name']) ?></div>
                                        <div class="item-price"><?= number_format($item['price'], 2) ?>€</div>
                                    </div>
                                    <?php if (!empty($item['description'])): ?>
                                        <div class="menu-description"><?= htmlspecialchars($item['description']) ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <img src="Images/logo.png" alt="Φάρος Logo">
            <p><?= htmlspecialchars($footer_slogan) ?></p>
        </footer>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const overlay = document.querySelector(".overlay");

        function scrollTitleToOffsetInOverlay(titleEl) {
            if (!overlay) return;
            const overlayRect = overlay.getBoundingClientRect();
            const titleRect   = titleEl.getBoundingClientRect();
            const titleTopInOverlay = overlay.scrollTop + (titleRect.top - overlayRect.top);
            const offset = overlay.clientHeight * 0.3;
            overlay.scrollTo({
                top: titleTopInOverlay - offset,
                behavior: "smooth"
            });
        }

        document.querySelectorAll(".accordion-title").forEach(title => {
            title.addEventListener("click", () => {
                const content = title.nextElementSibling;
                const isShown = content.classList.contains("show");

                if (isShown) {
                    title.classList.remove("active");
                    content.classList.remove("show");
                } else {
                    const accordion = title.closest(".accordion");
                    accordion.querySelectorAll(".accordion-title").forEach(t => t.classList.remove("active"));
                    accordion.querySelectorAll(".accordion-content").forEach(c => c.classList.remove("show"));

                    title.classList.add("active");
                    content.classList.add("show");

                    setTimeout(() => {
                        scrollTitleToOffsetInOverlay(title);
                    }, 400);
                }
            });
        });
    });
    </script>
</body>
</html>
