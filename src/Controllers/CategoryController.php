<?php

namespace Controllers;

use Core\Auth;
use Core\View;
use Core\Validator;
use Models\Category;

class CategoryController {
    public function index(): void {
        Auth::requireAdmin();
        $categories = Category::getAll();

        View::render('admin/categories/index', [
            'title' => 'Kelola Kategori — Admin GameRent',
            'categories' => $categories
        ]);
    }

    public function store(): void {
        Auth::requireAdmin();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /admin/categories');
            exit();
        }

        $namaKategori = trim($_POST['nama_kategori'] ?? '');

        $validator = new Validator();
        $isValid = $validator->validate(['nama_kategori' => $namaKategori], [
            'nama_kategori' => ['required', 'unique:categories,nama_kategori']
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header('Location: /admin/categories');
            exit();
        }

        Category::create(['nama_kategori' => $namaKategori]);

        $_SESSION['flash_success'] = "Kategori '{$namaKategori}' berhasil ditambahkan!";
        header('Location: /admin/categories');
        exit();
    }

    public function edit(string $id): void {
        Auth::requireAdmin();
        $catId = (int)$id;
        $category = Category::findById($catId);
        if (!$category) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            header('Location: /admin/categories');
            exit();
        }

        View::render('admin/categories/edit', [
            'title' => 'Edit Kategori — Admin GameRent',
            'category' => $category
        ]);
    }

    public function update(string $id): void {
        Auth::requireAdmin();
        $catId = (int)$id;

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header("Location: /admin/categories/{$catId}/edit");
            exit();
        }

        $namaKategori = trim($_POST['nama_kategori'] ?? '');

        $validator = new Validator();
        $isValid = $validator->validate(['nama_kategori' => $namaKategori], [
            'nama_kategori' => ['required', "unique:categories,nama_kategori,{$catId},id"]
        ]);

        if (!$isValid) {
            $_SESSION['flash_error'] = implode(' ', array_values($validator->getFirstErrors()));
            header("Location: /admin/categories/{$catId}/edit");
            exit();
        }

        Category::update($catId, ['nama_kategori' => $namaKategori]);

        $_SESSION['flash_success'] = "Kategori '{$namaKategori}' berhasil diperbarui!";
        header('Location: /admin/categories');
        exit();
    }

    public function delete(string $id): void {
        Auth::requireAdmin();

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $_SESSION['flash_error'] = 'Token CSRF tidak valid.';
            header('Location: /admin/categories');
            exit();
        }

        $catId = (int)$id;
        $category = Category::findById($catId);
        if ($category) {
            Category::delete($catId);
            $_SESSION['flash_success'] = "Kategori '{$category['nama_kategori']}' berhasil dihapus.";
        }

        header('Location: /admin/categories');
        exit();
    }
}
