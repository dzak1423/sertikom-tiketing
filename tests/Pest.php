<?php

// Salin file ini hanya jika proyek belum punya tests/Pest.php.
use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->extend(Tests\TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');
