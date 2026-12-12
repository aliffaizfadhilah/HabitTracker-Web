<?php

use Illuminate\Support\Facades\Route;

// Health & root routes are registered statelessly in bootstrap/app.php
// so platform health checks (SnapDeploy / Render) never fail with 500 due to web session/Blade.
