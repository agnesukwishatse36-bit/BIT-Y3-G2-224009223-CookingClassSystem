<?php
class Chef {
 private PDO $db; public function __construct(){ $this->db=Database::connect(); }
 public function all(): array { return $this->db->query('SELECT * FROM chefs ORDER BY full_name')->fetchAll(); }
 public function find(int $id): ?array { $s=$this->db->prepare('SELECT * FROM chefs WHERE chef_id=?'); $s->execute([$id]); return $s->fetch() ?: null; }
 public function save(array $d): void { if(!empty($d['chef_id'])) { $s=$this->db->prepare('UPDATE chefs SET full_name=?,specialty=?,bio=? WHERE chef_id=?'); $s->execute([$d['full_name'],$d['specialty'],$d['bio'],$d['chef_id']]); } else { $s=$this->db->prepare('INSERT INTO chefs(full_name,specialty,bio) VALUES(?,?,?)'); $s->execute([$d['full_name'],$d['specialty'],$d['bio']]); } }
 public function delete(int $id): bool { $s=$this->db->prepare('DELETE FROM chefs WHERE chef_id=?'); return $s->execute([$id]); }
}
