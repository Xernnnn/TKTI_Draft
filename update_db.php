<?php

$db = new PDO('sqlite:wisata.db');

$db->exec("ALTER TABLE destinasi ADD COLUMN foto TEXT");
$db->exec("ALTER TABLE destinasi ADD COLUMN detail TEXT");
$db->exec("ALTER TABLE destinasi ADD COLUMN google_maps TEXT");

echo "Berhasil";