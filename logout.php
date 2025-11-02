<?php
session_start();//starts session
session_unset();//clears all session variables
session_destroy();//destroys the session
header('Location: home.html'); // back to home page
exit();
?>