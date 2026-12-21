<?php
session_start();
session_destroy();
header('Location: /hotel_reservasi/');
exit;