<?php

session_start();

require __DIR__ . '/src/app/helpers.php';

//app/helpers.config



echo "Test 0". flash_set('success', 'Your profile was updated!');

