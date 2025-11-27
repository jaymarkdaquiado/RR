<?php
require '../connection/conn.php';

// ✅ ADD NEW USER
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($email) && !empty($password)) {

        $stmt = $conn->prepare("INSERT INTO datainfo (Username, Email, Password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
           header("Location: ./dashboard.php?msg=User added successfully&section=users");
            exit;
        } else {
           header("Location: ./dashboard.php?msg=Error adding user&section=users");
            exit;
        }
    } else {
        header("Location: ./dashboard.php?msg=Please fill all fields");
        exit;
    }
}

// ✅ UPDATE USER
if (isset($_POST['update_user'])){
    $id = $_POST['edit_id'];
    $username = $_POST['edit_username'];
    $email = $_POST['edit_email'];
    $password = $_POST['edit_password'];

    if ($id && $username && $email && $password) {
        $stmt = $conn->prepare("UPDATE datainfo SET Username=?, Email=?, Password=? WHERE id=?");
        $stmt->bind_param("sssi",$username, $email, $password, $id);
        $stmt->execute();
        header("Location: ./dashboard.php?msg=User updated successfully&section=users");
        exit;
    }
}

// ✅ DELETE USER
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM datainfo WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: ./dashboard.php?msg=User deleted&section=users");
    exit;
}
?>
