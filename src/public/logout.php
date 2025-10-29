<?php
require __DIR__ . '/../app/session.php';
session_unset();
session_destroy();
redirect('/index.php');
