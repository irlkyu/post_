<?php

use App\Http\Controllers\PostController;

Route::get('/posts', [PostController.php, 'index']);
