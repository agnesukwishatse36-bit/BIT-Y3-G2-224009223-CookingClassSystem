<?php
class CookingClass {
 private PDO $db; public function __construct(){ $this->db=Database::connect(); }
 public function all(bool $upcomingOnly=false): array { $sql='SELECT c.*,ch.full_name AS chef_name,(SELECT COUNT(*) FROM bookings b WHERE b.class_id=c.class_id AND b.status IN (\'pending\',\'confirmed\')) AS booked FROM classes c JOIN chefs ch ON ch.chef_id=c.chef_id'; if($upcomingOnly) $sql.=' WHERE c.class_date >= NOW()'; $sql.=' ORDER BY c.class_date'; return $this->db->query($sql)->fetchAll(); }
 public function find(int $id): ?array { $s=$this->db->prepare('SELECT c.*,ch.full_name AS chef_name,(SELECT COUNT(*) FROM bookings b WHERE b.class_id=c.class_id AND b.status IN (\'pending\',\'confirmed\')) AS booked FROM classes c JOIN chefs ch ON ch.chef_id=c.chef_id WHERE c.class_id=?'); $s->execute([$id]); return $s->fetch() ?: null; }
 public function save(array $d): void { if(!empty($d['class_id'])) { $s=$this->db->prepare('UPDATE classes SET chef_id=?,title=?,class_date=?,price=?,capacity=? WHERE class_id=?'); $s->execute([$d['chef_id'],$d['title'],$d['class_date'],$d['price'],$d['capacity'],$d['class_id']]); } else { $s=$this->db->prepare('INSERT INTO classes(chef_id,title,class_date,price,capacity) VALUES(?,?,?,?,?)'); $s->execute([$d['chef_id'],$d['title'],$d['class_date'],$d['price'],$d['capacity']]); } }
 public function delete(int $id): void { $s=$this->db->prepare('DELETE FROM classes WHERE class_id=?'); $s->execute([$id]); }
}
