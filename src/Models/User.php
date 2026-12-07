<?php
class User {
 private PDO $db; public function __construct(){ $this->db=Database::connect(); }
 public function findByEmail(string $email): ?array { $s=$this->db->prepare('SELECT * FROM users WHERE email=? LIMIT 1'); $s->execute([$email]); return $s->fetch() ?: null; }
 public function create(string $username,string $email,string $password,string $role): int { $s=$this->db->prepare('INSERT INTO users(username,email,password_hash,role) VALUES(?,?,?,?)'); $s->execute([$username,$email,password_hash($password,PASSWORD_DEFAULT),$role]); return (int)$this->db->lastInsertId(); }
 public function adminExists(): bool { return (int)$this->db->query("SELECT COUNT(*) FROM users WHERE role='admin'")->fetchColumn()>0; }
 public function students(): array { return $this->db->query("SELECT user_id,username,email,created_at FROM users WHERE role='student' ORDER BY created_at DESC")->fetchAll(); }
}
