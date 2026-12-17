<?php
$bd = new PDO('sqlite:' . __DIR__ . '/coimbra360.sqlite');
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$bd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$bd->exec('PRAGMA foreign_keys = ON');
