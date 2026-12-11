<?php

/*
 * Vercel entry point (vercel-php runtime).
 * Every request that is not a static file is routed here by vercel.json
 * and handed to Laravel's normal front controller. cPanel ignores this file.
 */

require __DIR__.'/../public/index.php';
