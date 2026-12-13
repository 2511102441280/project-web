<?php
require '../config/koneksi.php';

$_SESSION = [];          // kosongkan data session
session_destroy();       // hapus session di server

header('Location: login.php');
exit;