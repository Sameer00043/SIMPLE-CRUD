<?php
include 'db.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT); // Enable exceptions for mysqli

// CREATE
if (isset($_POST['create'])) {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $date = date('Y-m-d H:i:s');

    if ($name && $desc) {
        $stmt = $conn->prepare("INSERT INTO items (name, description, created_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $desc, $date);

        try {
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            if ($conn->errno == 1062) { // Duplicate entry
                echo "<script>alert('❗ Item name already exists! Please use a different name.'); window.location='index.php';</script>";
                exit();
            } else {
                die("Database Error: " . $e->getMessage());
            }
        }

        $stmt->close();
    }

    header("Location: index.php");
    exit();
}

// UPDATE
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);

    if ($id && $name && $desc) {
        $stmt = $conn->prepare("UPDATE items SET name=?, description=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $desc, $id);
        try {
            $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            if ($conn->errno == 1062) {
                echo "<script>alert('❗ Item name already exists!'); window.location='index.php';</script>";
                exit();
            } else {
                die("Database Error: " . $e->getMessage());
            }
        }
        $stmt->close();
    }

    header("Location: index.php");
    exit();
}

// DELETE
if (isset($_POST['delete'])) {
    $id = intval($_POST['id']);
    if ($id) {
        $stmt = $conn->prepare("DELETE FROM items WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit();
}

// READ
$result = $conn->query("SELECT * FROM items ORDER BY id DESC");
?>
