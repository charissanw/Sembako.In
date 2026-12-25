<?php

require_once __DIR__ . '/../helpers/view.php';

Auth::requireRole('admin');

layout_start('Dashboard');
dashboard_body();
layout_end();
