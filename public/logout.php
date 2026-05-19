<?php
session_start();
session_destroy();

header("Location: /todo_mvc/public");
exit;