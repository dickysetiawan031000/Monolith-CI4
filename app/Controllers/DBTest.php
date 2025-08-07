<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use Config\Database;
use Exception;

class DbTest extends Controller
{
    public function index()
    {
        try {
            $db = Database::connect();
            echo "✅ Koneksi berhasil ke database: " . $db->getDatabase();
        } catch (Exception $e) {
            echo "❌ Gagal konek DB: " . $e->getMessage();
        }
    }
}
