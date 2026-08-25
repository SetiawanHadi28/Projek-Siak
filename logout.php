<?php
require 'config/database.php';
require 'includes/auth.php';
session_destroy();
redirectTo('login.php');
