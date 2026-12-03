<?php
require_once __DIR__ . '/../bootstrap.php';

// Alleen via een formulier (POST met CSRF-token), zodat een link je niet ongemerkt kan uitloggen
if (is_post()) {
    logout_user();
    flash('success', 'Je bent uitgelogd. Tot ziens!');
}
redirect('');
