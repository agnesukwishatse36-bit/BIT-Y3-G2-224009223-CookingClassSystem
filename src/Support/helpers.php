<?php
function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8'); }
function redirect(string $route): never { header('Location: index.php?r=' . urlencode($route)); exit; }
function flash(string $message, string $type='success'): void { $_SESSION['flash']=['message'=>$message,'type'=>$type]; }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function require_login(): array { $u=current_user(); if (!$u) { flash('Please log in to continue.','error'); redirect('login'); } return $u; }
function require_role(string $role): array { $u=require_login(); if ($u['role'] !== $role) { http_response_code(403); exit('Access denied.'); } return $u; }
function render(string $view, array $data=[]): void {
    extract($data); $viewFile=__DIR__.'/../Views/'.$view.'.php';
    require __DIR__.'/../Views/layouts/header.php'; require $viewFile; require __DIR__.'/../Views/layouts/footer.php';
}
function post_only(): void { if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed.'); } }
