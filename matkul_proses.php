<?php

require_once "app/Koneksi.php";
require_once "app/Matakuliah.php";

$koneksi = new Koneksi();
$matkul = new Matakuliah($koneksi);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'save':
        if (isset($_POST['save'])) {
            $matkul->save();
        }
        break;

    case 'update':
        if (isset($_POST['update'])) {
            $matkul->update();
        }
        break;

    case 'delete':
        if (isset($_GET['id'])) {
            $matkul->delete($_GET['id']);
        }
        break;

    default:
        header("Location: index.php?page=matkul");
        break;
}

header("Location: index.php?page=matkul");
exit;
