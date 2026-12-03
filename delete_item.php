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

// SQL query για τη διαγραφή του προϊόντος
$sql_delete = "DELETE FROM menu_items WHERE id = ?";
$stmt_delete = $conn->prepare($sql_delete);
$stmt_delete->bind_param("i", $id);

if ($stmt_delete->execute()) {
    // Ανακατεύθυνση στην κεντρική σελίδα με μήνυμα επιτυχίας
    header("Location: admin.php?success=3");
    exit;
} else {
    // Επιστροφή στην κεντρική σελίδα με μήνυμα σφάλματος
    header("Location: admin.php?error=1");
    exit;
}

$stmt_delete->close();
$conn->close();
?>