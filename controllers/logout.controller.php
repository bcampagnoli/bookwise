<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('/');
}

$_SESSION = [];
session_regenerate_id(true);

redirect('/login');
